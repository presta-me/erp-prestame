<?php
//
   include_once('form_detalle_servicio_tmovimiento_session.php');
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

   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['error_buffer'] = '';

   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_cache']  = "";
   $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_doc']        = "";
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
   if(empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_prod']))
   {
           /*check prod*/$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
   }
   //check img
   if(empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imagens']))
   {
           /*check img*/$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
   }
   //check tmp
   if(empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imag_temp']))
   {
           /*check tmp*/$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   //check cache
   if(empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_cache']))
   {
           /*check cache*/$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
   }
   //check doc
   if(empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_doc']))
   {
           /*check doc*/$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
   }
   //end check publication with the prod
//
class form_detalle_servicio_tmovimiento_ini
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
   var $link_grid_puc_cons_psq;
   var $link_control_puc_edit;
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
   var $force_db_utf8 = false;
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
      $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "form_detalle_servicio_tmovimiento"; 
      $this->nm_nome_apl     = ""; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "admin"; 
      $this->nm_script_by    = "netmake"; 
      $this->nm_script_type  = "PHP"; 
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20161228"; 
      $this->nm_hr_criacao   = "092928"; 
      $this->nm_autor_alt    = "admin"; 
      $this->nm_dt_ult_alt   = "20240423"; 
      $this->nm_hr_ult_alt   = "113637"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_prod'];
      $this->path_imagens    = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imag_temp'];
      $this->path_cache      = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_doc'];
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/form_detalle_servicio_tmovimiento';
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
      if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['actual_lang']) || $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      global $inicial_form_detalle_servicio_tmovimiento;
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
                  if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag) && $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag)
                  {
                      $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['action']  = $nm_apl_dest;
                      $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['target']  = $parms['T'];
                      $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['metodo']  = "post";
                      $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
                      form_detalle_servicio_tmovimiento_pack_ajax_response();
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
          unset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']);
      }
      include($this->path_lang . $this->str_lang . ".lang.php");
      include($this->path_lang . "config_region.php");
      include($this->path_lang . "lang_config_region.php");
      $_SESSION['scriptcase']['charset'] = (isset($this->Nm_lang['Nm_charset']) && !empty($this->Nm_lang['Nm_charset'])) ? $this->Nm_lang['Nm_charset'] : "UTF-8";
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
      if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']);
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
          $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['action']  = "./";
          $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['target']  = "_self";
          $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['metodo']  = "post";
          $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir']))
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
      $Tmp_apl_lig = "grid_puc";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_puc_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_puc_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_puc_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_puc_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_puc"] = 'S';
          }
      }
      $Tmp_apl_lig = "grid_puc";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_puc_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_puc_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_puc_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_puc_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_puc"] = 'S';
          }
      }
      $Tmp_apl_lig = "grid_puc";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_puc_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_puc_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_puc_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_puc_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_puc"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_tipo_retenciones";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_tipo_retenciones_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_tipo_retenciones_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_tipo_retenciones_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_tipo_retenciones_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_tipo_retenciones"] = 'S';
          }
      }
      $Tmp_apl_lig = "control_puc";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/control_puc_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/control_puc_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/control_puc_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/control_puc_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["control_puc"] = 'S';
          }
      }
      $Tmp_apl_lig = "control_puc";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/control_puc_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/control_puc_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/control_puc_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/control_puc_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["control_puc"] = 'S';
          }
      }
      $Tmp_apl_lig = "control_puc";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/control_puc_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/control_puc_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/control_puc_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/control_puc_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["control_puc"] = 'S';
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
      $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] != 'form_detalle_servicio_tmovimiento')) 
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      $this->link_grid_puc_cons_psq = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('grid_puc') . "/";
      $this->link_control_puc_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('control_puc') . "/";
      $this->sc_lig_target["C_@scinf_new_"] = 'nmsc_iframe_liga_control_puc';
      $this->sc_lig_iframe["nmsc_iframe_liga_control_puc"] = 'nmsc_iframe_liga_control_puc';
      if ($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["form_detalle_servicio_tmovimiento"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["form_detalle_servicio_tmovimiento"] as $sTmpTargetLink => $sTmpTargetWidget)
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
      if(function_exists('set_php_timezone'))  set_php_timezone('form_detalle_servicio_tmovimiento'); 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/fix.php", "", "") ; 
      $this->nm_data = new nm_data("es");
      global $inicial_form_detalle_servicio_tmovimiento, $NM_run_iframe;
      if ((isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag) && $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag) || (isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['embutida_call']) && $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['embutida_call']) || $NM_run_iframe == 1)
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
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1D9FYH9BiDSBYV5BOHuzGVcB/DWF/HMFaD9BsH9FaHABYHuFGHgvsHArCDWF/VoBiDcJUZSX7Z1BYHuFaDMvOV9FeV5X/VEBiHQBsZSBqD1rKHQFaHgveVkJqDWFGVoFGHQXsDuBqHAvCVWJsHgvOVIB/HEBmDoXGHQBsZSBOHANOHuFUHgrKVkJqDWBmVoFGDcXGZSFUHIrKHuFUHgrwVcXKDuFGVoBqD9BsZ1F7DSrYD5rqDMrYZSJ3V5B7ZuJsDcBiDuFaHIBeHQNUDMvsVcXKH5B3DoXGHQNwH9BqD1rwHQJsDMveHErCHEB3VoFGHQJeDuBqHAN7HuJwDMBOVcBUDurGDoXGHQBsZ1BOD1rKHuJwHgNOHENiHEB3DoF7D9XsDQJsDSBYV5FGHgNKDkBsDurGVEBiHQBiZ1BOD1zGZMFaDMveHENiDWB3VoFGHQNmH9BiHArYHuFUDMvmVcB/DWXKDoXGDcFYZSBqDSNOHuFUHgBeZSJ3V5B3VoFGHQFYH9FUHAveHuJwDMBOVcBUH5B7VoBqD9BsZ1F7DSrYD5rqDMrYZSJ3HEB7ZuJsHQNwZSBiHABYHuBqHgvOVIB/DWB3DoXGHQXGZSBqHIBOD5JeDMveVkJ3DuXKVoFGDcBiDuBqHAvCVWXGDMvmDkB/DuFGDoXGDcNmZSBqHAzGZMB/HgBeVkJqDWBmDoF7D9XsDQJsDSBYV5FGHgNKDkBsHEX/VEBiHQNwH9BOHAN7D5JwHgNKDkXKDWrGVoFGHQFYH9BiDSN7HQJwDMzGVcFeHEBmDoXGHQNmVINUHIBOZMBOHgBeDkB/H5FGVoFGHQNmH9FUHIvsV5BqDMrYVcBUH5XKVoBqD9BsZ1F7DSrYD5rqDMrYZSJGH5FYDoF7DcXOZSFGHAveV5FUHuBYVcFKDur/VoJwHQJmVIJsDSvmD5FaHgNOHEBUDWr/DoB/DcBwZSFGHANOV5FUHuNOV9FiDWXCHMFaD9JmZ1B/HIrwV5FaDErKDkBsV5FaHMJeDcBwDQFGD1veHQXGHgvsVcBOHEX7DoraHQFYH9FaHAvmZMJeHgvCZSJGDuFaZuBqD9NmZSFGHANOV5JwHuNODkFCH5B3VoraD9XOH9B/D1rwD5XGDEBeHEJGDWF/ZuFaDcJeZSX7HArYV5BqHgrKV9FiV5FGVoBqD9BsZ1F7DSrYD5rqDMrYZSJGH5FYDoF7DcXOZSX7HIrKV5JwHuzGDkFCH5XCVoJwD9BiZ1F7HArYD5XGDMBYHEJGDWF/DoBOD9NwZSFGD1BeD5JwHuzGVIFCDWF/DoraD9XOZSBqHArKV5FUDMrYZSXeV5FqHIJsDcXGDQFUDSN7V5JwHuvmDkBsH5XCHMFaHQNmZ1X7HAvsZMB/HgvsHErsH5FYZuJsD9FYDuFaHAveD5NUHgNKDkBOV5FYHMBiHQFYH9B/HANOD5FaDErKVkXeV5FqDoFUDcBwDQJsHABYVWJsHgvsVcBODuFqDoJeDcJUZ1BOZ1BeD5JeDMzGHEJGDWr/ZuBOD9JKDQX7D1BeD5BqHuNODkB/V5X7VENUD9BsZ1B/Z1BeZMBqDEBeHEXeV5FqVoXGDcBwDQX7Z1N7VWJsHuNOZSJ3V5F/VorqD9JmZ1rqHArKHQJwDEBODkFeH5FYVoFGHQJKDQFaHAveD5NUHgNKDkBOV5FYHMBiD9XGZ1FaD1rKV5BOHgveDkB/DuFaDoJeHQFYH9FGD1veHQJsHgvOVcFeV5X7VoraHQBiZSBqHArKV5FUDMrYZSXeV5FqHIJsDcBwDQFGHAveV5raHgvsVIFCDWJeVoraD9BsZSFaDSNOV5FaHgBeHEFiV5B3DoF7D9XsDuFaHANKV5BODMvOVcBUDWrmVENUHQNmZ1BiD1vsD5XGHgveZSJ3DWF/VoBiDcJUZSX7Z1BYHuFaHuvmVcrsDWF/VoB/D9XGZ1F7HAN7HuJsDEBOZSJGH5F/VoBiDcBwZSFGHINaV5BOHgrwDkBsV5FYHMFUD9XGZSBqHArKV5FUDMrYZSXeV5FqHIJsHQJKDQX7HIBeD5JwHuvmVIBODWFaDoJsDcJUZ1rqHAN7D5FaDMrYHErCH5F/VoB/D9XsDQJsHIrwV5FUHgrKVcFKV5X7HMBiD9BsVIraD1rwV5X7HgBeHErsHEB7VoBiHQBiDQNUZ1rKVWFU";
      $this->prep_conect();
      if (!isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['ordem_cmp'])) { 
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['ordem_cmp'] = ""; 
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['ordem_ord'] = ""; 
      }
      if (isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['Gera_log_access'] = true;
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
          if (!$_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] != 'form_detalle_servicio_tmovimiento')) 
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
      $con_devel             =  (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']) && $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil']) && $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']))
      {
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_perfil'];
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
      if (!$_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['embutida_form'] || !$_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['embutida_proc']) 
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
         $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
          {
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date1'];
      }
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = "detalle_servicos_tmovimiento"; 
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
          if (!$_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['iframe_menu'] && (!isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['sc_outra_jan']) || $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] != 'form_detalle_servicio_tmovimiento')) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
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
          $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] = "."; 
      } 
  }

  function setConnectionHash() {
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'])) {
      list($connectionDbms, $connectionHost, $connectionUser, $connectionPassword, $connectionDatabase) = db_conect_devel($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8);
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date1'];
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
class form_detalle_servicio_tmovimiento_edit
{
    var $contr_form_detalle_servicio_tmovimiento;
    function inicializa()
    {
        global $nm_opc_lookup, $nm_opc_php, $script_case_init;
        require_once("form_detalle_servicio_tmovimiento_apl.php");
        require_once("form_detalle_servicio_tmovimiento_form0.php");
        $this->contr_form_detalle_servicio_tmovimiento = new form_detalle_servicio_tmovimiento_form();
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
    $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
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
    $sc_conv_var['id'] = "id_";
    $sc_conv_var['id_master'] = "id_master_";
    $sc_conv_var['servicio_art'] = "servicio_art_";
    $sc_conv_var['cuenta_contable'] = "cuenta_contable_";
    $sc_conv_var['tipo_cuenta_asiento'] = "tipo_cuenta_asiento_";
    $sc_conv_var['tipo_retencion'] = "tipo_retencion_";
    $sc_conv_var['cuenta_nif_deb'] = "cuenta_nif_deb_";
    $sc_conv_var['cuenta_nif_cre'] = "cuenta_nif_cre_";
    $sc_conv_var['cuenta_trib_deb'] = "cuenta_trib_deb_";
    $sc_conv_var['cuenta_trib_cre'] = "cuenta_trib_cre_";
    $sc_conv_var['porcentaje'] = "porcentaje_";
    $sc_conv_var['new'] = "new_";
    $sc_conv_var['new1'] = "new1_";
    $sc_conv_var['new2'] = "new2_";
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
             nm_limpa_str_form_detalle_servicio_tmovimiento($nmgp_val);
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
             nm_limpa_str_form_detalle_servicio_tmovimiento($nmgp_val);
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
        elseif (is_file($root . $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
            $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
        }
        if (isset($apl_def)) {
            if ($apl_def[0] != "form_detalle_servicio_tmovimiento") {
                $_SESSION['scriptcase']['sem_session'] = true;
                if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                    $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir'] = $apl_def[0];
                }
                else {
                    $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
                }
                $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
                $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir_tp'] = $Redir_tp;
            }
            if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
                $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['where_filter'] = $SC_where_pdf;
    }

    if (isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']) && !isset($_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['session_timeout']['redir']))
    {
        if ('ajax_form_detalle_servicio_tmovimiento_validate_id_master_' == $_POST['rs'])
        {
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_servicio_art_' == $_POST['rs'])
        {
            $servicio_art_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_cuenta_contable_' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_new_' == $_POST['rs'])
        {
            $new_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_tipo_cuenta_asiento_' == $_POST['rs'])
        {
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_cuenta_nif_deb_' == $_POST['rs'])
        {
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_new1_' == $_POST['rs'])
        {
            $new1_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_cuenta_nif_cre_' == $_POST['rs'])
        {
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_new2_' == $_POST['rs'])
        {
            $new2_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_cuenta_trib_deb_' == $_POST['rs'])
        {
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_cuenta_trib_cre_' == $_POST['rs'])
        {
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_porcentaje_' == $_POST['rs'])
        {
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_validate_id_' == $_POST['rs'])
        {
            $id_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_lkpedt_refresh_tipo_retencion_' == $_POST['rs'])
        {
            $tipo_retencion_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][10]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][10]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][10]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][10]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][10]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_event_tipo_cuenta_asiento__onclick' == $_POST['rs'])
        {
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][10]);
        }
        for ($iSeq = 1; $iSeq <= 50; $iSeq++)
        {
            if ('ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_' . $iSeq == $_POST['rs'])
            {
                $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        for ($iSeq = 1; $iSeq <= 50; $iSeq++)
        {
            if ('ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_' . $iSeq == $_POST['rs'])
            {
                $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        for ($iSeq = 1; $iSeq <= 50; $iSeq++)
        {
            if ('ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_' . $iSeq == $_POST['rs'])
            {
                $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        for ($iSeq = 1; $iSeq <= 50; $iSeq++)
        {
            if ('ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_' . $iSeq == $_POST['rs'])
            {
                $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        for ($iSeq = 1; $iSeq <= 50; $iSeq++)
        {
            if ('ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_' . $iSeq == $_POST['rs'])
            {
                $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][0]);
                $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
            }
        }
        if ('ajax_form_detalle_servicio_tmovimiento_submit_form' == $_POST['rs'])
        {
            $id_master_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $servicio_art_ = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cuenta_contable_ = NM_utf8_urldecode($_POST['rsargs'][2]);
            $new_ = NM_utf8_urldecode($_POST['rsargs'][3]);
            $tipo_cuenta_asiento_ = NM_utf8_urldecode($_POST['rsargs'][4]);
            $cuenta_nif_deb_ = NM_utf8_urldecode($_POST['rsargs'][5]);
            $new1_ = NM_utf8_urldecode($_POST['rsargs'][6]);
            $cuenta_nif_cre_ = NM_utf8_urldecode($_POST['rsargs'][7]);
            $new2_ = NM_utf8_urldecode($_POST['rsargs'][8]);
            $cuenta_trib_deb_ = NM_utf8_urldecode($_POST['rsargs'][9]);
            $cuenta_trib_cre_ = NM_utf8_urldecode($_POST['rsargs'][10]);
            $porcentaje_ = NM_utf8_urldecode($_POST['rsargs'][11]);
            $id_ = NM_utf8_urldecode($_POST['rsargs'][12]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][13]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][14]);
            $nmgp_url_saida = NM_utf8_urldecode($_POST['rsargs'][15]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][16]);
            $nmgp_ancora = NM_utf8_urldecode($_POST['rsargs'][17]);
            $nmgp_num_form = NM_utf8_urldecode($_POST['rsargs'][18]);
            $nmgp_parms = NM_utf8_urldecode($_POST['rsargs'][19]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][20]);
            $csrf_token = NM_utf8_urldecode($_POST['rsargs'][21]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_navigate_form' == $_POST['rs'])
        {
            $id_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][2]);
            $nmgp_ordem = NM_utf8_urldecode($_POST['rsargs'][3]);
            $nmgp_arg_dyn_search = NM_utf8_urldecode($_POST['rsargs'][4]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][5]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_add_new_line' == $_POST['rs'])
        {
            $sc_clone = NM_utf8_urldecode($_POST['rsargs'][0]);
            $sc_seq_clone = NM_utf8_urldecode($_POST['rsargs'][1]);
            $sc_seq_vert = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_backup_line' == $_POST['rs'])
        {
            $id_ = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_row = NM_utf8_urldecode($_POST['rsargs'][1]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        if ('ajax_form_detalle_servicio_tmovimiento_table_refresh' == $_POST['rs'])
        {
            $id_ = NM_utf8_urldecode($_POST['rsargs'][0]);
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
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup']     = false;
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup_cb']  = '';
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup_row'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_call']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_call'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_proc']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_proc'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_insert']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_insert'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_update']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_update'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_delete']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_delete'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit_link']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit_link'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_qtd_reg']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_qtd_reg'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_tp_pag']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_liga_tp_pag'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_modal']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_modal'] = isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'];
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_proc'])
    {
        return;
    }
    if (isset($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_parms']))
    { 
        $tmp_nmgp_parms = '';
        if (isset($nmgp_parms) && '' != $nmgp_parms)
        {
            $tmp_nmgp_parms = $nmgp_parms . '?@?';
        }
        $nmgp_parms = $tmp_nmgp_parms . $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_parms'];
        unset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_parms']);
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
               nm_limpa_str_form_detalle_servicio_tmovimiento($cadapar[1]);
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
        if (isset($tip_puc)) 
        {
            $_SESSION['tip_puc'] = $tip_puc;
        }
        if (isset($tip_niif)) 
        {
            $_SESSION['tip_niif'] = $tip_niif;
        }
    } 
    elseif (isset($script_case_init) && !empty($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['parms']))
    {
        if (!isset($nmgp_opcao) || ($nmgp_opcao != "incluir" && $nmgp_opcao != "novo" && $nmgp_opcao != "recarga" && $nmgp_opcao != "muda_form"))
        {
            $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['parms']);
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
    if (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu']))
    {
        $salva_iframe = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu'];
        unset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu']);
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe']))
    {
        $salva_run = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'];
        unset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "form_detalle_servicio_tmovimiento";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'form_detalle_servicio_tmovimiento' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu']  = true;
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['mostra_cab']   = "S";
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe']   = "N";
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'] = "";
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe']  = $salva_run;
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['iframe_menu'] = $salva_iframe;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['db_changed']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['db_changed'] = false;
    }
    if (isset($_GET['nmgp_outra_jan']) && 'true' == $_GET['nmgp_outra_jan'] && isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'])
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['db_changed'] = false;
    }

    if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'form_detalle_servicio_tmovimiento')
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] = true;
         unset($_SESSION['scriptcase']['sc_outra_jan']);
    }
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        if (isset($nmgp_url_saida) && $nmgp_url_saida == "modal")
        {
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_modal'] = true;
            $nm_url_saida = "form_detalle_servicio_tmovimiento_fim.php"; 
        }
        $nm_apl_dependente = 0;
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] = true;
    }
    if (!isset($nm_apl_dependente)) {
        $nm_apl_dependente = 0;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['initialize']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['initialize'] = true;
    }
    elseif (!isset($_SERVER['HTTP_REFERER']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['initialize'] = false;
    }
    elseif (false === strpos($_SERVER['HTTP_REFERER'], '/form_detalle_servicio_tmovimiento/'))
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['initialize'] = true;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['initialize'] = false;
    }

    if (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['first_time']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['first_time'] = false;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['first_time'] = true;
    }

    $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['menu_desenv'] = false;   
    if (!defined("SC_ERROR_HANDLER"))
    {
        define("SC_ERROR_HANDLER", 1);
    }
    include_once(dirname(__FILE__) . "/form_detalle_servicio_tmovimiento_erro.php");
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
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['opcao'] = $nmgp_opcao ; 
        }
        if (isset($_POST["tip_puc"])) 
        {
            $_SESSION['tip_puc'] = $_POST["tip_puc"];
            nm_limpa_str_form_detalle_servicio_tmovimiento($_SESSION['tip_puc']);
        }
        if (isset($_GET["tip_puc"])) 
        {
            $_SESSION['tip_puc'] = $_GET["tip_puc"];
            nm_limpa_str_form_detalle_servicio_tmovimiento($_SESSION['tip_puc']);
        }
        if (isset($_POST["tip_niif"])) 
        {
            $_SESSION['tip_niif'] = $_POST["tip_niif"];
            nm_limpa_str_form_detalle_servicio_tmovimiento($_SESSION['tip_niif']);
        }
        if (isset($_GET["tip_niif"])) 
        {
            $_SESSION['tip_niif'] = $_GET["tip_niif"];
            nm_limpa_str_form_detalle_servicio_tmovimiento($_SESSION['tip_niif']);
        }
        if (!empty($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_redirect_apl']))
        {
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_redirect_apl']; 
            $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_redirect_tp']; 
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_redirect_apl'] = "";
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_redirect_tp'] = "";
            $nm_url_saida = "form_detalle_servicio_tmovimiento_fim.php"; 
        }
        elseif (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] == 'true')
        {
               $nm_url_saida = "form_detalle_servicio_tmovimiento_fim.php"; 
        }
        elseif ($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
        {
           $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
           $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida); 
            $nm_saida_global = $nm_url_saida;
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'] = $nmgp_url_saida ; 
            } 
            if (!empty($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'])) 
            {
                $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'] . "?script_case_init=" . $script_case_init;  
                $nm_apl_dependente = 1 ; 
                $nm_saida_global = $nm_url_saida;
            } 
            if ($nm_apl_dependente != 1) 
            { 
                $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] = "N"; 
            } 
            if ($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && (!isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_call']) || !$_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_call']))
            { 
                $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
                $nm_url_saida = "form_detalle_servicio_tmovimiento_fim.php"; 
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
        if (empty($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_tp']) && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
        {
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_php'] = $nm_url_saida;
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_apl'] = $nm_saida_global;
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_ss']  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_dep'] = $nm_apl_dependente;
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_tp']  = (isset($_SESSION['scriptcase']['sc_tp_saida'])) ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
        }
        $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_php'];
        $nm_saida_global = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_php'];
        $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_dep'];
        if ($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && !empty($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_ss'])) 
        { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_ss'];
            $_SESSION['scriptcase']['sc_tp_saida']  = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['volta_tp'];
        } 
        if ($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R") 
        { 
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['retorno_edit'] = $nmgp_url_saida . "?script_case_init=" . $script_case_init; 
            } 
        } 
        if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R") 
        { 
            $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['menu_desenv'] = true;   
        } 
    }
    if (isset($nmgp_redir)) 
    { 
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['redir'] = $nmgp_redir;   
    } 
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'] = true;
         if ($nmgp_url_saida == "modal")
         {
             $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_modal'] = true;
             $nm_url_saida = "form_detalle_servicio_tmovimiento_fim.php"; 
         }
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_outra_jan'])
    {
        $nm_apl_dependente = 0;
    }
    $GLOBALS["NM_ERRO_IBASE"] = 0;  
    $inicial_form_detalle_servicio_tmovimiento = new form_detalle_servicio_tmovimiento_edit();
    $inicial_form_detalle_servicio_tmovimiento->inicializa();

    $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['select_html'] = array();
    $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['select_html']['servicio_art_'] = "class=\\\"sc-js-input scFormObjectOddMult css_servicio_art__obj{SC_100PERC_CLASS_INPUT}\\\" style=\\\"\\\" id=\\\"id_sc_field_servicio_art_\" . \$sc_seq_vert . \"\\\" name=\\\"servicio_art_\" . \$sc_seq_vert . \"\\\" size=\\\"1\\\" alt=\\\"{type: 'select', enterTab: false}\\\"";
    $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['select_html']['tipo_cuenta_asiento_'] = " onClick=\\\"do_ajax_form_detalle_servicio_tmovimiento_event_tipo_cuenta_asiento__onclick(\" . \$sc_seq_vert . \");\\\" ";

    if (!defined('SC_SAJAX_LOADED'))
    {
        include_once(dirname(__FILE__) . '/form_detalle_servicio_tmovimiento_sajax.php');
        define('SC_SAJAX_LOADED', 'YES');
    }
    if (!class_exists('Services_JSON'))
    {
        include_once(dirname(__FILE__) . '/form_detalle_servicio_tmovimiento_json.php');
    }
    $sajax_request_type = "POST";
    sajax_init();
    //$sajax_debug_mode = 1;
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_id_master_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_servicio_art_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_cuenta_contable_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_new_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_tipo_cuenta_asiento_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_cuenta_nif_deb_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_new1_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_cuenta_nif_cre_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_new2_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_cuenta_trib_deb_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_cuenta_trib_cre_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_porcentaje_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_validate_id_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_lkpedt_refresh_tipo_retencion_");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_event_tipo_cuenta_asiento__onclick");
    for ($iSeq = 1; $iSeq <= 100; $iSeq++)
    {
        sajax_export("ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_" . $iSeq);
    }
    for ($iSeq = 1; $iSeq <= 100; $iSeq++)
    {
        sajax_export("ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_" . $iSeq);
    }
    for ($iSeq = 1; $iSeq <= 100; $iSeq++)
    {
        sajax_export("ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_" . $iSeq);
    }
    for ($iSeq = 1; $iSeq <= 100; $iSeq++)
    {
        sajax_export("ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_" . $iSeq);
    }
    for ($iSeq = 1; $iSeq <= 100; $iSeq++)
    {
        sajax_export("ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_" . $iSeq);
    }
    sajax_export("ajax_form_detalle_servicio_tmovimiento_submit_form");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_navigate_form");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_add_new_line");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_backup_line");
    sajax_export("ajax_form_detalle_servicio_tmovimiento_table_refresh");
    sajax_handle_client_request();

    $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
//
    function nm_limpa_str_form_detalle_servicio_tmovimiento(&$str)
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

    function ajax_form_detalle_servicio_tmovimiento_validate_id_master_($id_master_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_id_master_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_id_master_

    function ajax_form_detalle_servicio_tmovimiento_validate_servicio_art_($servicio_art_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_servicio_art_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'servicio_art_' => NM_utf8_urldecode($servicio_art_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_servicio_art_

    function ajax_form_detalle_servicio_tmovimiento_validate_cuenta_contable_($cuenta_contable_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_cuenta_contable_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_cuenta_contable_

    function ajax_form_detalle_servicio_tmovimiento_validate_new_($new_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_new_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'new_' => NM_utf8_urldecode($new_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_new_

    function ajax_form_detalle_servicio_tmovimiento_validate_tipo_cuenta_asiento_($tipo_cuenta_asiento_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_tipo_cuenta_asiento_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_tipo_cuenta_asiento_

    function ajax_form_detalle_servicio_tmovimiento_validate_cuenta_nif_deb_($cuenta_nif_deb_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_cuenta_nif_deb_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_cuenta_nif_deb_

    function ajax_form_detalle_servicio_tmovimiento_validate_new1_($new1_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_new1_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'new1_' => NM_utf8_urldecode($new1_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_new1_

    function ajax_form_detalle_servicio_tmovimiento_validate_cuenta_nif_cre_($cuenta_nif_cre_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_cuenta_nif_cre_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_cuenta_nif_cre_

    function ajax_form_detalle_servicio_tmovimiento_validate_new2_($new2_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_new2_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'new2_' => NM_utf8_urldecode($new2_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_new2_

    function ajax_form_detalle_servicio_tmovimiento_validate_cuenta_trib_deb_($cuenta_trib_deb_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_cuenta_trib_deb_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_cuenta_trib_deb_

    function ajax_form_detalle_servicio_tmovimiento_validate_cuenta_trib_cre_($cuenta_trib_cre_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_cuenta_trib_cre_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_cuenta_trib_cre_

    function ajax_form_detalle_servicio_tmovimiento_validate_porcentaje_($porcentaje_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_porcentaje_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_porcentaje_

    function ajax_form_detalle_servicio_tmovimiento_validate_id_($id_, $nmgp_refresh_row, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'validate_id_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'id_' => NM_utf8_urldecode($id_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_validate_id_

    function ajax_form_detalle_servicio_tmovimiento_lkpedt_refresh_tipo_retencion_($tipo_retencion_, $nmgp_refresh_row, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'lkpedt_refresh_tipo_retencion_';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'tipo_retencion_' => NM_utf8_urldecode($tipo_retencion_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_lkpedt_refresh_tipo_retencion_

    function ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange($cuenta_contable_, $cuenta_nif_deb_, $cuenta_nif_cre_, $cuenta_trib_deb_, $cuenta_trib_cre_, $id_master_, $tipo_cuenta_asiento_, $porcentaje_, $id_, $script_case_init, $nmgp_refresh_row)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'event_cuenta_contable__onchange';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_event_cuenta_contable__onchange

    function ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange($cuenta_contable_, $cuenta_nif_deb_, $cuenta_nif_cre_, $cuenta_trib_deb_, $cuenta_trib_cre_, $id_master_, $tipo_cuenta_asiento_, $porcentaje_, $id_, $script_case_init, $nmgp_refresh_row)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'event_cuenta_nif_cre__onchange';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_event_cuenta_nif_cre__onchange

    function ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange($cuenta_contable_, $cuenta_nif_deb_, $cuenta_nif_cre_, $cuenta_trib_deb_, $cuenta_trib_cre_, $id_master_, $tipo_cuenta_asiento_, $porcentaje_, $id_, $script_case_init, $nmgp_refresh_row)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'event_cuenta_nif_deb__onchange';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_event_cuenta_nif_deb__onchange

    function ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange($cuenta_contable_, $cuenta_nif_deb_, $cuenta_nif_cre_, $cuenta_trib_deb_, $cuenta_trib_cre_, $id_master_, $tipo_cuenta_asiento_, $porcentaje_, $id_, $script_case_init, $nmgp_refresh_row)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'event_cuenta_trib_cre__onchange';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_event_cuenta_trib_cre__onchange

    function ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange($cuenta_contable_, $cuenta_nif_deb_, $cuenta_nif_cre_, $cuenta_trib_deb_, $cuenta_trib_cre_, $id_master_, $tipo_cuenta_asiento_, $porcentaje_, $id_, $script_case_init, $nmgp_refresh_row)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'event_cuenta_trib_deb__onchange';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_event_cuenta_trib_deb__onchange

    function ajax_form_detalle_servicio_tmovimiento_event_tipo_cuenta_asiento__onclick($cuenta_contable_, $cuenta_nif_deb_, $cuenta_nif_cre_, $cuenta_trib_deb_, $cuenta_trib_cre_, $id_master_, $tipo_cuenta_asiento_, $porcentaje_, $id_, $script_case_init, $nmgp_refresh_row)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'event_tipo_cuenta_asiento__onclick';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_event_tipo_cuenta_asiento__onclick

    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_1($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_1';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_1
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_2($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_2';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_2
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_3($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_3';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_3
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_4($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_4';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_4
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_5($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_5';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_5
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_6($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_6';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_6
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_7($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_7';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_7
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_8($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_8';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_8
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_9($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_9';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_9
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_10($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_10';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_10
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_11($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_11';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_11
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_12($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_12';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_12
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_13($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_13';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_13
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_14($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_14';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_14
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_15($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_15';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_15
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_16($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_16';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_16
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_17($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_17';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_17
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_18($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_18';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_18
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_19($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_19';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_19
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_20($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_20';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_20
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_21($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_21';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_21
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_22($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_22';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_22
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_23($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_23';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_23
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_24($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_24';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_24
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_25($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_25';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_25
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_26($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_26';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_26
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_27($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_27';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_27
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_28($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_28';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_28
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_29($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_29';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_29
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_30($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_30';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_30
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_31($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_31';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_31
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_32($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_32';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_32
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_33($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_33';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_33
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_34($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_34';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_34
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_35($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_35';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_35
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_36($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_36';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_36
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_37($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_37';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_37
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_38($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_38';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_38
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_39($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_39';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_39
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_40($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_40';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_40
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_41($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_41';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_41
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_42($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_42';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_42
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_43($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_43';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_43
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_44($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_44';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_44
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_45($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_45';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_45
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_46($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_46';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_46
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_47($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_47';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_47
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_48($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_48';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_48
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_49($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_49';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_49
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_50($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_50';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_50
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_51($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_51';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_51
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_52($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_52';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_52
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_53($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_53';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_53
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_54($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_54';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_54
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_55($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_55';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_55
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_56($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_56';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_56
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_57($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_57';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_57
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_58($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_58';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_58
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_59($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_59';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_59
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_60($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_60';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_60
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_61($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_61';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_61
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_62($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_62';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_62
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_63($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_63';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_63
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_64($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_64';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_64
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_65($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_65';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_65
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_66($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_66';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_66
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_67($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_67';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_67
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_68($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_68';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_68
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_69($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_69';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_69
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_70($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_70';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_70
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_71($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_71';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_71
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_72($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_72';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_72
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_73($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_73';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_73
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_74($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_74';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_74
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_75($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_75';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_75
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_76($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_76';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_76
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_77($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_77';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_77
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_78($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_78';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_78
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_79($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_79';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_79
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_80($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_80';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_80
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_81($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_81';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_81
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_82($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_82';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_82
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_83($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_83';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_83
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_84($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_84';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_84
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_85($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_85';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_85
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_86($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_86';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_86
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_87($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_87';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_87
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_88($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_88';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_88
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_89($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_89';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_89
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_90($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_90';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_90
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_91($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_91';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_91
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_92($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_92';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_92
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_93($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_93';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_93
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_94($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_94';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_94
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_95($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_95';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_95
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_96($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_96';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_96
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_97($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_97';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_97
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_98($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_98';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_98
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_99($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_99';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_99
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_contable_100($cuenta_contable_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_contable_100';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_contable_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_contable_100

    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_1($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_1';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_1
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_2($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_2';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_2
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_3($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_3';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_3
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_4($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_4';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_4
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_5($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_5';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_5
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_6($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_6';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_6
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_7($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_7';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_7
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_8($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_8';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_8
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_9($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_9';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_9
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_10($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_10';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_10
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_11($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_11';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_11
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_12($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_12';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_12
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_13($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_13';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_13
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_14($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_14';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_14
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_15($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_15';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_15
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_16($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_16';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_16
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_17($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_17';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_17
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_18($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_18';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_18
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_19($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_19';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_19
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_20($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_20';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_20
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_21($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_21';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_21
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_22($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_22';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_22
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_23($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_23';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_23
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_24($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_24';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_24
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_25($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_25';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_25
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_26($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_26';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_26
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_27($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_27';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_27
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_28($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_28';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_28
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_29($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_29';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_29
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_30($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_30';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_30
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_31($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_31';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_31
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_32($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_32';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_32
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_33($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_33';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_33
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_34($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_34';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_34
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_35($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_35';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_35
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_36($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_36';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_36
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_37($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_37';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_37
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_38($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_38';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_38
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_39($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_39';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_39
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_40($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_40';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_40
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_41($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_41';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_41
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_42($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_42';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_42
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_43($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_43';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_43
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_44($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_44';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_44
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_45($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_45';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_45
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_46($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_46';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_46
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_47($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_47';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_47
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_48($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_48';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_48
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_49($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_49';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_49
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_50($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_50';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_50
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_51($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_51';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_51
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_52($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_52';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_52
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_53($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_53';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_53
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_54($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_54';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_54
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_55($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_55';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_55
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_56($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_56';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_56
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_57($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_57';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_57
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_58($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_58';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_58
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_59($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_59';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_59
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_60($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_60';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_60
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_61($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_61';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_61
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_62($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_62';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_62
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_63($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_63';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_63
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_64($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_64';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_64
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_65($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_65';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_65
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_66($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_66';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_66
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_67($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_67';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_67
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_68($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_68';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_68
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_69($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_69';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_69
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_70($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_70';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_70
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_71($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_71';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_71
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_72($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_72';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_72
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_73($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_73';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_73
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_74($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_74';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_74
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_75($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_75';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_75
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_76($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_76';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_76
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_77($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_77';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_77
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_78($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_78';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_78
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_79($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_79';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_79
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_80($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_80';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_80
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_81($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_81';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_81
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_82($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_82';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_82
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_83($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_83';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_83
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_84($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_84';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_84
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_85($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_85';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_85
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_86($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_86';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_86
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_87($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_87';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_87
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_88($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_88';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_88
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_89($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_89';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_89
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_90($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_90';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_90
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_91($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_91';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_91
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_92($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_92';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_92
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_93($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_93';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_93
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_94($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_94';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_94
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_95($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_95';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_95
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_96($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_96';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_96
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_97($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_97';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_97
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_98($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_98';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_98
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_99($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_99';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_99
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_deb_100($cuenta_nif_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_deb_100';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_deb_100

    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_1($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_1';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_1
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_2($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_2';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_2
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_3($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_3';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_3
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_4($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_4';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_4
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_5($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_5';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_5
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_6($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_6';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_6
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_7($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_7';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_7
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_8($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_8';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_8
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_9($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_9';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_9
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_10($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_10';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_10
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_11($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_11';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_11
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_12($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_12';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_12
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_13($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_13';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_13
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_14($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_14';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_14
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_15($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_15';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_15
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_16($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_16';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_16
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_17($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_17';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_17
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_18($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_18';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_18
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_19($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_19';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_19
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_20($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_20';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_20
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_21($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_21';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_21
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_22($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_22';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_22
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_23($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_23';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_23
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_24($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_24';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_24
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_25($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_25';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_25
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_26($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_26';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_26
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_27($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_27';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_27
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_28($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_28';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_28
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_29($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_29';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_29
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_30($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_30';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_30
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_31($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_31';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_31
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_32($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_32';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_32
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_33($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_33';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_33
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_34($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_34';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_34
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_35($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_35';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_35
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_36($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_36';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_36
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_37($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_37';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_37
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_38($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_38';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_38
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_39($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_39';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_39
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_40($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_40';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_40
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_41($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_41';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_41
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_42($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_42';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_42
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_43($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_43';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_43
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_44($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_44';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_44
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_45($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_45';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_45
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_46($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_46';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_46
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_47($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_47';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_47
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_48($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_48';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_48
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_49($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_49';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_49
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_50($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_50';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_50
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_51($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_51';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_51
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_52($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_52';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_52
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_53($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_53';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_53
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_54($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_54';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_54
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_55($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_55';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_55
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_56($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_56';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_56
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_57($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_57';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_57
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_58($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_58';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_58
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_59($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_59';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_59
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_60($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_60';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_60
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_61($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_61';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_61
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_62($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_62';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_62
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_63($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_63';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_63
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_64($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_64';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_64
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_65($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_65';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_65
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_66($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_66';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_66
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_67($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_67';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_67
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_68($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_68';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_68
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_69($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_69';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_69
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_70($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_70';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_70
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_71($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_71';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_71
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_72($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_72';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_72
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_73($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_73';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_73
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_74($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_74';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_74
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_75($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_75';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_75
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_76($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_76';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_76
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_77($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_77';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_77
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_78($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_78';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_78
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_79($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_79';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_79
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_80($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_80';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_80
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_81($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_81';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_81
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_82($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_82';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_82
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_83($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_83';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_83
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_84($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_84';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_84
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_85($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_85';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_85
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_86($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_86';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_86
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_87($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_87';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_87
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_88($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_88';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_88
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_89($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_89';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_89
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_90($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_90';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_90
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_91($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_91';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_91
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_92($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_92';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_92
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_93($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_93';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_93
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_94($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_94';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_94
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_95($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_95';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_95
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_96($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_96';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_96
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_97($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_97';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_97
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_98($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_98';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_98
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_99($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_99';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_99
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_nif_cre_100($cuenta_nif_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_nif_cre_100';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_nif_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_nif_cre_100

    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_1($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_1';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_1
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_2($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_2';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_2
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_3($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_3';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_3
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_4($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_4';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_4
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_5($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_5';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_5
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_6($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_6';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_6
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_7($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_7';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_7
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_8($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_8';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_8
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_9($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_9';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_9
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_10($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_10';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_10
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_11($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_11';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_11
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_12($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_12';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_12
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_13($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_13';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_13
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_14($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_14';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_14
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_15($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_15';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_15
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_16($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_16';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_16
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_17($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_17';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_17
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_18($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_18';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_18
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_19($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_19';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_19
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_20($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_20';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_20
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_21($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_21';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_21
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_22($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_22';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_22
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_23($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_23';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_23
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_24($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_24';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_24
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_25($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_25';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_25
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_26($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_26';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_26
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_27($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_27';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_27
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_28($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_28';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_28
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_29($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_29';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_29
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_30($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_30';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_30
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_31($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_31';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_31
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_32($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_32';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_32
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_33($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_33';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_33
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_34($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_34';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_34
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_35($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_35';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_35
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_36($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_36';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_36
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_37($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_37';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_37
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_38($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_38';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_38
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_39($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_39';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_39
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_40($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_40';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_40
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_41($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_41';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_41
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_42($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_42';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_42
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_43($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_43';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_43
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_44($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_44';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_44
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_45($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_45';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_45
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_46($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_46';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_46
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_47($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_47';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_47
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_48($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_48';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_48
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_49($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_49';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_49
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_50($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_50';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_50
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_51($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_51';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_51
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_52($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_52';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_52
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_53($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_53';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_53
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_54($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_54';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_54
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_55($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_55';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_55
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_56($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_56';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_56
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_57($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_57';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_57
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_58($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_58';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_58
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_59($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_59';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_59
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_60($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_60';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_60
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_61($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_61';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_61
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_62($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_62';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_62
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_63($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_63';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_63
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_64($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_64';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_64
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_65($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_65';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_65
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_66($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_66';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_66
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_67($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_67';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_67
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_68($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_68';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_68
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_69($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_69';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_69
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_70($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_70';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_70
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_71($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_71';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_71
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_72($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_72';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_72
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_73($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_73';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_73
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_74($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_74';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_74
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_75($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_75';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_75
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_76($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_76';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_76
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_77($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_77';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_77
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_78($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_78';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_78
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_79($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_79';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_79
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_80($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_80';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_80
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_81($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_81';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_81
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_82($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_82';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_82
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_83($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_83';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_83
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_84($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_84';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_84
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_85($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_85';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_85
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_86($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_86';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_86
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_87($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_87';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_87
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_88($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_88';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_88
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_89($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_89';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_89
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_90($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_90';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_90
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_91($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_91';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_91
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_92($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_92';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_92
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_93($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_93';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_93
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_94($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_94';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_94
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_95($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_95';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_95
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_96($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_96';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_96
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_97($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_97';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_97
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_98($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_98';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_98
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_99($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_99';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_99
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_deb_100($cuenta_trib_deb_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_deb_100';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_deb_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_deb_100

    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_1($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_1';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_1
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_2($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_2';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_2
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_3($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_3';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_3
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_4($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_4';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_4
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_5($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_5';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_5
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_6($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_6';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_6
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_7($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_7';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_7
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_8($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_8';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_8
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_9($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_9';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_9
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_10($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_10';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_10
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_11($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_11';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_11
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_12($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_12';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_12
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_13($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_13';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_13
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_14($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_14';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_14
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_15($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_15';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_15
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_16($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_16';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_16
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_17($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_17';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_17
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_18($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_18';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_18
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_19($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_19';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_19
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_20($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_20';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_20
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_21($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_21';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_21
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_22($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_22';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_22
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_23($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_23';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_23
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_24($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_24';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_24
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_25($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_25';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_25
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_26($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_26';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_26
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_27($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_27';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_27
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_28($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_28';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_28
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_29($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_29';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_29
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_30($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_30';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_30
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_31($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_31';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_31
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_32($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_32';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_32
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_33($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_33';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_33
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_34($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_34';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_34
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_35($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_35';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_35
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_36($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_36';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_36
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_37($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_37';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_37
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_38($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_38';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_38
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_39($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_39';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_39
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_40($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_40';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_40
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_41($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_41';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_41
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_42($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_42';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_42
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_43($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_43';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_43
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_44($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_44';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_44
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_45($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_45';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_45
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_46($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_46';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_46
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_47($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_47';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_47
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_48($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_48';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_48
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_49($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_49';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_49
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_50($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_50';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_50
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_51($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_51';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_51
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_52($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_52';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_52
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_53($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_53';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_53
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_54($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_54';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_54
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_55($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_55';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_55
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_56($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_56';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_56
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_57($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_57';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_57
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_58($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_58';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_58
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_59($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_59';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_59
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_60($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_60';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_60
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_61($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_61';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_61
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_62($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_62';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_62
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_63($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_63';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_63
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_64($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_64';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_64
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_65($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_65';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_65
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_66($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_66';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_66
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_67($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_67';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_67
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_68($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_68';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_68
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_69($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_69';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_69
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_70($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_70';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_70
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_71($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_71';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_71
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_72($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_72';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_72
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_73($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_73';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_73
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_74($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_74';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_74
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_75($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_75';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_75
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_76($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_76';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_76
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_77($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_77';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_77
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_78($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_78';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_78
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_79($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_79';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_79
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_80($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_80';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_80
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_81($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_81';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_81
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_82($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_82';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_82
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_83($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_83';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_83
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_84($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_84';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_84
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_85($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_85';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_85
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_86($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_86';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_86
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_87($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_87';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_87
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_88($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_88';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_88
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_89($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_89';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_89
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_90($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_90';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_90
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_91($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_91';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_91
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_92($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_92';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_92
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_93($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_93';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_93
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_94($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_94';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_94
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_95($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_95';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_95
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_96($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_96';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_96
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_97($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_97';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_97
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_98($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_98';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_98
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_99($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_99';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_99
    function ajax_form_detalle_servicio_tmovimiento_autocomp_cuenta_trib_cre_100($cuenta_trib_cre_, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'autocomp_cuenta_trib_cre_100';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_'] = utf8_decode(urldecode($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['cuenta_trib_cre_']));
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_autocomp_cuenta_trib_cre_100

    function ajax_form_detalle_servicio_tmovimiento_submit_form($id_master_, $servicio_art_, $cuenta_contable_, $new_, $tipo_cuenta_asiento_, $cuenta_nif_deb_, $new1_, $cuenta_nif_cre_, $new2_, $cuenta_trib_deb_, $cuenta_trib_cre_, $porcentaje_, $id_, $nmgp_refresh_row, $nm_form_submit, $nmgp_url_saida, $nmgp_opcao, $nmgp_ancora, $nmgp_num_form, $nmgp_parms, $script_case_init, $csrf_token)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'submit_form';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'id_master_' => NM_utf8_urldecode($id_master_),
                  'servicio_art_' => NM_utf8_urldecode($servicio_art_),
                  'cuenta_contable_' => NM_utf8_urldecode($cuenta_contable_),
                  'new_' => NM_utf8_urldecode($new_),
                  'tipo_cuenta_asiento_' => NM_utf8_urldecode($tipo_cuenta_asiento_),
                  'cuenta_nif_deb_' => NM_utf8_urldecode($cuenta_nif_deb_),
                  'new1_' => NM_utf8_urldecode($new1_),
                  'cuenta_nif_cre_' => NM_utf8_urldecode($cuenta_nif_cre_),
                  'new2_' => NM_utf8_urldecode($new2_),
                  'cuenta_trib_deb_' => NM_utf8_urldecode($cuenta_trib_deb_),
                  'cuenta_trib_cre_' => NM_utf8_urldecode($cuenta_trib_cre_),
                  'porcentaje_' => NM_utf8_urldecode($porcentaje_),
                  'id_' => NM_utf8_urldecode($id_),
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
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_submit_form

    function ajax_form_detalle_servicio_tmovimiento_navigate_form($id_, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'navigate_form';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'id_' => NM_utf8_urldecode($id_),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ordem' => NM_utf8_urldecode($nmgp_ordem),
                  'nmgp_arg_dyn_search' => NM_utf8_urldecode($nmgp_arg_dyn_search),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_navigate_form

    function ajax_form_detalle_servicio_tmovimiento_add_new_line($sc_clone, $sc_seq_clone, $sc_seq_vert, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'add_new_line';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'sc_clone' => NM_utf8_urldecode($sc_clone),
                  'sc_seq_clone' => NM_utf8_urldecode($sc_seq_clone),
                  'sc_seq_vert' => NM_utf8_urldecode($sc_seq_vert),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_add_new_line

    function ajax_form_detalle_servicio_tmovimiento_backup_line($id_, $nmgp_refresh_row, $nm_form_submit, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'backup_line';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'id_' => NM_utf8_urldecode($id_),
                  'nmgp_refresh_row' => NM_utf8_urldecode($nmgp_refresh_row),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_backup_line

    function ajax_form_detalle_servicio_tmovimiento_table_refresh($id_, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_fast_search, $nmgp_cond_fast_search, $nmgp_arg_fast_search, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_form_detalle_servicio_tmovimiento;
        //register_shutdown_function("form_detalle_servicio_tmovimiento_pack_ajax_response");
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_flag          = true;
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao         = 'table_refresh';
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param'] = array(
                  'id_' => NM_utf8_urldecode($id_),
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
        if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->controle();
        exit;
    } // ajax_table_refresh


   function form_detalle_servicio_tmovimiento_pack_ajax_response()
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp = array();

      if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['empty_filter']))
      {
          $aResp['empty_filter'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['empty_filter'];
      }
      if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['dyn_search']['NM_Dynamic_Search']))
      {
          $aResp['dyn_search']['NM_Dynamic_Search'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['dyn_search']['NM_Dynamic_Search'];
      }
      if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str']))
      {
          $aResp['dyn_search']['id_dyn_search_cmd_str'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str'];
      }
      if ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['calendarReload'])
      {
         $aResp['result'] = 'CALENDARRELOAD';
      }
      elseif ('' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['autoComp'])
      {
         $aResp['result'] = 'AUTOCOMP';
      }
//mestre_detalhe
      elseif (!empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['newline']))
      {
         $aResp['result'] = 'NEWLINE';
         ob_end_clean();
      }
      elseif (!empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['tableRefresh']))
      {
         $aResp['result'] = 'TABLEREFRESH';
      }
//-----
      elseif (!empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['errList']))
      {
         $aResp['result'] = 'ERROR';
      }
      elseif (!empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fldList']))
      {
         $aResp['result'] = 'SET';
      }
      else
      {
         $aResp['result'] = 'OK';
      }
      if ('AUTOCOMP' == $aResp['result'])
      {
         $aResp = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['autoComp'];
      }
//mestre_detalhe
      elseif ('NEWLINE' == $aResp['result'])
      {
         $aResp = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['newline'];
      }
      else
//-----
      {
         $aResp['ajaxRequest'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_opcao;
         if ('CALENDARRELOAD' == $aResp['result'])
         {
            form_detalle_servicio_tmovimiento_pack_calendar_reload($aResp);
         }
         elseif ('ERROR' == $aResp['result'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_errors($aResp);
         }
         elseif ('SET' == $aResp['result'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_set_fields($aResp);
         }
         elseif ('TABLEREFRESH' == $aResp['result'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_set_fields($aResp);
            $aResp['tableRefresh'] = form_detalle_servicio_tmovimiento_pack_protect_string($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['tableRefresh']);
         }
         if ('OK' == $aResp['result'] || 'SET' == $aResp['result'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_ok($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['focus']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['focus'])
         {
            $aResp['setFocus'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['focus'];
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['closeLine']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['closeLine'])
         {
            $aResp['closeLine'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['closeLine'];
         }
         else
         {
            $aResp['closeLine'] = 'N';
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['clearUpload']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['clearUpload'])
         {
            $aResp['clearUpload'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['clearUpload'];
         }
         else
         {
            $aResp['clearUpload'] = 'N';
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['varList']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['varList']))
         {
            form_detalle_servicio_tmovimiento_pack_var_list($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['masterValue']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['masterValue'])
         {
            form_detalle_servicio_tmovimiento_pack_master_value($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxAlert']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxAlert'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_alert($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_message($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxJavascript']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxJavascript'])
         {
            form_detalle_servicio_tmovimiento_pack_ajax_javascript($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_redir($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redirExit']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redirExit']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_redir_exit($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['blockDisplay']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['blockDisplay']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_block_display($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fieldDisplay']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fieldDisplay']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_field_display($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplay']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplay']))
         {
            $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplay'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->nmgp_botoes;
            form_detalle_servicio_tmovimiento_pack_ajax_button_display($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplayVert']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplayVert']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_button_display_vert($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fieldLabel']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fieldLabel']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_field_label($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['readOnly']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['readOnly']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_readonly($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_nav_status($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navSummary']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navSummary']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_nav_Summary($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navPage']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_navPage($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['btnVars']) && !empty($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['btnVars']))
         {
            form_detalle_servicio_tmovimiento_pack_ajax_btn_vars($aResp);
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['quickSearchRes']) && $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['quickSearchRes'])
         {
            $aResp['quickSearchRes'] = 'Y';
         }
         else
         {
            $aResp['quickSearchRes'] = 'N';
         }
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['event_field']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['event_field'])
         {
            $aResp['eventField'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['event_field'];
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
   } // form_detalle_servicio_tmovimiento_pack_ajax_response

   function form_detalle_servicio_tmovimiento_pack_calendar_reload(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['calendarReload'] = 'OK';
   } // form_detalle_servicio_tmovimiento_pack_calendar_reload

   function form_detalle_servicio_tmovimiento_pack_ajax_errors(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['errList'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['errList'] as $sField => $aMsg)
      {
         if ('geral_form_detalle_servicio_tmovimiento' == $sField)
         {
             $aMsg = form_detalle_servicio_tmovimiento_pack_ajax_remove_erros($aMsg);
         }
         foreach ($aMsg as $sMsg)
         {
            $iNumLinha = (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['nmgp_refresh_row']) && 'geral_form_detalle_servicio_tmovimiento' != $sField)
                       ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['nmgp_refresh_row'] : "";
            $aResp['errList'][] = array('fldName'  => $sField,
                                        'msgText'  => form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($sMsg)),
                                        'numLinha' => $iNumLinha);
         }
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_errors

   function form_detalle_servicio_tmovimiento_pack_ajax_remove_erros($aErrors)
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
   } // form_detalle_servicio_tmovimiento_pack_ajax_remove_erros

   function form_detalle_servicio_tmovimiento_pack_ajax_ok(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $iNumLinha = (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      $aResp['msgDisplay'] = array('msgText'  => form_detalle_servicio_tmovimiento_pack_protect_string($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['msgDisplay']),
                                   'numLinha' => $iNumLinha);
   } // form_detalle_servicio_tmovimiento_pack_ajax_ok

   function form_detalle_servicio_tmovimiento_pack_ajax_set_fields(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $iNumLinha = (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      if ('' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['rsSize'])
      {
         $aResp['rsSize'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['rsSize'];
      }
      $aResp['fldList'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fldList'] as $sField => $aData)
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
            $aField['imgFile'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['imgFile']);
         }
         if (isset($aData['imgOrig']))
         {
            $aField['imgOrig'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['imgOrig']);
         }
         if (isset($aData['imgLink']))
         {
            $aField['imgLink'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['imgLink']);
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
            $aField['docLink'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['docLink']);
         }
         if (isset($aData['docIcon']))
         {
            $aField['docIcon'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['docIcon']);
         }
         if (isset($aData['docReadonly']))
         {
            $aField['docReadonly'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['docReadonly']);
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
            $aField['imgHtml'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['imgHtml']);
         }
         if (isset($aData['mulHtml']))
         {
            $aField['mulHtml'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['mulHtml']);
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
               $aValue['label'] = form_detalle_servicio_tmovimiento_pack_protect_string($aData['labList'][$iIndex]);
            }
            $aValue['value']     = ('_autocomp' != substr($sField, -9)) ? form_detalle_servicio_tmovimiento_pack_protect_string($sValue) : $sValue;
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
                     $aField['optList'][] = array('value' => form_detalle_servicio_tmovimiento_pack_protect_string($sOpt),
                                                  'label' => form_detalle_servicio_tmovimiento_pack_protect_string($sLabel));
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
   } // form_detalle_servicio_tmovimiento_pack_ajax_set_fields

   function form_detalle_servicio_tmovimiento_pack_ajax_redir(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aInfo              = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session', 'h_modal', 'w_modal');
      $aResp['redirInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir'][$sTag]))
         {
            $aResp['redirInfo'][$sTag] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redir'][$sTag];
         }
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_redir

   function form_detalle_servicio_tmovimiento_pack_ajax_redir_exit(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aInfo                  = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session');
      $aResp['redirExitInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redirExit'][$sTag]))
         {
            $aResp['redirExitInfo'][$sTag] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['redirExit'][$sTag];
         }
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_redir_exit

   function form_detalle_servicio_tmovimiento_pack_var_list(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['varList'] as $varData)
      {
         $aResp['varList'][] = array('index' => key($varData),
                                      'value' => current($varData));
      }
   } // form_detalle_servicio_tmovimiento_pack_var_list

   function form_detalle_servicio_tmovimiento_pack_master_value(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['masterValue'] as $sIndex => $sValue)
      {
         $aResp['masterValue'][] = array('index' => $sIndex,
                                         'value' => $sValue);
      }
   } // form_detalle_servicio_tmovimiento_pack_master_value

   function form_detalle_servicio_tmovimiento_pack_ajax_alert(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['ajaxAlert'] = array('message' => $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxAlert']['message'], 'params' =>  $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxAlert']['params']);
   } // form_detalle_servicio_tmovimiento_pack_ajax_alert

   function form_detalle_servicio_tmovimiento_pack_ajax_message(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['ajaxMessage'] = array('message'      => form_detalle_servicio_tmovimiento_pack_protect_string($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['message']),
                                    'title'        => form_detalle_servicio_tmovimiento_pack_protect_string($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['title']),
                                    'modal'        => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['modal'])        ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['modal']        : 'N',
                                    'timeout'      => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['timeout'])      ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['timeout']      : '',
                                    'button'       => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['button'])       ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['button']       : '',
                                    'button_label' => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['button_label']) ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['button_label'] : 'Ok',
                                    'top'          => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['top'])          ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['top']          : '',
                                    'left'         => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['left'])         ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['left']         : '',
                                    'width'        => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['width'])        ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['width']        : '',
                                    'height'       => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['height'])       ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['height']       : '',
                                    'redir'        => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['redir'])        ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['redir']        : '',
                                    'show_close'   => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['show_close'])   ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['show_close']   : 'Y',
                                    'body_icon'    => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['body_icon'])    ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['body_icon']    : 'Y',
                                    'toast'        => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['toast'])        ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['toast']        : 'N',
                                    'toast_pos'    => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['toast_pos'])    ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['toast_pos']    : '',
                                    'type'         => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['type'])         ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['type']         : '',
                                    'redir_target' => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['redir_target']) ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['redir_target'] : '',
                                    'redir_par'    => isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['redir_par'])    ? $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxMessage']['redir_par']    : '');
   } // form_detalle_servicio_tmovimiento_pack_ajax_message

   function form_detalle_servicio_tmovimiento_pack_ajax_javascript(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['ajaxJavascript'] as $aJsFunc)
      {
         $aResp['ajaxJavascript'][] = $aJsFunc;
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_javascript

   function form_detalle_servicio_tmovimiento_pack_ajax_block_display(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['blockDisplay'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['blockDisplay'] as $sBlockName => $sBlockStatus)
      {
        $aResp['blockDisplay'][] = array($sBlockName, $sBlockStatus);
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_block_display

   function form_detalle_servicio_tmovimiento_pack_ajax_field_display(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['fieldDisplay'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fieldDisplay'] as $sFieldName => $sFieldStatus)
      {
        $aResp['fieldDisplay'][] = array($sFieldName, $sFieldStatus);
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_field_display

   function form_detalle_servicio_tmovimiento_pack_ajax_button_display(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['buttonDisplay'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplay'] as $sButtonName => $sButtonStatus)
      {
        $aResp['buttonDisplay'][] = array($sButtonName, $sButtonStatus);
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_button_display

   function form_detalle_servicio_tmovimiento_pack_ajax_button_display_vert(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['buttonDisplayVert'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['buttonDisplayVert'] as $aButtonData)
      {
        $aResp['buttonDisplayVert'][] = $aButtonData;
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_button_display

   function form_detalle_servicio_tmovimiento_pack_ajax_field_label(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['fieldLabel'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['fieldLabel'] as $sFieldName => $sFieldLabel)
      {
        $aResp['fieldLabel'][] = array($sFieldName, form_detalle_servicio_tmovimiento_pack_protect_string($sFieldLabel));
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_field_label

   function form_detalle_servicio_tmovimiento_pack_ajax_readonly(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['readOnly'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['readOnly'] as $sFieldName => $sFieldStatus)
      {
        $aResp['readOnly'][] = array($sFieldName, $sFieldStatus);
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_readonly

   function form_detalle_servicio_tmovimiento_pack_ajax_nav_status(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['navStatus'] = array();
      if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']['ret']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']['ret'])
      {
         $aResp['navStatus']['ret'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']['ret'];
      }
      if (isset($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']['ava']) && '' != $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']['ava'])
      {
         $aResp['navStatus']['ava'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navStatus']['ava'];
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_nav_status

   function form_detalle_servicio_tmovimiento_pack_ajax_nav_Summary(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['navSummary'] = array();
      $aResp['navSummary']['reg_ini'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navSummary']['reg_ini'];
      $aResp['navSummary']['reg_qtd'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navSummary']['reg_qtd'];
      $aResp['navSummary']['reg_tot'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navSummary']['reg_tot'];
   } // form_detalle_servicio_tmovimiento_pack_ajax_nav_Summary

   function form_detalle_servicio_tmovimiento_pack_ajax_navPage(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['navPage'] = $inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['navPage'];
   } // form_detalle_servicio_tmovimiento_pack_ajax_navPage


   function form_detalle_servicio_tmovimiento_pack_ajax_btn_vars(&$aResp)
   {
      global $inicial_form_detalle_servicio_tmovimiento;
      $aResp['btnVars'] = array();
      foreach ($inicial_form_detalle_servicio_tmovimiento->contr_form_detalle_servicio_tmovimiento->NM_ajax_info['btnVars'] as $sBtnName => $sBtnValue)
      {
        $aResp['btnVars'][] = array($sBtnName, form_detalle_servicio_tmovimiento_pack_protect_string($sBtnValue));
      }
   } // form_detalle_servicio_tmovimiento_pack_ajax_btn_vars

   function form_detalle_servicio_tmovimiento_pack_protect_string($sString)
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
   } // form_detalle_servicio_tmovimiento_pack_protect_string
?>

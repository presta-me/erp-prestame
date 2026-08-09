<?php
//
   if (!session_id())
   {
   include_once('form_hotel_checkin_mob_session.php');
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
          include_once('form_hotel_checkin.php');
          exit;
       }
   }

   $_SESSION['scriptcase']['form_hotel_checkin']['error_buffer'] = '';

   $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil']          = "conn_mysql";
   $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_prod']       = "";
   $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imagens']    = "";
   $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imag_temp']  = "";
   $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_cache']  = "";
   $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_doc']        = "";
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
   if(empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_prod']))
   {
           /*check prod*/$_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_prod'] = $str_path_apl_url . "_lib/prod";
   }
   //check img
   if(empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imagens']))
   {
           /*check img*/$_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imagens'] = $str_path_apl_url . "_lib/file/img";
   }
   //check tmp
   if(empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imag_temp']))
   {
           /*check tmp*/$_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imag_temp'] = $str_path_apl_url . "_lib/tmp";
   }
   //check cache
   if(empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_cache']))
   {
           /*check cache*/$_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_cache'] = $str_path_apl_dir . "_lib/file/cache";
   }
   //check doc
   if(empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_doc']))
   {
           /*check doc*/$_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_doc'] = $str_path_apl_dir . "_lib/file/doc";
   }
   //end check publication with the prod
//
class form_hotel_checkin_mob_ini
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
   var $link_form_clientes_edit;
   var $link_form_hotel_proposito_viaje_edit;
   var $link_form_hotel_chekin_habitaciones_mob_edit;
   var $link_form_hotel_acampannantes_mob_edit;
   var $link_form_hotel_objetos_valor_mob_edit;
   var $link_form_hotel_consumos_mob_edit;
   var $link_grid_hotel_chekin_restaurante_cons;
   var $link_grid_hotel_anticipos_cons;
   var $link_grid_hotel_checkin_totales_cons;
   var $link_hotel_checkin_pdf;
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
      $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['decimal_db'] = "."; 

      $this->nm_cod_apl      = "form_hotel_checkin"; 
      $this->nm_nome_apl     = "Formulario Check-in_334_334"; 
      $this->nm_seguranca    = ""; 
      $this->nm_grupo        = "gestion_erp"; 
      $this->nm_grupo_versao = "2"; 
      $this->nm_autor        = "deiverjulio"; 
      $this->nm_script_by    = "netmake"; 
      $this->nm_script_type  = "PHP"; 
      $this->nm_versao_sc    = "v9"; 
      $this->nm_tp_lic_sc    = "ep_bronze"; 
      $this->nm_dt_criacao   = "20191018"; 
      $this->nm_hr_criacao   = "153252"; 
      $this->nm_autor_alt    = "deiverjulio"; 
      $this->nm_dt_ult_alt   = "20240918"; 
      $this->nm_hr_ult_alt   = "102448"; 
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
      $this->path_prod       = $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_prod'];
      $this->path_imagens    = $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imagens'];
      $this->path_imag_temp  = $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_imag_temp'];
      $this->path_cache      = $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_cache'];
      $this->path_doc        = $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_path_doc'];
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
      $this->path_aplicacao  = substr($this->path_aplicacao, 0, strrpos($this->path_aplicacao, '/')) . '/form_hotel_checkin';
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
      if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['lang'])) {
          $this->str_lang = $_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['lang'];
      }
      elseif (!isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['actual_lang']) || $_SESSION['scriptcase']['form_hotel_checkin_mob']['actual_lang'] != $this->str_lang) {
          $_SESSION['scriptcase']['form_hotel_checkin_mob']['actual_lang'] = $this->str_lang;
          setcookie('sc_actual_lang_gestion_erp',$this->str_lang,'0','/');
      }
      global $inicial_form_hotel_checkin_mob;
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
                  if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag) && $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag)
                  {
                      $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['action']  = $nm_apl_dest;
                      $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['target']  = $parms['T'];
                      $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['metodo']  = "post";
                      $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
                      form_hotel_checkin_mob_pack_ajax_response();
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
          unset($_SESSION['scriptcase']['form_hotel_checkin']['glo_nm_conexao']);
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
      if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir'])) {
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
          if ($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir_tp'] == "R") {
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
              $SS_cod_html .= "           <input type=\"button\" name=\"sc_sai_seg\" value=\"OK\" onclick=\"sc_session_redir('" . $_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir'] . "');\">\r\n";
              $SS_cod_html .= "     </form>\r\n";
              $SS_cod_html .= "    </td></tr></table>\r\n";
              $SS_cod_html .= "    </div></td></tr></table>\r\n";
          }
          $SS_cod_html .= "    <script type=\"text/javascript\">\r\n";
          if ($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir_tp'] == "R") {
              $SS_cod_html .= "      sc_session_redir('" . $_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir'] . "');\r\n";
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
          unset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']);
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
          $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['action']  = "form_hotel_checkin_mob.php";
          $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['target']  = "_self";
          $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['metodo']  = "post";
          $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']['script_case_init']  = $this->sc_page;
          form_hotel_checkin_mob_pack_ajax_response();
          exit;
      }
      elseif (isset($SS_cod_html))
      {
          echo $SS_cod_html;
          exit;
      }
      if (isset($_SESSION['sc_session']['SC_parm_violation']) && !isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir']))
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
      $Tmp_apl_lig = "form_hotel_chekin_habitaciones_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_chekin_habitaciones_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_chekin_habitaciones_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_chekin_habitaciones_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_chekin_habitaciones_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_hotel_chekin_habitaciones_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_hotel_acampannantes_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_acampannantes_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_acampannantes_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_acampannantes_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_acampannantes_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_hotel_acampannantes_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_hotel_consumos_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_consumos_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_consumos_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_consumos_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_consumos_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_hotel_consumos_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_clientes";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_clientes_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_clientes_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_clientes_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_clientes_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_clientes"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_clientes";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_clientes_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_clientes_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_clientes_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_clientes_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_clientes"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_hotel_objetos_valor_mob";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_objetos_valor_mob_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_objetos_valor_mob_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_objetos_valor_mob_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_objetos_valor_mob_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_hotel_objetos_valor_mob"] = 'S';
          }
      }
      $Tmp_apl_lig = "form_hotel_proposito_viaje";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_proposito_viaje_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/form_hotel_proposito_viaje_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_proposito_viaje_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/form_hotel_proposito_viaje_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["form_hotel_proposito_viaje"] = 'S';
          }
      }
      $Tmp_apl_lig = "hotel_checkin_pdf";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/hotel_checkin_pdf_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/hotel_checkin_pdf_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/hotel_checkin_pdf_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/hotel_checkin_pdf_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["hotel_checkin_pdf"] = 'S';
          }
      }
      $Tmp_apl_lig = "grid_hotel_anticipos";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_hotel_anticipos_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_hotel_anticipos_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_hotel_anticipos_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_hotel_anticipos_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_hotel_anticipos"] = 'S';
          }
      }
      $Tmp_apl_lig = "grid_hotel_chekin_restaurante";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_hotel_chekin_restaurante_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_hotel_chekin_restaurante_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_hotel_chekin_restaurante_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_hotel_chekin_restaurante_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_hotel_chekin_restaurante"] = 'S';
          }
      }
      $Tmp_apl_lig = "grid_hotel_checkin_totales";
      if (is_file($this->root . $this->path_link . "_lib/friendly_url/grid_hotel_checkin_totales_ini.txt"))
      {
          $Friendly = file($this->root . $this->path_link . "_lib/friendly_url/grid_hotel_checkin_totales_ini.txt");
          if (isset($Friendly[0]) && !empty($Friendly[0]))
          {
              $Tmp_apl_lig = trim($Friendly[0]);
          }
      }
      if (is_file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_hotel_checkin_totales_ini.txt"))
      {
          $L_md5 = file($this->root . $this->path_link . $Tmp_apl_lig . "/grid_hotel_checkin_totales_ini.txt");
          if (isset($L_md5[6]) && trim($L_md5[6]) == "LigMd5")
          {
              $this->sc_lig_md5["grid_hotel_checkin_totales"] = 'S';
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
      $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['path_doc'] = $this->path_doc; 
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
          if (!$_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'] != 'form_hotel_checkin_mob')) 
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
      if (!isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['under_dashboard']))
      {
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['under_dashboard'] = false;
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app']   = '';
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget']      = '';
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['parent_widget']   = '';
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['compact_mode']    = false;
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_margin']   = false;
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_border']   = false;
      }
      if (isset($_GET['under_dashboard']) && 1 == $_GET['under_dashboard'])
      {
          if (isset($_GET['own_widget']) && 'dbifrm_widget' == substr($_GET['own_widget'], 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'] = $_GET['own_widget'];
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($_GET['dashboard_app'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] = $_GET['dashboard_app'];
              }
              if (isset($_GET['parent_widget'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['parent_widget'] = $_GET['parent_widget'];
              }
              if (isset($_GET['compact_mode'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['compact_mode'] = 1 == $_GET['compact_mode'];
              }
              if (isset($_GET['remove_margin'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_margin'] = 1 == $_GET['remove_margin'];
              }
              if (isset($_GET['remove_border'])) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_border'] = 1 == $_GET['remove_border'];
              }
          }
      }
      elseif (isset($under_dashboard) && 1 == $under_dashboard)
      {
          if (isset($own_widget) && 'dbifrm_widget' == substr($own_widget, 0, 13)) {
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'] = $own_widget;
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['under_dashboard'] = true;
              if (isset($dashboard_app)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] = $dashboard_app;
              }
              if (isset($parent_widget)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['parent_widget'] = $parent_widget;
              }
              if (isset($compact_mode)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['compact_mode'] = 1 == $compact_mode;
              }
              if (isset($remove_margin)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_margin'] = 1 == $remove_margin;
              }
              if (isset($remove_border)) {
                  $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_border'] = 1 == $remove_border;
              }
          }
      }
      if (!isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['maximized'] = false;
      }
      if (isset($_GET['maximized']))
      {
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['maximized'] = 1 == $_GET['maximized'];
      }
      $this->link_form_clientes_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_clientes') . "/";
      $this->link_form_hotel_proposito_viaje_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_hotel_proposito_viaje') . "/";
      $this->link_form_hotel_chekin_habitaciones_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_hotel_chekin_habitaciones_mob') . "/";
      $this->sc_lig_target["C_@scinf_dt_habit"] = 'nmsc_iframe_liga_form_hotel_chekin_habitaciones_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_hotel_chekin_habitaciones_mob"] = 'nmsc_iframe_liga_form_hotel_chekin_habitaciones_mob';
      $this->link_form_hotel_acampannantes_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_hotel_acampannantes_mob') . "/";
      $this->sc_lig_target["C_@scinf_dt_acompannantes"] = 'nmsc_iframe_liga_form_hotel_acampannantes_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_hotel_acampannantes_mob"] = 'nmsc_iframe_liga_form_hotel_acampannantes_mob';
      $this->link_form_hotel_objetos_valor_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_hotel_objetos_valor_mob') . "/";
      $this->sc_lig_target["C_@scinf_dt_objetos_valor"] = 'nmsc_iframe_liga_form_hotel_objetos_valor_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_hotel_objetos_valor_mob"] = 'nmsc_iframe_liga_form_hotel_objetos_valor_mob';
      $this->link_form_hotel_consumos_mob_edit = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('form_hotel_consumos_mob') . "/";
      $this->sc_lig_target["C_@scinf_dt_consumos"] = 'nmsc_iframe_liga_form_hotel_consumos_mob';
      $this->sc_lig_iframe["nmsc_iframe_liga_form_hotel_consumos_mob"] = 'nmsc_iframe_liga_form_hotel_consumos_mob';
      $this->link_grid_hotel_chekin_restaurante_cons = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('grid_hotel_chekin_restaurante') . "/";
      $this->sc_lig_target["C_@scinf_restaurante_id"] = 'nmsc_iframe_liga_grid_hotel_chekin_restaurante';
      $this->sc_lig_iframe["nmsc_iframe_liga_grid_hotel_chekin_restaurante"] = 'nmsc_iframe_liga_grid_hotel_chekin_restaurante';
      $this->link_grid_hotel_anticipos_cons = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('grid_hotel_anticipos') . "/";
      $this->sc_lig_target["C_@scinf_anticipos_dt"] = 'nmsc_iframe_liga_grid_hotel_anticipos';
      $this->sc_lig_iframe["nmsc_iframe_liga_grid_hotel_anticipos"] = 'nmsc_iframe_liga_grid_hotel_anticipos';
      $this->link_grid_hotel_checkin_totales_cons = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('grid_hotel_checkin_totales') . "/";
      $this->sc_lig_target["C_@scinf_totales_dt"] = 'nmsc_iframe_liga_grid_hotel_checkin_totales';
      $this->sc_lig_iframe["nmsc_iframe_liga_grid_hotel_checkin_totales"] = 'nmsc_iframe_liga_grid_hotel_checkin_totales';
      $this->link_hotel_checkin_pdf = $this->sc_protocolo . $this->server . $this->path_link . "" . SC_dir_app_name('hotel_checkin_pdf') . "/";
      if ($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['under_dashboard'])
      {
          $sTmpDashboardApp = $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'];
          if ('' != $sTmpDashboardApp && isset($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["form_hotel_checkin_mob"]))
          {
              foreach ($_SESSION['scriptcase']['dashboard_targets'][$sTmpDashboardApp]["form_hotel_checkin_mob"] as $sTmpTargetLink => $sTmpTargetWidget)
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
      if(function_exists('set_php_timezone'))  set_php_timezone('form_hotel_checkin_mob'); 
      $this->sc_Include($this->path_lib_php . "/nm_data.class.php", "C", "nm_data") ; 
      $this->sc_Include($this->path_lib_php . "/nm_edit.php", "F", "nmgp_Form_Num_Val") ; 
      $this->sc_Include($this->path_lib_php . "/nm_conv_dados.php", "F", "nm_conv_limpa_dado") ; 
      $this->sc_Include($this->path_lib_php . "/nm_functions.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/nm_api.php", "", "") ; 
      $this->sc_Include($this->path_lib_php . "/fix.php", "", "") ; 
      $this->nm_data = new nm_data("es");
      global $inicial_form_hotel_checkin_mob, $NM_run_iframe;
      if ((isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag) && $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag) || (isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['embutida_call']) && $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['embutida_call']) || $NM_run_iframe == 1)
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
          include_once("form_hotel_checkin_mob_sc_mail_image.php");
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
      $_SESSION['scriptcase']['nm_bases_security']  = "enc_nm_enc_v1DcJeDQFUHIrKHQFaDMvmVIFCDur/VoraHQNmH9BOHIBeHuX7HgBYHArCH5F/HIJwD9XsH9X7HIBeD5rqDMvmVcFKV5BmVoBqD9BsZkFGHAvsD5XGHgBeHEFiV5B3DoF7D9XsDuFaHAveD5BOHuBYVcXKH5FqDoBiHQBiH9B/D1rKD5JwHgNKHEFiDuFYDoB/HQFYH9FUHANOHuFaHuNOZSrCH5FqDoXGHQJmZ1F7HArYD5BqDMNKZSXeDWr/DoJeD9XsZSX7Z1N7VWFaHgrKV9FeDWXCDoJsDcBwH9B/Z1rYHQJwHgvCZSXeDWXCDoB/D9NwH9X7Z1BYV5raHuvmVcFKV5X7VENUDcJUZ1B/HIrwD5BiDMBYZSXeDuJeVoB/DcJeZSX7DSrwD5BqHuNOVIB/V5X7DoXGD9BsH9B/HAvCV5FUDErKHEFiDuJeDoBOHQJKDQJsZ1vCV5FGHuNOV9FeDWXCDorqHQBsZSBODSNOHQF7HgNOZSJ3HEFqHMJwDcXGDuFaHAveD5NUHgNKDkBOV5FYHMBiHQBiZkBiDSNOHQraHgBOHENiH5FGDoJeHQFYDuBOZ1BYHuraDMrYZSNiH5XCVoBiDcNmVIraZ1rYHQraDMvCVkJqH5F/HMFaHQFYDQBOZ1BYHuXGHgvOVcFeDuX7HIJsDcFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNmDuBqDSN7HuBqDMBYVcXKH5B3VEX7DcFYZ1FUZ1vOZMBOHgBeZSJ3DWX7HIJeHQNwZ9JeZ1zGVWBqDMrYVIB/DWFYHIBiHQBqZ1FUZ1rYHQBiDMvCHENiDWF/HMJsDcBiZ9JeD1BeD5rqHuvmVcBOH5B7VoBqHQXOZ1BiDSNOHuBODMvCHArsDWFqHIJeDcXGZ9JeZ1BYHQBODMvmV9FeDuX7HMFUHQXGZkFUZ1rYHQBqHgrKVkJqH5F/HIFGHQNmZ9JeZ1BYHQrqDMBOVcXKDWFYHIBiHQNmVIJwD1rwV5FGDEBeHEXeH5X/DoF7HQNwDuBqDSN7HQJwDMNOVcB/HEFYVoBiHQXGZ1FUZ1rYHuFGHgBODkB/H5FYDoJsHQXsZ9rqZ1BYHuBqDMrYZSNiDuX7HMXGDcFYVIJwZ1rYD5JwHgBeHArsH5F/HIX7HQFYDQBOD1BeD5rqHuvmVcBOH5B7VoBqHQXOZkBiDSvmZMBOHgNOVkJqHEB3ZuBOHQBiZ9JeZ1BYHQrqDMzGVIBsHEX7HMBOHQXOVIraZ1vOD5XGHgNKDkB/DuFaHIFGHQXODuBOZ1BYHQBOHgvOVcBUH5B7VENUHQNwZkFUD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuzGVcFKDWFaVENUD9JmZ1X7Z1BeHQX7HgBYDkFeV5FaHMJsD9NwH9X7Z1rwD5XGHuzGVIBODWFaDoXGDcBwZ1FGHANOV5JeDEBOHEFiDWFqDoXGHQXGZSBiZ1N7D5JwHuBYVcFeV5FYVoB/D9JmH9B/D1zGD5FaDEvsDkXKHEB7DoB/D9NmZSFGHIrwVWXGHuzGVIBOV5X7VoraD9BiZ1FUZ1BeD5JeDMBYZSJGDWr/VoXGD9NwDQJwD1veV5FGHgvsVcFCH5FqDoraHQFYVIJwD1rwV5FGDEBeHEXeH5X/DoF7D9NwZSX7D1BeV5raHuvmVcFKV5X7VoFGD9BiZ1X7Z1BeZMB/DMzGHEJGDWr/DoraD9NwDQJwHAveV5BqHuzGDkBODWFYVoX7D9BiZSB/HArYD5XGHgBeHEFiV5B3DoF7D9XsDuFaHANKV5BODMvOVcBUDWrmVENUHQNmZ1BiDSvOD5BOHgBYHErCDWF/VoBiDcJUZSX7Z1BYHuFaHgrKDkBOV5X7HMBqHQXGVINUHIBeHQBqDMveHErCH5F/HIF7HQXsDQBqDSBYD5BqHgrwVcFCHEFYHMBiD9BsVIraD1rwV5X7HgBeHErCDWX7VoX7DcBwDQX7DSN7V5FUHuNOVIBOH5XCVoX7D9BsVIJwHArKHQFUDMzGHEXeDuFYVoBqDcJeDQX7D1veV5JwDMvmVcFKV5BmVoBqD9BsZkFGHAvsZMJeHgvCDkXKDWBmZura";
      $this->prep_conect();
      if (isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['initialize'])  
      { 
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['Gera_log_access'] = true;
      }
   }

   function init2()
   {
      if (isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['initialize']) && $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['initialize'])  
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['initialize'] = false;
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
          if (!$_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'] != 'form_hotel_checkin_mob')) 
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
      $con_devel             =  (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'])) ? $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'] : ""; 
      $perfil_trab           = ""; 
      $this->nm_falta_var    = ""; 
      $this->nm_falta_var_db = ""; 
      $nm_crit_perfil        = false;
      if (isset($_SESSION['scriptcase']['sc_connection']) && !empty($_SESSION['scriptcase']['sc_connection']))
      {
          foreach ($_SESSION['scriptcase']['sc_connection'] as $NM_con_orig => $NM_con_dest)
          {
              if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao']) && $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil']) && $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil'] == $NM_con_orig)
              {
/*NM*/            $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil'] = $NM_con_dest;
              }
              if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_con_' . $NM_con_orig]))
              {
                  $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_con_' . $NM_con_orig] = $NM_con_dest;
              }
          }
      }
      if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao']))
      {
          db_conect_devel($con_devel, $this->root . $this->path_prod, 'gestion_erp', 2, $this->force_db_utf8); 
          if (empty($_SESSION['scriptcase']['glo_tpbanco']) && empty($_SESSION['scriptcase']['glo_banco']))
          {
              $nm_crit_perfil = true;
          }
      }
      if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil']) && !empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil']))
      {
          $perfil_trab = $_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_perfil'];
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
      if (!$_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['embutida_form'] || !$_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['embutida_proc']) 
      {
          if (!isset($_SESSION['usr_login'])) 
          {
              $this->nm_falta_var .= "usr_login; ";
          }
          if (!isset($_SESSION['usr_centrocostos'])) 
          {
              $this->nm_falta_var .= "usr_centrocostos; ";
          }
          if (!isset($_SESSION['usr_empresa'])) 
          {
              $this->nm_falta_var .= "usr_empresa; ";
          }
          if (!isset($_SESSION['usr_subcentrocostos'])) 
          {
              $this->nm_falta_var .= "usr_subcentrocostos; ";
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
         $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['decimal_db'] = $_SESSION['scriptcase']['glo_decimal_db']; 
      }
      if (isset($_SESSION['scriptcase']['glo_date_separator']) && !empty($_SESSION['scriptcase']['glo_date_separator']))
      {
          $SC_temp = trim($_SESSION['scriptcase']['glo_date_separator']);
          if (strlen($SC_temp) == 2)
          {
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['SC_sep_date']  = substr($SC_temp, 0, 1); 
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['SC_sep_date1'] = substr($SC_temp, 1, 1); 
          }
          else
          {
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['SC_sep_date']  = $SC_temp; 
              $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['SC_sep_date1'] = $SC_temp; 
          }
          $this->date_delim  = $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['SC_sep_date'];
          $this->date_delim1 = $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin']['SC_sep_date1'];
      }
      if (empty($this->nm_tabela))
      {
          $this->nm_tabela = "hotel_checkin"; 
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
          if (!$_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['iframe_menu'] && (!isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['sc_outra_jan']) || $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['sc_outra_jan'] != 'form_hotel_checkin_mob')) 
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
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao']))
      { 
          $this->Db = db_conect_devel($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8); 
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
          $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['decimal_db'] = "."; 
      } 
  }

  function setConnectionHash() {
    if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao']) && !empty($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'])) {
      list($connectionDbms, $connectionHost, $connectionUser, $connectionPassword, $connectionDatabase) = db_conect_devel($_SESSION['scriptcase']['form_hotel_checkin_mob']['glo_nm_conexao'], $this->root . $this->path_prod, 'gestion_erp', 1, $this->force_db_utf8);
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
           if (isset($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['SC_sep_date']))
           {
               $delim  = $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['SC_sep_date'];
               $delim1 = $_SESSION['sc_session'][$this->sc_page]['form_hotel_checkin_mob']['SC_sep_date1'];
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
class form_hotel_checkin_mob_edit
{
    var $contr_form_hotel_checkin_mob;
    function inicializa()
    {
        global $nm_opc_lookup, $nm_opc_php, $script_case_init;
        require_once("form_hotel_checkin_mob_apl.php");
        $this->contr_form_hotel_checkin_mob = new form_hotel_checkin_mob_apl();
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
    $_SESSION['scriptcase']['form_hotel_checkin_mob']['contr_erro'] = 'off';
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
             nm_limpa_str_form_hotel_checkin_mob($nmgp_val);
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
             nm_limpa_str_form_hotel_checkin_mob($nmgp_val);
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
        elseif (is_file($root . $_SESSION['scriptcase']['form_hotel_checkin']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt")) {
            $apl_def = explode(",", file_get_contents($root . $_SESSION['scriptcase']['form_hotel_checkin']['glo_nm_path_imag_temp'] . "/sc_apl_default_gestion_erp.txt"));
        }
        if (isset($apl_def)) {
            if ($apl_def[0] != "form_hotel_checkin") {
                $_SESSION['scriptcase']['sem_session'] = true;
                if (strtolower(substr($apl_def[0], 0 , 7)) == "http://" || strtolower(substr($apl_def[0], 0 , 8)) == "https://" || substr($apl_def[0], 0 , 2) == "..") {
                    $_SESSION['scriptcase']['form_hotel_checkin']['session_timeout']['redir'] = $apl_def[0];
                }
                else {
                    $_SESSION['scriptcase']['form_hotel_checkin']['session_timeout']['redir'] = $path_aplicacao . "/" . SC_dir_app_name($apl_def[0]) . "/index.php";
                }
                $Redir_tp = (isset($apl_def[1])) ? trim(strtoupper($apl_def[1])) : "";
                $_SESSION['scriptcase']['form_hotel_checkin']['session_timeout']['redir_tp'] = $Redir_tp;
            }
            if (isset($_COOKIE['sc_actual_lang_gestion_erp'])) {
                $_SESSION['scriptcase']['form_hotel_checkin']['session_timeout']['lang'] = $_COOKIE['sc_actual_lang_gestion_erp'];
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
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['where_filter'] = $SC_where_pdf;
    }

    if (isset($_POST['rs']) && !is_array($_POST['rs']) && 'ajax_' == substr($_POST['rs'], 0, 5) && isset($_POST['rsargs']) && !empty($_POST['rsargs']) && !isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir']))
    {
        if ('ajax_form_hotel_checkin_mob_validate_serial' == $_POST['rs'])
        {
            $serial = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_reserva_id' == $_POST['rs'])
        {
            $reserva_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cliente_id' == $_POST['rs'])
        {
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cl_nombre' == $_POST['rs'])
        {
            $cl_nombre = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cl_direccion' == $_POST['rs'])
        {
            $cl_direccion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cl_email' == $_POST['rs'])
        {
            $cl_email = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cl_telefono' == $_POST['rs'])
        {
            $cl_telefono = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_client_factura_id' == $_POST['rs'])
        {
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_fechas_horas' == $_POST['rs'])
        {
            $fechas_horas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cant_noches' == $_POST['rs'])
        {
            $cant_noches = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_ch_seguro_hotel' == $_POST['rs'])
        {
            $ch_seguro_hotel = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cant_adultos' == $_POST['rs'])
        {
            $cant_adultos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cant_ninnos' == $_POST['rs'])
        {
            $cant_ninnos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_tiene_grupo' == $_POST['rs'])
        {
            $tiene_grupo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_ch_tarifa_habitacion' == $_POST['rs'])
        {
            $ch_tarifa_habitacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_ch_habitacion_id' == $_POST['rs'])
        {
            $ch_habitacion_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_salida_mismo_dia' == $_POST['rs'])
        {
            $salida_mismo_dia = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_ciudad_origen_id' == $_POST['rs'])
        {
            $ciudad_origen_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_pais_origen_id' == $_POST['rs'])
        {
            $pais_origen_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_proposito_viaje' == $_POST['rs'])
        {
            $proposito_viaje = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_ciudad_destino_id' == $_POST['rs'])
        {
            $ciudad_destino_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_pais_destino_id' == $_POST['rs'])
        {
            $pais_destino_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cant_maletas' == $_POST['rs'])
        {
            $cant_maletas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_placa_veh' == $_POST['rs'])
        {
            $placa_veh = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_observacion' == $_POST['rs'])
        {
            $observacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_accion_habit' == $_POST['rs'])
        {
            $accion_habit = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cons_serv' == $_POST['rs'])
        {
            $cons_serv = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_habitaciones' == $_POST['rs'])
        {
            $habitaciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_habit_principal' == $_POST['rs'])
        {
            $habit_principal = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_habit_dividir' == $_POST['rs'])
        {
            $habit_dividir = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_noche_cantidad' == $_POST['rs'])
        {
            $noche_cantidad = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_boton_insertar_habit' == $_POST['rs'])
        {
            $boton_insertar_habit = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_boton_dividir_habit' == $_POST['rs'])
        {
            $boton_dividir_habit = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_dt_habit' == $_POST['rs'])
        {
            $dt_habit = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_dt_acompannantes' == $_POST['rs'])
        {
            $dt_acompannantes = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_dt_objetos_valor' == $_POST['rs'])
        {
            $dt_objetos_valor = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_consu_fecha' == $_POST['rs'])
        {
            $consu_fecha = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cons_habitacion' == $_POST['rs'])
        {
            $cons_habitacion = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_ch_persona_adicional' == $_POST['rs'])
        {
            $ch_persona_adicional = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_tarifa_persona_adic' == $_POST['rs'])
        {
            $tarifa_persona_adic = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cons_articulo' == $_POST['rs'])
        {
            $cons_articulo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cons_cantidad' == $_POST['rs'])
        {
            $cons_cantidad = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_boton_insertar_cons' == $_POST['rs'])
        {
            $boton_insertar_cons = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_total_consumo' == $_POST['rs'])
        {
            $total_consumo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_total_consumo_facturado' == $_POST['rs'])
        {
            $total_consumo_facturado = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_total_consumo_pendiente' == $_POST['rs'])
        {
            $total_consumo_pendiente = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_dt_consumos' == $_POST['rs'])
        {
            $dt_consumos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_total_restaurante' == $_POST['rs'])
        {
            $total_restaurante = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_restaurante_id' == $_POST['rs'])
        {
            $restaurante_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_fec_ing' == $_POST['rs'])
        {
            $fec_ing = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_tipo_ingreso' == $_POST['rs'])
        {
            $tipo_ingreso = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_valor_anti' == $_POST['rs'])
        {
            $valor_anti = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_mix_efec' == $_POST['rs'])
        {
            $mix_efec = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_medio_bco' == $_POST['rs'])
        {
            $medio_bco = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_medio_ope' == $_POST['rs'])
        {
            $medio_ope = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_recibo' == $_POST['rs'])
        {
            $recibo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cta_banco' == $_POST['rs'])
        {
            $cta_banco = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_boton_insertar_anticipo' == $_POST['rs'])
        {
            $boton_insertar_anticipo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_total_anticipos' == $_POST['rs'])
        {
            $total_anticipos = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_anticipos_dt' == $_POST['rs'])
        {
            $anticipos_dt = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_cliente_factura' == $_POST['rs'])
        {
            $cliente_factura = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_validate_totales_dt' == $_POST['rs'])
        {
            $totales_dt = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_refresh_fechas_horas' == $_POST['rs'])
        {
            $fechas_horas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_hotel_checkin_mob_refresh_mix_efec' == $_POST['rs'])
        {
            $mix_efec = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_hotel_checkin_mob_lkpedt_refresh_cliente_id' == $_POST['rs'])
        {
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_hotel_checkin_mob_lkpedt_refresh_client_factura_id' == $_POST['rs'])
        {
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_hotel_checkin_mob_lkpedt_refresh_proposito_viaje' == $_POST['rs'])
        {
            $proposito_viaje = NM_utf8_urldecode($_POST['rsargs'][0]);
            $nmgp_refresh_fields = NM_utf8_urldecode($_POST['rsargs'][1]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][2]);
        }
        if ('ajax_form_hotel_checkin_mob_event_accion_habit_onchange' == $_POST['rs'])
        {
            $accion_habit = NM_utf8_urldecode($_POST['rsargs'][0]);
            $noche_cantidad = NM_utf8_urldecode($_POST['rsargs'][1]);
            $habit_dividir = NM_utf8_urldecode($_POST['rsargs'][2]);
            $habit_principal = NM_utf8_urldecode($_POST['rsargs'][3]);
            $habitaciones = NM_utf8_urldecode($_POST['rsargs'][4]);
            $boton_insertar_habit = NM_utf8_urldecode($_POST['rsargs'][5]);
            $boton_dividir_habit = NM_utf8_urldecode($_POST['rsargs'][6]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][7]);
        }
        if ('ajax_form_hotel_checkin_mob_event_ch_persona_adicional_onclick' == $_POST['rs'])
        {
            $ch_persona_adicional = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cons_articulo = NM_utf8_urldecode($_POST['rsargs'][1]);
            $tarifa_persona_adic = NM_utf8_urldecode($_POST['rsargs'][2]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][3]);
        }
        if ('ajax_form_hotel_checkin_mob_event_ch_seguro_hotel_onchange' == $_POST['rs'])
        {
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][0]);
        }
        if ('ajax_form_hotel_checkin_mob_event_cliente_id_onchange' == $_POST['rs'])
        {
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cl_nombre = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cl_direccion = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cl_email = NM_utf8_urldecode($_POST['rsargs'][4]);
            $cl_telefono = NM_utf8_urldecode($_POST['rsargs'][5]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][6]);
        }
        if ('ajax_form_hotel_checkin_mob_event_consu_fecha_onchange' == $_POST['rs'])
        {
            $consu_fecha = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_event_fec_ing_onchange' == $_POST['rs'])
        {
            $fec_ing = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_event_fechas_horas_onchange' == $_POST['rs'])
        {
            $fechas_horas = NM_utf8_urldecode($_POST['rsargs'][0]);
            $reserva_id = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cant_noches = NM_utf8_urldecode($_POST['rsargs'][2]);
            $salida_mismo_dia = NM_utf8_urldecode($_POST['rsargs'][3]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][4]);
        }
        if ('ajax_form_hotel_checkin_mob_event_reserva_id_onchange' == $_POST['rs'])
        {
            $reserva_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $ch_habitacion_id = NM_utf8_urldecode($_POST['rsargs'][1]);
            $ch_tarifa_habitacion = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][3]);
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][4]);
            $fechas_horas = NM_utf8_urldecode($_POST['rsargs'][5]);
            $cant_noches = NM_utf8_urldecode($_POST['rsargs'][6]);
            $cant_adultos = NM_utf8_urldecode($_POST['rsargs'][7]);
            $cant_ninnos = NM_utf8_urldecode($_POST['rsargs'][8]);
            $observacion = NM_utf8_urldecode($_POST['rsargs'][9]);
            $cl_nombre = NM_utf8_urldecode($_POST['rsargs'][10]);
            $cl_direccion = NM_utf8_urldecode($_POST['rsargs'][11]);
            $cl_email = NM_utf8_urldecode($_POST['rsargs'][12]);
            $cl_telefono = NM_utf8_urldecode($_POST['rsargs'][13]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][14]);
        }
        if ('ajax_form_hotel_checkin_mob_event_tipo_ingreso_onchange' == $_POST['rs'])
        {
            $tipo_ingreso = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cta_banco = NM_utf8_urldecode($_POST['rsargs'][1]);
            $medio_bco = NM_utf8_urldecode($_POST['rsargs'][2]);
            $recibo = NM_utf8_urldecode($_POST['rsargs'][3]);
            $mix_efec = NM_utf8_urldecode($_POST['rsargs'][4]);
            $medio_ope = NM_utf8_urldecode($_POST['rsargs'][5]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][6]);
        }
        if ('ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_habit_onclick' == $_POST['rs'])
        {
            $habitaciones = NM_utf8_urldecode($_POST['rsargs'][0]);
            $habit_dividir = NM_utf8_urldecode($_POST['rsargs'][1]);
            $habit_principal = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cons_serv = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cant_noches = NM_utf8_urldecode($_POST['rsargs'][4]);
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][5]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][6]);
        }
        if ('ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_consumo_onclick' == $_POST['rs'])
        {
            $consu_fecha = NM_utf8_urldecode($_POST['rsargs'][0]);
            $cons_articulo = NM_utf8_urldecode($_POST['rsargs'][1]);
            $ch_persona_adicional = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cons_habitacion = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cons_cantidad = NM_utf8_urldecode($_POST['rsargs'][4]);
            $tarifa_persona_adic = NM_utf8_urldecode($_POST['rsargs'][5]);
            $total_consumo = NM_utf8_urldecode($_POST['rsargs'][6]);
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][7]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][8]);
        }
        if ('ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_anticipo_onclick' == $_POST['rs'])
        {
            $valor_anti = NM_utf8_urldecode($_POST['rsargs'][0]);
            $fec_ing = NM_utf8_urldecode($_POST['rsargs'][1]);
            $tipo_ingreso = NM_utf8_urldecode($_POST['rsargs'][2]);
            $medio_bco = NM_utf8_urldecode($_POST['rsargs'][3]);
            $mix_efec = NM_utf8_urldecode($_POST['rsargs'][4]);
            $medio_ope = NM_utf8_urldecode($_POST['rsargs'][5]);
            $cta_banco = NM_utf8_urldecode($_POST['rsargs'][6]);
            $recibo = NM_utf8_urldecode($_POST['rsargs'][7]);
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][8]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][9]);
        }
        if ('ajax_form_hotel_checkin_mob_event_scajaxbutton_dividir_habit_onclick' == $_POST['rs'])
        {
            $cons_serv = NM_utf8_urldecode($_POST['rsargs'][0]);
            $habit_dividir = NM_utf8_urldecode($_POST['rsargs'][1]);
            $noche_cantidad = NM_utf8_urldecode($_POST['rsargs'][2]);
            $accion_habit = NM_utf8_urldecode($_POST['rsargs'][3]);
            $habit_principal = NM_utf8_urldecode($_POST['rsargs'][4]);
            $habitaciones = NM_utf8_urldecode($_POST['rsargs'][5]);
            $boton_insertar_habit = NM_utf8_urldecode($_POST['rsargs'][6]);
            $boton_dividir_habit = NM_utf8_urldecode($_POST['rsargs'][7]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][8]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_cliente_id' == $_POST['rs'])
        {
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_client_factura_id' == $_POST['rs'])
        {
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_ciudad_origen_id' == $_POST['rs'])
        {
            $ciudad_origen_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_ciudad_destino_id' == $_POST['rs'])
        {
            $ciudad_destino_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_pais_origen_id' == $_POST['rs'])
        {
            $pais_origen_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_pais_destino_id' == $_POST['rs'])
        {
            $pais_destino_id = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_cons_articulo' == $_POST['rs'])
        {
            $cons_articulo = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_autocomp_cta_banco' == $_POST['rs'])
        {
            $cta_banco = NM_utf8_urldecode($_POST['rsargs'][0]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][1]);
        }
        if ('ajax_form_hotel_checkin_mob_submit_form' == $_POST['rs'])
        {
            $serial = NM_utf8_urldecode($_POST['rsargs'][0]);
            $reserva_id = NM_utf8_urldecode($_POST['rsargs'][1]);
            $cliente_id = NM_utf8_urldecode($_POST['rsargs'][2]);
            $cl_nombre = NM_utf8_urldecode($_POST['rsargs'][3]);
            $cl_direccion = NM_utf8_urldecode($_POST['rsargs'][4]);
            $cl_email = NM_utf8_urldecode($_POST['rsargs'][5]);
            $cl_telefono = NM_utf8_urldecode($_POST['rsargs'][6]);
            $client_factura_id = NM_utf8_urldecode($_POST['rsargs'][7]);
            $fechas_horas = NM_utf8_urldecode($_POST['rsargs'][8]);
            $cant_noches = NM_utf8_urldecode($_POST['rsargs'][9]);
            $ch_seguro_hotel = NM_utf8_urldecode($_POST['rsargs'][10]);
            $cant_adultos = NM_utf8_urldecode($_POST['rsargs'][11]);
            $cant_ninnos = NM_utf8_urldecode($_POST['rsargs'][12]);
            $tiene_grupo = NM_utf8_urldecode($_POST['rsargs'][13]);
            $ch_tarifa_habitacion = NM_utf8_urldecode($_POST['rsargs'][14]);
            $ch_habitacion_id = NM_utf8_urldecode($_POST['rsargs'][15]);
            $salida_mismo_dia = NM_utf8_urldecode($_POST['rsargs'][16]);
            $ciudad_origen_id = NM_utf8_urldecode($_POST['rsargs'][17]);
            $pais_origen_id = NM_utf8_urldecode($_POST['rsargs'][18]);
            $proposito_viaje = NM_utf8_urldecode($_POST['rsargs'][19]);
            $ciudad_destino_id = NM_utf8_urldecode($_POST['rsargs'][20]);
            $pais_destino_id = NM_utf8_urldecode($_POST['rsargs'][21]);
            $cant_maletas = NM_utf8_urldecode($_POST['rsargs'][22]);
            $placa_veh = NM_utf8_urldecode($_POST['rsargs'][23]);
            $observacion = NM_utf8_urldecode($_POST['rsargs'][24]);
            $accion_habit = NM_utf8_urldecode($_POST['rsargs'][25]);
            $cons_serv = NM_utf8_urldecode($_POST['rsargs'][26]);
            $habitaciones = NM_utf8_urldecode($_POST['rsargs'][27]);
            $habit_principal = NM_utf8_urldecode($_POST['rsargs'][28]);
            $habit_dividir = NM_utf8_urldecode($_POST['rsargs'][29]);
            $noche_cantidad = NM_utf8_urldecode($_POST['rsargs'][30]);
            $boton_insertar_habit = NM_utf8_urldecode($_POST['rsargs'][31]);
            $boton_dividir_habit = NM_utf8_urldecode($_POST['rsargs'][32]);
            $consu_fecha = NM_utf8_urldecode($_POST['rsargs'][33]);
            $cons_habitacion = NM_utf8_urldecode($_POST['rsargs'][34]);
            $ch_persona_adicional = NM_utf8_urldecode($_POST['rsargs'][35]);
            $tarifa_persona_adic = NM_utf8_urldecode($_POST['rsargs'][36]);
            $cons_articulo = NM_utf8_urldecode($_POST['rsargs'][37]);
            $cons_cantidad = NM_utf8_urldecode($_POST['rsargs'][38]);
            $boton_insertar_cons = NM_utf8_urldecode($_POST['rsargs'][39]);
            $total_consumo = NM_utf8_urldecode($_POST['rsargs'][40]);
            $total_consumo_facturado = NM_utf8_urldecode($_POST['rsargs'][41]);
            $total_consumo_pendiente = NM_utf8_urldecode($_POST['rsargs'][42]);
            $total_restaurante = NM_utf8_urldecode($_POST['rsargs'][43]);
            $fec_ing = NM_utf8_urldecode($_POST['rsargs'][44]);
            $tipo_ingreso = NM_utf8_urldecode($_POST['rsargs'][45]);
            $valor_anti = NM_utf8_urldecode($_POST['rsargs'][46]);
            $mix_efec = NM_utf8_urldecode($_POST['rsargs'][47]);
            $medio_bco = NM_utf8_urldecode($_POST['rsargs'][48]);
            $medio_ope = NM_utf8_urldecode($_POST['rsargs'][49]);
            $recibo = NM_utf8_urldecode($_POST['rsargs'][50]);
            $cta_banco = NM_utf8_urldecode($_POST['rsargs'][51]);
            $boton_insertar_anticipo = NM_utf8_urldecode($_POST['rsargs'][52]);
            $total_anticipos = NM_utf8_urldecode($_POST['rsargs'][53]);
            $cliente_factura = NM_utf8_urldecode($_POST['rsargs'][54]);
            $id = NM_utf8_urldecode($_POST['rsargs'][55]);
            $nm_form_submit = NM_utf8_urldecode($_POST['rsargs'][56]);
            $nmgp_url_saida = NM_utf8_urldecode($_POST['rsargs'][57]);
            $nmgp_opcao = NM_utf8_urldecode($_POST['rsargs'][58]);
            $nmgp_ancora = NM_utf8_urldecode($_POST['rsargs'][59]);
            $nmgp_num_form = NM_utf8_urldecode($_POST['rsargs'][60]);
            $nmgp_parms = NM_utf8_urldecode($_POST['rsargs'][61]);
            $script_case_init = NM_utf8_urldecode($_POST['rsargs'][62]);
        }
        if ('ajax_form_hotel_checkin_mob_navigate_form' == $_POST['rs'])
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
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['lig_edit_lookup']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['lig_edit_lookup']     = false;
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['lig_edit_lookup_cb']  = '';
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['lig_edit_lookup_row'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_call']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_call'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_proc']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_proc'] = false;
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_insert']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_insert'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_update']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_update'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_delete']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_delete'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_btn_nav']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_form_btn_nav'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_grid_edit']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_grid_edit'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_grid_edit_link']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_grid_edit_link'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_qtd_reg']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_qtd_reg'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_tp_pag']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_liga_tp_pag'] = '';
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && !isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_modal']))
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_modal'] = isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'];
    } 
    if (isset($script_case_init) && !is_array($script_case_init) && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_proc'])
    {
        return;
    }
    if (isset($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_parms']))
    { 
        $tmp_nmgp_parms = '';
        if (isset($nmgp_parms) && '' != $nmgp_parms)
        {
            $tmp_nmgp_parms = $nmgp_parms . '?@?';
        }
        $nmgp_parms = $tmp_nmgp_parms . $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_parms'];
        unset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_parms']);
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
               nm_limpa_str_form_hotel_checkin_mob($cadapar[1]);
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
        if (isset($usr_login)) 
        {
            $_SESSION['usr_login'] = $usr_login;
        }
        if (isset($usr_centrocostos)) 
        {
            $_SESSION['usr_centrocostos'] = $usr_centrocostos;
        }
        if (isset($usr_empresa)) 
        {
            $_SESSION['usr_empresa'] = $usr_empresa;
        }
        if (isset($usr_subcentrocostos)) 
        {
            $_SESSION['usr_subcentrocostos'] = $usr_subcentrocostos;
        }
        if (isset($f_ingreso_ch)) 
        {
            $_SESSION['f_ingreso_ch'] = $f_ingreso_ch;
        }
        if (isset($f_salida_ch)) 
        {
            $_SESSION['f_salida_ch'] = $f_salida_ch;
        }
        if (isset($datos)) 
        {
            $_SESSION['datos'] = $datos;
        }
        if (isset($concepto)) 
        {
            $_SESSION['concepto'] = $concepto;
        }
    } 
    elseif (isset($script_case_init) && !empty($script_case_init) && !is_array($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['parms']))
    {
        if (!isset($nmgp_opcao) || ($nmgp_opcao != "incluir" && $nmgp_opcao != "novo" && $nmgp_opcao != "recarga" && $nmgp_opcao != "muda_form"))
        {
            $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['parms']);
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
    if (isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu']))
    {
        $salva_iframe = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu'];
        unset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu']);
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe']))
    {
        $salva_run = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'];
        unset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe']);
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
        $_SESSION['scriptcase']['sc_apl_menu_atual'] = "form_hotel_checkin_mob";
        $achou = false;
        if (isset($_SESSION['sc_session'][$script_case_init]))
        {
            foreach ($_SESSION['sc_session'][$script_case_init] as $nome_apl => $resto)
            {
                if ($nome_apl == 'form_hotel_checkin_mob' || $achou)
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
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu']  = true;
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['mostra_cab']   = "S";
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe']   = "N";
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'] = "";
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe']  = $salva_run;
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu'] = $salva_iframe;
    }

    if (!isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['db_changed']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['db_changed'] = false;
    }
    if (isset($_GET['nmgp_outra_jan']) && 'true' == $_GET['nmgp_outra_jan'] && isset($_GET['nmgp_url_saida']) && 'modal' == $_GET['nmgp_url_saida'])
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['db_changed'] = false;
    }

    if (isset($_SESSION['scriptcase']['sc_outra_jan']) && $_SESSION['scriptcase']['sc_outra_jan'] == 'form_hotel_checkin_mob')
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'] = true;
         unset($_SESSION['scriptcase']['sc_outra_jan']);
    }
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        if (isset($nmgp_url_saida) && $nmgp_url_saida == "modal")
        {
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_modal'] = true;
            $nm_url_saida = "form_hotel_checkin_mob_fim.php"; 
        }
        $nm_apl_dependente = 0;
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'] = true;
    }
    if (!isset($nm_apl_dependente)) {
        $nm_apl_dependente = 0;
    }
    $STR_lang    = (isset($_SESSION['scriptcase']['str_lang']) && !empty($_SESSION['scriptcase']['str_lang'])) ? $_SESSION['scriptcase']['str_lang'] : "es";
    if (isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['lang'])) {
        $STR_lang = $_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['lang'];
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

    if (!isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['initialize']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['initialize'] = true;
    }
    elseif (!isset($_SERVER['HTTP_REFERER']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['initialize'] = false;
    }
    elseif (false === strpos($_SERVER['HTTP_REFERER'], '/form_hotel_checkin/'))
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['initialize'] = true;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['initialize'] = false;
    }

    if (isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['first_time']))
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['first_time'] = false;
    }
    else
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['first_time'] = true;
    }

    $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['menu_desenv'] = false;   
    if (!defined("SC_ERROR_HANDLER"))
    {
        define("SC_ERROR_HANDLER", 1);
    }
    include_once(dirname(__FILE__) . "/form_hotel_checkin_mob_erro.php");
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
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['opcao'] = $nmgp_opcao ; 
        }
        if (isset($_POST["encabezado"])) 
        {
            $_SESSION['encabezado'] = $_POST["encabezado"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['encabezado']);
        }
        if (isset($_GET["encabezado"])) 
        {
            $_SESSION['encabezado'] = $_GET["encabezado"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['encabezado']);
        }
        if (isset($_POST["usr_login"])) 
        {
            $_SESSION['usr_login'] = $_POST["usr_login"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_login']);
        }
        if (isset($_GET["usr_login"])) 
        {
            $_SESSION['usr_login'] = $_GET["usr_login"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_login']);
        }
        if (isset($_POST["usr_centrocostos"])) 
        {
            $_SESSION['usr_centrocostos'] = $_POST["usr_centrocostos"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_centrocostos']);
        }
        if (isset($_GET["usr_centrocostos"])) 
        {
            $_SESSION['usr_centrocostos'] = $_GET["usr_centrocostos"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_centrocostos']);
        }
        if (isset($_POST["usr_empresa"])) 
        {
            $_SESSION['usr_empresa'] = $_POST["usr_empresa"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_empresa']);
        }
        if (isset($_GET["usr_empresa"])) 
        {
            $_SESSION['usr_empresa'] = $_GET["usr_empresa"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_empresa']);
        }
        if (isset($_POST["usr_subcentrocostos"])) 
        {
            $_SESSION['usr_subcentrocostos'] = $_POST["usr_subcentrocostos"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_subcentrocostos']);
        }
        if (isset($_GET["usr_subcentrocostos"])) 
        {
            $_SESSION['usr_subcentrocostos'] = $_GET["usr_subcentrocostos"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['usr_subcentrocostos']);
        }
        if (isset($_POST["f_ingreso_ch"])) 
        {
            $_SESSION['f_ingreso_ch'] = $_POST["f_ingreso_ch"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['f_ingreso_ch']);
        }
        if (isset($_GET["f_ingreso_ch"])) 
        {
            $_SESSION['f_ingreso_ch'] = $_GET["f_ingreso_ch"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['f_ingreso_ch']);
        }
        if (isset($_POST["f_salida_ch"])) 
        {
            $_SESSION['f_salida_ch'] = $_POST["f_salida_ch"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['f_salida_ch']);
        }
        if (isset($_GET["f_salida_ch"])) 
        {
            $_SESSION['f_salida_ch'] = $_GET["f_salida_ch"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['f_salida_ch']);
        }
        if (isset($_POST["datos"])) 
        {
            $_SESSION['datos'] = $_POST["datos"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['datos']);
        }
        if (isset($_GET["datos"])) 
        {
            $_SESSION['datos'] = $_GET["datos"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['datos']);
        }
        if (isset($_POST["concepto"])) 
        {
            $_SESSION['concepto'] = $_POST["concepto"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['concepto']);
        }
        if (isset($_GET["concepto"])) 
        {
            $_SESSION['concepto'] = $_GET["concepto"];
            nm_limpa_str_form_hotel_checkin_mob($_SESSION['concepto']);
        }
        if (!empty($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_redirect_apl']))
        {
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_redirect_apl']; 
            $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_redirect_tp']; 
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_redirect_apl'] = "";
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_redirect_tp'] = "";
            $nm_url_saida = "form_hotel_checkin_mob_fim.php"; 
        }
        elseif (isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'] == 'true')
        {
               $nm_url_saida = "form_hotel_checkin_mob_fim.php"; 
        }
        elseif ($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "R")
        {
           $nm_url_saida = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ""; 
           $nm_url_saida = str_replace("_fim.php", ".php", $nm_url_saida); 
            $nm_saida_global = $nm_url_saida;
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'] = $nmgp_url_saida ; 
            } 
            if (!empty($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'])) 
            {
                $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'] . "?script_case_init=" . $script_case_init;  
                $nm_apl_dependente = 1 ; 
                $nm_saida_global = $nm_url_saida;
            } 
            if ($nm_apl_dependente != 1) 
            { 
                $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] = "N"; 
            } 
            if ($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "R" && (!isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_call']) || !$_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['embutida_call']))
            { 
                $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $nm_url_saida; 
                $nm_url_saida = "form_hotel_checkin_mob_fim.php"; 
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
        if (empty($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_tp']) && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "R")
        {
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_php'] = $nm_url_saida;
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_apl'] = $nm_saida_global;
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_ss']  = (isset($_SESSION['scriptcase']['sc_url_saida'][$script_case_init])) ? $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] : "";
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_dep'] = $nm_apl_dependente;
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_tp']  = (isset($_SESSION['scriptcase']['sc_tp_saida'])) ? $_SESSION['scriptcase']['sc_tp_saida'] : "";
        }
        $nm_url_saida = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_php'];
        $nm_saida_global = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_php'];
        $nm_apl_dependente = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_dep'];
        if ($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "R" && !empty($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_ss'])) 
        { 
            $_SESSION['scriptcase']['sc_url_saida'][$script_case_init] = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_ss'];
            $_SESSION['scriptcase']['sc_tp_saida']  = $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['volta_tp'];
        } 
        if ($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] == "R") 
        { 
            if (!empty($nmgp_url_saida) && empty($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'])) 
            {
                $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['retorno_edit'] = $nmgp_url_saida . "?script_case_init=" . $script_case_init; 
            } 
        } 
        if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['run_iframe'] != "R") 
        { 
            $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['menu_desenv'] = true;   
        } 
    }
    if (isset($nmgp_redir)) 
    { 
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['redir'] = $nmgp_redir;   
    } 
    if (isset($nmgp_outra_jan) && $nmgp_outra_jan == 'true')
    {
        $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'] = true;
         if ($nmgp_url_saida == "modal")
         {
             $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_modal'] = true;
             $nm_url_saida = "form_hotel_checkin_mob_fim.php"; 
         }
    }
    if (isset($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan']) && $_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['sc_outra_jan'])
    {
        $nm_apl_dependente = 0;
    }
    $GLOBALS["NM_ERRO_IBASE"] = 0;  
    if (isset($_SESSION['nm_session']['user']['sec']['flag']) && $_SESSION['nm_session']['user']['sec']['flag'] == "N") 
    { 
        $_SESSION['scriptcase']['sc_apl_seg']['form_hotel_checkin'] = "on";
    } 
    if (!isset($_SESSION['scriptcase']['form_hotel_checkin_mob']['session_timeout']['redir']) && (!isset($_SESSION['scriptcase']['sc_apl_seg']['form_hotel_checkin']) || $_SESSION['scriptcase']['sc_apl_seg']['form_hotel_checkin'] != "on"))
    { 
        $NM_Mens_Erro = $Nm_lang['lang_errm_unth_user'];
        $nm_botao_ok = ($_SESSION['sc_session'][$script_case_init]['form_hotel_checkin_mob']['iframe_menu']) ? false : true;
        if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
        {
            foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
            {
                if (in_array("form_hotel_checkin_mob", $apls_aba))
                {
                    $nm_botao_ok = false;
                     break;
                }
            }
        }
      $str_schema_app = (isset($_SESSION['scriptcase']['str_schema_all']) && !empty($_SESSION['scriptcase']['str_schema_all'])) ? $_SESSION['scriptcase']['str_schema_all'] : "sc8/sc8";
       $str_button_app = (isset($_SESSION['scriptcase']['str_button_all'])) ? $_SESSION['scriptcase']['str_button_all'] : "scriptcase9_SweetBlue";
       $_SESSION['scriptcase']['str_button_all'] = $str_button_app;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

        <HTML>
         <HEAD>
          <TITLE></TITLE>
          <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

        if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
        {
?>
            <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
        }

?>
          <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>          <META http-equiv="Pragma" content="no-cache"/>
          <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
          <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $str_schema_app ?>_form.css" />
          <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $str_schema_app ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
          <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $str_button_app . '/' . $str_button_app ?>.css" />
         </HEAD>
         <body class="scFormPage">
          <div class="scFormBorder">
          <table align="center" style="width: 100%" class="scFormTable"><tr><td class="scFormDataOdd" style="padding: 15px 30px; text-align: center">
           <?php echo $NM_Mens_Erro; ?>
<?php
        if ($nm_botao_ok)
        {
?>
          <br />
          <form name="Fseg" method="post" 
                              action="<?php echo $nm_url_saida; ?>" 
                              target="_self"> 
           <input type="hidden" name="script_case_init" value="<?php echo $script_case_init; ?>"/> 
           <input type="submit" name="sc_sai_seg" value="OK" class="" > 
          </form> 
          <script type="text/javascript">
            function nm_move()
            { }
            function nm_atualiza()
            { }
          </script> 
<?php
        }
?>
          </td></tr></table>
          </div>
<?php
       if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']))
       {
?>
<br /><br /><br />
<div class="scFormBorder">
 <table align="center" style="width: 450px" class="scFormTable">
  <tr>
   <td class="scFormDataOdd" style="padding: 15px 30px">
    <?php echo $Nm_lang['lang_errm_unth_hwto']; ?>
   </td>
  </tr>
 </table>
</div>
<?php
       }
?>
         </body>
        </HTML>
<?php
        exit;
    } 
    $inicial_form_hotel_checkin_mob = new form_hotel_checkin_mob_edit();
    $inicial_form_hotel_checkin_mob->inicializa();

    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html'] = array();
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['reserva_id'] = "class=\"sc-js-input scFormObjectOdd css_reserva_id_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_reserva_id\" name=\"reserva_id\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['ch_seguro_hotel'] = " onClick=\"\" ";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['tiene_grupo'] = " onClick=\"\" ";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['ch_tarifa_habitacion'] = "class=\"sc-js-input scFormObjectOdd css_ch_tarifa_habitacion_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_ch_tarifa_habitacion\" name=\"ch_tarifa_habitacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['ch_habitacion_id'] = "class=\"sc-js-input scFormObjectOdd css_ch_habitacion_id_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_ch_habitacion_id\" name=\"ch_habitacion_id\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['salida_mismo_dia'] = " onClick=\"\" ";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['proposito_viaje'] = "class=\"sc-js-input scFormObjectOdd css_proposito_viaje_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_proposito_viaje\" name=\"proposito_viaje\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['accion_habit'] = "class=\"sc-js-input scFormObjectOdd css_accion_habit_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_accion_habit\" name=\"accion_habit\" size=\"1\" alt=\"{type: \'select\', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['cons_serv'] = "class=\"sc-js-input scFormObjectOdd css_cons_serv_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_cons_serv\" name=\"cons_serv\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['habitaciones'] = "class=\"sc-js-input scFormObjectOdd css_habitaciones_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_habitaciones\" name=\"habitaciones\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['habit_principal'] = " onClick=\"\" ";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['habit_dividir'] = "class=\"sc-js-input scFormObjectOdd css_habit_dividir_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_habit_dividir\" name=\"habit_dividir\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['cons_habitacion'] = "class=\"sc-js-input scFormObjectOdd css_cons_habitacion_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_cons_habitacion\" name=\"cons_habitacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['ch_persona_adicional'] = " onClick=\"do_ajax_form_hotel_checkin_mob_event_ch_persona_adicional_onclick();\" ";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['tarifa_persona_adic'] = "class=\"sc-js-input scFormObjectOdd css_tarifa_persona_adic_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_tarifa_persona_adic\" name=\"tarifa_persona_adic\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['tipo_ingreso'] = "class=\"sc-js-input scFormObjectOdd css_tipo_ingreso_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_tipo_ingreso\" name=\"tipo_ingreso\" size=\"1\" alt=\"{type: \'select\', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['mix_efec'] = "class=\"sc-js-input scFormObjectOdd css_mix_efec_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_mix_efec\" name=\"mix_efec\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['medio_bco'] = "class=\"sc-js-input scFormObjectOdd css_medio_bco_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_medio_bco\" name=\"medio_bco\" size=\"1\" alt=\"{type: \'select\', enterTab: true}\"";
    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['select_html']['medio_ope'] = "class=\"sc-js-input scFormObjectOdd css_medio_ope_obj{SC_100PERC_CLASS_INPUT}\" style=\"\" id=\"id_sc_field_medio_ope\" name=\"medio_ope\" size=\"1\" alt=\"{type: 'select', enterTab: true}\"";

    if (!defined('SC_SAJAX_LOADED'))
    {
        include_once(dirname(__FILE__) . '/form_hotel_checkin_mob_sajax.php');
        define('SC_SAJAX_LOADED', 'YES');
    }
    if (!class_exists('Services_JSON'))
    {
        include_once(dirname(__FILE__) . '/form_hotel_checkin_mob_json.php');
    }
    $sajax_request_type = "POST";
    sajax_init();
    //$sajax_debug_mode = 1;
    sajax_export("ajax_form_hotel_checkin_mob_validate_serial");
    sajax_export("ajax_form_hotel_checkin_mob_validate_reserva_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cliente_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cl_nombre");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cl_direccion");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cl_email");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cl_telefono");
    sajax_export("ajax_form_hotel_checkin_mob_validate_client_factura_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_fechas_horas");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cant_noches");
    sajax_export("ajax_form_hotel_checkin_mob_validate_ch_seguro_hotel");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cant_adultos");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cant_ninnos");
    sajax_export("ajax_form_hotel_checkin_mob_validate_tiene_grupo");
    sajax_export("ajax_form_hotel_checkin_mob_validate_ch_tarifa_habitacion");
    sajax_export("ajax_form_hotel_checkin_mob_validate_ch_habitacion_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_salida_mismo_dia");
    sajax_export("ajax_form_hotel_checkin_mob_validate_ciudad_origen_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_pais_origen_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_proposito_viaje");
    sajax_export("ajax_form_hotel_checkin_mob_validate_ciudad_destino_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_pais_destino_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cant_maletas");
    sajax_export("ajax_form_hotel_checkin_mob_validate_placa_veh");
    sajax_export("ajax_form_hotel_checkin_mob_validate_observacion");
    sajax_export("ajax_form_hotel_checkin_mob_validate_accion_habit");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cons_serv");
    sajax_export("ajax_form_hotel_checkin_mob_validate_habitaciones");
    sajax_export("ajax_form_hotel_checkin_mob_validate_habit_principal");
    sajax_export("ajax_form_hotel_checkin_mob_validate_habit_dividir");
    sajax_export("ajax_form_hotel_checkin_mob_validate_noche_cantidad");
    sajax_export("ajax_form_hotel_checkin_mob_validate_boton_insertar_habit");
    sajax_export("ajax_form_hotel_checkin_mob_validate_boton_dividir_habit");
    sajax_export("ajax_form_hotel_checkin_mob_validate_dt_habit");
    sajax_export("ajax_form_hotel_checkin_mob_validate_dt_acompannantes");
    sajax_export("ajax_form_hotel_checkin_mob_validate_dt_objetos_valor");
    sajax_export("ajax_form_hotel_checkin_mob_validate_consu_fecha");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cons_habitacion");
    sajax_export("ajax_form_hotel_checkin_mob_validate_ch_persona_adicional");
    sajax_export("ajax_form_hotel_checkin_mob_validate_tarifa_persona_adic");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cons_articulo");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cons_cantidad");
    sajax_export("ajax_form_hotel_checkin_mob_validate_boton_insertar_cons");
    sajax_export("ajax_form_hotel_checkin_mob_validate_total_consumo");
    sajax_export("ajax_form_hotel_checkin_mob_validate_total_consumo_facturado");
    sajax_export("ajax_form_hotel_checkin_mob_validate_total_consumo_pendiente");
    sajax_export("ajax_form_hotel_checkin_mob_validate_dt_consumos");
    sajax_export("ajax_form_hotel_checkin_mob_validate_total_restaurante");
    sajax_export("ajax_form_hotel_checkin_mob_validate_restaurante_id");
    sajax_export("ajax_form_hotel_checkin_mob_validate_fec_ing");
    sajax_export("ajax_form_hotel_checkin_mob_validate_tipo_ingreso");
    sajax_export("ajax_form_hotel_checkin_mob_validate_valor_anti");
    sajax_export("ajax_form_hotel_checkin_mob_validate_mix_efec");
    sajax_export("ajax_form_hotel_checkin_mob_validate_medio_bco");
    sajax_export("ajax_form_hotel_checkin_mob_validate_medio_ope");
    sajax_export("ajax_form_hotel_checkin_mob_validate_recibo");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cta_banco");
    sajax_export("ajax_form_hotel_checkin_mob_validate_boton_insertar_anticipo");
    sajax_export("ajax_form_hotel_checkin_mob_validate_total_anticipos");
    sajax_export("ajax_form_hotel_checkin_mob_validate_anticipos_dt");
    sajax_export("ajax_form_hotel_checkin_mob_validate_cliente_factura");
    sajax_export("ajax_form_hotel_checkin_mob_validate_totales_dt");
    sajax_export("ajax_form_hotel_checkin_mob_refresh_fechas_horas");
    sajax_export("ajax_form_hotel_checkin_mob_refresh_mix_efec");
    sajax_export("ajax_form_hotel_checkin_mob_lkpedt_refresh_cliente_id");
    sajax_export("ajax_form_hotel_checkin_mob_lkpedt_refresh_client_factura_id");
    sajax_export("ajax_form_hotel_checkin_mob_lkpedt_refresh_proposito_viaje");
    sajax_export("ajax_form_hotel_checkin_mob_event_accion_habit_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_ch_persona_adicional_onclick");
    sajax_export("ajax_form_hotel_checkin_mob_event_ch_seguro_hotel_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_cliente_id_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_consu_fecha_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_fec_ing_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_fechas_horas_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_reserva_id_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_tipo_ingreso_onchange");
    sajax_export("ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_habit_onclick");
    sajax_export("ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_consumo_onclick");
    sajax_export("ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_anticipo_onclick");
    sajax_export("ajax_form_hotel_checkin_mob_event_scajaxbutton_dividir_habit_onclick");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_cliente_id");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_client_factura_id");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_ciudad_origen_id");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_ciudad_destino_id");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_pais_origen_id");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_pais_destino_id");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_cons_articulo");
    sajax_export("ajax_form_hotel_checkin_mob_autocomp_cta_banco");
    sajax_export("ajax_form_hotel_checkin_mob_submit_form");
    sajax_export("ajax_form_hotel_checkin_mob_navigate_form");
    sajax_handle_client_request();

    $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
//
    function nm_limpa_str_form_hotel_checkin_mob(&$str)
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

    function ajax_form_hotel_checkin_mob_validate_serial($serial, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_serial';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'serial' => NM_utf8_urldecode($serial),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_serial

    function ajax_form_hotel_checkin_mob_validate_reserva_id($reserva_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_reserva_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'reserva_id' => NM_utf8_urldecode($reserva_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_reserva_id

    function ajax_form_hotel_checkin_mob_validate_cliente_id($cliente_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cliente_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cliente_id

    function ajax_form_hotel_checkin_mob_validate_cl_nombre($cl_nombre, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cl_nombre';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cl_nombre' => NM_utf8_urldecode($cl_nombre),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cl_nombre

    function ajax_form_hotel_checkin_mob_validate_cl_direccion($cl_direccion, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cl_direccion';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cl_direccion' => NM_utf8_urldecode($cl_direccion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cl_direccion

    function ajax_form_hotel_checkin_mob_validate_cl_email($cl_email, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cl_email';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cl_email' => NM_utf8_urldecode($cl_email),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cl_email

    function ajax_form_hotel_checkin_mob_validate_cl_telefono($cl_telefono, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cl_telefono';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cl_telefono' => NM_utf8_urldecode($cl_telefono),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cl_telefono

    function ajax_form_hotel_checkin_mob_validate_client_factura_id($client_factura_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_client_factura_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_client_factura_id

    function ajax_form_hotel_checkin_mob_validate_fechas_horas($fechas_horas, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_fechas_horas';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'fechas_horas' => NM_utf8_urldecode($fechas_horas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_fechas_horas

    function ajax_form_hotel_checkin_mob_validate_cant_noches($cant_noches, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cant_noches';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cant_noches' => NM_utf8_urldecode($cant_noches),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cant_noches

    function ajax_form_hotel_checkin_mob_validate_ch_seguro_hotel($ch_seguro_hotel, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_ch_seguro_hotel';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ch_seguro_hotel' => NM_utf8_urldecode($ch_seguro_hotel),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_ch_seguro_hotel

    function ajax_form_hotel_checkin_mob_validate_cant_adultos($cant_adultos, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cant_adultos';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cant_adultos' => NM_utf8_urldecode($cant_adultos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cant_adultos

    function ajax_form_hotel_checkin_mob_validate_cant_ninnos($cant_ninnos, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cant_ninnos';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cant_ninnos' => NM_utf8_urldecode($cant_ninnos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cant_ninnos

    function ajax_form_hotel_checkin_mob_validate_tiene_grupo($tiene_grupo, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_tiene_grupo';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'tiene_grupo' => NM_utf8_urldecode($tiene_grupo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_tiene_grupo

    function ajax_form_hotel_checkin_mob_validate_ch_tarifa_habitacion($ch_tarifa_habitacion, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_ch_tarifa_habitacion';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ch_tarifa_habitacion' => NM_utf8_urldecode($ch_tarifa_habitacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_ch_tarifa_habitacion

    function ajax_form_hotel_checkin_mob_validate_ch_habitacion_id($ch_habitacion_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_ch_habitacion_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ch_habitacion_id' => NM_utf8_urldecode($ch_habitacion_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_ch_habitacion_id

    function ajax_form_hotel_checkin_mob_validate_salida_mismo_dia($salida_mismo_dia, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_salida_mismo_dia';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'salida_mismo_dia' => NM_utf8_urldecode($salida_mismo_dia),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_salida_mismo_dia

    function ajax_form_hotel_checkin_mob_validate_ciudad_origen_id($ciudad_origen_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_ciudad_origen_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ciudad_origen_id' => NM_utf8_urldecode($ciudad_origen_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_ciudad_origen_id

    function ajax_form_hotel_checkin_mob_validate_pais_origen_id($pais_origen_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_pais_origen_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'pais_origen_id' => NM_utf8_urldecode($pais_origen_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_pais_origen_id

    function ajax_form_hotel_checkin_mob_validate_proposito_viaje($proposito_viaje, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_proposito_viaje';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'proposito_viaje' => NM_utf8_urldecode($proposito_viaje),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_proposito_viaje

    function ajax_form_hotel_checkin_mob_validate_ciudad_destino_id($ciudad_destino_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_ciudad_destino_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ciudad_destino_id' => NM_utf8_urldecode($ciudad_destino_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_ciudad_destino_id

    function ajax_form_hotel_checkin_mob_validate_pais_destino_id($pais_destino_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_pais_destino_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'pais_destino_id' => NM_utf8_urldecode($pais_destino_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_pais_destino_id

    function ajax_form_hotel_checkin_mob_validate_cant_maletas($cant_maletas, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cant_maletas';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cant_maletas' => NM_utf8_urldecode($cant_maletas),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cant_maletas

    function ajax_form_hotel_checkin_mob_validate_placa_veh($placa_veh, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_placa_veh';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'placa_veh' => NM_utf8_urldecode($placa_veh),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_placa_veh

    function ajax_form_hotel_checkin_mob_validate_observacion($observacion, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_observacion';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'observacion' => NM_utf8_urldecode($observacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_observacion

    function ajax_form_hotel_checkin_mob_validate_accion_habit($accion_habit, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_accion_habit';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'accion_habit' => NM_utf8_urldecode($accion_habit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_accion_habit

    function ajax_form_hotel_checkin_mob_validate_cons_serv($cons_serv, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cons_serv';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cons_serv' => NM_utf8_urldecode($cons_serv),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cons_serv

    function ajax_form_hotel_checkin_mob_validate_habitaciones($habitaciones, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_habitaciones';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'habitaciones' => NM_utf8_urldecode($habitaciones),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_habitaciones

    function ajax_form_hotel_checkin_mob_validate_habit_principal($habit_principal, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_habit_principal';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'habit_principal' => NM_utf8_urldecode($habit_principal),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_habit_principal

    function ajax_form_hotel_checkin_mob_validate_habit_dividir($habit_dividir, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_habit_dividir';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'habit_dividir' => NM_utf8_urldecode($habit_dividir),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_habit_dividir

    function ajax_form_hotel_checkin_mob_validate_noche_cantidad($noche_cantidad, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_noche_cantidad';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'noche_cantidad' => NM_utf8_urldecode($noche_cantidad),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_noche_cantidad

    function ajax_form_hotel_checkin_mob_validate_boton_insertar_habit($boton_insertar_habit, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_boton_insertar_habit';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'boton_insertar_habit' => NM_utf8_urldecode($boton_insertar_habit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_boton_insertar_habit

    function ajax_form_hotel_checkin_mob_validate_boton_dividir_habit($boton_dividir_habit, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_boton_dividir_habit';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'boton_dividir_habit' => NM_utf8_urldecode($boton_dividir_habit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_boton_dividir_habit

    function ajax_form_hotel_checkin_mob_validate_dt_habit($dt_habit, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_dt_habit';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'dt_habit' => NM_utf8_urldecode($dt_habit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_dt_habit

    function ajax_form_hotel_checkin_mob_validate_dt_acompannantes($dt_acompannantes, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_dt_acompannantes';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'dt_acompannantes' => NM_utf8_urldecode($dt_acompannantes),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_dt_acompannantes

    function ajax_form_hotel_checkin_mob_validate_dt_objetos_valor($dt_objetos_valor, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_dt_objetos_valor';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'dt_objetos_valor' => NM_utf8_urldecode($dt_objetos_valor),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_dt_objetos_valor

    function ajax_form_hotel_checkin_mob_validate_consu_fecha($consu_fecha, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_consu_fecha';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'consu_fecha' => NM_utf8_urldecode($consu_fecha),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_consu_fecha

    function ajax_form_hotel_checkin_mob_validate_cons_habitacion($cons_habitacion, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cons_habitacion';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cons_habitacion' => NM_utf8_urldecode($cons_habitacion),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cons_habitacion

    function ajax_form_hotel_checkin_mob_validate_ch_persona_adicional($ch_persona_adicional, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_ch_persona_adicional';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ch_persona_adicional' => NM_utf8_urldecode($ch_persona_adicional),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_ch_persona_adicional

    function ajax_form_hotel_checkin_mob_validate_tarifa_persona_adic($tarifa_persona_adic, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_tarifa_persona_adic';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'tarifa_persona_adic' => NM_utf8_urldecode($tarifa_persona_adic),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_tarifa_persona_adic

    function ajax_form_hotel_checkin_mob_validate_cons_articulo($cons_articulo, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cons_articulo';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cons_articulo' => NM_utf8_urldecode($cons_articulo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cons_articulo

    function ajax_form_hotel_checkin_mob_validate_cons_cantidad($cons_cantidad, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cons_cantidad';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cons_cantidad' => NM_utf8_urldecode($cons_cantidad),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cons_cantidad

    function ajax_form_hotel_checkin_mob_validate_boton_insertar_cons($boton_insertar_cons, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_boton_insertar_cons';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'boton_insertar_cons' => NM_utf8_urldecode($boton_insertar_cons),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_boton_insertar_cons

    function ajax_form_hotel_checkin_mob_validate_total_consumo($total_consumo, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_total_consumo';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'total_consumo' => NM_utf8_urldecode($total_consumo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_total_consumo

    function ajax_form_hotel_checkin_mob_validate_total_consumo_facturado($total_consumo_facturado, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_total_consumo_facturado';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'total_consumo_facturado' => NM_utf8_urldecode($total_consumo_facturado),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_total_consumo_facturado

    function ajax_form_hotel_checkin_mob_validate_total_consumo_pendiente($total_consumo_pendiente, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_total_consumo_pendiente';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'total_consumo_pendiente' => NM_utf8_urldecode($total_consumo_pendiente),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_total_consumo_pendiente

    function ajax_form_hotel_checkin_mob_validate_dt_consumos($dt_consumos, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_dt_consumos';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'dt_consumos' => NM_utf8_urldecode($dt_consumos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_dt_consumos

    function ajax_form_hotel_checkin_mob_validate_total_restaurante($total_restaurante, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_total_restaurante';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'total_restaurante' => NM_utf8_urldecode($total_restaurante),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_total_restaurante

    function ajax_form_hotel_checkin_mob_validate_restaurante_id($restaurante_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_restaurante_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'restaurante_id' => NM_utf8_urldecode($restaurante_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_restaurante_id

    function ajax_form_hotel_checkin_mob_validate_fec_ing($fec_ing, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_fec_ing';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'fec_ing' => NM_utf8_urldecode($fec_ing),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_fec_ing

    function ajax_form_hotel_checkin_mob_validate_tipo_ingreso($tipo_ingreso, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_tipo_ingreso';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'tipo_ingreso' => NM_utf8_urldecode($tipo_ingreso),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_tipo_ingreso

    function ajax_form_hotel_checkin_mob_validate_valor_anti($valor_anti, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_valor_anti';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'valor_anti' => NM_utf8_urldecode($valor_anti),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_valor_anti

    function ajax_form_hotel_checkin_mob_validate_mix_efec($mix_efec, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_mix_efec';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'mix_efec' => NM_utf8_urldecode($mix_efec),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_mix_efec

    function ajax_form_hotel_checkin_mob_validate_medio_bco($medio_bco, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_medio_bco';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'medio_bco' => NM_utf8_urldecode($medio_bco),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_medio_bco

    function ajax_form_hotel_checkin_mob_validate_medio_ope($medio_ope, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_medio_ope';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'medio_ope' => NM_utf8_urldecode($medio_ope),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_medio_ope

    function ajax_form_hotel_checkin_mob_validate_recibo($recibo, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_recibo';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'recibo' => NM_utf8_urldecode($recibo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_recibo

    function ajax_form_hotel_checkin_mob_validate_cta_banco($cta_banco, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cta_banco';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cta_banco' => NM_utf8_urldecode($cta_banco),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cta_banco

    function ajax_form_hotel_checkin_mob_validate_boton_insertar_anticipo($boton_insertar_anticipo, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_boton_insertar_anticipo';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'boton_insertar_anticipo' => NM_utf8_urldecode($boton_insertar_anticipo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_boton_insertar_anticipo

    function ajax_form_hotel_checkin_mob_validate_total_anticipos($total_anticipos, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_total_anticipos';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'total_anticipos' => NM_utf8_urldecode($total_anticipos),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_total_anticipos

    function ajax_form_hotel_checkin_mob_validate_anticipos_dt($anticipos_dt, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_anticipos_dt';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'anticipos_dt' => NM_utf8_urldecode($anticipos_dt),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_anticipos_dt

    function ajax_form_hotel_checkin_mob_validate_cliente_factura($cliente_factura, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_cliente_factura';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cliente_factura' => NM_utf8_urldecode($cliente_factura),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_cliente_factura

    function ajax_form_hotel_checkin_mob_validate_totales_dt($totales_dt, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'validate_totales_dt';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'totales_dt' => NM_utf8_urldecode($totales_dt),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_validate_totales_dt

    function ajax_form_hotel_checkin_mob_refresh_fechas_horas($fechas_horas, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'refresh_fechas_horas';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'fechas_horas' => NM_utf8_urldecode($fechas_horas),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_refresh_fechas_horas

    function ajax_form_hotel_checkin_mob_refresh_mix_efec($mix_efec, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'refresh_mix_efec';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'mix_efec' => NM_utf8_urldecode($mix_efec),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_refresh_mix_efec

    function ajax_form_hotel_checkin_mob_lkpedt_refresh_cliente_id($cliente_id, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'lkpedt_refresh_cliente_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_lkpedt_refresh_cliente_id

    function ajax_form_hotel_checkin_mob_lkpedt_refresh_client_factura_id($client_factura_id, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'lkpedt_refresh_client_factura_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_lkpedt_refresh_client_factura_id

    function ajax_form_hotel_checkin_mob_lkpedt_refresh_proposito_viaje($proposito_viaje, $nmgp_refresh_fields, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'lkpedt_refresh_proposito_viaje';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'proposito_viaje' => NM_utf8_urldecode($proposito_viaje),
                  'nmgp_refresh_fields' => NM_utf8_urldecode($nmgp_refresh_fields),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_lkpedt_refresh_proposito_viaje

    function ajax_form_hotel_checkin_mob_event_accion_habit_onchange($accion_habit, $noche_cantidad, $habit_dividir, $habit_principal, $habitaciones, $boton_insertar_habit, $boton_dividir_habit, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_accion_habit_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'accion_habit' => NM_utf8_urldecode($accion_habit),
                  'noche_cantidad' => NM_utf8_urldecode($noche_cantidad),
                  'habit_dividir' => NM_utf8_urldecode($habit_dividir),
                  'habit_principal' => NM_utf8_urldecode($habit_principal),
                  'habitaciones' => NM_utf8_urldecode($habitaciones),
                  'boton_insertar_habit' => NM_utf8_urldecode($boton_insertar_habit),
                  'boton_dividir_habit' => NM_utf8_urldecode($boton_dividir_habit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_accion_habit_onchange

    function ajax_form_hotel_checkin_mob_event_ch_persona_adicional_onclick($ch_persona_adicional, $cons_articulo, $tarifa_persona_adic, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_ch_persona_adicional_onclick';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ch_persona_adicional' => NM_utf8_urldecode($ch_persona_adicional),
                  'cons_articulo' => NM_utf8_urldecode($cons_articulo),
                  'tarifa_persona_adic' => NM_utf8_urldecode($tarifa_persona_adic),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_ch_persona_adicional_onclick

    function ajax_form_hotel_checkin_mob_event_ch_seguro_hotel_onchange($script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_ch_seguro_hotel_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_ch_seguro_hotel_onchange

    function ajax_form_hotel_checkin_mob_event_cliente_id_onchange($client_factura_id, $cliente_id, $cl_nombre, $cl_direccion, $cl_email, $cl_telefono, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_cliente_id_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'cl_nombre' => NM_utf8_urldecode($cl_nombre),
                  'cl_direccion' => NM_utf8_urldecode($cl_direccion),
                  'cl_email' => NM_utf8_urldecode($cl_email),
                  'cl_telefono' => NM_utf8_urldecode($cl_telefono),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_cliente_id_onchange

    function ajax_form_hotel_checkin_mob_event_consu_fecha_onchange($consu_fecha, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_consu_fecha_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'consu_fecha' => NM_utf8_urldecode($consu_fecha),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_consu_fecha_onchange

    function ajax_form_hotel_checkin_mob_event_fec_ing_onchange($fec_ing, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_fec_ing_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'fec_ing' => NM_utf8_urldecode($fec_ing),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_fec_ing_onchange

    function ajax_form_hotel_checkin_mob_event_fechas_horas_onchange($fechas_horas, $reserva_id, $cant_noches, $salida_mismo_dia, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_fechas_horas_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'fechas_horas' => NM_utf8_urldecode($fechas_horas),
                  'reserva_id' => NM_utf8_urldecode($reserva_id),
                  'cant_noches' => NM_utf8_urldecode($cant_noches),
                  'salida_mismo_dia' => NM_utf8_urldecode($salida_mismo_dia),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_fechas_horas_onchange

    function ajax_form_hotel_checkin_mob_event_reserva_id_onchange($reserva_id, $ch_habitacion_id, $ch_tarifa_habitacion, $cliente_id, $client_factura_id, $fechas_horas, $cant_noches, $cant_adultos, $cant_ninnos, $observacion, $cl_nombre, $cl_direccion, $cl_email, $cl_telefono, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_reserva_id_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'reserva_id' => NM_utf8_urldecode($reserva_id),
                  'ch_habitacion_id' => NM_utf8_urldecode($ch_habitacion_id),
                  'ch_tarifa_habitacion' => NM_utf8_urldecode($ch_tarifa_habitacion),
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'fechas_horas' => NM_utf8_urldecode($fechas_horas),
                  'cant_noches' => NM_utf8_urldecode($cant_noches),
                  'cant_adultos' => NM_utf8_urldecode($cant_adultos),
                  'cant_ninnos' => NM_utf8_urldecode($cant_ninnos),
                  'observacion' => NM_utf8_urldecode($observacion),
                  'cl_nombre' => NM_utf8_urldecode($cl_nombre),
                  'cl_direccion' => NM_utf8_urldecode($cl_direccion),
                  'cl_email' => NM_utf8_urldecode($cl_email),
                  'cl_telefono' => NM_utf8_urldecode($cl_telefono),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_reserva_id_onchange

    function ajax_form_hotel_checkin_mob_event_tipo_ingreso_onchange($tipo_ingreso, $cta_banco, $medio_bco, $recibo, $mix_efec, $medio_ope, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_tipo_ingreso_onchange';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'tipo_ingreso' => NM_utf8_urldecode($tipo_ingreso),
                  'cta_banco' => NM_utf8_urldecode($cta_banco),
                  'medio_bco' => NM_utf8_urldecode($medio_bco),
                  'recibo' => NM_utf8_urldecode($recibo),
                  'mix_efec' => NM_utf8_urldecode($mix_efec),
                  'medio_ope' => NM_utf8_urldecode($medio_ope),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_tipo_ingreso_onchange

    function ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_habit_onclick($habitaciones, $habit_dividir, $habit_principal, $cons_serv, $cant_noches, $client_factura_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_scajaxbutton_agregar_habit_onclick';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'habitaciones' => NM_utf8_urldecode($habitaciones),
                  'habit_dividir' => NM_utf8_urldecode($habit_dividir),
                  'habit_principal' => NM_utf8_urldecode($habit_principal),
                  'cons_serv' => NM_utf8_urldecode($cons_serv),
                  'cant_noches' => NM_utf8_urldecode($cant_noches),
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_scajaxbutton_agregar_habit_onclick

    function ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_consumo_onclick($consu_fecha, $cons_articulo, $ch_persona_adicional, $cons_habitacion, $cons_cantidad, $tarifa_persona_adic, $total_consumo, $client_factura_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_scajaxbutton_agregar_consumo_onclick';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'consu_fecha' => NM_utf8_urldecode($consu_fecha),
                  'cons_articulo' => NM_utf8_urldecode($cons_articulo),
                  'ch_persona_adicional' => NM_utf8_urldecode($ch_persona_adicional),
                  'cons_habitacion' => NM_utf8_urldecode($cons_habitacion),
                  'cons_cantidad' => NM_utf8_urldecode($cons_cantidad),
                  'tarifa_persona_adic' => NM_utf8_urldecode($tarifa_persona_adic),
                  'total_consumo' => NM_utf8_urldecode($total_consumo),
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_scajaxbutton_agregar_consumo_onclick

    function ajax_form_hotel_checkin_mob_event_scajaxbutton_agregar_anticipo_onclick($valor_anti, $fec_ing, $tipo_ingreso, $medio_bco, $mix_efec, $medio_ope, $cta_banco, $recibo, $cliente_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_scajaxbutton_agregar_anticipo_onclick';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'valor_anti' => NM_utf8_urldecode($valor_anti),
                  'fec_ing' => NM_utf8_urldecode($fec_ing),
                  'tipo_ingreso' => NM_utf8_urldecode($tipo_ingreso),
                  'medio_bco' => NM_utf8_urldecode($medio_bco),
                  'mix_efec' => NM_utf8_urldecode($mix_efec),
                  'medio_ope' => NM_utf8_urldecode($medio_ope),
                  'cta_banco' => NM_utf8_urldecode($cta_banco),
                  'recibo' => NM_utf8_urldecode($recibo),
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_scajaxbutton_agregar_anticipo_onclick

    function ajax_form_hotel_checkin_mob_event_scajaxbutton_dividir_habit_onclick($cons_serv, $habit_dividir, $noche_cantidad, $accion_habit, $habit_principal, $habitaciones, $boton_insertar_habit, $boton_dividir_habit, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'event_scajaxbutton_dividir_habit_onclick';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cons_serv' => NM_utf8_urldecode($cons_serv),
                  'habit_dividir' => NM_utf8_urldecode($habit_dividir),
                  'noche_cantidad' => NM_utf8_urldecode($noche_cantidad),
                  'accion_habit' => NM_utf8_urldecode($accion_habit),
                  'habit_principal' => NM_utf8_urldecode($habit_principal),
                  'habitaciones' => NM_utf8_urldecode($habitaciones),
                  'boton_insertar_habit' => NM_utf8_urldecode($boton_insertar_habit),
                  'boton_dividir_habit' => NM_utf8_urldecode($boton_dividir_habit),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_event_scajaxbutton_dividir_habit_onclick

    function ajax_form_hotel_checkin_mob_autocomp_cliente_id($cliente_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_cliente_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['cliente_id'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['cliente_id']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_cliente_id

    function ajax_form_hotel_checkin_mob_autocomp_client_factura_id($client_factura_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_client_factura_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['client_factura_id'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['client_factura_id']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_client_factura_id

    function ajax_form_hotel_checkin_mob_autocomp_ciudad_origen_id($ciudad_origen_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_ciudad_origen_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ciudad_origen_id' => NM_utf8_urldecode($ciudad_origen_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['ciudad_origen_id'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['ciudad_origen_id']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_ciudad_origen_id

    function ajax_form_hotel_checkin_mob_autocomp_ciudad_destino_id($ciudad_destino_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_ciudad_destino_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'ciudad_destino_id' => NM_utf8_urldecode($ciudad_destino_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['ciudad_destino_id'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['ciudad_destino_id']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_ciudad_destino_id

    function ajax_form_hotel_checkin_mob_autocomp_pais_origen_id($pais_origen_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_pais_origen_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'pais_origen_id' => NM_utf8_urldecode($pais_origen_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['pais_origen_id'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['pais_origen_id']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_pais_origen_id

    function ajax_form_hotel_checkin_mob_autocomp_pais_destino_id($pais_destino_id, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_pais_destino_id';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'pais_destino_id' => NM_utf8_urldecode($pais_destino_id),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['pais_destino_id'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['pais_destino_id']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_pais_destino_id

    function ajax_form_hotel_checkin_mob_autocomp_cons_articulo($cons_articulo, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_cons_articulo';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cons_articulo' => NM_utf8_urldecode($cons_articulo),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['cons_articulo'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['cons_articulo']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_cons_articulo

    function ajax_form_hotel_checkin_mob_autocomp_cta_banco($cta_banco, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'autocomp_cta_banco';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'cta_banco' => NM_utf8_urldecode($cta_banco),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['cta_banco'] = utf8_decode(urldecode($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['cta_banco']));
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_autocomp_cta_banco

    function ajax_form_hotel_checkin_mob_submit_form($serial, $reserva_id, $cliente_id, $cl_nombre, $cl_direccion, $cl_email, $cl_telefono, $client_factura_id, $fechas_horas, $cant_noches, $ch_seguro_hotel, $cant_adultos, $cant_ninnos, $tiene_grupo, $ch_tarifa_habitacion, $ch_habitacion_id, $salida_mismo_dia, $ciudad_origen_id, $pais_origen_id, $proposito_viaje, $ciudad_destino_id, $pais_destino_id, $cant_maletas, $placa_veh, $observacion, $accion_habit, $cons_serv, $habitaciones, $habit_principal, $habit_dividir, $noche_cantidad, $boton_insertar_habit, $boton_dividir_habit, $consu_fecha, $cons_habitacion, $ch_persona_adicional, $tarifa_persona_adic, $cons_articulo, $cons_cantidad, $boton_insertar_cons, $total_consumo, $total_consumo_facturado, $total_consumo_pendiente, $total_restaurante, $fec_ing, $tipo_ingreso, $valor_anti, $mix_efec, $medio_bco, $medio_ope, $recibo, $cta_banco, $boton_insertar_anticipo, $total_anticipos, $cliente_factura, $id, $nm_form_submit, $nmgp_url_saida, $nmgp_opcao, $nmgp_ancora, $nmgp_num_form, $nmgp_parms, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'submit_form';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'serial' => NM_utf8_urldecode($serial),
                  'reserva_id' => NM_utf8_urldecode($reserva_id),
                  'cliente_id' => NM_utf8_urldecode($cliente_id),
                  'cl_nombre' => NM_utf8_urldecode($cl_nombre),
                  'cl_direccion' => NM_utf8_urldecode($cl_direccion),
                  'cl_email' => NM_utf8_urldecode($cl_email),
                  'cl_telefono' => NM_utf8_urldecode($cl_telefono),
                  'client_factura_id' => NM_utf8_urldecode($client_factura_id),
                  'fechas_horas' => NM_utf8_urldecode($fechas_horas),
                  'cant_noches' => NM_utf8_urldecode($cant_noches),
                  'ch_seguro_hotel' => NM_utf8_urldecode($ch_seguro_hotel),
                  'cant_adultos' => NM_utf8_urldecode($cant_adultos),
                  'cant_ninnos' => NM_utf8_urldecode($cant_ninnos),
                  'tiene_grupo' => NM_utf8_urldecode($tiene_grupo),
                  'ch_tarifa_habitacion' => NM_utf8_urldecode($ch_tarifa_habitacion),
                  'ch_habitacion_id' => NM_utf8_urldecode($ch_habitacion_id),
                  'salida_mismo_dia' => NM_utf8_urldecode($salida_mismo_dia),
                  'ciudad_origen_id' => NM_utf8_urldecode($ciudad_origen_id),
                  'pais_origen_id' => NM_utf8_urldecode($pais_origen_id),
                  'proposito_viaje' => NM_utf8_urldecode($proposito_viaje),
                  'ciudad_destino_id' => NM_utf8_urldecode($ciudad_destino_id),
                  'pais_destino_id' => NM_utf8_urldecode($pais_destino_id),
                  'cant_maletas' => NM_utf8_urldecode($cant_maletas),
                  'placa_veh' => NM_utf8_urldecode($placa_veh),
                  'observacion' => NM_utf8_urldecode($observacion),
                  'accion_habit' => NM_utf8_urldecode($accion_habit),
                  'cons_serv' => NM_utf8_urldecode($cons_serv),
                  'habitaciones' => NM_utf8_urldecode($habitaciones),
                  'habit_principal' => NM_utf8_urldecode($habit_principal),
                  'habit_dividir' => NM_utf8_urldecode($habit_dividir),
                  'noche_cantidad' => NM_utf8_urldecode($noche_cantidad),
                  'boton_insertar_habit' => NM_utf8_urldecode($boton_insertar_habit),
                  'boton_dividir_habit' => NM_utf8_urldecode($boton_dividir_habit),
                  'consu_fecha' => NM_utf8_urldecode($consu_fecha),
                  'cons_habitacion' => NM_utf8_urldecode($cons_habitacion),
                  'ch_persona_adicional' => NM_utf8_urldecode($ch_persona_adicional),
                  'tarifa_persona_adic' => NM_utf8_urldecode($tarifa_persona_adic),
                  'cons_articulo' => NM_utf8_urldecode($cons_articulo),
                  'cons_cantidad' => NM_utf8_urldecode($cons_cantidad),
                  'boton_insertar_cons' => NM_utf8_urldecode($boton_insertar_cons),
                  'total_consumo' => NM_utf8_urldecode($total_consumo),
                  'total_consumo_facturado' => NM_utf8_urldecode($total_consumo_facturado),
                  'total_consumo_pendiente' => NM_utf8_urldecode($total_consumo_pendiente),
                  'total_restaurante' => NM_utf8_urldecode($total_restaurante),
                  'fec_ing' => NM_utf8_urldecode($fec_ing),
                  'tipo_ingreso' => NM_utf8_urldecode($tipo_ingreso),
                  'valor_anti' => NM_utf8_urldecode($valor_anti),
                  'mix_efec' => NM_utf8_urldecode($mix_efec),
                  'medio_bco' => NM_utf8_urldecode($medio_bco),
                  'medio_ope' => NM_utf8_urldecode($medio_ope),
                  'recibo' => NM_utf8_urldecode($recibo),
                  'cta_banco' => NM_utf8_urldecode($cta_banco),
                  'boton_insertar_anticipo' => NM_utf8_urldecode($boton_insertar_anticipo),
                  'total_anticipos' => NM_utf8_urldecode($total_anticipos),
                  'cliente_factura' => NM_utf8_urldecode($cliente_factura),
                  'id' => NM_utf8_urldecode($id),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_url_saida' => NM_utf8_urldecode($nmgp_url_saida),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ancora' => NM_utf8_urldecode($nmgp_ancora),
                  'nmgp_num_form' => NM_utf8_urldecode($nmgp_num_form),
                  'nmgp_parms' => NM_utf8_urldecode($nmgp_parms),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_submit_form

    function ajax_form_hotel_checkin_mob_navigate_form($id, $nm_form_submit, $nmgp_opcao, $nmgp_ordem, $nmgp_arg_dyn_search, $script_case_init)
    {
        global $inicial_form_hotel_checkin_mob;
        //register_shutdown_function("form_hotel_checkin_mob_pack_ajax_response");
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_flag          = true;
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao         = 'navigate_form';
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param'] = array(
                  'id' => NM_utf8_urldecode($id),
                  'nm_form_submit' => NM_utf8_urldecode($nm_form_submit),
                  'nmgp_opcao' => NM_utf8_urldecode($nmgp_opcao),
                  'nmgp_ordem' => NM_utf8_urldecode($nmgp_ordem),
                  'nmgp_arg_dyn_search' => NM_utf8_urldecode($nmgp_arg_dyn_search),
                  'script_case_init' => NM_utf8_urldecode($script_case_init),
                  'buffer_output' => true,
                 );
        if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['buffer_output'])
        {
            ob_start();
        }
        $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->controle();
        exit;
    } // ajax_navigate_form


   function form_hotel_checkin_mob_pack_ajax_response()
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp = array();

      if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['empty_filter']))
      {
          $aResp['empty_filter'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['empty_filter'];
      }
      if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search']))
      {
          $aResp['dyn_search']['NM_Dynamic_Search'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['dyn_search']['NM_Dynamic_Search'];
      }
      if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str']))
      {
          $aResp['dyn_search']['id_dyn_search_cmd_str'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['dyn_search']['id_dyn_search_cmd_str'];
      }
      if ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['calendarReload'])
      {
         $aResp['result'] = 'CALENDARRELOAD';
      }
      elseif ('' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['autoComp'])
      {
         $aResp['result'] = 'AUTOCOMP';
      }
//mestre_detalhe
      elseif (!empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['newline']))
      {
         $aResp['result'] = 'NEWLINE';
         ob_end_clean();
      }
      elseif (!empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['tableRefresh']))
      {
         $aResp['result'] = 'TABLEREFRESH';
      }
//-----
      elseif (!empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['errList']))
      {
         $aResp['result'] = 'ERROR';
      }
      elseif (!empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fldList']))
      {
         $aResp['result'] = 'SET';
      }
      else
      {
         $aResp['result'] = 'OK';
      }
      if ('AUTOCOMP' == $aResp['result'])
      {
         $aResp = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['autoComp'];
      }
//mestre_detalhe
      elseif ('NEWLINE' == $aResp['result'])
      {
         $aResp = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['newline'];
      }
      else
//-----
      {
         $aResp['ajaxRequest'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_opcao;
         if ('CALENDARRELOAD' == $aResp['result'])
         {
            form_hotel_checkin_mob_pack_calendar_reload($aResp);
         }
         elseif ('ERROR' == $aResp['result'])
         {
            form_hotel_checkin_mob_pack_ajax_errors($aResp);
         }
         elseif ('SET' == $aResp['result'])
         {
            form_hotel_checkin_mob_pack_ajax_set_fields($aResp);
         }
         elseif ('TABLEREFRESH' == $aResp['result'])
         {
            form_hotel_checkin_mob_pack_ajax_set_fields($aResp);
            $aResp['tableRefresh'] = form_hotel_checkin_mob_pack_protect_string($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['tableRefresh']);
         }
         if ('OK' == $aResp['result'] || 'SET' == $aResp['result'])
         {
            form_hotel_checkin_mob_pack_ajax_ok($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['focus']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['focus'])
         {
            $aResp['setFocus'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['focus'];
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['closeLine']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['closeLine'])
         {
            $aResp['closeLine'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['closeLine'];
         }
         else
         {
            $aResp['closeLine'] = 'N';
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['clearUpload']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['clearUpload'])
         {
            $aResp['clearUpload'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['clearUpload'];
         }
         else
         {
            $aResp['clearUpload'] = 'N';
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['varList']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['varList']))
         {
            form_hotel_checkin_mob_pack_var_list($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['masterValue']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['masterValue'])
         {
            form_hotel_checkin_mob_pack_master_value($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxAlert']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxAlert'])
         {
            form_hotel_checkin_mob_pack_ajax_alert($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage'])
         {
            form_hotel_checkin_mob_pack_ajax_message($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxJavascript']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxJavascript'])
         {
            form_hotel_checkin_mob_pack_ajax_javascript($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir']))
         {
            form_hotel_checkin_mob_pack_ajax_redir($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redirExit']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redirExit']))
         {
            form_hotel_checkin_mob_pack_ajax_redir_exit($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['blockDisplay']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['blockDisplay']))
         {
            form_hotel_checkin_mob_pack_ajax_block_display($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fieldDisplay']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fieldDisplay']))
         {
            form_hotel_checkin_mob_pack_ajax_field_display($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplay']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplay']))
         {
            $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplay'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->nmgp_botoes;
            form_hotel_checkin_mob_pack_ajax_button_display($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplayVert']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplayVert']))
         {
            form_hotel_checkin_mob_pack_ajax_button_display_vert($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fieldLabel']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fieldLabel']))
         {
            form_hotel_checkin_mob_pack_ajax_field_label($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['readOnly']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['readOnly']))
         {
            form_hotel_checkin_mob_pack_ajax_readonly($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']))
         {
            form_hotel_checkin_mob_pack_ajax_nav_status($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navSummary']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navSummary']))
         {
            form_hotel_checkin_mob_pack_ajax_nav_Summary($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navPage']))
         {
            form_hotel_checkin_mob_pack_ajax_navPage($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['btnVars']) && !empty($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['btnVars']))
         {
            form_hotel_checkin_mob_pack_ajax_btn_vars($aResp);
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['quickSearchRes']) && $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['quickSearchRes'])
         {
            $aResp['quickSearchRes'] = 'Y';
         }
         else
         {
            $aResp['quickSearchRes'] = 'N';
         }
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['event_field']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['event_field'])
         {
            $aResp['eventField'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['event_field'];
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
   } // form_hotel_checkin_mob_pack_ajax_response

   function form_hotel_checkin_mob_pack_calendar_reload(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['calendarReload'] = 'OK';
   } // form_hotel_checkin_mob_pack_calendar_reload

   function form_hotel_checkin_mob_pack_ajax_errors(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['errList'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['errList'] as $sField => $aMsg)
      {
         if ('geral_form_hotel_checkin_mob' == $sField)
         {
             $aMsg = form_hotel_checkin_mob_pack_ajax_remove_erros($aMsg);
         }
         foreach ($aMsg as $sMsg)
         {
            $iNumLinha = (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['nmgp_refresh_row']) && 'geral_form_hotel_checkin_mob' != $sField)
                       ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
            $aResp['errList'][] = array('fldName'  => $sField,
                                        'msgText'  => form_hotel_checkin_mob_pack_protect_string(NM_charset_to_utf8($sMsg)),
                                        'numLinha' => $iNumLinha);
         }
      }
   } // form_hotel_checkin_mob_pack_ajax_errors

   function form_hotel_checkin_mob_pack_ajax_remove_erros($aErrors)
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
   } // form_hotel_checkin_mob_pack_ajax_remove_erros

   function form_hotel_checkin_mob_pack_ajax_ok(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $iNumLinha = (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      $aResp['msgDisplay'] = array('msgText'  => form_hotel_checkin_mob_pack_protect_string($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['msgDisplay']),
                                   'numLinha' => $iNumLinha);
   } // form_hotel_checkin_mob_pack_ajax_ok

   function form_hotel_checkin_mob_pack_ajax_set_fields(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $iNumLinha = (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['nmgp_refresh_row']))
                 ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['param']['nmgp_refresh_row'] : "";
      if ('' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['rsSize'])
      {
         $aResp['rsSize'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['rsSize'];
      }
      $aResp['fldList'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fldList'] as $sField => $aData)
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
            $aField['imgFile'] = form_hotel_checkin_mob_pack_protect_string($aData['imgFile']);
         }
         if (isset($aData['imgOrig']))
         {
            $aField['imgOrig'] = form_hotel_checkin_mob_pack_protect_string($aData['imgOrig']);
         }
         if (isset($aData['imgLink']))
         {
            $aField['imgLink'] = form_hotel_checkin_mob_pack_protect_string($aData['imgLink']);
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
            $aField['docLink'] = form_hotel_checkin_mob_pack_protect_string($aData['docLink']);
         }
         if (isset($aData['docIcon']))
         {
            $aField['docIcon'] = form_hotel_checkin_mob_pack_protect_string($aData['docIcon']);
         }
         if (isset($aData['docReadonly']))
         {
            $aField['docReadonly'] = form_hotel_checkin_mob_pack_protect_string($aData['docReadonly']);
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
            $aField['imgHtml'] = form_hotel_checkin_mob_pack_protect_string($aData['imgHtml']);
         }
         if (isset($aData['mulHtml']))
         {
            $aField['mulHtml'] = form_hotel_checkin_mob_pack_protect_string($aData['mulHtml']);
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
               $aValue['label'] = form_hotel_checkin_mob_pack_protect_string($aData['labList'][$iIndex]);
            }
            $aValue['value']     = ('_autocomp' != substr($sField, -9)) ? form_hotel_checkin_mob_pack_protect_string($sValue) : $sValue;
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
                     $aField['optList'][] = array('value' => form_hotel_checkin_mob_pack_protect_string($sOpt),
                                                  'label' => form_hotel_checkin_mob_pack_protect_string($sLabel));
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
   } // form_hotel_checkin_mob_pack_ajax_set_fields

   function form_hotel_checkin_mob_pack_ajax_redir(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aInfo              = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session', 'h_modal', 'w_modal');
      $aResp['redirInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir'][$sTag]))
         {
            $aResp['redirInfo'][$sTag] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redir'][$sTag];
         }
      }
   } // form_hotel_checkin_mob_pack_ajax_redir

   function form_hotel_checkin_mob_pack_ajax_redir_exit(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aInfo                  = array('metodo', 'action', 'target', 'nmgp_parms', 'nmgp_outra_jan', 'nmgp_url_saida', 'script_case_init', 'script_case_session');
      $aResp['redirExitInfo'] = array();
      foreach ($aInfo as $sTag)
      {
         if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redirExit'][$sTag]))
         {
            $aResp['redirExitInfo'][$sTag] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['redirExit'][$sTag];
         }
      }
   } // form_hotel_checkin_mob_pack_ajax_redir_exit

   function form_hotel_checkin_mob_pack_var_list(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['varList'] as $varData)
      {
         $aResp['varList'][] = array('index' => key($varData),
                                      'value' => current($varData));
      }
   } // form_hotel_checkin_mob_pack_var_list

   function form_hotel_checkin_mob_pack_master_value(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['masterValue'] as $sIndex => $sValue)
      {
         $aResp['masterValue'][] = array('index' => $sIndex,
                                         'value' => $sValue);
      }
   } // form_hotel_checkin_mob_pack_master_value

   function form_hotel_checkin_mob_pack_ajax_alert(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['ajaxAlert'] = array('message' => $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxAlert']['message'], 'params' =>  $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxAlert']['params']);
   } // form_hotel_checkin_mob_pack_ajax_alert

   function form_hotel_checkin_mob_pack_ajax_message(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['ajaxMessage'] = array('message'      => form_hotel_checkin_mob_pack_protect_string($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['message']),
                                    'title'        => form_hotel_checkin_mob_pack_protect_string($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['title']),
                                    'modal'        => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['modal'])        ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['modal']        : 'N',
                                    'timeout'      => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['timeout'])      ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['timeout']      : '',
                                    'button'       => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['button'])       ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['button']       : '',
                                    'button_label' => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['button_label']) ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['button_label'] : 'Ok',
                                    'top'          => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['top'])          ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['top']          : '',
                                    'left'         => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['left'])         ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['left']         : '',
                                    'width'        => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['width'])        ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['width']        : '',
                                    'height'       => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['height'])       ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['height']       : '',
                                    'redir'        => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['redir'])        ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['redir']        : '',
                                    'show_close'   => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['show_close'])   ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['show_close']   : 'Y',
                                    'body_icon'    => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['body_icon'])    ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['body_icon']    : 'Y',
                                    'toast'        => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['toast'])        ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['toast']        : 'N',
                                    'toast_pos'    => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['toast_pos'])    ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['toast_pos']    : '',
                                    'type'         => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['type'])         ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['type']         : '',
                                    'redir_target' => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['redir_target']) ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['redir_target'] : '',
                                    'redir_par'    => isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['redir_par'])    ? $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxMessage']['redir_par']    : '');
   } // form_hotel_checkin_mob_pack_ajax_message

   function form_hotel_checkin_mob_pack_ajax_javascript(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['ajaxJavascript'] as $aJsFunc)
      {
         $aResp['ajaxJavascript'][] = $aJsFunc;
      }
   } // form_hotel_checkin_mob_pack_ajax_javascript

   function form_hotel_checkin_mob_pack_ajax_block_display(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['blockDisplay'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['blockDisplay'] as $sBlockName => $sBlockStatus)
      {
        $aResp['blockDisplay'][] = array($sBlockName, $sBlockStatus);
      }
   } // form_hotel_checkin_mob_pack_ajax_block_display

   function form_hotel_checkin_mob_pack_ajax_field_display(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['fieldDisplay'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fieldDisplay'] as $sFieldName => $sFieldStatus)
      {
        $aResp['fieldDisplay'][] = array($sFieldName, $sFieldStatus);
      }
   } // form_hotel_checkin_mob_pack_ajax_field_display

   function form_hotel_checkin_mob_pack_ajax_button_display(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['buttonDisplay'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplay'] as $sButtonName => $sButtonStatus)
      {
        $aResp['buttonDisplay'][] = array($sButtonName, $sButtonStatus);
      }
   } // form_hotel_checkin_mob_pack_ajax_button_display

   function form_hotel_checkin_mob_pack_ajax_button_display_vert(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['buttonDisplayVert'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['buttonDisplayVert'] as $aButtonData)
      {
        $aResp['buttonDisplayVert'][] = $aButtonData;
      }
   } // form_hotel_checkin_mob_pack_ajax_button_display

   function form_hotel_checkin_mob_pack_ajax_field_label(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['fieldLabel'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['fieldLabel'] as $sFieldName => $sFieldLabel)
      {
        $aResp['fieldLabel'][] = array($sFieldName, form_hotel_checkin_mob_pack_protect_string($sFieldLabel));
      }
   } // form_hotel_checkin_mob_pack_ajax_field_label

   function form_hotel_checkin_mob_pack_ajax_readonly(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['readOnly'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['readOnly'] as $sFieldName => $sFieldStatus)
      {
        $aResp['readOnly'][] = array($sFieldName, $sFieldStatus);
      }
   } // form_hotel_checkin_mob_pack_ajax_readonly

   function form_hotel_checkin_mob_pack_ajax_nav_status(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['navStatus'] = array();
      if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']['ret']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']['ret'])
      {
         $aResp['navStatus']['ret'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']['ret'];
      }
      if (isset($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']['ava']) && '' != $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']['ava'])
      {
         $aResp['navStatus']['ava'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navStatus']['ava'];
      }
   } // form_hotel_checkin_mob_pack_ajax_nav_status

   function form_hotel_checkin_mob_pack_ajax_nav_Summary(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['navSummary'] = array();
      $aResp['navSummary']['reg_ini'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navSummary']['reg_ini'];
      $aResp['navSummary']['reg_qtd'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navSummary']['reg_qtd'];
      $aResp['navSummary']['reg_tot'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navSummary']['reg_tot'];
   } // form_hotel_checkin_mob_pack_ajax_nav_Summary

   function form_hotel_checkin_mob_pack_ajax_navPage(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['navPage'] = $inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['navPage'];
   } // form_hotel_checkin_mob_pack_ajax_navPage


   function form_hotel_checkin_mob_pack_ajax_btn_vars(&$aResp)
   {
      global $inicial_form_hotel_checkin_mob;
      $aResp['btnVars'] = array();
      foreach ($inicial_form_hotel_checkin_mob->contr_form_hotel_checkin_mob->NM_ajax_info['btnVars'] as $sBtnName => $sBtnValue)
      {
        $aResp['btnVars'][] = array($sBtnName, form_hotel_checkin_mob_pack_protect_string($sBtnValue));
      }
   } // form_hotel_checkin_mob_pack_ajax_btn_vars

   function form_hotel_checkin_mob_pack_protect_string($sString)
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
   } // form_hotel_checkin_mob_pack_protect_string
?>

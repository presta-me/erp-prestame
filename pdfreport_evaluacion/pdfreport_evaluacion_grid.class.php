<?php
class pdfreport_evaluacion_grid
{
   var $Ini;
   var $Erro;
   var $Pdf;
   var $Db;
   var $rs_grid;
   var $nm_grid_sem_reg;
   var $SC_seq_register;
   var $nm_location;
   var $nm_data;
   var $nm_cod_barra;
   var $sc_proc_grid; 
   var $nmgp_botoes = array();
   var $Campos_Mens_erro;
   var $NM_raiz_img; 
   var $Font_ttf; 
   var $id_t = array();
   var $id_curso = array();
   var $pregunta_no = array();
   var $texto = array();
   var $opcion_1 = array();
   var $opcion_2 = array();
   var $opcion_3 = array();
   var $opcion_4 = array();
   var $respuesta = array();
   var $tipopregunta = array();
   var $autor = array();
   var $evalnum = array();
//--- 
 function monta_grid($linhas = 0)
 {

   clearstatcache();
   $this->inicializa();
   $this->grid();
 }
//--- 
 function inicializa()
 {
   global $nm_saida, 
   $rec, $nmgp_chave, $nmgp_opcao, $nmgp_ordem, $nmgp_chave_det, 
   $nmgp_quant_linhas, $nmgp_quant_colunas, $nmgp_url_saida, $nmgp_parms;
//
   $this->nm_data = new nm_data("es");
   include_once("../_lib/lib/php/nm_font_tcpdf.php");
   $this->default_font = '';
   $this->default_font_sr  = '';
   $this->default_style    = '';
   $this->default_style_sr = 'B';
   $Tp_papel = "LETTER";
   $old_dir = getcwd();
   $File_font_ttf     = "";
   $temp_font_ttf     = "";
   $this->Font_ttf    = false;
   $this->Font_ttf_sr = false;
   if (empty($this->default_font) && isset($arr_font_tcpdf[$this->Ini->str_lang]))
   {
       $this->default_font = $arr_font_tcpdf[$this->Ini->str_lang];
   }
   elseif (empty($this->default_font))
   {
       $this->default_font = "Times";
   }
   if (empty($this->default_font_sr) && isset($arr_font_tcpdf[$this->Ini->str_lang]))
   {
       $this->default_font_sr = $arr_font_tcpdf[$this->Ini->str_lang];
   }
   elseif (empty($this->default_font_sr))
   {
       $this->default_font_sr = "Times";
   }
   $_SESSION['scriptcase']['pdfreport_evaluacion']['default_font'] = $this->default_font;
   chdir($this->Ini->path_third . "/tcpdf/");
   include_once("tcpdf.php");
   chdir($old_dir);
   $this->Pdf = new TCPDF('P', 'mm', $Tp_papel, true, 'UTF-8', false);
   $this->Pdf->setPrintHeader(false);
   $this->Pdf->setPrintFooter(false);
   if (!empty($File_font_ttf))
   {
       $this->Pdf->addTTFfont($File_font_ttf, "", "", 32, $_SESSION['scriptcase']['dir_temp'] . "/");
   }
   $this->Pdf->SetDisplayMode('real');
   $this->aba_iframe = false;
   if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
   {
       foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
       {
           if (in_array("pdfreport_evaluacion", $apls_aba))
           {
               $this->aba_iframe = true;
               break;
           }
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
   {
       $this->aba_iframe = true;
   }
   $this->nmgp_botoes['exit'] = "on";
   $this->sc_proc_grid = false; 
   $this->NM_raiz_img = $this->Ini->root;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
   $this->nm_where_dinamico = "";
   $this->nm_grid_colunas = 0;
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['campos_busca']))
   { 
       $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['campos_busca'];
       if ($_SESSION['scriptcase']['charset'] != "UTF-8")
       {
           $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
       }
       $this->id_t[0] = $Busca_temp['id_t']; 
       $tmp_pos = strpos($this->id_t[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->id_t[0]))
       {
           $this->id_t[0] = substr($this->id_t[0], 0, $tmp_pos);
       }
       $id_t_2 = $Busca_temp['id_t_input_2']; 
       $this->id_t_2 = $Busca_temp['id_t_input_2']; 
       $this->id_curso[0] = $Busca_temp['id_curso']; 
       $tmp_pos = strpos($this->id_curso[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->id_curso[0]))
       {
           $this->id_curso[0] = substr($this->id_curso[0], 0, $tmp_pos);
       }
       $id_curso_2 = $Busca_temp['id_curso_input_2']; 
       $this->id_curso_2 = $Busca_temp['id_curso_input_2']; 
       $this->pregunta_no[0] = $Busca_temp['pregunta_no']; 
       $tmp_pos = strpos($this->pregunta_no[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->pregunta_no[0]))
       {
           $this->pregunta_no[0] = substr($this->pregunta_no[0], 0, $tmp_pos);
       }
       $pregunta_no_2 = $Busca_temp['pregunta_no_input_2']; 
       $this->pregunta_no_2 = $Busca_temp['pregunta_no_input_2']; 
       $this->texto[0] = $Busca_temp['texto']; 
       $tmp_pos = strpos($this->texto[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->texto[0]))
       {
           $this->texto[0] = substr($this->texto[0], 0, $tmp_pos);
       }
       $this->evalnum[0] = $Busca_temp['evalnum']; 
       $tmp_pos = strpos($this->evalnum[0], "##@@");
       if ($tmp_pos !== false && !is_array($this->evalnum[0]))
       {
           $this->evalnum[0] = substr($this->evalnum[0], 0, $tmp_pos);
       }
       $evalnum_2 = $Busca_temp['evalnum_input_2']; 
       $this->evalnum_2 = $Busca_temp['evalnum_input_2']; 
   } 
   $this->nm_field_dinamico = array();
   $this->nm_order_dinamico = array();
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_filtro'];
   $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
   $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
   $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
   $_SESSION['scriptcase']['contr_link_emb'] = $this->nm_location;
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['qt_col_grid'] = 1 ;  
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['cols']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['cols']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['qt_col_grid'] = $_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['cols'];  
       unset($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['cols']);
   }
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_select']))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_select'] = array(); 
   } 
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_quebra']))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_grid'] = "" ; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_ant']  = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_desc'] = "" ; 
   }   
   if (!empty($nmgp_parms) && $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['opcao'] != "pdf")   
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['opcao'] = "igual";
       $rec = "ini";
   }
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig']) || $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['prim_cons'] || !empty($nmgp_parms))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['prim_cons'] = false;  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'] = "";  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq']        = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_ant']    = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['cond_pesq']         = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_filtro'] = "";
   }   
   if  (!empty($this->nm_where_dinamico)) 
   {   
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'] .= $this->nm_where_dinamico;
   }   
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_filtro'];
//
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['tot_geral'][1])) 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['sc_total'] = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['tot_geral'][1] ;  
   }
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'];  
//----- 
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
   { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
   { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
   } 
   else 
   { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
   } 
   $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq']; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_grid'])) 
   { 
       $nmgp_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['ordem_desc']; 
   } 
   if (!empty($campos_order_select)) 
   { 
       if (!empty($nmgp_order_by)) 
       { 
          $nmgp_order_by .= ", " . $campos_order_select; 
       } 
       else 
       { 
          $nmgp_order_by = " order by $campos_order_select"; 
       } 
   } 
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['order_grid'] = $nmgp_order_by;
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
   $this->rs_grid = $this->Db->Execute($nmgp_select) ; 
   if ($this->rs_grid === false && !$this->rs_grid->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
   { 
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit ; 
   }  
   if ($this->rs_grid->EOF || ($this->rs_grid === false && $GLOBALS["NM_ERRO_IBASE"] == 1)) 
   { 
       $this->nm_grid_sem_reg = $this->Ini->Nm_lang['lang_errm_empt']; 
   }  
// 
 }  
// 
 function Pdf_init()
 {
     if ($_SESSION['scriptcase']['reg_conf']['css_dir'] == "RTL")
     {
         $this->Pdf->setRTL(true);
     }
     $this->Pdf->setHeaderMargin(0);
     $this->Pdf->setFooterMargin(0);
     if ($this->Font_ttf)
     {
         $this->Pdf->SetFont($this->default_font, $this->default_style, 12, $this->def_TTF);
     }
     else
     {
         $this->Pdf->SetFont($this->default_font, $this->default_style, 12);
     }
     $this->Pdf->SetTextColor(0, 0, 0);
 }
// 
//----- 
 function grid($linhas = 0)
 {
    global 
           $nm_saida, $nm_url_saida;
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['id_t'] = "Id T";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['id_curso'] = "Id Curso";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['pregunta_no'] = "Pregunta No";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['texto'] = "Texto";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['opcion_1'] = "Opcion 1";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['opcion_2'] = "Opcion 2";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['opcion_3'] = "Opcion 3";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['opcion_4'] = "Opcion 4";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['respuesta'] = "Respuesta";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['tipopregunta'] = "Tipopregunta";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['autor'] = "Autor";
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['labels']['evalnum'] = "Evalnum";
   $HTTP_REFERER = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : ""; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['seq_dir'] = 0; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['sub_dir'] = array(); 
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_filtro'];
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['lig_edit']) && $_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['lig_edit'] != '')
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['mostra_edit'] = $_SESSION['scriptcase']['sc_apl_conf']['pdfreport_evaluacion']['lig_edit'];
   }
   if (!empty($this->nm_grid_sem_reg))
   {
       $this->Pdf_init();
       $this->Pdf->AddPage();
       if ($this->Font_ttf_sr)
       {
           $this->Pdf->SetFont($this->default_font_sr, 'B', 12, $this->def_TTF);
       }
       else
       {
           $this->Pdf->SetFont($this->default_font_sr, 'B', 12);
       }
       $this->Pdf->SetTextColor(0, 0, 0);
       $this->Pdf->Text(10, 10, html_entity_decode($this->nm_grid_sem_reg, ENT_COMPAT, $_SESSION['scriptcase']['charset']));
       $this->Pdf->Output($this->Ini->root . $this->Ini->nm_path_pdf, 'F');
       return;
   }
// 
   $Init_Pdf = true;
   $this->SC_seq_register = 0; 
   while (!$this->rs_grid->EOF) 
   {  
      $this->nm_grid_colunas = 0; 
      $nm_quant_linhas = 0;
      $this->Pdf->setImageScale(1.33);
      $this->Pdf->AddPage();
      $this->Pdf_init();
      while (!$this->rs_grid->EOF && $nm_quant_linhas < $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['qt_col_grid']) 
      {  
          $this->sc_proc_grid = true;
          $this->SC_seq_register++; 
          $this->id_t[$this->nm_grid_colunas] = $this->rs_grid->fields[0] ;  
          $this->id_t[$this->nm_grid_colunas] = (string)$this->id_t[$this->nm_grid_colunas];
          $this->id_curso[$this->nm_grid_colunas] = $this->rs_grid->fields[1] ;  
          $this->id_curso[$this->nm_grid_colunas] = (string)$this->id_curso[$this->nm_grid_colunas];
          $this->pregunta_no[$this->nm_grid_colunas] = $this->rs_grid->fields[2] ;  
          $this->pregunta_no[$this->nm_grid_colunas] = (string)$this->pregunta_no[$this->nm_grid_colunas];
          $this->texto[$this->nm_grid_colunas] = $this->rs_grid->fields[3] ;  
          $this->opcion_1[$this->nm_grid_colunas] = $this->rs_grid->fields[4] ;  
          $this->opcion_2[$this->nm_grid_colunas] = $this->rs_grid->fields[5] ;  
          $this->opcion_3[$this->nm_grid_colunas] = $this->rs_grid->fields[6] ;  
          $this->opcion_4[$this->nm_grid_colunas] = $this->rs_grid->fields[7] ;  
          $this->respuesta[$this->nm_grid_colunas] = $this->rs_grid->fields[8] ;  
          $this->tipopregunta[$this->nm_grid_colunas] = $this->rs_grid->fields[9] ;  
          $this->tipopregunta[$this->nm_grid_colunas] = (string)$this->tipopregunta[$this->nm_grid_colunas];
          $this->autor[$this->nm_grid_colunas] = $this->rs_grid->fields[10] ;  
          $this->evalnum[$this->nm_grid_colunas] = $this->rs_grid->fields[11] ;  
          $this->evalnum[$this->nm_grid_colunas] = (string)$this->evalnum[$this->nm_grid_colunas];
          $this->id_t[$this->nm_grid_colunas] = sc_strip_script($this->id_t[$this->nm_grid_colunas]);
          if ($this->id_t[$this->nm_grid_colunas] === "") 
          { 
              $this->id_t[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->id_t[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->id_t[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->id_t[$this->nm_grid_colunas]);
          $this->id_curso[$this->nm_grid_colunas] = sc_strip_script($this->id_curso[$this->nm_grid_colunas]);
          if ($this->id_curso[$this->nm_grid_colunas] === "") 
          { 
              $this->id_curso[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->id_curso[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->id_curso[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->id_curso[$this->nm_grid_colunas]);
          $this->pregunta_no[$this->nm_grid_colunas] = sc_strip_script($this->pregunta_no[$this->nm_grid_colunas]);
          if ($this->pregunta_no[$this->nm_grid_colunas] === "") 
          { 
              $this->pregunta_no[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->pregunta_no[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->pregunta_no[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->pregunta_no[$this->nm_grid_colunas]);
          $this->texto[$this->nm_grid_colunas] = sc_strip_script($this->texto[$this->nm_grid_colunas]);
          if ($this->texto[$this->nm_grid_colunas] === "") 
          { 
              $this->texto[$this->nm_grid_colunas] = "" ;  
          } 
          $this->texto[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->texto[$this->nm_grid_colunas]);
          $this->opcion_1[$this->nm_grid_colunas] = sc_strip_script($this->opcion_1[$this->nm_grid_colunas]);
          if ($this->opcion_1[$this->nm_grid_colunas] === "") 
          { 
              $this->opcion_1[$this->nm_grid_colunas] = "" ;  
          } 
          $this->opcion_1[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->opcion_1[$this->nm_grid_colunas]);
          $this->opcion_2[$this->nm_grid_colunas] = sc_strip_script($this->opcion_2[$this->nm_grid_colunas]);
          if ($this->opcion_2[$this->nm_grid_colunas] === "") 
          { 
              $this->opcion_2[$this->nm_grid_colunas] = "" ;  
          } 
          $this->opcion_2[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->opcion_2[$this->nm_grid_colunas]);
          $this->opcion_3[$this->nm_grid_colunas] = sc_strip_script($this->opcion_3[$this->nm_grid_colunas]);
          if ($this->opcion_3[$this->nm_grid_colunas] === "") 
          { 
              $this->opcion_3[$this->nm_grid_colunas] = "" ;  
          } 
          $this->opcion_3[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->opcion_3[$this->nm_grid_colunas]);
          $this->opcion_4[$this->nm_grid_colunas] = sc_strip_script($this->opcion_4[$this->nm_grid_colunas]);
          if ($this->opcion_4[$this->nm_grid_colunas] === "") 
          { 
              $this->opcion_4[$this->nm_grid_colunas] = "" ;  
          } 
          $this->opcion_4[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->opcion_4[$this->nm_grid_colunas]);
          $this->respuesta[$this->nm_grid_colunas] = sc_strip_script($this->respuesta[$this->nm_grid_colunas]);
          if ($this->respuesta[$this->nm_grid_colunas] === "") 
          { 
              $this->respuesta[$this->nm_grid_colunas] = "" ;  
          } 
          $this->respuesta[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->respuesta[$this->nm_grid_colunas]);
          $this->tipopregunta[$this->nm_grid_colunas] = sc_strip_script($this->tipopregunta[$this->nm_grid_colunas]);
          if ($this->tipopregunta[$this->nm_grid_colunas] === "") 
          { 
              $this->tipopregunta[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->tipopregunta[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->tipopregunta[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->tipopregunta[$this->nm_grid_colunas]);
          $this->autor[$this->nm_grid_colunas] = sc_strip_script($this->autor[$this->nm_grid_colunas]);
          if ($this->autor[$this->nm_grid_colunas] === "") 
          { 
              $this->autor[$this->nm_grid_colunas] = "" ;  
          } 
          $this->autor[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->autor[$this->nm_grid_colunas]);
          $this->evalnum[$this->nm_grid_colunas] = sc_strip_script($this->evalnum[$this->nm_grid_colunas]);
          if ($this->evalnum[$this->nm_grid_colunas] === "") 
          { 
              $this->evalnum[$this->nm_grid_colunas] = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($this->evalnum[$this->nm_grid_colunas], $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $this->evalnum[$this->nm_grid_colunas] = $this->SC_conv_utf8($this->evalnum[$this->nm_grid_colunas]);
            $cell_id_t = array('posx' => 10, 'posy' => 10, 'data' => $this->id_t[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_id_curso = array('posx' => 10, 'posy' => 20, 'data' => $this->id_curso[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_pregunta_no = array('posx' => 10, 'posy' => 30, 'data' => $this->pregunta_no[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_texto = array('posx' => 10, 'posy' => 40, 'data' => $this->texto[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_opcion_1 = array('posx' => 10, 'posy' => 50, 'data' => $this->opcion_1[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_opcion_2 = array('posx' => 10, 'posy' => 60, 'data' => $this->opcion_2[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_opcion_3 = array('posx' => 10, 'posy' => 70, 'data' => $this->opcion_3[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_opcion_4 = array('posx' => 10, 'posy' => 80, 'data' => $this->opcion_4[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_respuesta = array('posx' => 10, 'posy' => 90, 'data' => $this->respuesta[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_tipopregunta = array('posx' => 10, 'posy' => 100, 'data' => $this->tipopregunta[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_autor = array('posx' => 10, 'posy' => 110, 'data' => $this->autor[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);
            $cell_evalnum = array('posx' => 10, 'posy' => 120, 'data' => $this->evalnum[$this->nm_grid_colunas], 'width'      => 0, 'align'      => 'L', 'font_type'  => $this->default_font, 'font_size'  => 12, 'color_r'    => '0', 'color_g'    => '0', 'color_b'    => '0', 'font_style' => $this->default_style);


            $this->Pdf->SetFont($cell_id_t['font_type'], $cell_id_t['font_style'], $cell_id_t['font_size']);
            $this->pdf_text_color($cell_id_t['data'], $cell_id_t['color_r'], $cell_id_t['color_g'], $cell_id_t['color_b']);
            if (!empty($cell_id_t['posx']) && !empty($cell_id_t['posy']))
            {
                $this->Pdf->SetXY($cell_id_t['posx'], $cell_id_t['posy']);
            }
            elseif (!empty($cell_id_t['posx']))
            {
                $this->Pdf->SetX($cell_id_t['posx']);
            }
            elseif (!empty($cell_id_t['posy']))
            {
                $this->Pdf->SetY($cell_id_t['posy']);
            }
            $this->Pdf->Cell($cell_id_t['width'], 0, $cell_id_t['data'], 0, 0, $cell_id_t['align']);

            $this->Pdf->SetFont($cell_id_curso['font_type'], $cell_id_curso['font_style'], $cell_id_curso['font_size']);
            $this->pdf_text_color($cell_id_curso['data'], $cell_id_curso['color_r'], $cell_id_curso['color_g'], $cell_id_curso['color_b']);
            if (!empty($cell_id_curso['posx']) && !empty($cell_id_curso['posy']))
            {
                $this->Pdf->SetXY($cell_id_curso['posx'], $cell_id_curso['posy']);
            }
            elseif (!empty($cell_id_curso['posx']))
            {
                $this->Pdf->SetX($cell_id_curso['posx']);
            }
            elseif (!empty($cell_id_curso['posy']))
            {
                $this->Pdf->SetY($cell_id_curso['posy']);
            }
            $this->Pdf->Cell($cell_id_curso['width'], 0, $cell_id_curso['data'], 0, 0, $cell_id_curso['align']);

            $this->Pdf->SetFont($cell_pregunta_no['font_type'], $cell_pregunta_no['font_style'], $cell_pregunta_no['font_size']);
            $this->pdf_text_color($cell_pregunta_no['data'], $cell_pregunta_no['color_r'], $cell_pregunta_no['color_g'], $cell_pregunta_no['color_b']);
            if (!empty($cell_pregunta_no['posx']) && !empty($cell_pregunta_no['posy']))
            {
                $this->Pdf->SetXY($cell_pregunta_no['posx'], $cell_pregunta_no['posy']);
            }
            elseif (!empty($cell_pregunta_no['posx']))
            {
                $this->Pdf->SetX($cell_pregunta_no['posx']);
            }
            elseif (!empty($cell_pregunta_no['posy']))
            {
                $this->Pdf->SetY($cell_pregunta_no['posy']);
            }
            $this->Pdf->Cell($cell_pregunta_no['width'], 0, $cell_pregunta_no['data'], 0, 0, $cell_pregunta_no['align']);

            $this->Pdf->SetFont($cell_texto['font_type'], $cell_texto['font_style'], $cell_texto['font_size']);
            $this->Pdf->SetTextColor($cell_texto['color_r'], $cell_texto['color_g'], $cell_texto['color_b']);
            if (!empty($cell_texto['posx']) && !empty($cell_texto['posy']))
            {
                $this->Pdf->SetXY($cell_texto['posx'], $cell_texto['posy']);
            }
            elseif (!empty($cell_texto['posx']))
            {
                $this->Pdf->SetX($cell_texto['posx']);
            }
            elseif (!empty($cell_texto['posy']))
            {
                $this->Pdf->SetY($cell_texto['posy']);
            }
            $NM_partes_val = explode("<br>", $cell_texto['data']);
            $PosX = $this->Pdf->GetX();
            $Incre = false;
            foreach ($NM_partes_val as $Lines)
            {
                if ($Incre)
                {
                    $this->Pdf->Ln(12);
                }
                $this->Pdf->SetX($PosX);
                $this->Pdf->Cell($cell_texto['width'], 0, trim($Lines), 0, 0, $cell_texto['align']);
                $Incre = true;
            }
            $this->Pdf->SetFont($cell_opcion_1['font_type'], $cell_opcion_1['font_style'], $cell_opcion_1['font_size']);
            $this->Pdf->SetTextColor($cell_opcion_1['color_r'], $cell_opcion_1['color_g'], $cell_opcion_1['color_b']);
            if (!empty($cell_opcion_1['posx']) && !empty($cell_opcion_1['posy']))
            {
                $this->Pdf->SetXY($cell_opcion_1['posx'], $cell_opcion_1['posy']);
            }
            elseif (!empty($cell_opcion_1['posx']))
            {
                $this->Pdf->SetX($cell_opcion_1['posx']);
            }
            elseif (!empty($cell_opcion_1['posy']))
            {
                $this->Pdf->SetY($cell_opcion_1['posy']);
            }
            $NM_partes_val = explode("<br>", $cell_opcion_1['data']);
            $PosX = $this->Pdf->GetX();
            $Incre = false;
            foreach ($NM_partes_val as $Lines)
            {
                if ($Incre)
                {
                    $this->Pdf->Ln(12);
                }
                $this->Pdf->SetX($PosX);
                $this->Pdf->Cell($cell_opcion_1['width'], 0, trim($Lines), 0, 0, $cell_opcion_1['align']);
                $Incre = true;
            }
            $this->Pdf->SetFont($cell_opcion_2['font_type'], $cell_opcion_2['font_style'], $cell_opcion_2['font_size']);
            $this->Pdf->SetTextColor($cell_opcion_2['color_r'], $cell_opcion_2['color_g'], $cell_opcion_2['color_b']);
            if (!empty($cell_opcion_2['posx']) && !empty($cell_opcion_2['posy']))
            {
                $this->Pdf->SetXY($cell_opcion_2['posx'], $cell_opcion_2['posy']);
            }
            elseif (!empty($cell_opcion_2['posx']))
            {
                $this->Pdf->SetX($cell_opcion_2['posx']);
            }
            elseif (!empty($cell_opcion_2['posy']))
            {
                $this->Pdf->SetY($cell_opcion_2['posy']);
            }
            $NM_partes_val = explode("<br>", $cell_opcion_2['data']);
            $PosX = $this->Pdf->GetX();
            $Incre = false;
            foreach ($NM_partes_val as $Lines)
            {
                if ($Incre)
                {
                    $this->Pdf->Ln(12);
                }
                $this->Pdf->SetX($PosX);
                $this->Pdf->Cell($cell_opcion_2['width'], 0, trim($Lines), 0, 0, $cell_opcion_2['align']);
                $Incre = true;
            }
            $this->Pdf->SetFont($cell_opcion_3['font_type'], $cell_opcion_3['font_style'], $cell_opcion_3['font_size']);
            $this->Pdf->SetTextColor($cell_opcion_3['color_r'], $cell_opcion_3['color_g'], $cell_opcion_3['color_b']);
            if (!empty($cell_opcion_3['posx']) && !empty($cell_opcion_3['posy']))
            {
                $this->Pdf->SetXY($cell_opcion_3['posx'], $cell_opcion_3['posy']);
            }
            elseif (!empty($cell_opcion_3['posx']))
            {
                $this->Pdf->SetX($cell_opcion_3['posx']);
            }
            elseif (!empty($cell_opcion_3['posy']))
            {
                $this->Pdf->SetY($cell_opcion_3['posy']);
            }
            $NM_partes_val = explode("<br>", $cell_opcion_3['data']);
            $PosX = $this->Pdf->GetX();
            $Incre = false;
            foreach ($NM_partes_val as $Lines)
            {
                if ($Incre)
                {
                    $this->Pdf->Ln(12);
                }
                $this->Pdf->SetX($PosX);
                $this->Pdf->Cell($cell_opcion_3['width'], 0, trim($Lines), 0, 0, $cell_opcion_3['align']);
                $Incre = true;
            }
            $this->Pdf->SetFont($cell_opcion_4['font_type'], $cell_opcion_4['font_style'], $cell_opcion_4['font_size']);
            $this->Pdf->SetTextColor($cell_opcion_4['color_r'], $cell_opcion_4['color_g'], $cell_opcion_4['color_b']);
            if (!empty($cell_opcion_4['posx']) && !empty($cell_opcion_4['posy']))
            {
                $this->Pdf->SetXY($cell_opcion_4['posx'], $cell_opcion_4['posy']);
            }
            elseif (!empty($cell_opcion_4['posx']))
            {
                $this->Pdf->SetX($cell_opcion_4['posx']);
            }
            elseif (!empty($cell_opcion_4['posy']))
            {
                $this->Pdf->SetY($cell_opcion_4['posy']);
            }
            $NM_partes_val = explode("<br>", $cell_opcion_4['data']);
            $PosX = $this->Pdf->GetX();
            $Incre = false;
            foreach ($NM_partes_val as $Lines)
            {
                if ($Incre)
                {
                    $this->Pdf->Ln(12);
                }
                $this->Pdf->SetX($PosX);
                $this->Pdf->Cell($cell_opcion_4['width'], 0, trim($Lines), 0, 0, $cell_opcion_4['align']);
                $Incre = true;
            }

            $this->Pdf->SetFont($cell_respuesta['font_type'], $cell_respuesta['font_style'], $cell_respuesta['font_size']);
            $this->pdf_text_color($cell_respuesta['data'], $cell_respuesta['color_r'], $cell_respuesta['color_g'], $cell_respuesta['color_b']);
            if (!empty($cell_respuesta['posx']) && !empty($cell_respuesta['posy']))
            {
                $this->Pdf->SetXY($cell_respuesta['posx'], $cell_respuesta['posy']);
            }
            elseif (!empty($cell_respuesta['posx']))
            {
                $this->Pdf->SetX($cell_respuesta['posx']);
            }
            elseif (!empty($cell_respuesta['posy']))
            {
                $this->Pdf->SetY($cell_respuesta['posy']);
            }
            $this->Pdf->Cell($cell_respuesta['width'], 0, $cell_respuesta['data'], 0, 0, $cell_respuesta['align']);

            $this->Pdf->SetFont($cell_tipopregunta['font_type'], $cell_tipopregunta['font_style'], $cell_tipopregunta['font_size']);
            $this->pdf_text_color($cell_tipopregunta['data'], $cell_tipopregunta['color_r'], $cell_tipopregunta['color_g'], $cell_tipopregunta['color_b']);
            if (!empty($cell_tipopregunta['posx']) && !empty($cell_tipopregunta['posy']))
            {
                $this->Pdf->SetXY($cell_tipopregunta['posx'], $cell_tipopregunta['posy']);
            }
            elseif (!empty($cell_tipopregunta['posx']))
            {
                $this->Pdf->SetX($cell_tipopregunta['posx']);
            }
            elseif (!empty($cell_tipopregunta['posy']))
            {
                $this->Pdf->SetY($cell_tipopregunta['posy']);
            }
            $this->Pdf->Cell($cell_tipopregunta['width'], 0, $cell_tipopregunta['data'], 0, 0, $cell_tipopregunta['align']);

            $this->Pdf->SetFont($cell_autor['font_type'], $cell_autor['font_style'], $cell_autor['font_size']);
            $this->pdf_text_color($cell_autor['data'], $cell_autor['color_r'], $cell_autor['color_g'], $cell_autor['color_b']);
            if (!empty($cell_autor['posx']) && !empty($cell_autor['posy']))
            {
                $this->Pdf->SetXY($cell_autor['posx'], $cell_autor['posy']);
            }
            elseif (!empty($cell_autor['posx']))
            {
                $this->Pdf->SetX($cell_autor['posx']);
            }
            elseif (!empty($cell_autor['posy']))
            {
                $this->Pdf->SetY($cell_autor['posy']);
            }
            $this->Pdf->Cell($cell_autor['width'], 0, $cell_autor['data'], 0, 0, $cell_autor['align']);

            $this->Pdf->SetFont($cell_evalnum['font_type'], $cell_evalnum['font_style'], $cell_evalnum['font_size']);
            $this->pdf_text_color($cell_evalnum['data'], $cell_evalnum['color_r'], $cell_evalnum['color_g'], $cell_evalnum['color_b']);
            if (!empty($cell_evalnum['posx']) && !empty($cell_evalnum['posy']))
            {
                $this->Pdf->SetXY($cell_evalnum['posx'], $cell_evalnum['posy']);
            }
            elseif (!empty($cell_evalnum['posx']))
            {
                $this->Pdf->SetX($cell_evalnum['posx']);
            }
            elseif (!empty($cell_evalnum['posy']))
            {
                $this->Pdf->SetY($cell_evalnum['posy']);
            }
            $this->Pdf->Cell($cell_evalnum['width'], 0, $cell_evalnum['data'], 0, 0, $cell_evalnum['align']);

          $max_Y = 0;
          $this->rs_grid->MoveNext();
          $this->sc_proc_grid = false;
          $nm_quant_linhas++ ;
      }  
   }  
   $this->rs_grid->Close();
   $this->Pdf->Output($this->Ini->root . $this->Ini->nm_path_pdf, 'F');
 }
 function pdf_text_color(&$val, $r, $g, $b)
 {
     $pos = strpos($val, "@SCNEG#");
     if ($pos !== false)
     {
         $cor = trim(substr($val, $pos + 7));
         $val = substr($val, 0, $pos);
         $cor = (substr($cor, 0, 1) == "#") ? substr($cor, 1) : $cor;
         if (strlen($cor) == 6)
         {
             $r = hexdec(substr($cor, 0, 2));
             $g = hexdec(substr($cor, 2, 2));
             $b = hexdec(substr($cor, 4, 2));
         }
     }
     $this->Pdf->SetTextColor($r, $g, $b);
 }
 function SC_conv_utf8($input)
 {
     if ($_SESSION['scriptcase']['charset'] != "UTF-8" && !NM_is_utf8($input))
     {
         $input = sc_convert_encoding($input, "UTF-8", $_SESSION['scriptcase']['charset']);
     }
     return $input;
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
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($cont2 >= $tam_campo)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $trab_saida;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $trab_saida;
   } 
function enlaces_head(){
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'on';
     
		?>
		<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
		<style>

			*:not(i){ font-family: 'Play', sans-serif !important; }

			body{ background:#d3e4f2; }

			.contenido-header{
				color: #339ef5;
				border-width: 0px 0px 1px 0px;
				border-style: dashed;
				border-color: #ddd;
				margin-bottom: 1em;
			}

			.item-result{
				display: flex;
				align-items: stretch;
				justify-content: center;
				font-size: 1.2em !important;
				width: 70%;
				margin: 0 auto;
			}

			.item-icon{
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				font-weight: bolder;
				color: white;
				padding: 1.5em;
			}

			.item-icon > *{
				margin: 2px auto;
			}

			.item-content{
				padding-left: 1.2em;
				display: flex;
				flex-direction: column;
				justify-content: center;
				background: #f0f0f0;
			}

			.icon-green{
				background: #44db4f;
			}

			.icon-red{
				background: red;
			}

			.icon-orange{
				background: #fff49e;
			}
			
			.scGridBlockSpaceBg{
				background: white !important;
			}
			
	</style>
<?php
	
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'off';
}
}
?>

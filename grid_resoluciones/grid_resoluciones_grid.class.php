<?php
class grid_resoluciones_grid
{
   var $Ini;
   var $Erro;
   var $Db;
   var $Tot;
   var $Lin_impressas;
   var $Lin_final;
   var $Rows_span;
   var $NM_colspan;
   var $rs_grid;
   var $nm_grid_ini;
   var $nm_grid_sem_reg;
   var $nm_prim_linha;
   var $Rec_ini;
   var $Rec_fim;
   var $nmgp_reg_start;
   var $nmgp_reg_inicial;
   var $nmgp_reg_final;
   var $SC_seq_register;
   var $SC_seq_page;
   var $nm_location;
   var $nm_data;
   var $nm_cod_barra;
   var $sc_proc_grid; 
   var $NM_raiz_img; 
   var $NM_opcao; 
   var $NM_flag_antigo; 
   var $nm_campos_cab = array();
   var $NM_cmp_hidden = array();
   var $nmgp_botoes = array();
   var $Cmps_ord_def = array();
   var $nmgp_label_quebras = array();
   var $nmgp_prim_pag_pdf;
   var $Campos_Mens_erro;
   var $Print_All;
   var $NM_field_over;
   var $NM_field_click;
   var $NM_cont_body; 
   var $NM_emb_tree_no; 
   var $progress_fp;
   var $progress_tot;
   var $progress_now;
   var $progress_lim_tot;
   var $progress_lim_now;
   var $progress_lim_qtd;
   var $progress_grid;
   var $progress_pdf;
   var $progress_res;
   var $progress_graf;
   var $count_ger;
   var $state;
   var $idcentrocosto;
   var $resolucion;
   var $prefijo;
   var $consecutivo;
   var $movimiento;
   var $res_electronica;
   var $es_pos_electronico;
   var $id_factp;
   var $look_movimiento;
   var $look_res_electronica;
   var $look_es_pos_electronico;
//--- 
 function monta_grid($linhas = 0)
 {
   global $nm_saida;

   clearstatcache();
   $this->NM_cor_embutida();
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['field_display']))
   {
       foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['field_display'] as $NM_cada_field => $NM_cada_opc)
       {
           $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
       }
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel']))
   {
       foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
       {
           $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
       }
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['php_cmp_sel']))
   {
       foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
       {
           $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_init'])
   { 
        return; 
   } 
   $this->inicializa();
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['charts_html'] = '';
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       $this->Lin_impressas = 0;
       $this->Lin_final     = FALSE;
       $this->grid($linhas);
       $this->nm_fim_grid();
   } 
   else 
   { 
            if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert'])
            {
            } 
            else
            {
                $this->cabecalho();
            } 
            if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert'])
            {
            } 
            else
            {
       $nm_saida->saida("                  <TR>\r\n");
       $nm_saida->saida("                  <TD id='sc_grid_content' style='padding: 0px;' colspan=3>\r\n");
            } 
       $nm_saida->saida("    <table width='100%' cellspacing=0 cellpadding=0>\r\n");
       $nmgrp_apl_opcao= (isset($_SESSION['sc_session']['scriptcase']['embutida_form_pdf']['grid_resoluciones'])) ? "pdf" : $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'];
       if ($nmgrp_apl_opcao != "pdf")
       { 
           $this->nmgp_barra_top();
           $this->nmgp_embbed_placeholder_top();
       } 
       unset ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['save_grid']);
       $this->grid();
       if ($nmgrp_apl_opcao != "pdf")
       { 
           $this->nmgp_embbed_placeholder_bot();
           $this->nmgp_barra_bot();
       } 
       $nm_saida->saida("   </table>\r\n");
       $nm_saida->saida("  </TD>\r\n");
       $nm_saida->saida(" </TR>\r\n");
       if (strpos(" " . $this->Ini->SC_module_export, "resume") !== false)
       { 
           $Gera_res = true;
       } 
       else 
       { 
           $Gera_res = false;
       } 
       if (strpos(" " . $this->Ini->SC_module_export, "chart") !== false)
       { 
           $Gera_graf = true;
       } 
       else 
       { 
           $Gera_graf = false;
       } 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'] && empty($this->nm_grid_sem_reg) && ($Gera_res || $Gera_graf) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] != "sc_free_total")
       { 
           $this->Res->monta_html_ini_pdf();
           $this->Res->monta_resumo();
           $this->Res->monta_html_fim_pdf();
           if ($Gera_graf)
           {
               $this->grafico_pdf();
           }
       } 
       $flag_apaga_pdf_log = TRUE;
       if (!$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf")
       { 
           $flag_apaga_pdf_log = FALSE;
       } 
       $this->nm_fim_grid($flag_apaga_pdf_log);
       if (!$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf")
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "igual";
       } 
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] == "print")
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_ant'];
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] = "";
   }
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'];
 }
 function resume($linhas = 0)
 {
    $this->Lin_impressas = 0;
    $this->Lin_final     = FALSE;
    $this->grid($linhas);
 }
//--- 
 function inicializa()
 {
   global $nm_saida, $NM_run_iframe,
   $rec, $nmgp_chave, $nmgp_opcao, $nmgp_ordem, $nmgp_chave_det,
   $nmgp_quant_linhas, $nmgp_quant_colunas, $nmgp_url_saida, $nmgp_parms;
//
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Ind_lig_mult'])) {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Ind_lig_mult'] = 0;
   }
   $this->Img_embbed      = false;
   $this->nm_data         = new nm_data("es");
   $this->pdf_label_group = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_pdf']['label_group'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_pdf']['label_group'] : "S";
   $this->pdf_all_cab     = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_pdf']['all_cab']))     ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_pdf']['all_cab'] : "N";
   $this->pdf_all_label   = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_pdf']['all_label']))   ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_pdf']['all_label'] : "N";
   $this->Grid_body = 'id="sc_grid_body"';
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   {
       $this->Grid_body = "";
   }
   $this->Css_Cmp = array();
   $NM_css = file($this->Ini->root . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_grid_" .strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css");
   foreach ($NM_css as $cada_css)
   {
       $Pos1 = strpos($cada_css, "{");
       $Pos2 = strpos($cada_css, "}");
       $Tag  = trim(substr($cada_css, 1, $Pos1 - 1));
       $Css  = substr($cada_css, $Pos1 + 1, $Pos2 - $Pos1 - 1);
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'])
       { 
           $this->Css_Cmp[$Tag] = $Css;
       }
       else
       { 
           $this->Css_Cmp[$Tag] = "";
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5'] = array();
       }
   }
   elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != 'print')
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5'] = array();
   }
   $this->force_toolbar = false;
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['force_toolbar']))
   { 
       $this->force_toolbar = true;
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['force_toolbar']);
   } 
       $this->Tem_tab_vert = false;
   $this->width_tabula_quebra  = "0px";
   $this->width_tabula_display = "none";
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'] != '')
   {
       if ($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'] == "on")  {$_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'] = "S";}
       if ($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'] == "off") {$_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'] = "N";}
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['mostra_edit'] = $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'];
   }
   $this->grid_emb_form      = false;
   $this->grid_emb_form_full = false;
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_form']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_form'])
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_form_full']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_form_full'])
       {
          $this->grid_emb_form_full = true;
       }
       else
       {
           $this->grid_emb_form = true;
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['mostra_edit'] = "N";
       }
   }
   if ($this->Ini->SC_Link_View || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'])
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['mostra_edit'] = "N";
   }
   $this->NM_cont_body   = 0; 
   $this->NM_emb_tree_no = false; 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['NM_arr_tree'] = array();
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ind_tree'] = 0;
   }
   elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['emb_tree_no']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['emb_tree_no'])
   { 
       $this->NM_emb_tree_no = true; 
   }
   $this->aba_iframe = false;
   $this->Print_All = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_all'];
   if ($this->Print_All)
   {
       $this->Ini->nm_limite_lin = $this->Ini->nm_limite_lin_prt; 
   }
   if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
   {
       foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
       {
           if (in_array("grid_resoluciones", $apls_aba))
           {
               $this->aba_iframe = true;
               break;
           }
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
   {
       $this->aba_iframe = true;
   }
   $this->nmgp_botoes['group_1'] = "on";
   $this->nmgp_botoes['group_1'] = "on";
   $this->nmgp_botoes['exit'] = "on";
   $this->nmgp_botoes['first'] = "on";
   $this->nmgp_botoes['back'] = "on";
   $this->nmgp_botoes['forward'] = "on";
   $this->nmgp_botoes['last'] = "on";
   $this->nmgp_botoes['filter'] = "on";
   $this->nmgp_botoes['pdf'] = "on";
   $this->nmgp_botoes['xls'] = "on";
   $this->nmgp_botoes['xml'] = "on";
   $this->nmgp_botoes['json'] = "on";
   $this->nmgp_botoes['csv'] = "on";
   $this->nmgp_botoes['rtf'] = "on";
   $this->nmgp_botoes['word'] = "on";
   $this->nmgp_botoes['doc'] = "on";
   $this->nmgp_botoes['export'] = "on";
   $this->nmgp_botoes['print'] = "on";
   $this->nmgp_botoes['html'] = "on";
   $this->nmgp_botoes['goto'] = "on";
   $this->nmgp_botoes['qtline'] = "on";
   $this->nmgp_botoes['navpage'] = "on";
   $this->nmgp_botoes['rows'] = "on";
   $this->nmgp_botoes['new']    = "on";
   $this->nmgp_botoes['insert'] = "on";
   $this->nmgp_botoes['qsearch'] = "on";
   $this->nmgp_botoes['sync_dian'] = "on";
   $this->Cmps_ord_def['idcentrocosto'] = " desc";
   $this->Cmps_ord_def['resolucion'] = " asc";
   $this->Cmps_ord_def['prefijo'] = " asc";
   $this->Cmps_ord_def['consecutivo'] = " asc";
   $this->Cmps_ord_def['movimiento'] = " asc";
   $this->Cmps_ord_def['id_factp'] = " desc";
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['btn_display']))
   {
       foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
       {
           $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
       }
   }
   $this->Proc_link_res = false;
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_resumo'])) 
   { 
       $this->Proc_link_res            = true;
       $this->nmgp_botoes['filter']    = 'off';
       $this->nmgp_botoes['groupby']   = 'off';
       $this->nmgp_botoes['dynsearch'] = 'off';
       $this->nmgp_botoes['qsearch']   = 'off';
       $this->nmgp_botoes['gridsave']  = 'off';
       $this->nmgp_botoes['exit']      = 'off';
   } 
   $this->sc_proc_grid = false; 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'] || $this->Ini->sc_export_ajax_img)
   { 
       $this->NM_raiz_img = $this->Ini->root; 
   } 
   else 
   { 
       $this->NM_raiz_img = ""; 
   } 
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
   $this->nm_where_dinamico = "";
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'];  
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca']))
   { 
       $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campos_busca'];
       if ($_SESSION['scriptcase']['charset'] != "UTF-8")
       {
           $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
       }
       $this->prefijo = $Busca_temp['prefijo']; 
       $tmp_pos = strpos($this->prefijo, "##@@");
       if ($tmp_pos !== false && !is_array($this->prefijo))
       {
           $this->prefijo = substr($this->prefijo, 0, $tmp_pos);
       }
       $this->idcentrocosto = $Busca_temp['idcentrocosto']; 
       $tmp_pos = strpos($this->idcentrocosto, "##@@");
       if ($tmp_pos !== false && !is_array($this->idcentrocosto))
       {
           $this->idcentrocosto = substr($this->idcentrocosto, 0, $tmp_pos);
       }
       $this->movimiento = $Busca_temp['movimiento']; 
       $tmp_pos = strpos($this->movimiento, "##@@");
       if ($tmp_pos !== false && !is_array($this->movimiento))
       {
           $this->movimiento = substr($this->movimiento, 0, $tmp_pos);
       }
   } 
   $this->nm_field_dinamico = array();
   $this->nm_order_dinamico = array();
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'];
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "muda_qt_linhas")
   { 
       unset($rec);
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "muda_rec_linhas")
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "muda_qt_linhas";
   } 
       ob_start(); 
   $_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

 
      $nm_select = "SELECT id FROM config_facturacion WHERE emproser = 3 LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dafel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dafel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dafel = false;
          $this->dafel_erro = $this->Db->ErrorMsg();
      } 
;

if (empty($this->dafel )) {
	$this->nmgp_botoes["sync_dian"] = "off";;
}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off'; 
       $this->SC_Buf_onInit = ob_get_clean();; 

   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['maximized']) {
       $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app'];
       if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['grid_resoluciones'])) {
           $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['grid_resoluciones'];

           $this->nmgp_botoes['first']     = $tmpDashboardButtons['grid_navigate']  ? 'on' : 'off';
           $this->nmgp_botoes['back']      = $tmpDashboardButtons['grid_navigate']  ? 'on' : 'off';
           $this->nmgp_botoes['last']      = $tmpDashboardButtons['grid_navigate']  ? 'on' : 'off';
           $this->nmgp_botoes['forward']   = $tmpDashboardButtons['grid_navigate']  ? 'on' : 'off';
           $this->nmgp_botoes['summary']   = $tmpDashboardButtons['grid_summary']   ? 'on' : 'off';
           $this->nmgp_botoes['qsearch']   = $tmpDashboardButtons['grid_qsearch']   ? 'on' : 'off';
           $this->nmgp_botoes['dynsearch'] = $tmpDashboardButtons['grid_dynsearch'] ? 'on' : 'off';
           $this->nmgp_botoes['filter']    = $tmpDashboardButtons['grid_filter']    ? 'on' : 'off';
           $this->nmgp_botoes['sel_col']   = $tmpDashboardButtons['grid_sel_col']   ? 'on' : 'off';
           $this->nmgp_botoes['sort_col']  = $tmpDashboardButtons['grid_sort_col']  ? 'on' : 'off';
           $this->nmgp_botoes['goto']      = $tmpDashboardButtons['grid_goto']      ? 'on' : 'off';
           $this->nmgp_botoes['qtline']    = $tmpDashboardButtons['grid_lineqty']   ? 'on' : 'off';
           $this->nmgp_botoes['navpage']   = $tmpDashboardButtons['grid_navpage']   ? 'on' : 'off';
           $this->nmgp_botoes['pdf']       = $tmpDashboardButtons['grid_pdf']       ? 'on' : 'off';
           $this->nmgp_botoes['xls']       = $tmpDashboardButtons['grid_xls']       ? 'on' : 'off';
           $this->nmgp_botoes['xml']       = $tmpDashboardButtons['grid_xml']       ? 'on' : 'off';
           $this->nmgp_botoes['json']      = $tmpDashboardButtons['grid_json']      ? 'on' : 'off';
           $this->nmgp_botoes['csv']       = $tmpDashboardButtons['grid_csv']       ? 'on' : 'off';
           $this->nmgp_botoes['rtf']       = $tmpDashboardButtons['grid_rtf']       ? 'on' : 'off';
           $this->nmgp_botoes['word']      = $tmpDashboardButtons['grid_word']      ? 'on' : 'off';
           $this->nmgp_botoes['doc']       = $tmpDashboardButtons['grid_doc']       ? 'on' : 'off';
           $this->nmgp_botoes['print']     = $tmpDashboardButtons['grid_print']     ? 'on' : 'off';
           $this->nmgp_botoes['new']       = $tmpDashboardButtons['grid_new']       ? 'on' : 'off';
           $this->nmgp_botoes['img']       = $tmpDashboardButtons['img']            ? 'on' : 'off';
           $this->nmgp_botoes['html']      = $tmpDashboardButtons['html']           ? 'on' : 'off';
           $this->nmgp_botoes['reload']    = $tmpDashboardButtons['grid_reload']    ? 'on' : 'off';
       }
   }

   if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['insert'] != '')
   {
       $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['insert'];
       $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['insert'];
   }
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['update'] != '')
   {
       $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['update'];
   }
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['delete'] != '')
   {
       $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_resoluciones']['delete'];
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   {
       $nmgp_ordem = ""; 
       $rec = "ini"; 
   } 
//
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       include_once($this->Ini->path_embutida . "grid_resoluciones/grid_resoluciones_total.class.php"); 
   } 
   else 
   { 
       include_once($this->Ini->path_aplicacao . "grid_resoluciones_total.class.php"); 
   } 
   $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
   $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
   $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'] != "pdf")  
       { 
           $_SESSION['scriptcase']['contr_link_emb'] = $this->nm_location;
       } 
       else 
       { 
           $_SESSION['scriptcase']['contr_link_emb'] = "pdf";
       } 
   } 
   else 
   { 
       $this->nm_location = $_SESSION['scriptcase']['contr_link_emb'];
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'] = $_SESSION['scriptcase']['contr_link_emb'];
   } 
   $this->Tot         = new grid_resoluciones_total($this->Ini->sc_page);
   $this->Tot->Db     = $this->Db;
   $this->Tot->Erro   = $this->Erro;
   $this->Tot->Ini    = $this->Ini;
   $this->Tot->Lookup = $this->Lookup;
   if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid']))
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] = 10;
   }   
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['rows']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] = $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['rows'];  
       unset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['rows']);
   }
   if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['cols']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['cols']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_col_grid'] = $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['cols'];  
       unset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['cols']);
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['rows']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['rows'];  
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['cols']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_col_grid'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['cols'];  
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "muda_qt_linhas") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']  = "igual" ;  
       if (!empty($nmgp_quant_linhas) && !is_array($nmgp_quant_linhas)) 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] = $nmgp_quant_linhas ;  
       } 
   }   
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid']; 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total") 
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_select']))  
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_select'] = array(); 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_select']['fecha_vence'] = 'DESC'; 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_select_orig'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_select']; 
       } 
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total") 
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_quebra']))  
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_quebra'] = array(); 
       } 
   }
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid']))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'] = "" ; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_ant']  = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc'] = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp']  = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] = "";  
   }   
   if (!empty($nmgp_ordem))  
   { 
       $nmgp_ordem = str_replace('\"', '"', $nmgp_ordem); 
       if (!isset($this->Cmps_ord_def[$nmgp_ordem])) 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "igual" ;  
       }
       else
       { 
           $Ordem_tem_quebra = false;
           foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_quebra'] as $campo => $resto) 
           {
               foreach($resto as $sqldef => $ordem) 
               {
                   if ($sqldef == $nmgp_ordem) 
                   { 
                       $Ordem_tem_quebra = true;
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "inicio" ;  
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'] = ""; 
                       $ordem = ($ordem == "asc") ? "desc" : "asc";
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_quebra'][$campo][$nmgp_ordem] = $ordem;
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] = $nmgp_ordem;
                       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] = trim($ordem);
                   }   
               }   
           }   
           if (!$Ordem_tem_quebra)
           {
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'] = $nmgp_ordem  ; 
           }
       }
   }   
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "ordem")  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "inicio" ;  
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_ant'] == $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'])  
       { 
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc'] != " desc")  
           { 
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc'] = " desc" ; 
           } 
           else   
           { 
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc'] = " asc" ;  
           } 
       } 
       else 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc'] = $this->Cmps_ord_def[$nmgp_ordem];  
       } 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] = trim($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc']);  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] = $nmgp_ordem;  
   }  
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio']))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = 0 ;  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']  = 0 ;  
   }   
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_edit'])  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_edit'] = false;  
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "inicio") 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "edit" ; 
       } 
   }   
   if (!empty($nmgp_parms) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")   
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "igual";
       $rec = "ini";
   }
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['prim_cons'] || !empty($nmgp_parms))  
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['prim_cons'] = false;  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'] = "";  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq']        = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant']    = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];  
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq']         = ""; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'] = "";
   }   
   if  (!empty($this->nm_where_dinamico)) 
   {   
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] .= $this->nm_where_dinamico;
   }   
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'];
   $this->sc_where_atual_f = (!empty($this->sc_where_atual)) ? "(" . trim(substr($this->sc_where_atual, 6)) . ")" : "";
   $this->sc_where_atual_f = str_replace("%", "@percent@", $this->sc_where_atual_f);
   $this->sc_where_atual_f = "NM_where_filter*scin" . str_replace("'", "@aspass@", $this->sc_where_atual_f) . "*scout";
//
//--------- 
//
   $nmgp_opc_orig = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']; 
   if (isset($rec)) 
   { 
       if ($rec == "ini") 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "inicio" ; 
       } 
       elseif ($rec == "fim") 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "final" ; 
       } 
       else 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "avanca" ; 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] = $rec; 
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] > 0) 
           { 
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']-- ; 
           } 
       } 
   } 
   $this->NM_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']; 
   if ($this->NM_opcao == "print") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] = "print" ; 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']       = "igual" ; 
       if ($this->Ini->sc_export_ajax) 
       { 
           $this->Img_embbed = true;
       } 
   } 
// 
   $this->count_ger = 0;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "final" || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] == "all") 
   { 
       $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'];
       $this->Tot->$Gb_geral();
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral'][1] ;  
       $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral'][1];
   } 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_dinamic']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_dinamic'] != $this->nm_where_dinamico)  
   { 
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral']);
   } 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_dinamic'] = $this->nm_where_dinamico;  
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'] != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_ant'] || $nmgp_opc_orig == "edit") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['contr_total_geral'] = "NAO";
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total']);
       $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'];
       $this->Tot->$Gb_geral();
   } 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral'][1] ;  
   $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['tot_geral'][1];
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] == "all") 
   { 
        $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] = $this->count_ger;
        $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']       = "inicio";
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "inicio" || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pesq") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = 0 ; 
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "final") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total'] - $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid']; 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] < 0) 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = 0 ; 
       } 
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "retorna") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] - $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid']; 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] < 0) 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = 0 ; 
       } 
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "avanca" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total'] >  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']) 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']; 
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'], 0, 7) != "detalhe" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf") 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] = "igual"; 
   } 
   $this->Rec_ini = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] - $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid']; 
   if ($this->Rec_ini < 0) 
   { 
       $this->Rec_ini = 0; 
   } 
   $this->Rec_fim = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] + $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] + 1; 
   if ($this->Rec_fim > $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total']) 
   { 
       $this->Rec_fim = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_total']; 
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] > 0) 
   { 
       $this->Rec_ini++ ; 
   } 
   $this->nmgp_reg_start = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio']; 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] > 0) 
   { 
       $this->nmgp_reg_start--; 
   } 
   $this->nm_grid_ini = $this->nmgp_reg_start + 1; 
   if ($this->nmgp_reg_start != 0) 
   { 
       $this->nm_grid_ini++;
   }  
//----- 
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   { 
       $nmgp_select = "SELECT idcentrocosto, resolucion, prefijo, consecutivo, movimiento, res_electronica, es_pos_electronico, id_factp from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   { 
       $nmgp_select = "SELECT idcentrocosto, resolucion, prefijo, consecutivo, movimiento, res_electronica, es_pos_electronico, id_factp from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   { 
       $nmgp_select = "SELECT idcentrocosto, resolucion, prefijo, consecutivo, movimiento, res_electronica, es_pos_electronico, id_factp from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
   { 
       $nmgp_select = "SELECT idcentrocosto, resolucion, prefijo, consecutivo, movimiento, res_electronica, es_pos_electronico, id_factp from " . $this->Ini->nm_tabela; 
   } 
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
   { 
       $nmgp_select = "SELECT idcentrocosto, resolucion, prefijo, consecutivo, movimiento, res_electronica, es_pos_electronico, id_factp from " . $this->Ini->nm_tabela; 
   } 
   else 
   { 
       $nmgp_select = "SELECT idcentrocosto, resolucion, prefijo, consecutivo, movimiento, res_electronica, es_pos_electronico, id_factp from " . $this->Ini->nm_tabela; 
   } 
   $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq']; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   $campos_order = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_quebra'] as $campo => $resto) 
   {
       foreach($resto as $sqldef => $ordem) 
       {
           $format       = $this->Ini->Get_Gb_date_format($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'], $campo);
           $campos_order = $this->Ini->Get_date_order_groupby($sqldef, $ordem, $format, $campos_order);
       }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'])) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_desc']; 
   } 
   elseif (!empty($campos_order_select)) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $campos_order_select; 
   } 
   elseif (!empty($campos_order)) 
   { 
       $nmgp_order_by = " order by " . $campos_order; 
   } 
   if (substr(trim($nmgp_order_by), -1) == ",")
   {
       $nmgp_order_by = " " . substr(trim($nmgp_order_by), 0, -1);
   }
   if (trim($nmgp_order_by) == "order by")
   {
       $nmgp_order_by = "";
   }
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['order_grid'] = $nmgp_order_by;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" || $this->Ini->Apl_paginacao == "FULL")
   {
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
       $this->rs_grid = $this->Db->Execute($nmgp_select) ; 
   }
   else  
   {
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, " . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] + 2) . ", $this->nmgp_reg_start)" ; 
       $this->rs_grid = $this->Db->SelectLimit($nmgp_select, $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] + 2, $this->nmgp_reg_start) ; 
   }  
   if ($this->rs_grid === false && !$this->rs_grid->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
   { 
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit ; 
   }  
   if ($this->rs_grid->EOF || ($this->rs_grid === false && $GLOBALS["NM_ERRO_IBASE"] == 1)) 
   { 
       $this->force_toolbar = true;
       $this->nm_grid_sem_reg = $this->Ini->Nm_lang['lang_errm_empt']; 
   }  
   else 
   { 
       $this->idcentrocosto = $this->rs_grid->fields[0] ;  
       $this->idcentrocosto = (string)$this->idcentrocosto;
       $this->resolucion = $this->rs_grid->fields[1] ;  
       $this->prefijo = $this->rs_grid->fields[2] ;  
       $this->consecutivo = $this->rs_grid->fields[3] ;  
       $this->movimiento = $this->rs_grid->fields[4] ;  
       $this->res_electronica = $this->rs_grid->fields[5] ;  
       $this->res_electronica = (string)$this->res_electronica;
       $this->es_pos_electronico = $this->rs_grid->fields[6] ;  
       $this->es_pos_electronico = (string)$this->es_pos_electronico;
       $this->id_factp = $this->rs_grid->fields[7] ;  
       $this->id_factp = (string)$this->id_factp;
       $this->look_movimiento = $this->movimiento; 
       $this->Lookup->lookup_movimiento($this->look_movimiento); 
       $this->look_res_electronica = $this->res_electronica; 
       $this->Lookup->lookup_res_electronica($this->look_res_electronica); 
       $this->look_es_pos_electronico = $this->es_pos_electronico; 
       $this->Lookup->lookup_es_pos_electronico($this->look_es_pos_electronico); 
       $this->SC_seq_register = $this->nmgp_reg_start ; 
       $this->SC_seq_page = 0;
       $this->SC_sep_quebra = false;
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] = $this->nmgp_reg_start ; 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['inicio'] != 0 && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf") 
       { 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']++ ; 
           $this->SC_seq_register = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']; 
           $this->rs_grid->MoveNext(); 
           $this->idcentrocosto = $this->rs_grid->fields[0] ;  
           $this->resolucion = $this->rs_grid->fields[1] ;  
           $this->prefijo = $this->rs_grid->fields[2] ;  
           $this->consecutivo = $this->rs_grid->fields[3] ;  
           $this->movimiento = $this->rs_grid->fields[4] ;  
           $this->res_electronica = $this->rs_grid->fields[5] ;  
           $this->es_pos_electronico = $this->rs_grid->fields[6] ;  
           $this->id_factp = $this->rs_grid->fields[7] ;  
       } 
   } 
   $this->nmgp_reg_inicial = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] + 1;
   $this->nmgp_reg_final   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] + $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'];
   $this->nmgp_reg_final   = ($this->nmgp_reg_final > $this->count_ger) ? $this->count_ger : $this->nmgp_reg_final;
// 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'] && !$this->Ini->sc_export_ajax)
       {
           require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
           $this->pb = new scProgressBar();
           $this->pb->setRoot($this->Ini->root);
           $this->pb->setDir($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] . "/");
           $this->pb->setProgressbarMd5($_GET['pbmd5']);
           $this->pb->initialize();
           $this->pb->setReturnUrl("./");
           $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['word_return']);
           $this->pb->setTotalSteps($this->count_ger);
       }
       if ($this->Ini->Proc_print && $this->Ini->Export_html_zip  && !$this->Ini->sc_export_ajax)
       {
           require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
           $this->pb = new scProgressBar();
           $this->pb->setRoot($this->Ini->root);
           $this->pb->setDir($_SESSION['scriptcase']['grid_resoluciones']['glo_nm_path_imag_temp'] . "/");
           $this->pb->setProgressbarMd5($_GET['pbmd5']);
           $this->pb->initialize();
           $this->pb->setReturnUrl("./");
           $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_return']);
           $this->pb->setTotalSteps($this->count_ger);
       }
       if (!$this->Ini->sc_export_ajax && !$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pdf_res'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'] != "pdf")
       {
           //---------- Gauge ----------
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Resoluciones de facturación :: PDF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=utf-8" />
<?php
           if ($_SESSION['scriptcase']['proc_mobile'])
           {
?>
                    <meta name="viewport" content="minimal-ui, width=300, initial-scale=1, maximum-scale=1, user-scalable=no">
                    <meta name="mobile-web-app-capable" content="yes">
                    <meta name="apple-mobile-web-app-capable" content="yes">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <link rel="apple-touch-icon"   sizes="57x57" href="">
                    <link rel="apple-touch-icon"   sizes="60x60" href="">
                    <link rel="apple-touch-icon"   sizes="72x72" href="">
                    <link rel="apple-touch-icon"   sizes="76x76" href="">
                    <link rel="apple-touch-icon" sizes="114x114" href="">
                    <link rel="apple-touch-icon" sizes="120x120" href="">
                    <link rel="apple-touch-icon" sizes="144x144" href="">
                    <link rel="apple-touch-icon" sizes="152x152" href="">
                    <link rel="apple-touch-icon" sizes="180x180" href="">
                    <link rel="icon" type="image/png" sizes="192x192" href="">
                    <link rel="icon" type="image/png"   sizes="32x32" href="">
                    <link rel="icon" type="image/png"   sizes="96x96" href="">
                    <link rel="icon" type="image/png"   sizes="16x16" href="">
                    <meta name="msapplication-TileColor" content="#009B60<?php if (isset($str_grid_header_bg)) echo $str_grid_header_bg; ?>">
                    <meta name="msapplication-TileImage" content="">
                    <meta name="theme-color" content="#009B60<?php if (isset($str_grid_header_bg)) echo $str_grid_header_bg; ?>">
                    <meta name="apple-mobile-web-app-status-bar-style" content="#009B60<?php if (isset($str_grid_header_bg)) echo $str_grid_header_bg; ?>">
                    <link rel="shortcut icon" href=""><?php
           }
?>
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT">
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?>" GMT">
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0">
 <META http-equiv="Pragma" content="no-cache">
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_grid.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_grid<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <?php 
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
 { 
 ?> 
 <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
 <?php 
 } 
 ?> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
 <SCRIPT LANGUAGE="Javascript" SRC="<?php echo $this->Ini->path_js; ?>/nm_gauge.js"></SCRIPT>
</HEAD>
<BODY scrolling="no">
<table class="scGridTabela" style="padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;"><tr class="scGridFieldOddVert"><td>
<?php echo $this->Ini->Nm_lang['lang_pdff_gnrt']; ?>...<br>
<?php
           $this->progress_grid    = $this->rs_grid->RecordCount();
           $this->progress_pdf     = 0;
           $this->progress_res     = isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pivot_charts']) ? sizeof($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['pivot_charts']) : 0;
           $this->progress_graf    = 0;
           $this->progress_tot     = 0;
           $this->progress_now     = 0;
           $this->progress_lim_tot = 0;
           $this->progress_lim_now = 0;
           if (-1 < $this->progress_grid)
           {
               $this->progress_lim_qtd = (250 < $this->progress_grid) ? 250 : $this->progress_grid;
               $this->progress_lim_tot = floor($this->progress_grid / $this->progress_lim_qtd);
               $this->progress_pdf     = floor($this->progress_grid * 0.25) + 1;
               $this->progress_tot     = $this->progress_grid + $this->progress_pdf + $this->progress_res + $this->progress_graf;
               $str_pbfile             = $this->Ini->root . $this->Ini->path_imag_temp . '/sc_pb_' . session_id() . '.tmp';
               $this->progress_fp      = fopen($str_pbfile, 'w');
               grid_resoluciones_pdf_progress_call("PDF\n", $this->Ini->Nm_lang);
               grid_resoluciones_pdf_progress_call($this->Ini->path_js   . "\n", $this->Ini->Nm_lang);
               grid_resoluciones_pdf_progress_call($this->Ini->path_prod . "/img/\n", $this->Ini->Nm_lang);
               grid_resoluciones_pdf_progress_call($this->progress_tot   . "\n", $this->Ini->Nm_lang);
               fwrite($this->progress_fp, "PDF\n");
               fwrite($this->progress_fp, $this->Ini->path_js   . "\n");
               fwrite($this->progress_fp, $this->Ini->path_prod . "/img/\n");
               fwrite($this->progress_fp, $this->progress_tot   . "\n");
               $lang_protect = $this->Ini->Nm_lang['lang_pdff_strt'];
               if (!NM_is_utf8($lang_protect))
               {
                   $lang_protect = sc_convert_encoding($lang_protect, "UTF-8", $_SESSION['scriptcase']['charset']);
               }
               grid_resoluciones_pdf_progress_call($this->progress_tot . "_#NM#_" . "1_#NM#_" . $lang_protect . "...\n", $this->Ini->Nm_lang);
               fwrite($this->progress_fp, "1_#NM#_" . $lang_protect . "...\n");
               flush();
           }
       }
       $nm_fundo_pagina = ""; 
       header("X-XSS-Protection: 1; mode=block");
       header("X-Frame-Options: SAMEORIGIN");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'])
       {
           $nm_saida->saida("  <html xmlns:v=\"urn:schemas-microsoft-com:vml\" xmlns:o=\"urn:schemas-microsoft-com:office:office\" xmlns:w=\"urn:schemas-microsoft-com:office:word\" xmlns:m=\"http://schemas.microsoft.com/office/2004/12/omml\" xmlns=\"http://www.w3.org/TR/REC-html40\">\r\n");
       }
       $nm_saida->saida("<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01 Transitional//EN\"\r\n");
       $nm_saida->saida("            \"http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd\">\r\n");
       $nm_saida->saida("  <HTML" . $_SESSION['scriptcase']['reg_conf']['html_dir'] . ">\r\n");
       $nm_saida->saida("  <HEAD>\r\n");
       $nm_saida->saida("   <TITLE>Resoluciones de facturación</TITLE>\r\n");
       $nm_saida->saida("   <META http-equiv=\"Content-Type\" content=\"text/html; charset=" . $_SESSION['scriptcase']['charset_html'] . "\" />\r\n");
       if ($_SESSION['scriptcase']['proc_mobile'])
       {
$nm_saida->saida("                        <meta name=\"viewport\" content=\"minimal-ui, width=300, initial-scale=1, maximum-scale=1, user-scalable=no\">\r\n");
$nm_saida->saida("                        <meta name=\"mobile-web-app-capable\" content=\"yes\">\r\n");
$nm_saida->saida("                        <meta name=\"apple-mobile-web-app-capable\" content=\"yes\">\r\n");
$nm_saida->saida("                        <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"57x57\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"60x60\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"72x72\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"76x76\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"114x114\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"120x120\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"144x144\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"152x152\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"apple-touch-icon\" sizes=\"180x180\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"icon\" type=\"image/png\" sizes=\"192x192\"  href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"icon\" type=\"image/png\" sizes=\"32x32\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"icon\" type=\"image/png\" sizes=\"96x96\" href=\"\">\r\n");
$nm_saida->saida("                        <link rel=\"icon\" type=\"image/png\" sizes=\"16x16\" href=\"\">\r\n");
$nm_saida->saida("                        <meta name=\"msapplication-TileColor\" content=\"#009061\" >\r\n");
$nm_saida->saida("                        <meta name=\"msapplication-TileImage\" content=\"\">\r\n");
$nm_saida->saida("                        <meta name=\"theme-color\" content=\"#009061\">\r\n");
$nm_saida->saida("                        <meta name=\"apple-mobile-web-app-status-bar-style\" content=\"#009061\">\r\n");
$nm_saida->saida("                        <link rel=\"shortcut icon\" href=\"\">\r\n");
       }
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'])
       {
           $nm_saida->saida("   <META http-equiv=\"Expires\" content=\"Fri, Jan 01 1900 00:00:00 GMT\"/>\r\n");
           $nm_saida->saida("   <META http-equiv=\"Last-Modified\" content=\"" . gmdate('D, d M Y H:i:s') . " GMT\"/>\r\n");
           $nm_saida->saida("   <META http-equiv=\"Cache-Control\" content=\"no-store, no-cache, must-revalidate\"/>\r\n");
           $nm_saida->saida("   <META http-equiv=\"Cache-Control\" content=\"post-check=0, pre-check=0\"/>\r\n");
           $nm_saida->saida("   <META http-equiv=\"Pragma\" content=\"no-cache\"/>\r\n");
       }
       $nm_saida->saida("   <link rel=\"shortcut icon\" href=\"../_lib/img/scriptcase__NM__ico__NM__favicon.ico\">\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
       { 
           $css_body = "";
       } 
       else 
       { 
           $css_body = "margin-left:0px;margin-right:0px;margin-top:0px;margin-bottom:0px;";
       } 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'] && !$this->Ini->sc_export_ajax)
       { 
           $nm_saida->saida("   <form name=\"form_ajax_redir_1\" method=\"post\" style=\"display: none\">\r\n");
           $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_parms\">\r\n");
           $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_outra_jan\">\r\n");
           $nm_saida->saida("   </form>\r\n");
           $nm_saida->saida("   <form name=\"form_ajax_redir_2\" method=\"post\" style=\"display: none\"> \r\n");
           $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_parms\">\r\n");
           $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_url_saida\">\r\n");
           $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\">\r\n");
           $nm_saida->saida("   </form>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"grid_resoluciones_jquery-3.6.0.min.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"grid_resoluciones_ajax.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"grid_resoluciones_message.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("     var sc_ajaxBg = '" . $this->Ini->Color_bg_ajax . "';\r\n");
           $nm_saida->saida("     var sc_ajaxBordC = '" . $this->Ini->Border_c_ajax . "';\r\n");
           $nm_saida->saida("     var sc_ajaxBordS = '" . $this->Ini->Border_s_ajax . "';\r\n");
           $nm_saida->saida("     var sc_ajaxBordW = '" . $this->Ini->Border_w_ajax . "';\r\n");
           $nm_saida->saida("   </script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/jquery-3.6.0.min.js\"></script>\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_sweetalert.css\" />\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/sweetalert/sweetalert2.all.min.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/sweetalert/polyfill.min.js\"></script>\r\n");
           $nm_saida->saida("<script type=\"text/javascript\" src=\"../_lib/lib/js/frameControl.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("      if (!window.Promise)\r\n");
           $nm_saida->saida("      {\r\n");
           $nm_saida->saida("          var head = document.getElementsByTagName('head')[0];\r\n");
           $nm_saida->saida("          var js = document.createElement(\"script\");\r\n");
           $nm_saida->saida("          js.src = \"../_lib/lib/js/bluebird.min.js\";\r\n");
           $nm_saida->saida("          head.appendChild(js);\r\n");
           $nm_saida->saida("      }\r\n");
           $nm_saida->saida("      $(\"#TB_iframeContent\").ready(function(){\r\n");
           $nm_saida->saida("         jQuery(document).bind('keydown.thickbox', function(e) {\r\n");
           $nm_saida->saida("            var keyPressed = e.charCode || e.keyCode || e.which;\r\n");
           $nm_saida->saida("            if (keyPressed == 27) { \r\n");
           $nm_saida->saida("                tb_remove();\r\n");
           $nm_saida->saida("            }\r\n");
           $nm_saida->saida("         })\r\n");
           $nm_saida->saida("      })\r\n");
           $nm_saida->saida("   </script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("     var applicationKeys = '';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+shift+right';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+shift+left';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+right';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+left';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+q';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+f';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+s';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+enter';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'f1';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'ctrl+p';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+p';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+w';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+x';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+m';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+c';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+r';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+shift+p';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+shift+w';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+shift+x';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+shift+m';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+shift+c';\r\n");
           $nm_saida->saida("     applicationKeys += ',';\r\n");
           $nm_saida->saida("     applicationKeys += 'alt+shift+r';\r\n");
           $nm_saida->saida("     var hotkeyList = '';\r\n");
           $nm_saida->saida("     function execHotKey(e, h) {\r\n");
           $nm_saida->saida("         var hotkey_fired = false\r\n");
           $nm_saida->saida("         switch (true) {\r\n");
           $nm_saida->saida("             case (['ctrl+shift+right'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_fim');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['ctrl+shift+left'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_ini');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['ctrl+right'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_ava');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['ctrl+left'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_ret');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+q'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_sai');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['ctrl+f'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_fil');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['ctrl+s'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_savegrid');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+enter'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_res');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['f1'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_webh');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['ctrl+p'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_imp');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+p'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_pdf');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+w'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_word');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+x'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_xls');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+m'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_xml');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+c'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_csv');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+r'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_rtf');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+shift+p'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_email_pdf');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+shift+w'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_email_word');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+shift+x'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_email_xls');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+shift+m'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_email_xml');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+shift+c'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_email_csv');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("             case (['alt+shift+r'].indexOf(h.key) > -1):\r\n");
           $nm_saida->saida("                 hotkey_fired = process_hotkeys('sys_format_email_rtf');\r\n");
           $nm_saida->saida("                 break;\r\n");
           $nm_saida->saida("         }\r\n");
           $nm_saida->saida("         if (hotkey_fired) {\r\n");
           $nm_saida->saida("             e.preventDefault();\r\n");
           $nm_saida->saida("             return false;\r\n");
           $nm_saida->saida("         } else {\r\n");
           $nm_saida->saida("             return true;\r\n");
           $nm_saida->saida("         }\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("   </script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/hotkeys.inc.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/hotkeys_setup.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery/js/jquery-ui.js\"></script>\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"" . $this->Ini->path_prod . "/third/jquery/css/smoothness/jquery-ui.css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"" . $this->Ini->path_prod . "/third/font-awesome/css/all.min.css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery_plugin/touch_punch/jquery.ui.touch-punch.min.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery_plugin/malsup-blockui/jquery.blockUI.js\"></script>\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"" . $this->Ini->path_prod . "/third/jquery_plugin/dropdown_check_list/css/ui.dropdownchecklist.standalone.css\" type=\"text/css\" />\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery_plugin/dropdown_check_list/js/ui.dropdownchecklist.js\"></script>\r\n");
           $nm_saida->saida("        <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("          var sc_pathToTB = '" . $this->Ini->path_prod . "/third/jquery_plugin/thickbox/';\r\n");
           $nm_saida->saida("          var sc_tbLangClose = \"" . html_entity_decode($this->Ini->Nm_lang['lang_tb_close'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) . "\";\r\n");
           $nm_saida->saida("          var sc_tbLangEsc = \"" . html_entity_decode($this->Ini->Nm_lang['lang_tb_esc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) . "\";\r\n");
           $nm_saida->saida("        </script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"" . $this->Ini->path_prod . "/third/jquery_plugin/thickbox/thickbox-compressed.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/scInput.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/jquery.scInput.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/jquery.scInput2.js\"></script>\r\n");
           $nm_saida->saida("   <script type=\"text/javascript\" src=\"../_lib/lib/js/bluebird.min.js\"></script>\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"" . $this->Ini->path_prod . "/third/jquery_plugin/thickbox/thickbox.css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/buttons/" . $this->Ini->Str_btn_css . "\" /> \r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_appdiv.css\" /> \r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_appdiv" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" /> \r\n");
           $nm_saida->saida("   <style type=\"text/css\"> \r\n");
           $nm_saida->saida("     .scGridLabelFont a img[src\$='" . $this->Ini->Label_sort_desc . "'], \r\n");
           $nm_saida->saida("     .scGridLabelFont a img[src\$='" . $this->Ini->Label_sort_asc . "'], \r\n");
           $nm_saida->saida("     .scGridLabelFont a img[src\$='" . $this->arr_buttons['bgraf']['image'] . "'], \r\n");
           $nm_saida->saida("     .scGridLabelFont a img[src\$='" . $this->arr_buttons['bconf_graf']['image'] . "']{opacity:1!important;} \r\n");
           $nm_saida->saida("     .scGridLabelFont a img{opacity:0;transition:all .2s;} \r\n");
           $nm_saida->saida("     .scGridLabelFont:HOVER a img{opacity:1;transition:all .2s;} \r\n");
           $nm_saida->saida("   </style> \r\n");
           $nm_saida->saida("   <script type=\"text/javascript\"> \r\n");
           if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
           { 
               $nm_saida->saida("   function sc_session_redir(url_redir)\r\n");
               $nm_saida->saida("   {\r\n");
               $nm_saida->saida("       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')\r\n");
               $nm_saida->saida("       {\r\n");
               $nm_saida->saida("           window.parent.sc_session_redir(url_redir);\r\n");
               $nm_saida->saida("       }\r\n");
               $nm_saida->saida("       else\r\n");
               $nm_saida->saida("       {\r\n");
               $nm_saida->saida("           if (window.opener && typeof window.opener.sc_session_redir === 'function')\r\n");
               $nm_saida->saida("           {\r\n");
               $nm_saida->saida("               window.close();\r\n");
               $nm_saida->saida("               window.opener.sc_session_redir(url_redir);\r\n");
               $nm_saida->saida("           }\r\n");
               $nm_saida->saida("           else\r\n");
               $nm_saida->saida("           {\r\n");
               $nm_saida->saida("               window.location = url_redir;\r\n");
               $nm_saida->saida("           }\r\n");
               $nm_saida->saida("       }\r\n");
               $nm_saida->saida("   }\r\n");
           }
           $nm_saida->saida("   var scBtnGrpStatus = {};\r\n");
           $nm_saida->saida("   var SC_Link_View = false;\r\n");
           if ($this->Ini->SC_Link_View)
           {
               $nm_saida->saida("   SC_Link_View = true;\r\n");
           }
           $nm_saida->saida("   var Qsearch_ok = true;\r\n");
           if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['qsearch'] != "on")
           {
               $nm_saida->saida("   Qsearch_ok = false;\r\n");
           }
           $nm_saida->saida("   var scQSInit = true;\r\n");
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] || $this->Ini->Apl_paginacao == "FULL")
           {
               $nm_saida->saida("   var scQtReg  = " . NM_encode_input($this->count_ger) . ";\r\n");
           }
           else
           {
               $nm_saida->saida("   var scQtReg  = " . NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid']) . ";\r\n");
           }
           $gridWidthCorrection = '';
           if (false !== strpos($this->Ini->grid_table_width, 'calc')) {
               $gridWidthCalc = substr($this->Ini->grid_table_width, strpos($this->Ini->grid_table_width, '(') + 1);
               $gridWidthCalc = substr($gridWidthCalc, 0, strpos($gridWidthCalc, ')'));
               $gridWidthParts = explode(' ', $gridWidthCalc);
               if (3 == count($gridWidthParts) && 'px' == substr($gridWidthParts[2], -2)) {
                   $gridWidthParts[2] = substr($gridWidthParts[2], 0, -2) / 2;
                   $gridWidthCorrection = $gridWidthParts[1] . ' ' . $gridWidthParts[2];
               }
           }
           $nm_saida->saida("  function scSetFixedHeaders() {\r\n");
           $nm_saida->saida("   var divScroll, gridHeaders, headerPlaceholder;\r\n");
           $nm_saida->saida("   gridHeaders = scGetHeaderRow();\r\n");
           $nm_saida->saida("   headerPlaceholder = $(\"#sc-id-fixedheaders-placeholder\");\r\n");
           $nm_saida->saida("   if (!gridHeaders) {\r\n");
           $nm_saida->saida("     headerPlaceholder.hide();\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   else {\r\n");
           $nm_saida->saida("    scSetFixedHeadersContents(gridHeaders, headerPlaceholder);\r\n");
           $nm_saida->saida("    scSetFixedHeadersSize(gridHeaders);\r\n");
           $nm_saida->saida("    scSetFixedHeadersPosition(gridHeaders, headerPlaceholder);\r\n");
           $nm_saida->saida("    if (scIsHeaderVisible(gridHeaders)) {\r\n");
           $nm_saida->saida("     headerPlaceholder.hide();\r\n");
           $nm_saida->saida("    }\r\n");
           $nm_saida->saida("    else {\r\n");
           $nm_saida->saida("     headerPlaceholder.show();\r\n");
           $nm_saida->saida("    }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  function scSetFixedHeadersPosition(gridHeaders, headerPlaceholder) {\r\n");
           $nm_saida->saida("   if(gridHeaders)\r\n");
           $nm_saida->saida("   {\r\n");
           $nm_saida->saida("       headerPlaceholder.css({\"top\": 0" . $gridWidthCorrection . ", \"left\": (Math.floor(gridHeaders.offset().left) - $(document).scrollLeft()" . $gridWidthCorrection . ") + \"px\"});\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  function scIsHeaderVisible(gridHeaders) {\r\n");
           $nm_saida->saida("   if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(gridHeaders); }\r\n");
           $nm_saida->saida("   return gridHeaders.offset().top > $(document).scrollTop();\r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  function scGetHeaderRow() {\r\n");
           $nm_saida->saida("   var gridHeaders = $(\".sc-ui-grid-header-row-grid_resoluciones-1\"), headerDisplayed = true;\r\n");
           $nm_saida->saida("   if (!gridHeaders.length) {\r\n");
           $nm_saida->saida("    headerDisplayed = false;\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   else {\r\n");
           $nm_saida->saida("    if (!gridHeaders.filter(\":visible\").length) {\r\n");
           $nm_saida->saida("     headerDisplayed = false;\r\n");
           $nm_saida->saida("    }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   if (!headerDisplayed) {\r\n");
           $nm_saida->saida("    gridHeaders = $(\".sc-ui-grid-header-row\").filter(\":visible\");\r\n");
           $nm_saida->saida("    if (gridHeaders.length) {\r\n");
           $nm_saida->saida("     gridHeaders = $(gridHeaders[0]);\r\n");
           $nm_saida->saida("    }\r\n");
           $nm_saida->saida("    else {\r\n");
           $nm_saida->saida("     gridHeaders = false;\r\n");
           $nm_saida->saida("    }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   return gridHeaders;\r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  function scSetFixedHeadersContents(gridHeaders, headerPlaceholder) {\r\n");
           $nm_saida->saida("   var i, htmlContent;\r\n");
           $nm_saida->saida("   htmlContent = \"<table id=\\\"sc-id-fixed-headers\\\" class=\\\"scGridTabela\\\">\";\r\n");
           $nm_saida->saida("   for (i = 0; i < gridHeaders.length; i++) {\r\n");
           $nm_saida->saida("    htmlContent += \"<tr class=\\\"scGridLabel\\\" id=\\\"sc-id-fixed-headers-row-\" + i + \"\\\">\" + $(gridHeaders[i]).html() + \"</tr>\";\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   htmlContent += \"</table>\";\r\n");
           $nm_saida->saida("   headerPlaceholder.html(htmlContent);\r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  function scSetFixedHeadersSize(gridHeaders) {\r\n");
           $nm_saida->saida("   var i, j, headerColumns, gridColumns, cellHeight, cellWidth, tableOriginal, tableHeaders;\r\n");
           $nm_saida->saida("   tableOriginal = document.getElementById(\"sc-ui-grid-body-f0931ce6\");\r\n");
           $nm_saida->saida("   tableHeaders = document.getElementById(\"sc-id-fixed-headers\");\r\n");
           $nm_saida->saida("    tableWidth = $(tableOriginal).outerWidth();\r\n");
           $nm_saida->saida("   $(tableHeaders).css(\"width\", tableWidth);\r\n");
           $nm_saida->saida("   for (i = 0; i < gridHeaders.length; i++) {\r\n");
           $nm_saida->saida("    headerColumns = $(\"#sc-id-fixed-headers-row-\" + i).find(\"td\");\r\n");
           $nm_saida->saida("    gridColumns = $(gridHeaders[i]).find(\"td\");\r\n");
           $nm_saida->saida("    for (j = 0; j < gridColumns.length; j++) {\r\n");
           $nm_saida->saida("     if (window.getComputedStyle(gridColumns[j])) {\r\n");
           $nm_saida->saida("      cellWidth = window.getComputedStyle(gridColumns[j]).width;\r\n");
           $nm_saida->saida("      cellHeight = window.getComputedStyle(gridColumns[j]).height;\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     else {\r\n");
           $nm_saida->saida("      cellWidth = $(gridColumns[j]).width() + \"px\";\r\n");
           $nm_saida->saida("      cellHeight = $(gridColumns[j]).height() + \"px\";\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     $(headerColumns[j]).css({\r\n");
           $nm_saida->saida("      \"width\": cellWidth,\r\n");
           $nm_saida->saida("      \"height\": cellHeight\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("    }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  function SC_init_jquery(isScrollNav){ \r\n");
           $nm_saida->saida("   \$(function(){ \r\n");
           if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['qsearch'] == "on")
           {
               $nm_saida->saida("     \$('#SC_fast_search_top').keyup(function(e) {\r\n");
               $nm_saida->saida("       scQuickSearchKeyUp('top', e);\r\n");
               $nm_saida->saida("     });\r\n");
           }
           $nm_saida->saida("     $('#id_F0_top').keyup(function(e) {\r\n");
           $nm_saida->saida("       var keyPressed = e.charCode || e.keyCode || e.which;\r\n");
           $nm_saida->saida("       if (13 == keyPressed) {\r\n");
           $nm_saida->saida("          return false; \r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("     $('#id_F0_bot').keyup(function(e) {\r\n");
           $nm_saida->saida("       var keyPressed = e.charCode || e.keyCode || e.which;\r\n");
           $nm_saida->saida("       if (13 == keyPressed) {\r\n");
           $nm_saida->saida("          return false; \r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("     $(\".scBtnGrpText\").mouseover(function() { $(this).addClass(\"scBtnGrpTextOver\"); }).mouseout(function() { $(this).removeClass(\"scBtnGrpTextOver\"); });\r\n");
           $nm_saida->saida("     $(\".scBtnGrpClick\").mouseup(function(event){\r\n");
           $nm_saida->saida("          event.preventDefault();\r\n");
           $nm_saida->saida("          if(event.target !== event.currentTarget) return;\r\n");
           $nm_saida->saida("          if($(this).find(\"a\").prop('href') != '')\r\n");
           $nm_saida->saida("          {\r\n");
           $nm_saida->saida("              $(this).find(\"a\").click();\r\n");
           $nm_saida->saida("          }\r\n");
           $nm_saida->saida("          else\r\n");
           $nm_saida->saida("          {\r\n");
           $nm_saida->saida("              eval($(this).find(\"a\").prop('onclick'));\r\n");
           $nm_saida->saida("          }\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("   }); \r\n");
           $nm_saida->saida("  }\r\n");
           $nm_saida->saida("  SC_init_jquery(false);\r\n");
           $nm_saida->saida("   \$(window).on('load', function() {\r\n");
           if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ancor_save']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ancor_save']))
           {
               $nm_saida->saida("       var catTopPosition = jQuery('#SC_ancor" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ancor_save'] . "').offset().top;\r\n");
               $nm_saida->saida("       jQuery('html, body').animate({scrollTop:catTopPosition}, 'fast');\r\n");
               $nm_saida->saida("       $('#SC_ancor" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ancor_save'] . "').addClass('" . $this->css_scGridFieldOver . "');\r\n");
               unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ancor_save']);
           }
           if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['qsearch'] == "on")
           {
               $nm_saida->saida("     scQuickSearchKeyUp('top', null);\r\n");
           }
           $nm_saida->saida("   });\r\n");
           $nm_saida->saida("   function scQuickSearchSubmit_top() {\r\n");
           $nm_saida->saida("     document.F0_top.nmgp_opcao.value = 'fast_search';\r\n");
           $nm_saida->saida("     document.F0_top.submit();\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scQuickSearchKeyUp(sPos, e) {\r\n");
           $nm_saida->saida("     if (null != e) {\r\n");
           $nm_saida->saida("       var keyPressed = e.charCode || e.keyCode || e.which;\r\n");
           $nm_saida->saida("       if (13 == keyPressed) {\r\n");
           $nm_saida->saida("         if ('top' == sPos) nm_gp_submit_qsearch('top');\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("       else\r\n");
           $nm_saida->saida("       {\r\n");
           $nm_saida->saida("           $('#SC_fast_search_submit_top').show();\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnGroupByShow(sUrl, sPos) {\r\n");
           $nm_saida->saida("     if ($(\"#sc_id_groupby_placeholder_\" + sPos).css('display') != 'none') {\r\n");
           if ($_SESSION['scriptcase']['proc_mobile']) { 
               $nm_saida->saida("         //return;\r\n");
           }
           else {
               $nm_saida->saida("         scBtnGroupByHide(sPos);\r\n");
               $nm_saida->saida("         $(\"#sel_groupby_\" + sPos).removeClass(\"selected\");\r\n");
               $nm_saida->saida("         return;\r\n");
           }
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     $.ajax({\r\n");
           $nm_saida->saida("       type: \"GET\",\r\n");
           $nm_saida->saida("       dataType: \"html\",\r\n");
           $nm_saida->saida("       url: sUrl\r\n");
           $nm_saida->saida("     }).done(function(data) {\r\n");
           $nm_saida->saida("       $(\"#sc_id_groupby_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("       $(\"#sc_id_groupby_placeholder_\" + sPos).find(\"td\").html(data);\r\n");
           $nm_saida->saida("       $(\"#sc_id_groupby_placeholder_\" + sPos).show();\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnGroupByHide(sPos) {\r\n");
           $nm_saida->saida("     $(\"#sc_id_groupby_placeholder_\" + sPos).hide();\r\n");
           $nm_saida->saida("     $(\"#sc_id_groupby_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnSaveGridShow(origem, embbed, pos, format, tipo) {\r\n");
     if (!$_SESSION['scriptcase']['proc_mobile']) { 
           $nm_saida->saida("     if(format == 'simplified')\r\n");
           $nm_saida->saida("     {\r\n");
           $nm_saida->saida("       if($(\"#id_save_grid_div_\" + pos).parent().hasClass('scBtnGrpText'))\r\n");
           $nm_saida->saida("       {\r\n");
           $nm_saida->saida("           id_parent_btn = $(\"#id_save_grid_div_\" + pos).closest('table').prev().attr('id');\r\n");
           $nm_saida->saida("           saveGrid = $(\"#id_div_save_grid_new_\" + pos).detach();\r\n");
           $nm_saida->saida("           $(\"#\" + id_parent_btn).append(saveGrid);\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("       if(tipo == '')\r\n");
           $nm_saida->saida("       {\r\n");
           $nm_saida->saida("         tipo = 'save';\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("       if ($(\"#id_div_save_grid_new_\" + pos).css('display') != 'none') {\r\n");
               $nm_saida->saida("         $(\"#save_grid_\" + pos).removeClass(\"selected\");\r\n");
           $nm_saida->saida("         $(\"#id_div_save_grid_new_\" + pos).hide();\r\n");
               $nm_saida->saida("         return;\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     else\r\n");
           $nm_saida->saida("     {\r\n");
           $nm_saida->saida("         if ($(\"#sc_id_save_grid_placeholder_\" + pos).css('display') != 'none') {\r\n");
               $nm_saida->saida("             $(\"#save_grid_\" + pos).removeClass(\"selected\");\r\n");
               $nm_saida->saida("             scBtnSaveGridHide(pos);\r\n");
               $nm_saida->saida("             return;\r\n");
           $nm_saida->saida("         }\r\n");
           $nm_saida->saida("       }\r\n");
     }
           $nm_saida->saida("     $.ajax({\r\n");
           $nm_saida->saida("       type: \"POST\",\r\n");
           $nm_saida->saida("       dataType: \"html\",\r\n");
           $nm_saida->saida("       url: \"grid_resoluciones_save_grid.php\",\r\n");
           $nm_saida->saida("       data: \"str_save_grid_option=\"+ tipo +\"&path_img=" . $this->Ini->path_img_global . "&path_btn=" . $this->Ini->path_botoes . "&script_case_init=" . $this->Ini->sc_page . "&script_origem=\" + origem + \"&embbed_groupby=\" + embbed + \"&toolbar_pos=\" + pos + \"&format=\" + format\r\n");
           $nm_saida->saida("     }).done(function(data) {\r\n");
           $nm_saida->saida("     if($(\"#id_div_save_grid_new_\" + pos).length > 0)\r\n");
           $nm_saida->saida("     {\r\n");
           $nm_saida->saida("       str_width  = $(document).width();\r\n");
           $nm_saida->saida("       str_height = $(document).height();\r\n");
           $nm_saida->saida("       $(\"#id_div_save_grid_new_\" + pos).html(data);\r\n");
           $nm_saida->saida("       $(\"#id_div_save_grid_new_\" + pos).show();\r\n");
           $nm_saida->saida("       saveGridAdjustHeightWidth(pos, str_width, str_height);\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     else\r\n");
           $nm_saida->saida("     {\r\n");
           $nm_saida->saida("       $(\"#sc_id_save_grid_placeholder_\" + pos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("       $(\"#sc_id_save_grid_placeholder_\" + pos).find(\"td\").html(data);\r\n");
           $nm_saida->saida("       $(\"#sc_id_save_grid_placeholder_\" + pos).show();\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("   }\r\n");
$nm_saida->saida("function scBtnSaveGridSessionResponse(opcao, parm, pos)\r\n");
$nm_saida->saida("{\r\n");
$nm_saida->saida("    $.ajax({\r\n");
$nm_saida->saida("      type: \"POST\",\r\n");
$nm_saida->saida("      url: \"grid_resoluciones_save_grid.php\",\r\n");
$nm_saida->saida("      data: \"ajax_ctrl=proc_ajax&script_case_init=" . $this->Ini->sc_page . "&Fsave_ok=\"+ opcao +\"&parm=\"+ parm +\"&toolbar_pos=\" + pos\r\n");
$nm_saida->saida("    })\r\n");
$nm_saida->saida("     .done(function(jsonReturn) {\r\n");
$nm_saida->saida("            var i, oResp;\r\n");
$nm_saida->saida("            Tst_integrid = jsonReturn.trim();\r\n");
$nm_saida->saida("            if (\"{\" != Tst_integrid.substr(0, 1)) {\r\n");
$nm_saida->saida("             alert (jsonReturn);\r\n");
$nm_saida->saida("             return;\r\n");
$nm_saida->saida("            }\r\n");
$nm_saida->saida("            eval(\"oResp = \" + jsonReturn);\r\n");
$nm_saida->saida("            if (oResp[\"setHtml\"]) {\r\n");
$nm_saida->saida("                for (i = 0; i < oResp[\"setHtml\"].length; i++) {\r\n");
$nm_saida->saida("                    $(\"#\" + oResp[\"setHtml\"][i][\"field\"]).html(oResp[\"setHtml\"][i][\"value\"]);\r\n");
$nm_saida->saida("                }\r\n");
$nm_saida->saida("            }\r\n");
$nm_saida->saida("            if (oResp[\"setDisplay\"]) {\r\n");
$nm_saida->saida("                for (i = 0; i < oResp[\"setDisplay\"].length; i++) {\r\n");
$nm_saida->saida("                    $(\"#\" + oResp[\"setDisplay\"][i][\"field\"]).css(\"display\", oResp[\"setDisplay\"][i][\"value\"]);\r\n");
$nm_saida->saida("                }\r\n");
$nm_saida->saida("            }\r\n");
$nm_saida->saida("            if (oResp[\"Fsave_ok\"] && oResp[\"Fsave_ok\"] != '') {\r\n");
$nm_saida->saida("                  if(oResp[\"Fsave_ok\"] == 'save_conf_grid')\r\n");
$nm_saida->saida("                  {                    alert(\"" . $this->Ini->Nm_lang['lang_othr_savegrid_save_msge'] . "\");                  }\r\n");
$nm_saida->saida("                  else if(oResp[\"Fsave_ok\"] == 'select_conf_grid')\r\n");
$nm_saida->saida("                  {\r\n");
$nm_saida->saida("                      nm_gp_move('igual', '0');\r\n");
$nm_saida->saida("                  }\r\n");
$nm_saida->saida("                  else if(oResp[\"Fsave_ok\"] == 'default')\r\n");
$nm_saida->saida("                  {\r\n");
$nm_saida->saida("                      nm_gp_move('igual', '0');\r\n");
$nm_saida->saida("                  }\r\n");
$nm_saida->saida("            }\r\n");
$nm_saida->saida("            if (oResp[\"toolbar_pos\"] && oResp[\"toolbar_pos\"] != '') {\r\n");
$nm_saida->saida("                $('#sc_btgp_div_grid_session_' + oResp[\"toolbar_pos\"]).hide();\r\n");
$nm_saida->saida("                $('#save_grid_session_' + oResp[\"toolbar_pos\"]).removeClass('selected');\r\n");
$nm_saida->saida("            }\r\n");
$nm_saida->saida("    });\r\n");
$nm_saida->saida("}\r\n");
$nm_saida->saida("function scBtnSaveGridSessionSave(pos){\r\n");
$nm_saida->saida("    scBtnSaveGridSessionResponse('save_conf_grid', 'session', pos);\r\n");
$nm_saida->saida("}\r\n");
$nm_saida->saida("function scBtnSaveGridSessionLoad(pos){\r\n");
$nm_saida->saida("    scBtnSaveGridSessionResponse('select_conf_grid', 'session', pos);\r\n");
$nm_saida->saida("}\r\n");
$nm_saida->saida("function scBtnSaveGridSessionReset(pos){\r\n");
$nm_saida->saida("    scBtnSaveGridSessionResponse('default', 'session', pos);\r\n");
$nm_saida->saida("}\r\n");
           $nm_saida->saida("   function saveGridAdjustHeightWidth(pos, str_width, str_height) {\r\n");
           $nm_saida->saida("       if(($('#save_grid_' + pos).offset().top+($('#id_div_save_grid_new_' + pos).height() * 2)+10) >= str_height)\r\n");
           $nm_saida->saida("       {\r\n");
           $nm_saida->saida("           $('#id_div_save_grid_new_' + pos).offset({top:($('#save_grid_' + pos).offset().top-($('#save_grid_' + pos).height()/2)-$('#id_div_save_grid_new_' + pos).height())});\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("       if(($('#save_grid_' + pos).offset().left + $('#id_div_save_grid_new_' + pos).outerWidth() +10) >= str_width)\r\n");
           $nm_saida->saida("       {\r\n");
           $nm_saida->saida("           $('#id_div_save_grid_new_' + pos).css('left', str_width - $('#id_div_save_grid_new_' + pos).outerWidth() - 50)\r\n");
           $nm_saida->saida("       }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnSaveGridHide(sPos) {\r\n");
           $nm_saida->saida("     $(\"#sc_id_save_grid_placeholder_\" + sPos).hide();\r\n");
           $nm_saida->saida("     $(\"#sc_id_save_grid_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnSelCamposShow(sUrl, sPos) {\r\n");
           $nm_saida->saida("     if ($(\"#sc_id_sel_campos_placeholder_\" + sPos).css('display') != 'none') {\r\n");
           if ($_SESSION['scriptcase']['proc_mobile']) { 
               $nm_saida->saida("         //return;\r\n");
           }
           else {
               $nm_saida->saida("         scBtnSelCamposHide(sPos);\r\n");
               $nm_saida->saida("         $(\"#selcmp_\" + sPos).removeClass(\"selected\");\r\n");
               $nm_saida->saida("         return;\r\n");
           }
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     $.ajax({\r\n");
           $nm_saida->saida("       type: \"GET\",\r\n");
           $nm_saida->saida("       dataType: \"html\",\r\n");
           $nm_saida->saida("       url: sUrl\r\n");
           $nm_saida->saida("     }).done(function(data) {\r\n");
           $nm_saida->saida("       $(\"#sc_id_sel_campos_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("       $(\"#sc_id_sel_campos_placeholder_\" + sPos).find(\"td\").html(data);\r\n");
           $nm_saida->saida("       $(\"#sc_id_sel_campos_placeholder_\" + sPos).show();\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnSelCamposHide(sPos) {\r\n");
           $nm_saida->saida("     $(\"#sc_id_sel_campos_placeholder_\" + sPos).hide();\r\n");
           $nm_saida->saida("     $(\"#sc_id_sel_campos_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnOrderCamposShow(sUrl, sPos) {\r\n");
           $nm_saida->saida("     if ($(\"#sc_id_order_campos_placeholder_\" + sPos).css('display') != 'none') {\r\n");
           if ($_SESSION['scriptcase']['proc_mobile']) { 
               $nm_saida->saida("         //return;\r\n");
           }
           else {
               $nm_saida->saida("         scBtnOrderCamposHide(sPos);\r\n");
               $nm_saida->saida("         $(\"#ordcmp_\" + sPos).removeClass(\"selected\");\r\n");
               $nm_saida->saida("         return;\r\n");
           }
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("     $.ajax({\r\n");
           $nm_saida->saida("       type: \"GET\",\r\n");
           $nm_saida->saida("       dataType: \"html\",\r\n");
           $nm_saida->saida("       url: sUrl\r\n");
           $nm_saida->saida("     }).done(function(data) {\r\n");
           $nm_saida->saida("       $(\"#sc_id_order_campos_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("       $(\"#sc_id_order_campos_placeholder_\" + sPos).find(\"td\").html(data);\r\n");
           $nm_saida->saida("       $(\"#sc_id_order_campos_placeholder_\" + sPos).show();\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnOrderCamposHide(sPos) {\r\n");
           $nm_saida->saida("     $(\"#sc_id_order_campos_placeholder_\" + sPos).hide();\r\n");
           $nm_saida->saida("     $(\"#sc_id_order_campos_placeholder_\" + sPos).find(\"td\").html(\"\");\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnGrpShow(sGroup) {\r\n");
           $nm_saida->saida("     if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };\r\n");
           $nm_saida->saida("     $('#sc_btgp_btn_' + sGroup).addClass('selected');\r\n");
           $nm_saida->saida("     var btnPos = $('#sc_btgp_btn_' + sGroup).offset();\r\n");
           $nm_saida->saida("     scBtnGrpStatus[sGroup] = 'open';\r\n");
           $nm_saida->saida("     $('#sc_btgp_btn_' + sGroup).mouseout(function() {\r\n");
           $nm_saida->saida("       scBtnGrpStatus[sGroup] = '';\r\n");
           $nm_saida->saida("       setTimeout(function() {\r\n");
           $nm_saida->saida("         scBtnGrpHide(sGroup, false);\r\n");
           $nm_saida->saida("       }, 1000);\r\n");
           $nm_saida->saida("     }).mouseover(function() {\r\n");
           $nm_saida->saida("       scBtnGrpStatus[sGroup] = 'over';\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("     $('#sc_btgp_div_' + sGroup + ' span a').click(function() {\r\n");
           $nm_saida->saida("       scBtnGrpStatus[sGroup] = 'out';\r\n");
           $nm_saida->saida("       scBtnGrpHide(sGroup, false);\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("     $('#sc_btgp_div_' + sGroup).css({\r\n");
           $nm_saida->saida("       'left': btnPos.left\r\n");
           $nm_saida->saida("     })\r\n");
           $nm_saida->saida("     .mouseover(function() {\r\n");
           $nm_saida->saida("       scBtnGrpStatus[sGroup] = 'over';\r\n");
           $nm_saida->saida("     })\r\n");
           $nm_saida->saida("     .mouseleave(function() {\r\n");
           $nm_saida->saida("       scBtnGrpStatus[sGroup] = 'out';\r\n");
           $nm_saida->saida("       setTimeout(function() {\r\n");
           $nm_saida->saida("         scBtnGrpHide(sGroup, false);\r\n");
           $nm_saida->saida("       }, 1000);\r\n");
           $nm_saida->saida("     })\r\n");
           $nm_saida->saida("     .show('fast');\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   function scBtnGrpHide(sGroup, bForce) {\r\n");
           $nm_saida->saida("     if (bForce || 'over' != scBtnGrpStatus[sGroup]) {\r\n");
           $nm_saida->saida("       $('#sc_btgp_div_' + sGroup).hide('fast');\r\n");
           $nm_saida->saida("       $('#sc_btgp_btn_' + sGroup).removeClass('selected');\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("   }\r\n");
           $nm_saida->saida("   </script> \r\n");
       } 
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['num_css']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['num_css'] = rand(0, 1000);
       }
       $write_css = true;
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && !$this->Print_All && $this->NM_opcao != "print" && $this->NM_opcao != "pdf")
       {
           $write_css = false;
       }
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'])
       {
           $write_css = true;
       }
       if ($write_css) {$NM_css = @fopen($this->Ini->root . $this->Ini->path_imag_temp . '/sc_css_grid_resoluciones_grid_' . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['num_css'] . '.css', 'w');}
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
       {
           $this->NM_field_over  = 0;
           $this->NM_field_click = 0;
           $Css_sub_cons = array();
           if (($this->NM_opcao == "print" && $GLOBALS['nmgp_cor_print'] == "PB") || ($this->NM_opcao == "pdf" &&  $GLOBALS['nmgp_tipo_pdf'] == "pb") || ($_SESSION['scriptcase']['contr_link_emb'] == "pdf" &&  $GLOBALS['nmgp_tipo_pdf'] == "pb")) 
           { 
               $NM_css_file = $this->Ini->str_schema_all . "_grid_bw.css";
               $NM_css_dir  = $this->Ini->str_schema_all . "_grid_bw" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
               if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css_bw'])) 
               { 
                   foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css_bw'] as $Apl => $Css_apl)
                   {
                       $Css_sub_cons[] = $Css_apl;
                       $Css_sub_cons[] = str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $Css_apl);
                   }
               } 
           } 
           else 
           { 
               $NM_css_file = $this->Ini->str_schema_all . "_grid.css";
               $NM_css_dir  = $this->Ini->str_schema_all . "_grid" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
               if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css'])) 
               { 
                   foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css'] as $Apl => $Css_apl)
                   {
                       $Css_sub_cons[] = $Css_apl;
                       $Css_sub_cons[] = str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $Css_apl);
                   }
               } 
           } 
           if (is_file($this->Ini->path_css . $NM_css_file))
           {
               $NM_css_attr = file($this->Ini->path_css . $NM_css_file);
               foreach ($NM_css_attr as $NM_line_css)
               {
                   if (substr(trim($NM_line_css), 0, 16) == ".scGridFieldOver" && strpos($NM_line_css, "background-color:") !== false)
                   {
                       $this->NM_field_over = 1;
                   }
                   if (substr(trim($NM_line_css), 0, 17) == ".scGridFieldClick" && strpos($NM_line_css, "background-color:") !== false)
                   {
                       $this->NM_field_click = 1;
                   }
                   $NM_line_css = str_replace("../../img", $this->Ini->path_imag_cab  , $NM_line_css);
                   if ($write_css) {@fwrite($NM_css, "    " .  $NM_line_css . "\r\n");}
               }
           }
           if (is_file($this->Ini->path_css . $NM_css_dir))
           {
               $NM_css_attr = file($this->Ini->path_css . $NM_css_dir);
               foreach ($NM_css_attr as $NM_line_css)
               {
                   if (substr(trim($NM_line_css), 0, 16) == ".scGridFieldOver" && strpos($NM_line_css, "background-color:") !== false)
                   {
                       $this->NM_field_over = 1;
                   }
                   if (substr(trim($NM_line_css), 0, 17) == ".scGridFieldClick" && strpos($NM_line_css, "background-color:") !== false)
                   {
                       $this->NM_field_click = 1;
                   }
                   $NM_line_css = str_replace("../../img", $this->Ini->path_imag_cab  , $NM_line_css);
                   if ($write_css) {@fwrite($NM_css, "    " .  $NM_line_css . "\r\n");}
               }
           }
           if (!empty($Css_sub_cons))
           {
               $Css_sub_cons = array_unique($Css_sub_cons);
               foreach ($Css_sub_cons as $Cada_css_sub)
               {
                   if (is_file($this->Ini->path_css . $Cada_css_sub))
                   {
                       $compl_css = str_replace(".", "_", $Cada_css_sub);
                       $temp_css  = explode("/", $compl_css);
                       if (isset($temp_css[1])) { $compl_css = $temp_css[1];}
                       $NM_css_attr = file($this->Ini->path_css . $Cada_css_sub);
                       foreach ($NM_css_attr as $NM_line_css)
                       {
                           $NM_line_css = str_replace("../../img", $this->Ini->path_imag_cab  , $NM_line_css);
                           if ($write_css) {@fwrite($NM_css, "    ." .  $compl_css . "_" . substr(trim($NM_line_css), 1) . "\r\n");}
                       }
                   }
               }
           }
       }
       if ($write_css) {@fclose($NM_css);}
           $this->NM_css_val_embed .= "win";
           $this->NM_css_ajx_embed .= "ult_set";
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
 { 
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"" . $this->Ini->str_google_fonts . "\" />\r\n");
 } 
       if (!$write_css)
       {
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_grid.css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_grid" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema_dir'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_tab.css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_tab" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" type=\"text/css\" media=\"screen\" />\r\n");
       }
       elseif ($this->NM_opcao == "print" || $this->Print_All)
       {
           $nm_saida->saida("  <style type=\"text/css\">\r\n");
           $NM_css = file($this->Ini->root . $this->Ini->path_imag_temp . '/sc_css_grid_resoluciones_grid_' . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['num_css'] . '.css');
           foreach ($NM_css as $cada_css)
           {
              $nm_saida->saida("  " . str_replace("\r\n", "", $cada_css) . "\r\n");
           }
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema_dir'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("  </style>\r\n");
       }
       else
       {
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"" . $this->Ini->path_imag_temp . "/sc_css_grid_resoluciones_grid_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['num_css'] . ".css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $_SESSION['scriptcase']['erro']['str_schema_dir'] . "\" type=\"text/css\" media=\"screen\" />\r\n");
       }
       $str_iframe_body = ($this->aba_iframe) ? 'marginwidth="0px" marginheight="0px" topmargin="0px" leftmargin="0px"' : '';
       $nm_saida->saida("  <style type=\"text/css\">\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'] != "pdf")
       {
           $nm_saida->saida("  .css_iframes   { margin-bottom: 0px; margin-left: 0px;  margin-right: 0px;  margin-top: 0px; }\r\n");
       }
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
       { 
           $nm_saida->saida("       .ttip {border:1px solid black;font-size:12px;layer-background-color:lightyellow;background-color:lightyellow;color:black;}\r\n");
       } 
       $nm_saida->saida("  </style>\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_btngrp.css\" type=\"text/css\" media=\"screen\" />\r\n");
           $nm_saida->saida("   <link rel=\"stylesheet\" href=\"../_lib/css/" . $this->Ini->str_schema_all . "_btngrp" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css\" type=\"text/css\" media=\"screen\" />\r\n");
       if (!$write_css)
       {
           $nm_saida->saida("   <link rel=\"stylesheet\" type=\"text/css\" href=\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_grid_" . strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css\" />\r\n");
       }
       else
       {
           $nm_saida->saida("  <style type=\"text/css\">\r\n");
           $NM_css = file($this->Ini->root . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_grid_" .strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css");
           foreach ($NM_css as $cada_css)
           {
              $nm_saida->saida("  " . str_replace("\r\n", "", $cada_css) . "\r\n");
           }
  if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert'])
  {
   $nm_saida->saida("      thead { display: table-header-group !important; }\r\n");
   $nm_saida->saida("      tfoot { display: table-row-group !important; }\r\n");
   $nm_saida->saida("      table td, table tr, td, tr, table { page-break-inside: avoid !important; }\r\n");
   $nm_saida->saida("      #summary_body > td { padding: 0px !important; }\r\n");
  }
           $nm_saida->saida("  </style>\r\n");
       }
       if (!empty($this->SC_Buf_onInit))
       { 
       $nm_saida->saida("" . $this->SC_Buf_onInit . "\r\n");
       } 
       $nm_saida->saida("  </HEAD>\r\n");
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $this->Ini->nm_ger_css_emb)
   {
       $this->Ini->nm_ger_css_emb = false;
           $nm_saida->saida("  <style type=\"text/css\">\r\n");
       $NM_css = file($this->Ini->root . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_grid_" .strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css");
       foreach ($NM_css as $cada_css)
       {
           $cada_css = ".grid_resoluciones_" . substr($cada_css, 1);
              $nm_saida->saida("  " . str_replace("\r\n", "", $cada_css) . "\r\n");
       }
           $nm_saida->saida("  </style>\r\n");
   }
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       if (!$this->Ini->Export_html_zip && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'] && ($this->Print_All || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] == "print")) 
       {
           if ($this->Print_All) 
           {
               $nm_saida->saida(" <link rel=\"stylesheet\" type=\"text/css\" href=\"../_lib/buttons/" . $this->Ini->Str_btn_css . "\" /> \r\n");
           }
           $nm_saida->saida("  <body class=\"" . $this->css_scGridPage . "\" " . $str_iframe_body . " style=\"-webkit-print-color-adjust: exact;" . $css_body . "\">\r\n");
           $nm_saida->saida("   <TABLE id=\"sc_table_print\" cellspacing=0 cellpadding=0 align=\"center\" valign=\"top\" " . $this->Tab_width . ">\r\n");
           $nm_saida->saida("     <TR>\r\n");
           $nm_saida->saida("       <TD>\r\n");
           $Cod_Btn = nmButtonOutput($this->arr_buttons, "bprint", "prit_web_page()", "prit_web_page()", "Bprint_print", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + P)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
           $nm_saida->saida("           $Cod_Btn \r\n");
           $nm_saida->saida("       </TD>\r\n");
           $nm_saida->saida("     </TR>\r\n");
           $nm_saida->saida("   </TABLE>\r\n");
           $nm_saida->saida("  <script type=\"text/javascript\" src=\"../_lib/lib/js/jquery-3.6.0.min.js\"></script>\r\n");
           $nm_saida->saida("  <script type=\"text/javascript\">\r\n");
           $nm_saida->saida("     $(\"#Bprint_print\").addClass(\"disabled\").prop(\"disabled\", true);\r\n");
           $nm_saida->saida("     $(function() {\r\n");
           $nm_saida->saida("         $(\"#Bprint_print\").removeClass(\"disabled\").prop(\"disabled\", false);\r\n");
           $nm_saida->saida("     });\r\n");
           $nm_saida->saida("     function prit_web_page()\r\n");
           $nm_saida->saida("     {\r\n");
           $nm_saida->saida("        if ($(\"#Bprint_print\").prop(\"disabled\")) {\r\n");
           $nm_saida->saida("            return;\r\n");
           $nm_saida->saida("        }\r\n");
           $nm_saida->saida("        document.getElementById('sc_table_print').style.display = 'none';\r\n");
           $nm_saida->saida("        var is_safari = navigator.userAgent.indexOf(\"Safari\") > -1;\r\n");
           $nm_saida->saida("        var is_chrome = navigator.userAgent.indexOf('Chrome') > -1\r\n");
           $nm_saida->saida("        if ((is_chrome) && (is_safari)) {is_safari=false;}\r\n");
           $nm_saida->saida("        window.print();\r\n");
           $nm_saida->saida("        if (is_safari) {setTimeout(\"window.close()\", 1000);} else {window.close();}\r\n");
           $nm_saida->saida("     }\r\n");
           $nm_saida->saida("  </script>\r\n");
       }
       else
       {
          $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
          $remove_border = '';
          $vertical_center = '';
           $nm_saida->saida("  <body class=\"" . $this->css_scGridPage . "\" " . $str_iframe_body . " style=\"" . $remove_margin . $vertical_center . $css_body . "\">\r\n");
       }
       $nm_saida->saida("  " . $this->Ini->Ajax_result_set . "\r\n");
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" && !$this->Print_All)
       { 
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total")
           {
           $nm_saida->saida("          <div style=\"height:1px;overflow:hidden\"><H1 style=\"font-size:0;padding:1px\"></H1></div>\r\n");
           }
       } 
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'])
       { 
           $nm_saida->saida("      <div id=\"tooltip\" style=\"position:absolute;visibility:hidden;border:1px solid black;font-size:12px;layer-background-color:lightyellow;background-color:lightyellow;padding:1px;color:black;\"></div>\r\n");
       } 
       $this->Tab_align  = "center";
       $this->Tab_valign = "top";
       $this->Tab_width = "";
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
       { 
           $this->form_navegacao();
           if ($NM_run_iframe != 1) {$this->check_btns();}
       } 
       $nm_saida->saida("   <TABLE id=\"main_table_grid\" cellspacing=0 cellpadding=0 align=\"" . $this->Tab_align . "\" valign=\"" . $this->Tab_valign . "\" " . $this->Tab_width . ">\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert'])
   {
   }
   else
   {
       $nm_saida->saida("     <TR>\r\n");
       $nm_saida->saida("       <TD>\r\n");
       $nm_saida->saida("       <div class=\"scGridBorder\" style=\"" . (isset($remove_border) ? $remove_border : '') . "\">\r\n");
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'])
       { 
           $nm_saida->saida("  <div id=\"id_div_process\" style=\"display: none; margin: 10px; whitespace: nowrap\" class=\"scFormProcessFixed\"><span class=\"scFormProcess\"><img border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" />&nbsp;" . $this->Ini->Nm_lang['lang_othr_prcs'] . "...</span></div>\r\n");
           $nm_saida->saida("  <div id=\"id_div_process_block\" style=\"display: none; margin: 10px; whitespace: nowrap\"><span class=\"scFormProcess\"><img border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" />&nbsp;" . $this->Ini->Nm_lang['lang_othr_prcs'] . "...</span></div>\r\n");
           $nm_saida->saida("  <div id=\"id_fatal_error\" class=\"" . $this->css_scGridLabel . "\" style=\"display: none; position: absolute\"></div>\r\n");
       } 
       $nm_saida->saida("       <TABLE width='100%' cellspacing=0 cellpadding=0>\r\n");
   }
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
       { 
           $nm_saida->saida("    <TR>\r\n");
           $nm_saida->saida("    <TD  colspan=3 style=\"padding: 0px; border-width: 0px; vertical-align: top;\">\r\n");
           $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_A_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_A_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
           $nm_saida->saida("    </TD>\r\n");
           $nm_saida->saida("    </TR>\r\n");
           $nm_saida->saida("    <TR>\r\n");
           $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\">\r\n");
           $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_E_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_E_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
           $nm_saida->saida("    </TD>\r\n");
           $nm_saida->saida("    <td style=\"padding: 0px;  vertical-align: top;\"><table style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" width=\"100%\"><tr>\r\n");
           $nm_saida->saida("    <TD colspan=3 style=\"padding: 0px; border-width: 0px; vertical-align: top;\" width=1>\r\n");
      $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_AL_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_AL_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
           $nm_saida->saida("    </TD>\r\n");
           $nm_saida->saida("    </TR>\r\n");
        } 
   }  
 }  
 function NM_cor_embutida()
 {  
   $compl_css = "";
   include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   {
       $this->arr_buttons = array_merge($this->arr_buttons, $this->Ini->arr_buttons_usr);
       $this->NM_css_val_embed = "sznmxizkjnvl";
       $this->NM_css_ajx_embed = "Ajax_res";
   }
   elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_herda_css'] == "N")
   {
       if (($this->NM_opcao == "print" && $GLOBALS['nmgp_cor_print'] == "PB") || ($this->NM_opcao == "pdf" &&  $GLOBALS['nmgp_tipo_pdf'] == "pb") || ($_SESSION['scriptcase']['contr_link_emb'] == "pdf" &&  $GLOBALS['nmgp_tipo_pdf'] == "pb")) 
       { 
           if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css_bw']['grid_resoluciones']))
           {
               $compl_css = str_replace(".", "_", $_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css_bw']['grid_resoluciones']) . "_";
           } 
       } 
       else 
       { 
           if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css']['grid_resoluciones']))
           {
               $compl_css = str_replace(".", "_", $_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css']['grid_resoluciones']) . "_";
           } 
       }
   }
   $temp_css  = explode("/", $compl_css);
   if (isset($temp_css[1])) { $compl_css = $temp_css[1];}
   $this->css_scGridPage           = $compl_css . "scGridPage";
   $this->css_scGridPageLink       = $compl_css . "scGridPageLink";
   $this->css_scGridToolbar        = $compl_css . "scGridToolbar";
   $this->css_scGridToolbarPadd    = $compl_css . "scGridToolbarPadding";
   $this->css_css_toolbar_obj      = $compl_css . "css_toolbar_obj";
   $this->css_scGridHeader         = $compl_css . "scGridHeader";
   $this->css_scGridHeaderFont     = $compl_css . "scGridHeaderFont";
   $this->css_scGridFooter         = $compl_css . "scGridFooter";
   $this->css_scGridFooterFont     = $compl_css . "scGridFooterFont";
   $this->css_scGridBlock          = $compl_css . "scGridBlock";
   $this->css_scGridBlockFont      = $compl_css . "scGridBlockFont";
   $this->css_scGridBlockAlign     = $compl_css . "scGridBlockAlign";
   $this->css_scGridTotal          = $compl_css . "scGridTotal";
   $this->css_scGridTotalFont      = $compl_css . "scGridTotalFont";
   $this->css_scGridSubtotal       = $compl_css . "scGridSubtotal";
   $this->css_scGridSubtotalFont   = $compl_css . "scGridSubtotalFont";
   $this->css_scGridFieldEven      = $compl_css . "scGridFieldEven";
   $this->css_scGridFieldEvenFont  = $compl_css . "scGridFieldEvenFont";
   $this->css_scGridFieldEvenVert  = $compl_css . "scGridFieldEvenVert";
   $this->css_scGridFieldEvenLink  = $compl_css . "scGridFieldEvenLink";
   $this->css_scGridFieldOdd       = $compl_css . "scGridFieldOdd";
   $this->css_scGridFieldOddFont   = $compl_css . "scGridFieldOddFont";
   $this->css_scGridFieldOddVert   = $compl_css . "scGridFieldOddVert";
   $this->css_scGridFieldOddLink   = $compl_css . "scGridFieldOddLink";
   $this->css_scGridFieldClick     = $compl_css . "scGridFieldClick";
   $this->css_scGridFieldOver      = $compl_css . "scGridFieldOver";
   $this->css_scGridLabel          = $compl_css . "scGridLabel";
   $this->css_scGridLabelVert      = $compl_css . "scGridLabelVert";
   $this->css_scGridLabelFont      = $compl_css . "scGridLabelFont";
   $this->css_scGridLabelLink      = $compl_css . "scGridLabelLink";
   $this->css_scGridTabela         = $compl_css . "scGridTabela";
   $this->css_scGridTabelaTd       = $compl_css . "scGridTabelaTd";
   $this->css_scGridBlockBg        = $compl_css . "scGridBlockBg";
   $this->css_scGridBlockLineBg    = $compl_css . "scGridBlockLineBg";
   $this->css_scGridBlockSpaceBg   = $compl_css . "scGridBlockSpaceBg";
   $this->css_scGridLabelNowrap    = "";
   $this->css_scAppDivMoldura      = $compl_css . "scAppDivMoldura";
   $this->css_scAppDivHeader       = $compl_css . "scAppDivHeader";
   $this->css_scAppDivHeaderText   = $compl_css . "scAppDivHeaderText";
   $this->css_scAppDivContent      = $compl_css . "scAppDivContent";
   $this->css_scAppDivContentText  = $compl_css . "scAppDivContentText";
   $this->css_scAppDivToolbar      = $compl_css . "scAppDivToolbar";
   $this->css_scAppDivToolbarInput = $compl_css . "scAppDivToolbarInput";

   $compl_css_emb = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida']) ? "grid_resoluciones_" : "";
   $this->css_sep = " ";
   $this->css_idcentrocosto_label = $compl_css_emb . "css_idcentrocosto_label";
   $this->css_idcentrocosto_grid_line = $compl_css_emb . "css_idcentrocosto_grid_line";
   $this->css_resolucion_label = $compl_css_emb . "css_resolucion_label";
   $this->css_resolucion_grid_line = $compl_css_emb . "css_resolucion_grid_line";
   $this->css_prefijo_label = $compl_css_emb . "css_prefijo_label";
   $this->css_prefijo_grid_line = $compl_css_emb . "css_prefijo_grid_line";
   $this->css_consecutivo_label = $compl_css_emb . "css_consecutivo_label";
   $this->css_consecutivo_grid_line = $compl_css_emb . "css_consecutivo_grid_line";
   $this->css_movimiento_label = $compl_css_emb . "css_movimiento_label";
   $this->css_movimiento_grid_line = $compl_css_emb . "css_movimiento_grid_line";
   $this->css_res_electronica_label = $compl_css_emb . "css_res_electronica_label";
   $this->css_res_electronica_grid_line = $compl_css_emb . "css_res_electronica_grid_line";
   $this->css_es_pos_electronico_label = $compl_css_emb . "css_es_pos_electronico_label";
   $this->css_es_pos_electronico_grid_line = $compl_css_emb . "css_es_pos_electronico_grid_line";
   $this->css_state_label = $compl_css_emb . "css_state_label";
   $this->css_state_grid_line = $compl_css_emb . "css_state_grid_line";
   $this->css_id_factp_label = $compl_css_emb . "css_id_factp_label";
   $this->css_id_factp_grid_line = $compl_css_emb . "css_id_factp_grid_line";
 }  
 function cabecalho()
 {
     if($_SESSION['scriptcase']['proc_mobile'] && method_exists($this, 'cabecalho_mobile'))
     {
         $this->cabecalho_mobile();
     }
     else if(method_exists($this, 'cabecalho_normal'))
     {
         $this->cabecalho_normal();
     }
 }
// 
//----- 
 function cabecalho_normal()
 {
   global
          $nm_saida;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['maximized'])
   {
       return; 
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['cab']))
   {
       return; 
   }
   $nm_cab_filtro   = ""; 
   $nm_cab_filtrobr = ""; 
   $Str_date = strtolower($_SESSION['scriptcase']['reg_conf']['date_format']);
   $Lim   = strlen($Str_date);
   $Ult   = "";
   $Arr_D = array();
   for ($I = 0; $I < $Lim; $I++)
   {
       $Char = substr($Str_date, $I, 1);
       if ($Char != $Ult)
       {
           $Arr_D[] = $Char;
       }
       $Ult = $Char;
   }
   $Prim = true;
   $Str  = "";
   foreach ($Arr_D as $Cada_d)
   {
       $Str .= (!$Prim) ? $_SESSION['scriptcase']['reg_conf']['date_sep'] : "";
       $Str .= $Cada_d;
       $Prim = false;
   }
   $Str = str_replace("a", "Y", $Str);
   $Str = str_replace("y", "Y", $Str);
   $nm_data_fixa = date($Str); 
   $this->sc_proc_grid = false; 
   $HTTP_REFERER = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : ""; 
   $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
   $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];
   $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'];
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq']))
   {  
       $pos       = 0;
       $trab_pos  = false;
       $pos_tmp   = true; 
       $tmp       = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'];
       while ($pos_tmp)
       {
          $pos = strpos($tmp, "##*@@", $pos);
          if ($pos !== false)
          {
              $trab_pos = $pos;
              $pos += 4;
          }
          else
          {
              $pos_tmp = false;
          }
       }
       $nm_cond_filtro_or  = (substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'], $trab_pos + 5) == "or")  ? " " . trim($this->Ini->Nm_lang['lang_srch_orr_cond']) . " " : "";
       $nm_cond_filtro_and = (substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'], $trab_pos + 5) == "and") ? " " . trim($this->Ini->Nm_lang['lang_srch_and_cond']) . " " : "";
       $nm_cab_filtro   = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cond_pesq'], 0, $trab_pos);
       $nm_cab_filtrobr = str_replace("##*@@", ", " . $nm_cond_filtro_or . $nm_cond_filtro_and . "<br />", $nm_cab_filtro);
       $pos       = 0;
       $trab_pos  = false;
       $pos_tmp   = true; 
       $tmp       = $nm_cab_filtro;
       while ($pos_tmp)
       {
          $pos = strpos($tmp, "##*@@", $pos);
          if ($pos !== false)
          {
              $trab_pos = $pos;
              $pos += 4;
          }
          else
          {
              $pos_tmp = false;
          }
       }
       if ($trab_pos === false)
       {
       }
       else  
       {  
          $nm_cab_filtro = substr($nm_cab_filtro, 0, $trab_pos) . " " .  $nm_cond_filtro_or . $nm_cond_filtro_and . substr($nm_cab_filtro, $trab_pos + 5);
          $nm_cab_filtro = str_replace("##*@@", ", " . $nm_cond_filtro_or . $nm_cond_filtro_and, $nm_cab_filtro);
       }   
   }   
   $this->nm_data->SetaData(date("Y/m/d H:i:s"), "YYYY/MM/DD HH:II:SS"); 
   $nm_saida->saida(" <TR id=\"sc_grid_head\">\r\n");
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sv_dt_head']))
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sv_dt_head'] = array();
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sv_dt_head']['fix'] = $nm_data_fixa;
       $nm_refresch_cab_rod = true;
   } 
   else 
   { 
       $nm_refresch_cab_rod = false;
   } 
   foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sv_dt_head'] as $ind => $val)
   {
       $tmp_var = "sc_data_cab" . $ind;
       if ($$tmp_var != $val)
       {
           $nm_refresch_cab_rod = true;
           break;
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sv_dt_head']['fix'] != $nm_data_fixa)
   {
       $nm_refresch_cab_rod = true;
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'] && $nm_refresch_cab_rod)
   { 
       $_SESSION['scriptcase']['saida_html'] = "";
   } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sv_dt_head']['fix'] = $nm_data_fixa;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   { 
       $nm_saida->saida("  <TD class=\"" . $this->css_scGridTabelaTd . "\" colspan=3 style=\"vertical-align: top\">\r\n");
   } 
   else 
   { 
     if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf']) 
     { 
         $this->NM_calc_span();
           $nm_saida->saida("   <TD colspan=\"" . $this->NM_colspan . "\" class=\"" . $this->css_scGridTabelaTd . "\" style=\"vertical-align: top\">\r\n");
     } 
     else if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert']) 
     {
         if($this->Tem_tab_vert)
         {
           $nm_saida->saida("   <TD colspan=\"2\" class=\"" . $this->css_scGridTabelaTd . "\" style=\"vertical-align: top\">\r\n");
         }
         else{
           $nm_saida->saida("   <TD class=\"" . $this->css_scGridTabelaTd . "\" style=\"vertical-align: top\">\r\n");
         }
     }
     else{
           $nm_saida->saida("  <TD class=\"" . $this->css_scGridTabelaTd . "\" style=\"vertical-align: top\">\r\n");
     }
   } 
   $nm_saida->saida("<style>\r\n");
   $nm_saida->saida("#lin1_col1 { padding-left:9px; padding-top:7px;  height:27px; overflow:hidden; text-align:left;}			 \r\n");
   $nm_saida->saida("#lin1_col2 { padding-right:9px; padding-top:7px; height:27px; text-align:right; overflow:hidden;   font-size:12px; font-weight:normal;}\r\n");
   $nm_saida->saida("</style>\r\n");
   $nm_saida->saida("<div style=\"width: 100%\">\r\n");
   $nm_saida->saida(" <div class=\"" . $this->css_scGridHeader . "\" style=\"height:11px; display: block; border-width:0px; \"></div>\r\n");
   $nm_saida->saida(" <div style=\"height:37px; border-width:0px 0px 1px 0px;  border-style: dashed; border-color:#ddd; display: block\">\r\n");
   $nm_saida->saida(" 	<table style=\"width:100%; border-collapse:collapse; padding:0;\">\r\n");
   $nm_saida->saida("    	<tr>\r\n");
   $nm_saida->saida("        	<td id=\"lin1_col1\" class=\"" . $this->css_scGridHeaderFont . "\"><span>Resoluciones de facturación</span></td>\r\n");
   $nm_saida->saida("            <td id=\"lin1_col2\" class=\"" . $this->css_scGridHeaderFont . "\"><span>" . $nm_data_fixa . "</span></td>\r\n");
   $nm_saida->saida("        </tr>\r\n");
   $nm_saida->saida("    </table>		 \r\n");
   $nm_saida->saida(" </div>\r\n");
   $nm_saida->saida("</div>\r\n");
   $nm_saida->saida("  </TD>\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'] && $nm_refresch_cab_rod)
   { 
       $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_head', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
       $_SESSION['scriptcase']['saida_html'] = "";
   } 
   $nm_saida->saida(" </TR>\r\n");
 }
// 
 function label_grid($linhas = 0)
 {
   global 
           $nm_saida;
   static $nm_seq_titulos   = 0; 
   $contr_embutida = false;
   $salva_htm_emb  = "";
   if (1 < $linhas)
   {
      $this->Lin_impressas++;
   }
   $nm_seq_titulos++; 
   $tmp_header_row = $nm_seq_titulos;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['exibe_titulos'] != "S")
   { 
   } 
   else 
   { 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_label'])
      { 
          if (!isset($_SESSION['scriptcase']['saida_var']) || !$_SESSION['scriptcase']['saida_var']) 
          { 
              $_SESSION['scriptcase']['saida_var']  = true;
              $_SESSION['scriptcase']['saida_html'] = "";
              $contr_embutida = true;
          } 
          else 
          { 
              $salva_htm_emb = $_SESSION['scriptcase']['saida_html'];
              $_SESSION['scriptcase']['saida_html'] = "";
          } 
      } 
   $nm_saida->saida("    <TR id=\"tit_grid_resoluciones__SCCS__" . $nm_seq_titulos . "\" align=\"center\" class=\"" . $this->css_scGridLabel . " sc-ui-grid-header-row sc-ui-grid-header-row-grid_resoluciones-" . $tmp_header_row . "\">\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_label']) { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridBlockBg . "\" style=\"width: " . $this->width_tabula_quebra . "; display:" . $this->width_tabula_display . ";\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_id_factp_label'] . "\" >&nbsp;</TD>\r\n");
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq']) { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_id_factp_label'] . "\" >&nbsp;</TD>\r\n");
   } 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_id_factp_label'] . "\" >&nbsp;</TD>\r\n");
   } 
   foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'] as $Cada_label)
   { 
       $NM_func_lab = "NM_label_" . $Cada_label;
       $this->$NM_func_lab();
   } 
   $nm_saida->saida("</TR>\r\n");
     if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_label'])
     { 
         if (isset($_SESSION['scriptcase']['saida_var']) && $_SESSION['scriptcase']['saida_var'])
         { 
             $Cod_Html = $_SESSION['scriptcase']['saida_html'];
             $pos_tag = strpos($Cod_Html, "<TD ");
             $Cod_Html = substr($Cod_Html, $pos_tag);
             $pos      = 0;
             $pos_tag  = false;
             $pos_tmp  = true; 
             $tmp      = $Cod_Html;
             while ($pos_tmp)
             {
                $pos = strpos($tmp, "</TR>", $pos);
                if ($pos !== false)
                {
                    $pos_tag = $pos;
                    $pos += 4;
                }
                else
                {
                    $pos_tmp = false;
                }
             }
             $Cod_Html = substr($Cod_Html, 0, $pos_tag);
             $Nm_temp = explode("</TD>", $Cod_Html);
             $css_emb = "<style type=\"text/css\">";
             $NM_css = file($this->Ini->root . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_grid_" .strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) . ".css");
             foreach ($NM_css as $cada_css)
             {
                 $css_emb .= ".grid_resoluciones_" . substr($cada_css, 1);
             }
             $css_emb .= "</style>";
             $Cod_Html = $css_emb . $Cod_Html;
             $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cols_emb'] = count($Nm_temp) - 1;
             if ($contr_embutida) 
             { 
                 $_SESSION['scriptcase']['saida_var']  = false;
                 $nm_saida->saida($Cod_Html);
             } 
             else 
             { 
                 $_SESSION['scriptcase']['saida_html'] = $salva_htm_emb . $Cod_Html;
             } 
         } 
     } 
   } 
 }
 function NM_label_idcentrocosto()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['idcentrocosto'])) ? $this->New_label['idcentrocosto'] : "Sede"; 
   if (!isset($this->NM_cmp_hidden['idcentrocosto']) || $this->NM_cmp_hidden['idcentrocosto'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_idcentrocosto_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_idcentrocosto_label'] . "\" >\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
      $link_img = "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] == 'idcentrocosto')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] == "desc")
          {
              $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos) || $this->Ini->Label_sort_pos == "right")
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
   $nm_saida->saida("<a href=\"javascript:nm_gp_submit2('idcentrocosto')\" class=\"" . $this->css_scGridLabelLink . "\"" . $Css_compl_sort . ">" . $link_img . "</a>\r\n");
   }
   else
   {
   $nm_saida->saida("" . nl2br($SC_Label) . "\r\n");
   }
   $nm_saida->saida("</TD>\r\n");
   } 
 }
 function NM_label_resolucion()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['resolucion'])) ? $this->New_label['resolucion'] : "Descripción de resolución"; 
   if (!isset($this->NM_cmp_hidden['resolucion']) || $this->NM_cmp_hidden['resolucion'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_resolucion_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_resolucion_label'] . "\" >\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
      $link_img = "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] == 'resolucion')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] == "desc")
          {
              $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos) || $this->Ini->Label_sort_pos == "right")
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
   $nm_saida->saida("<a href=\"javascript:nm_gp_submit2('resolucion')\" class=\"" . $this->css_scGridLabelLink . "\"" . $Css_compl_sort . ">" . $link_img . "</a>\r\n");
   }
   else
   {
   $nm_saida->saida("" . nl2br($SC_Label) . "\r\n");
   }
   $nm_saida->saida("</TD>\r\n");
   } 
 }
 function NM_label_prefijo()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['prefijo'])) ? $this->New_label['prefijo'] : "Prefijo"; 
   if (!isset($this->NM_cmp_hidden['prefijo']) || $this->NM_cmp_hidden['prefijo'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_prefijo_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_prefijo_label'] . "\" >\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
      $link_img = "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] == 'prefijo')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] == "desc")
          {
              $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos) || $this->Ini->Label_sort_pos == "right")
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
   $nm_saida->saida("<a href=\"javascript:nm_gp_submit2('prefijo')\" class=\"" . $this->css_scGridLabelLink . "\"" . $Css_compl_sort . ">" . $link_img . "</a>\r\n");
   }
   else
   {
   $nm_saida->saida("" . nl2br($SC_Label) . "\r\n");
   }
   $nm_saida->saida("</TD>\r\n");
   } 
 }
 function NM_label_consecutivo()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['consecutivo'])) ? $this->New_label['consecutivo'] : "Consecutivo actual"; 
   if (!isset($this->NM_cmp_hidden['consecutivo']) || $this->NM_cmp_hidden['consecutivo'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_consecutivo_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_consecutivo_label'] . "\" >\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
      $link_img = "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] == 'consecutivo')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] == "desc")
          {
              $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos) || $this->Ini->Label_sort_pos == "right")
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
   $nm_saida->saida("<a href=\"javascript:nm_gp_submit2('consecutivo')\" class=\"" . $this->css_scGridLabelLink . "\"" . $Css_compl_sort . ">" . $link_img . "</a>\r\n");
   }
   else
   {
   $nm_saida->saida("" . nl2br($SC_Label) . "\r\n");
   }
   $nm_saida->saida("</TD>\r\n");
   } 
 }
 function NM_label_movimiento()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['movimiento'])) ? $this->New_label['movimiento'] : "Tipo de documento"; 
   if (!isset($this->NM_cmp_hidden['movimiento']) || $this->NM_cmp_hidden['movimiento'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_movimiento_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_movimiento_label'] . "\" >\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
      $link_img = "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] == 'movimiento')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] == "desc")
          {
              $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos) || $this->Ini->Label_sort_pos == "right")
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
   $nm_saida->saida("<a href=\"javascript:nm_gp_submit2('movimiento')\" class=\"" . $this->css_scGridLabelLink . "\"" . $Css_compl_sort . ">" . $link_img . "</a>\r\n");
   }
   else
   {
   $nm_saida->saida("" . nl2br($SC_Label) . "\r\n");
   }
   $nm_saida->saida("</TD>\r\n");
   } 
 }
 function NM_label_res_electronica()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['res_electronica'])) ? $this->New_label['res_electronica'] : "Tipo Resolución"; 
   if (!isset($this->NM_cmp_hidden['res_electronica']) || $this->NM_cmp_hidden['res_electronica'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_res_electronica_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_res_electronica_label'] . "\" >" . nl2br($SC_Label) . "</TD>\r\n");
   } 
 }
 function NM_label_es_pos_electronico()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['es_pos_electronico'])) ? $this->New_label['es_pos_electronico'] : "¿Es POS ELECTRÓNICO?"; 
   if (!isset($this->NM_cmp_hidden['es_pos_electronico']) || $this->NM_cmp_hidden['es_pos_electronico'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_es_pos_electronico_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_es_pos_electronico_label'] . "\" >" . nl2br($SC_Label) . "</TD>\r\n");
   } 
 }
 function NM_label_state()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['state'])) ? $this->New_label['state'] : "Estado"; 
   if (!isset($this->NM_cmp_hidden['state']) || $this->NM_cmp_hidden['state'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_state_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_state_label'] . "\" >" . nl2br($SC_Label) . "</TD>\r\n");
   } 
 }
 function NM_label_id_factp()
 {
   global $nm_saida;
   $SC_Label = (isset($this->New_label['id_factp'])) ? $this->New_label['id_factp'] : "Id Factp"; 
   if (!isset($this->NM_cmp_hidden['id_factp']) || $this->NM_cmp_hidden['id_factp'] != "off") { 
   $nm_saida->saida("     <TD class=\"" . $this->css_scGridLabelFont . $this->css_sep . $this->css_id_factp_label . "\"  style=\"" . $this->css_scGridLabelNowrap . "" . $this->Css_Cmp['css_id_factp_label'] . "\" >\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
      $link_img = "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_cmp'] == 'id_factp')
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ordem_label'] == "desc")
          {
              $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos) || $this->Ini->Label_sort_pos == "right")
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span><IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/>";
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\"/><span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
   $nm_saida->saida("<a href=\"javascript:nm_gp_submit2('id_factp')\" class=\"" . $this->css_scGridLabelLink . "\"" . $Css_compl_sort . ">" . $link_img . "</a>\r\n");
   }
   else
   {
   $nm_saida->saida("" . nl2br($SC_Label) . "\r\n");
   }
   $nm_saida->saida("</TD>\r\n");
   } 
 }
// 
//----- 
 function grid($linhas = 0)
 {
    global 
           $nm_saida;
   $fecha_tr               = "</tr>";
   $this->Ini->qual_linha  = "par";
   $HTTP_REFERER = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : ""; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['rows_emb'] = 0;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ini_cor_grid']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ini_cor_grid'] == "impar")
       {
           $this->Ini->qual_linha = "impar";
           unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ini_cor_grid']);
       }
   }
   static $nm_seq_execucoes = 0; 
   static $nm_seq_titulos   = 0; 
   $this->SC_ancora = "";
   $this->Rows_span = 1;
   $nm_seq_execucoes++; 
   $nm_seq_titulos++; 
   $this->nm_prim_linha  = true; 
   $this->Ini->nm_cont_lin = 0; 
   $this->sc_where_orig    = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_orig'];
   $this->sc_where_atual   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq'];
   $this->sc_where_filtro  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['where_pesq_filtro'];
   if (!$this->grid_emb_form && isset($_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit']) && $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'] != '')
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['mostra_edit'] = $_SESSION['scriptcase']['sc_apl_conf']['grid_resoluciones']['lig_edit'];
   }
   if (!empty($this->nm_grid_sem_reg))
   {
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
       {
           $this->Lin_impressas++;
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
           {
               if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cols_emb']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cols_emb']))
               {
                   $cont_col = 0;
                   foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'] as $cada_field)
                   {
                       $cont_col++;
                   }
                   $NM_span_sem_reg = $cont_col - 1;
               }
               else
               {
                   $NM_span_sem_reg  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cols_emb'];
               }
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['rows_emb']++;
               $nm_saida->saida("  <TR> <TD class=\"" . $this->css_scGridTabelaTd . " " . "\" colspan = \"$NM_span_sem_reg\" align=\"center\" style=\"vertical-align: top;font-family:" . $this->Ini->texto_fonte_tipo_impar . ";font-size:12px;color:#000000;\">\r\n");
               $nm_saida->saida("     " . $this->nm_grid_sem_reg . "</TD> </TR>\r\n");
               $nm_saida->saida("##NM@@\r\n");
               $this->rs_grid->Close();
           }
           else
           {
               $nm_saida->saida("<table id=\"apl_grid_resoluciones#?#$nm_seq_execucoes\" width=\"100%\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\">\r\n");
               $nm_saida->saida("  <tr><td class=\"" . $this->css_scGridTabelaTd . " " . "\" style=\"font-family:" . $this->Ini->texto_fonte_tipo_impar . ";font-size:12px;color:#000000;\"><table style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" width=\"100%\">\r\n");
               $nm_id_aplicacao = "";
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['cab_embutida'] != "S")
               {
                   $this->label_grid($linhas);
               }
               $this->NM_calc_span();
               $nm_saida->saida("  <tr><td class=\"" . $this->css_scGridFieldOdd . "\"  style=\"padding: 0px; font-family:" . $this->Ini->texto_fonte_tipo_impar . ";font-size:12px;color:#000000;\" colspan = \"" . $this->NM_colspan . "\" align=\"center\">\r\n");
               $nm_saida->saida("     " . $this->nm_grid_sem_reg . "\r\n");
               $nm_saida->saida("  </td></tr>\r\n");
               $nm_saida->saida("  </table></td></tr></table>\r\n");
               $this->Lin_final = $this->rs_grid->EOF;
               if ($this->Lin_final)
               {
                   $this->rs_grid->Close();
               }
           }
       }
       else
       {
           $nm_saida->saida(" <TR> \r\n");
           if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && 
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
           { 
           $nm_saida->saida("    <TD >\r\n");
           $nm_saida->saida("    <TABLE cellspacing=0 cellpadding=0 width='100%'>\r\n");
               $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\" width=1>\r\n");
      $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_EL_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_EL_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
               $nm_saida->saida("    </TD>\r\n");
               $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\"><TABLE style=\"padding: 0px; border-spacing: 0px; border-width: 0px;\" width=\"100%\"><TR>\r\n");
           } 
           $nm_saida->saida("  <td " . $this->Grid_body . " class=\"" . $this->css_scGridTabelaTd . " " . $this->css_scGridFieldOdd . "\" align=\"center\" style=\"vertical-align: top;font-family:" . $this->Ini->texto_fonte_tipo_impar . ";font-size:12px;color:#000000;\">\r\n");
           if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['force_toolbar']))
           { 
               $this->force_toolbar = true;
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['force_toolbar'] = true;
           } 
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
           { 
               $_SESSION['scriptcase']['saida_html'] = "";
           } 
           $nm_saida->saida("  " . $this->nm_grid_sem_reg . "\r\n");
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
           { 
               $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_body', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
               $this->Ini->Arr_result['setSrc'][] = array('field' => 'nmsc_iframe_liga_A_grid_resoluciones', 'value' => 'NM_Blank_Page.htm');
               $this->Ini->Arr_result['setSrc'][] = array('field' => 'nmsc_iframe_liga_D_grid_resoluciones', 'value' => 'NM_Blank_Page.htm');
               $this->Ini->Arr_result['setSrc'][] = array('field' => 'nmsc_iframe_liga_E_grid_resoluciones', 'value' => 'NM_Blank_Page.htm');
               $_SESSION['scriptcase']['saida_html'] = "";
           } 
           $nm_saida->saida("  </td></tr>\r\n");
           if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" &&
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
           { 
               $nm_saida->saida("</TABLE></TD>\r\n");
               $nm_saida->saida("<TD style=\"padding: 0px; border-width: 0px;\" valign=\"top\" width=1>\r\n");
      $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_DL_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_DL_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
               $nm_saida->saida("</TD>\r\n");
               $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\">\r\n");
               $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_D_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_D_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
               $nm_saida->saida("    </TD>\r\n");
               $nm_saida->saida("    </TR>\r\n");
           } 
       $nm_saida->saida("</TABLE>\r\n");
       }
       return;
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       $nm_saida->saida("<table id=\"apl_grid_resoluciones#?#$nm_seq_execucoes\" width=\"100%\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\">\r\n");
       $nm_saida->saida(" <TR> \r\n");
       $nm_id_aplicacao = "";
   } 
   else 
   { 
if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
{
}
else
{
       $nm_saida->saida("    <TR> \r\n");
}
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && 
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
       { 
           $nm_saida->saida("    <TD  colspan=3>\r\n");
           $nm_saida->saida("    <TABLE cellspacing=0 cellpadding=0 width='100%'>\r\n");
           $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\" width=1>\r\n");
      $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_EL_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_EL_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
           $nm_saida->saida("    </TD>\r\n");
           $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\"><TABLE style=\"padding: 0px; border-spacing: 0px; border-width: 0px;\" width=\"100%\"><TR>\r\n");
       } 
       $nm_id_aplicacao = " id=\"apl_grid_resoluciones#?#1\"";
   } 
   $TD_padding = (!$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf") ? "padding: 0px !important;" : "";
if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert'])
{
}
else
{
   $nm_saida->saida("  <TD " . $this->Grid_body . " class=\"" . $this->css_scGridTabelaTd . "\" style=\"vertical-align: top;text-align: center;" . $TD_padding . "\">\r\n");
}
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
   { 
       $_SESSION['scriptcase']['saida_html'] = "";
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'])
   { 
       $nm_saida->saida("        <div id=\"div_FBtn_Run\" style=\"display: none\"> \r\n");
       $nm_saida->saida("        <form name=\"Fpesq\" method=post>\r\n");
       $nm_saida->saida("         <input type=hidden name=\"nm_ret_psq\"> \r\n");
       $nm_saida->saida("        </div> \r\n");
   } 
if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf']) { 
    if ($this->pdf_all_cab != "S") {
        $this->cabecalho();
    }
    $nm_saida->saida("              <thead>\r\n");
    if ($this->pdf_all_cab == "S") {
        $this->cabecalho();
    }
    if ($this->pdf_all_label == "S") {
        $this->label_grid();
    }
}
 if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf']) { 
 }else { 
   $nm_saida->saida("   <TABLE class=\"" . $this->css_scGridTabela . "\" id=\"sc-ui-grid-body-f0931ce6\" align=\"center\" " . $nm_id_aplicacao . " width=\"100%\">\r\n");
 }
 if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert']) { 
    $nm_saida->saida("</thead>\r\n");
 }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] && $this->pdf_all_label != "S" && $this->pdf_label_group != "S") 
   { 
      $this->label_grid($linhas);
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
   { 
       $_SESSION['scriptcase']['saida_html'] = "";
   } 
// 
   $nm_quant_linhas = 0 ;
   $this->nm_inicio_pag = 0;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf")
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] = 0;
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total")
   {
       $NM_prim_qb = true;
   }
   $this->nmgp_prim_pag_pdf = true;
   $this->Break_pag_pdf = array();
   $this->Break_pag_prt = array();
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Config_Page_break_PDF'] = "N";
   if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Page_break_PDF']))
   {
       if (isset($this->Break_pag_pdf[$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby']]))
       {
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_group_by")
           {
               foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Gb_Free_cmp'] as $Cmp_gb => $resto)
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Page_break_PDF'][$Cmp_gb] = $this->Break_pag_pdf['sc_free_group_by'][$Cmp_gb];
               }
           }
           else
           {
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Page_break_PDF'] = $this->Break_pag_pdf[$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby']];
           }
       }
       else
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Page_break_PDF'] = array();
       }
   }
   $this->Ini->cor_link_dados = $this->css_scGridFieldEvenLink;
   $this->NM_flag_antigo = FALSE;
   $ini_grid = true;
   $nm_prog_barr = 0;
   $PB_tot       = "/" . $this->count_ger;;
   while (!$this->rs_grid->EOF && $nm_quant_linhas < $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_reg_grid'] && ($linhas == 0 || $linhas > $this->Lin_impressas)) 
   {  
          $this->Rows_span = 1;
          $this->NM_field_style = array();
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['doc_word'] && !$this->Ini->sc_export_ajax)
          {
              $nm_prog_barr++;
              $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
              if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                  $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $this->pb->setProgressbarMessage($Mens_bar . ": " . $nm_prog_barr . $PB_tot);
              $this->pb->addSteps(1);
          }
          if ($this->Ini->Proc_print && $this->Ini->Export_html_zip  && !$this->Ini->sc_export_ajax)
          {
              $nm_prog_barr++;
              $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
              if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                  $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $this->pb->setProgressbarMessage($Mens_bar . ": " . $nm_prog_barr . $PB_tot);
              $this->pb->addSteps(1);
          }
          //---------- Gauge ----------
          if (!$this->Ini->sc_export_ajax && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" && -1 < $this->progress_grid)
          {
              $this->progress_now++;
              if (0 == $this->progress_lim_now)
              {
               $lang_protect = $this->Ini->Nm_lang['lang_pdff_rows'];
               if (!NM_is_utf8($lang_protect))
               {
                   $lang_protect = sc_convert_encoding($lang_protect, "UTF-8", $_SESSION['scriptcase']['charset']);
               }
                  grid_resoluciones_pdf_progress_call($this->progress_tot . "_#NM#_" . $this->progress_now . "_#NM#_" . $lang_protect . " " . $this->progress_now . "...\n", $this->Ini->Nm_lang);
                  fwrite($this->progress_fp, $this->progress_now . "_#NM#_" . $lang_protect . " " . $this->progress_now . "...\n");
              }
              $this->progress_lim_now++;
              if ($this->progress_lim_tot == $this->progress_lim_now)
              {
                  $this->progress_lim_now = 0;
              }
          }
          $this->Lin_impressas++;
          $this->idcentrocosto = $this->rs_grid->fields[0] ;  
          $this->idcentrocosto = (string)$this->idcentrocosto;
          $this->resolucion = $this->rs_grid->fields[1] ;  
          $this->prefijo = $this->rs_grid->fields[2] ;  
          $this->consecutivo = $this->rs_grid->fields[3] ;  
          $this->movimiento = $this->rs_grid->fields[4] ;  
          $this->res_electronica = $this->rs_grid->fields[5] ;  
          $this->res_electronica = (string)$this->res_electronica;
          $this->es_pos_electronico = $this->rs_grid->fields[6] ;  
          $this->es_pos_electronico = (string)$this->es_pos_electronico;
          $this->id_factp = $this->rs_grid->fields[7] ;  
          $this->id_factp = (string)$this->id_factp;
          $this->look_movimiento = $this->movimiento; 
          $this->Lookup->lookup_movimiento($this->look_movimiento); 
          $this->look_res_electronica = $this->res_electronica; 
          $this->Lookup->lookup_res_electronica($this->look_res_electronica); 
          $this->look_es_pos_electronico = $this->es_pos_electronico; 
          $this->Lookup->lookup_es_pos_electronico($this->look_es_pos_electronico); 
          $this->SC_seq_page++; 
          $this->SC_seq_register = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final'] + 1; 
          if (!$ini_grid) {
              $this->SC_sep_quebra = true;
          }
          else {
              $ini_grid = false;
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['rows_emb']++;
          $this->sc_proc_grid = true;
          $_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
   
      $nm_select = "SELECT id_factp 
FROM factura_parametros 
where  cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW())  and id_factp=$this->id_factp  
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->id_factp !== "")
     { 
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
                        $this->dsf[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsf = false;
          $this->dsf_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty ($this->dsf )){
	$this->state ='VIGENTE';
	$ban_state=1;
}else{
	$this->state ='NO VIGENTE';
	$ban_state=0;
}	
switch ($ban_state){
	case 1:
		$this->NM_field_style["state"] = "background-color:#388e3c;color:#fff;font-weight:bold;"; 
		break;
	case 0:
		$this->NM_field_style["state"] = "background-color:#d32f2f;color:#fff;font-weight:bold;"; 
		break;
}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
          if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              if ($nm_houve_quebra == "S" || $this->nm_inicio_pag == 0)
              { 
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid']) {
                      $this->label_grid($linhas);
                  } 
                  $nm_houve_quebra = "N";
              } 
          } 
          $this->nm_inicio_pag++;
          if (!$this->NM_flag_antigo)
          {
             $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']++ ; 
          }
          $seq_det =  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['final']; 
          $this->Ini->cor_link_dados = ($this->Ini->cor_link_dados == $this->css_scGridFieldOddLink) ? $this->css_scGridFieldEvenLink : $this->css_scGridFieldOddLink; 
          $this->Ini->qual_linha   = ($this->Ini->qual_linha == "par") ? "impar" : "par";
          if ("impar" == $this->Ini->qual_linha)
          {
              $this->css_line_back = $this->css_scGridFieldOdd;
              $this->css_line_fonf = $this->css_scGridFieldOddFont;
          }
          else
          {
              $this->css_line_back = $this->css_scGridFieldEven;
              $this->css_line_fonf = $this->css_scGridFieldEvenFont;
          }
          $NM_destaque = " onmouseover=\"over_tr(this, '" . $this->css_line_back . "');\" onmouseout=\"out_tr(this, '" . $this->css_line_back . "');\" onclick=\"click_tr(this, '" . $this->css_line_back . "');\"";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
          {
             $NM_destaque ="";
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'])
          {
              $temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dado_psq_ret'];
              eval("\$teste = \$this->$temp;");
              if ($temp == "fecha_vence")
              {
                  $conteudo_x = $teste;
                  nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
                  if (is_numeric($conteudo_x) && $conteudo_x > 0) 
                  { 
                      $this->nm_data->SetaData($teste, "YYYY-MM-DD");
                      $teste = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
                  } 
              }
          }
          $this->SC_ancora = $this->SC_seq_page;
          $nm_saida->saida("    <TR  class=\"" . $this->css_line_back . "\"  style=\"page-break-inside: avoid;\"" . $NM_destaque . " id=\"SC_ancor" . $this->SC_ancora . "\">\r\n");
 if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid']){ 
          $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_scGridBlockBg . "\" style=\"width: " . $this->width_tabula_quebra . "; display:" . $this->width_tabula_display . ";\"  style=\"" . $this->Css_Cmp['css_id_factp_grid_line'] . "\" NOWRAP align=\"\" valign=\"\"   HEIGHT=\"0px\">&nbsp;</TD>\r\n");
 }
 if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq']){ 
          $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . "\"  style=\"" . $this->Css_Cmp['css_id_factp_grid_line'] . "\" NOWRAP align=\"left\" valign=\"top\" WIDTH=\"1px\"  HEIGHT=\"0px\">\r\n");
 $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcapture", "document.Fpesq.nm_ret_psq.value='" . $teste . "'; nm_escreve_window();", "document.Fpesq.nm_ret_psq.value='" . $teste . "'; nm_escreve_window();", "", "Rad_psq", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
          $nm_saida->saida(" $Cod_Btn</TD>\r\n");
 } 
 if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['mostra_edit'] != "N"){ 
              $Sc_parent = ($this->grid_emb_form_full) ? "S" : "";
              $linkTarget = isset($this->Ini->sc_lig_target['A_@scinf__@scinf_form_resoluciones']) ? $this->Ini->sc_lig_target['A_@scinf__@scinf_form_resoluciones'] : (isset($this->Ini->sc_lig_target['A_@scinf_']) ? $this->Ini->sc_lig_target['A_@scinf_'] : null);
              if (isset($this->Ini->sc_lig_md5["form_resoluciones"]) && $this->Ini->sc_lig_md5["form_resoluciones"] == "S")
              {
                  $Parms_Edt  = "id_factp?#?" . str_replace('"', "@aspasd@", $this->id_factp) . "?@?NM_btn_insert?#?S?@?NM_btn_update?#?S?@?NM_btn_delete?#?S?@?NM_btn_navega?#?N?@?nmgp_opcao?#?igual?@?";
                  if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] && isset($linkTarget))
                  {
                      if ('' != $Parms_Edt && '?@?' != substr($Parms_Edt, -3) && '*scout' != substr($Parms_Edt, -6))
                      {
                          $Parms_Edt .= '*scout';
                      }
                      $Parms_Edt .= 'under_dashboard*scin1*scoutdashboard_app*scin' . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app'] . '*scoutown_widget*scin' . $linkTarget . '*scoutparent_widget*scin' . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['own_widget'] . '*scoutcompact_mode*scin' . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode'] ? '1' : '0') . '*scoutremove_margin*scin' . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin'] ? '1' : '0') . '*scoutremove_border*scin' . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['remove_border'] ? '1' : '0');
                  }
                  $Md5_Edt    = "@SC_par@" . NM_encode_input($this->Ini->sc_page) . "@SC_par@grid_resoluciones@SC_par@" . md5($Parms_Edt);
                  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5'][md5($Parms_Edt)] = $Parms_Edt;
              }
              else
              {
                  $Md5_Edt  = "id_factp?#?" . str_replace('"', "@aspasd@", $this->id_factp) . "?@?NM_btn_insert?#?S?@?NM_btn_update?#?S?@?NM_btn_delete?#?S?@?NM_btn_navega?#?N?@?nmgp_opcao?#?igual?@?";
              }
              $Link_Edit = nmButtonOutput($this->arr_buttons, "bform_editar", "nm_gp_submit4('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location',  '$Md5_Edt' , '". (isset($linkTarget) ? $linkTarget : '_self') . "', '', 'form_resoluciones', '" . $this->SC_ancora . "')", "nm_gp_submit4('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location',  '$Md5_Edt' , '". (isset($linkTarget) ? $linkTarget : '_self') . "', '', 'form_resoluciones', '" . $this->SC_ancora . "')", "bedit", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
          $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . "\"  NOWRAP align=\"center\" valign=\"top\" WIDTH=\"1px\"  HEIGHT=\"0px\"><table style=\"padding: 0px; border-spacing: 0px; border-width: 0px;\"><tr><td style=\"padding: 0px\">" . $Link_Edit . "</td></tr></table></TD>\r\n");
 } 
 if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['mostra_edit'] == "N"){ 
              $Sc_parent = ($this->grid_emb_form_full) ? "S" : "";
              $linkTarget = isset($this->Ini->sc_lig_target['A_@scinf__@scinf_form_resoluciones']) ? $this->Ini->sc_lig_target['A_@scinf__@scinf_form_resoluciones'] : (isset($this->Ini->sc_lig_target['A_@scinf_']) ? $this->Ini->sc_lig_target['A_@scinf_'] : null);
              if (isset($this->Ini->sc_lig_md5["form_resoluciones"]) && $this->Ini->sc_lig_md5["form_resoluciones"] == "S")
              {
                  $Parms_Edt  = "id_factp?#?" . str_replace('"', "@aspasd@", $this->id_factp) . "?@?NM_btn_insert?#?S?@?NM_btn_update?#?S?@?NM_btn_delete?#?S?@?NM_btn_navega?#?N?@?nmgp_opcao?#?igual?@?";
                  if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard'] && isset($linkTarget))
                  {
                      if ('' != $Parms_Edt && '?@?' != substr($Parms_Edt, -3) && '*scout' != substr($Parms_Edt, -6))
                      {
                          $Parms_Edt .= '*scout';
                      }
                      $Parms_Edt .= 'under_dashboard*scin1*scoutdashboard_app*scin' . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['dashboard_app'] . '*scoutown_widget*scin' . $linkTarget . '*scoutparent_widget*scin' . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['own_widget'] . '*scoutcompact_mode*scin' . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['compact_mode'] ? '1' : '0') . '*scoutremove_margin*scin' . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['remove_margin'] ? '1' : '0') . '*scoutremove_border*scin' . ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['remove_border'] ? '1' : '0');
                  }
                  $Md5_Edt    = "@SC_par@" . NM_encode_input($this->Ini->sc_page) . "@SC_par@grid_resoluciones@SC_par@" . md5($Parms_Edt);
                  $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5'][md5($Parms_Edt)] = $Parms_Edt;
              }
              else
              {
                  $Md5_Edt  = "id_factp?#?" . str_replace('"', "@aspasd@", $this->id_factp) . "?@?NM_btn_insert?#?S?@?NM_btn_update?#?S?@?NM_btn_delete?#?S?@?NM_btn_navega?#?N?@?nmgp_opcao?#?igual?@?";
              }
              $Link_Edit = nmButtonOutput($this->arr_buttons, "bform_editar", "nm_gp_submit4('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location',  '$Md5_Edt' , '". (isset($linkTarget) ? $linkTarget : '_self') . "', '', 'form_resoluciones', '" . $this->SC_ancora . "')", "nm_gp_submit4('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location',  '$Md5_Edt' , '". (isset($linkTarget) ? $linkTarget : '_self') . "', '', 'form_resoluciones', '" . $this->SC_ancora . "')", "bedit", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
          $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . "\"  NOWRAP align=\"center\" valign=\"top\" WIDTH=\"1px\"  HEIGHT=\"0px\"><table style=\"padding: 0px; border-spacing: 0px; border-width: 0px;\"><tr></tr></table></TD>\r\n");
 } 
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['field_order'] as $Cada_col)
          { 
              $NM_func_grid = "NM_grid_" . $Cada_col;
              $this->$NM_func_grid();
          } 
          $nm_saida->saida("</TR>\r\n");
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'] && $this->nm_prim_linha)
          { 
              $nm_saida->saida("##NM@@"); 
              $this->nm_prim_linha = false; 
          } 
          $this->rs_grid->MoveNext();
          $this->sc_proc_grid = false;
          $nm_quant_linhas++ ;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" || $this->Ini->Apl_paginacao == "FULL")
          { 
              $nm_quant_linhas = 0; 
          } 
   }  
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
      $this->Lin_final = $this->rs_grid->EOF;
      if ($this->Lin_final)
      {
         $this->rs_grid->Close();
      }
   } 
   else
   {
      $this->rs_grid->Close();
   }
   if (!$this->rs_grid->EOF) 
   { 
       if (isset($this->NM_tbody_open) && $this->NM_tbody_open)
       {
           $nm_saida->saida("    </TBODY>");
       }
   } 
   if ($this->rs_grid->EOF) 
   { 
  
       if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['exibe_total'] == "S")
       { 
           $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] . "_top";
           $this->$Gb_geral() ;
       } 
   }  
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
   {
       $nm_saida->saida("X##NM@@X");
   }
   $nm_saida->saida("</TABLE>");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'])
   { 
          $nm_saida->saida("       </form>\r\n");
   } 
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
   { 
       $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_body', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
       $_SESSION['scriptcase']['saida_html'] = "";
   } 
   $nm_saida->saida("</TD>");
   $nm_saida->saida($fecha_tr);
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
   { 
       return; 
   } 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       $_SESSION['scriptcase']['contr_link_emb'] = "";   
   } 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && empty($this->nm_grid_sem_reg) && 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
   { 
       $nm_saida->saida("</TABLE></TD>\r\n");
       $nm_saida->saida("<TD style=\"padding: 0px; border-width: 0px;\" valign=\"top\" width=1>\r\n");
      $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_DL_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_DL_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
       $nm_saida->saida("</TD>\r\n");
           $nm_saida->saida("    <TD style=\"padding: 0px; border-width: 0px; vertical-align: top;\">\r\n");
           $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_D_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_D_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
           $nm_saida->saida("    </TD>\r\n");
           $nm_saida->saida("    </TR>\r\n");
           $nm_saida->saida("    </TABLE>\r\n");
           $nm_saida->saida("    </TD>\r\n");
   } 
           $nm_saida->saida("    </TR>\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   {
       $nm_saida->saida("</TABLE>\r\n");
   }
   if ($this->Print_All) 
   { 
       $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao']       = "igual" ; 
   } 
 }
 function NM_grid_idcentrocosto()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['idcentrocosto']) || $this->NM_cmp_hidden['idcentrocosto'] != "off") { 
          $conteudo = NM_encode_input(sc_strip_script($this->idcentrocosto)); 
          $conteudo_original = NM_encode_input(sc_strip_script($this->idcentrocosto)); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $this->Lookup->lookup_idcentrocosto($conteudo , $this->idcentrocosto) ; 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "NOWRAP";
          }
          else
          {
              $this->SC_nowrap = "NOWRAP";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_idcentrocosto_grid_line . "\"  style=\"" . $this->Css_Cmp['css_idcentrocosto_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_idcentrocosto_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_resolucion()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['resolucion']) || $this->NM_cmp_hidden['resolucion'] != "off") { 
          $conteudo = sc_strip_script($this->resolucion); 
          $conteudo_original = sc_strip_script($this->resolucion); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "";
          }
          else
          {
              $this->SC_nowrap = "";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_resolucion_grid_line . "\"  style=\"" . $this->Css_Cmp['css_resolucion_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_resolucion_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_prefijo()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['prefijo']) || $this->NM_cmp_hidden['prefijo'] != "off") { 
          $conteudo = sc_strip_script($this->prefijo); 
          $conteudo_original = sc_strip_script($this->prefijo); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "";
          }
          else
          {
              $this->SC_nowrap = "";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_prefijo_grid_line . "\"  style=\"" . $this->Css_Cmp['css_prefijo_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_prefijo_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_consecutivo()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['consecutivo']) || $this->NM_cmp_hidden['consecutivo'] != "off") { 
          $conteudo = sc_strip_script($this->consecutivo); 
          $conteudo_original = sc_strip_script($this->consecutivo); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "";
          }
          else
          {
              $this->SC_nowrap = "";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_consecutivo_grid_line . "\"  style=\"" . $this->Css_Cmp['css_consecutivo_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_consecutivo_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_movimiento()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['movimiento']) || $this->NM_cmp_hidden['movimiento'] != "off") { 
          $conteudo = trim(sc_strip_script($this->look_movimiento)); 
          $conteudo_original = trim(sc_strip_script($this->look_movimiento)); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "";
          }
          else
          {
              $this->SC_nowrap = "";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_movimiento_grid_line . "\"  style=\"" . $this->Css_Cmp['css_movimiento_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_movimiento_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_res_electronica()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['res_electronica']) || $this->NM_cmp_hidden['res_electronica'] != "off") { 
          $conteudo = trim(NM_encode_input(sc_strip_script($this->look_res_electronica))); 
          $conteudo_original = trim(NM_encode_input(sc_strip_script($this->look_res_electronica))); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "NOWRAP";
          }
          else
          {
              $this->SC_nowrap = "NOWRAP";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_res_electronica_grid_line . "\"  style=\"" . $this->Css_Cmp['css_res_electronica_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_res_electronica_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_es_pos_electronico()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['es_pos_electronico']) || $this->NM_cmp_hidden['es_pos_electronico'] != "off") { 
          $conteudo = trim(NM_encode_input(sc_strip_script($this->look_es_pos_electronico))); 
          $conteudo_original = trim(NM_encode_input(sc_strip_script($this->look_es_pos_electronico))); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "NOWRAP";
          }
          else
          {
              $this->SC_nowrap = "NOWRAP";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_es_pos_electronico_grid_line . "\"  style=\"" . $this->Css_Cmp['css_es_pos_electronico_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_es_pos_electronico_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_state()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['state']) || $this->NM_cmp_hidden['state'] != "off") { 
          $conteudo = sc_strip_script($this->state); 
          $conteudo_original = sc_strip_script($this->state); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          $str_tem_display = $conteudo;
              $Style_state = "";
          if (isset($this->NM_field_style["state"]) && !empty($this->NM_field_style["state"]))
          {
              $Style_state .= $this->NM_field_style["state"];
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "";
          }
          else
          {
              $this->SC_nowrap = "NOWRAP";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_state_grid_line . "\"  style=\"" . $this->Css_Cmp['css_state_grid_line'] . $Style_state . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_state_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_grid_id_factp()
 {
      global $nm_saida;
      if (!isset($this->NM_cmp_hidden['id_factp']) || $this->NM_cmp_hidden['id_factp'] != "off") { 
          $conteudo = NM_encode_input(sc_strip_script($this->id_factp)); 
          $conteudo_original = NM_encode_input(sc_strip_script($this->id_factp)); 
          if ($conteudo === "") 
          { 
              $conteudo = "&nbsp;" ;  
              $graf = "" ;  
          } 
          else    
          { 
              nmgp_Form_Num_Val($conteudo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          } 
          $str_tem_display = $conteudo;
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'])
          {
              $this->SC_nowrap = "NOWRAP";
          }
          else
          {
              $this->SC_nowrap = "NOWRAP";
          }
   $nm_saida->saida("     <TD rowspan=\"" . $this->Rows_span . "\" class=\"" . $this->css_line_fonf . $this->css_sep . $this->css_id_factp_grid_line . "\"  style=\"" . $this->Css_Cmp['css_id_factp_grid_line'] . "\" " . $this->SC_nowrap . " align=\"\" valign=\"top\"   HEIGHT=\"0px\"><span id=\"id_sc_field_id_factp_" . $this->SC_seq_page . "\">" . $conteudo . "</span></TD>\r\n");
      }
 }
 function NM_calc_span()
 {
   $this->NM_colspan  = 11;
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'])
   {
       $this->NM_colspan++;
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_pdf'] == "pdf")
   {
       $this->NM_colspan--;
   } 
   foreach ($this->NM_cmp_hidden as $Cmp => $Hidden)
   {
       if ($Hidden == "off")
       {
           $this->NM_colspan--;
       }
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
   {
       $this->NM_colspan--;
   }
 }
 function nm_quebra_pagina($nm_parms)
 {
    global $nm_saida;
    if ($this->nmgp_prim_pag_pdf && $nm_parms == "pagina")
    {
        $this->nmgp_prim_pag_pdf = false;
        return;
    }
    $this->Ini->nm_cont_lin++;
    if (($this->Ini->nm_limite_lin > 0 && $this->Ini->nm_cont_lin > $this->Ini->nm_limite_lin) || $nm_parms == "pagina" || $nm_parms == "resumo" || $nm_parms == "total")
    {
        $nm_saida->saida("</TABLE></TD></TR>\r\n");
        $this->Ini->nm_cont_lin = ($nm_parms == "pagina") ? 0 : 1;
        if ($this->Print_All)
        {
            if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_navigator']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['print_navigator'] == "Netscape")
            {
                $nm_saida->saida("</TABLE><TABLE id=\"main_table_grid\" style=\"page-break-before:always;\" align=\"" . $this->Tab_align . "\" valign=\"" . $this->Tab_valign . "\" " . $this->Tab_width . ">\r\n");
            }
            else
            {
                $nm_saida->saida("</TABLE><TABLE id=\"main_table_grid\" class=\"scGridBorder\" style=\"page-break-before:always;\" align=\"" . $this->Tab_align . "\" valign=\"" . $this->Tab_valign . "\" " . $this->Tab_width . ">\r\n");
            }
        }
        else
        {
            $nm_saida->saida("</table><div style=\"page-break-after: always;\"><span style=\"display: none;\">&nbsp;</span></div><table width='100%' cellspacing=0 cellpadding=0>\r\n");
        }
        if ($nm_parms != "resumo" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
        {
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf']) { 
           }
           else
           {
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert']) { 
                $nm_saida->saida("     <thead>\r\n");
               }
               $this->cabecalho();
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf_vert']) { 
                $nm_saida->saida("     </thead>\r\n");
               }
           }
        }
        $nm_saida->saida(" <TR> \r\n");
        $nm_saida->saida("  <TD style=\"padding: 0px; vertical-align: top;\"> \r\n");
        $nm_saida->saida("   <TABLE class=\"" . $this->css_scGridTabela . "\" align=\"center\" " . $nm_id_aplicacao . " width=\"100%\">\r\n");
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] && ($this->pdf_all_cab == "S" || $this->pdf_all_label == "S")) { 
            $nm_saida->saida(" <thead> \r\n");
            if ($this->pdf_all_cab == "S")
            {
                $this->cabecalho();
            }
            if ($this->pdf_all_label == "S" && $nm_parms != "resumo" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
            {
                $this->label_grid();
            }
            $nm_saida->saida(" </thead> \r\n");
        }
        if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] && $nm_parms != "resumo" && $nm_parms != "pagina" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
        {
            $this->label_grid();
        }
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['proc_pdf'] && $this->pdf_label_group != "S" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida_grid'])
        {
            $this->nm_inicio_pag = 0;
        }
    }
 }
 function quebra_geral_sc_free_total_top() 
 {
   global $nm_saida; 
   if (isset($this->NM_tbody_open) && $this->NM_tbody_open)
   {
       $nm_saida->saida("    </TBODY>");
   }
 }
 function quebra_geral_sc_free_total_bot() 
 {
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
   function nmgp_barra_top_normal()
   {
      global 
             $nm_saida, $nm_url_saida, $nm_apl_dependente;
      $NM_btn  = false;
      $NM_Gbtn = false;
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td>\r\n");
      $nm_saida->saida("      <form id=\"id_F0_top\" name=\"F0_top\" method=\"post\" action=\"./\" target=\"_self\"> \r\n");
      $nm_saida->saida("      <input type=\"text\" id=\"id_sc_truta_f0_top\" name=\"sc_truta_f0_top\" value=\"\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"script_init_f0_top\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"opcao_f0_top\" name=\"nmgp_opcao\" value=\"muda_qt_linhas\"/> \r\n");
      $nm_saida->saida("      </td></tr><tr>\r\n");
      $nm_saida->saida("       <td id=\"sc_grid_toobar_top\"  colspan=3 class=\"" . $this->css_scGridTabelaTd . "\" valign=\"top\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("        <table class=\"" . $this->css_scGridToolbar . "\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" width=\"100%\" valign=\"top\">\r\n");
      $nm_saida->saida("         <tr> \r\n");
      $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"left\" width=\"33%\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
      {
      if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['qsearch'] == "on")
      {
          $nm_saida->saida("           <script type=\"text/javascript\">var change_fast_top = \"\";</script>\r\n");
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][2] : "";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
          {
              $this->Ini->Arr_result['setVar'][] = array('var' => 'change_fast_top', 'value' => "");
          }
          if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($OPC_cmp))
          {
              $OPC_cmp = NM_conv_charset($OPC_cmp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($OPC_arg))
          {
              $OPC_arg = NM_conv_charset($OPC_arg, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($OPC_dat))
          {
              $OPC_dat = NM_conv_charset($OPC_dat, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $stateSearchIconClose  = 'none';
          $stateSearchIconSearch = '';
          if(!empty($OPC_dat))
          {
              $stateSearchIconClose  = '';
              $stateSearchIconSearch = 'none';
          }
          $nm_saida->saida("          <input type=\"hidden\"  id=\"fast_search_f0_top\" name=\"nmgp_fast_search\" value=\"SC_all_Cmp\">\r\n");
          $nm_saida->saida("          <select id=\"cond_fast_search_f0_top\" class=\"" . $this->css_css_toolbar_obj . "\" style=\"vertical-align: middle;display:none;\" name=\"nmgp_cond_fast_search\" onChange=\"change_fast_top = 'CH';\">\r\n");
          $OPC_sel = " selected='selected'";
          $nm_saida->saida("           <option value=\"qp\"$OPC_sel>" . $this->Ini->Nm_lang['lang_srch_like'] . "</option>\r\n");
          $nm_saida->saida("          </select>\r\n");
          $nm_saida->saida("          <span id=\"quicksearchph_top\" class=\"" . $this->css_css_toolbar_obj . "\" style='display: inline-block; vertical-align: inherit;'>\r\n");
          $nm_saida->saida("           <span>\r\n");
          $nm_saida->saida("             <input type=\"text\" id=\"SC_fast_search_top\" class=\"" . $this->css_css_toolbar_obj . "_text\" style=\"border-width: 0px;\" name=\"nmgp_arg_fast_search\" value=\"" . NM_encode_input($OPC_dat) . "\" size=\"10\" onChange=\"change_fast_top = 'CH';\" alt=\"{maxLength: 255}\" placeholder=\"" . $this->Ini->Nm_lang['lang_othr_qk_watermark'] . "\">&nbsp;\r\n");
          $nm_saida->saida("             <img style=\"display: " . $stateSearchIconSearch . "\" id=\"SC_fast_search_submit_top\" class='css_toolbar_obj_qs_search_img' src=\"" . $this->Ini->path_botoes . "/" . $this->Ini->Img_qs_search . "\" onclick=\"nm_gp_submit_qsearch('top');\">\r\n");
          $nm_saida->saida("             <img style=\"display: " . $stateSearchIconClose . "\" class='css_toolbar_obj_qs_search_img' id=\"SC_fast_search_close_top\" src=\"" . $this->Ini->path_botoes . "/" . $this->Ini->Img_qs_clean . "\" onclick=\"document.getElementById('SC_fast_search_top').value = '__Clear_Fast__'; nm_gp_submit_qsearch('top');\">\r\n");
          $nm_saida->saida("            </span>\r\n");
          $nm_saida->saida("          </span>");
          $NM_btn = true;
      }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"center\" width=\"33%\"> \r\n");
      if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['filter'] == "on"  && !$this->grid_emb_form)
      {
           $Cod_Btn = nmButtonOutput($this->arr_buttons, "bpesquisa", "nm_gp_move('busca', '0', 'grid');", "nm_gp_move('busca', '0', 'grid');", "pesq_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + F)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
           $nm_saida->saida("           $Cod_Btn \r\n");
           $NM_btn = true;
      }
      if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_grid))
      {
          if ($NM_btn)
          {
              $NM_btn = false;
              $NM_ult_sep = "NM_sep_1";
              $nm_saida->saida("          <img id=\"NM_sep_1\" src=\"" . $this->Ini->path_img_global . $this->Ini->Img_sep_grid . "\" align=\"absmiddle\" style=\"vertical-align: middle;\">\r\n");
          }
      }
      if ($this->nmgp_botoes['group_1'] == "on" && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">var sc_itens_btgp_group_1_top = false;</script>\r\n");
          $Cod_Btn = nmButtonOutput($this->arr_buttons, "group_group_1", "scBtnGrpShow('group_1_top')", "scBtnGrpShow('group_1_top')", "sc_btgp_btn_group_1_top", "", "" . $this->Ini->Nm_lang['lang_btns_expt'] . "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_expt'] . "", "", "", "__sc_grp__", "text_img", "text_right", "", "", "", "", "", "", "");
          $nm_saida->saida("           $Cod_Btn\r\n");
          $NM_btn  = true;
          $NM_Gbtn = false;
          $Cod_Btn = nmButtonGroupTableOutput($this->arr_buttons, "group_group_1", 'group_1', 'top', 'list', 'ini');
          $nm_saida->saida("           $Cod_Btn\r\n");
      if ($this->nmgp_botoes['pdf'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
      $Tem_gb_pdf  = "s";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $Tem_gb_pdf = "n";
      }
      $Tem_pdf_res = "n";
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bpdf", "", "", "pdf_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + P)", "thickbox", "" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_config_pdf.php?nm_opc=pdf&nm_target=0&nm_cor=cor&papel=1&lpapel=279&apapel=216&orientacao=1&bookmarks=1&largura=1200&conf_larg=S&conf_fonte=10&grafico=XX&sc_ver_93=" . s . "&nm_tem_gb=" . $Tem_gb_pdf . "&nm_res_cons=" . $Tem_pdf_res . "&nm_ini_pdf_res=grid&nm_all_modules=grid&nm_label_group=S&nm_all_cab=N&nm_all_label=N&nm_orient_grid=2&password=n&summary_export_columns=N&pdf_zip=N&origem=cons&language=es&conf_socor=S&script_case_init=" . $this->Ini->sc_page . "&app_name=grid_resoluciones&KeepThis=true&TB_iframe=true&modal=true", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          if ($NM_Gbtn)
          {
                  $nm_saida->saida("           </td></tr><tr><td class=\"scBtnGrpBackground\">\r\n");
              $NM_Gbtn = false;
          }
      if ($this->nmgp_botoes['word'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_word_res = "n";
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bword", "", "", "word_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + W)", "thickbox", "" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_config_word.php?script_case_init=" . $this->Ini->sc_page . "&summary_export_columns=N&nm_cor=AM&nm_res_cons=" . $Tem_word_res . "&nm_ini_word_res=grid&nm_all_modules=grid&password=n&origem=cons&language=es&KeepThis=true&TB_iframe=true&modal=true", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
      if ($this->nmgp_botoes['xls'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_xls_res = "n";
          $Xls_mod_export = "grid";
          if ($Tem_xls_res == "n")
          {
              $Xls_mod_export = "grid";
          }
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bexcel", "nm_gp_xls_conf('xls', '$Xls_mod_export', '','N');", "nm_gp_xls_conf('xls', '$Xls_mod_export', '','N');", "xls_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + X)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          if ($NM_Gbtn)
          {
                  $nm_saida->saida("           </td></tr><tr><td class=\"scBtnGrpBackground\">\r\n");
              $NM_Gbtn = false;
          }
      if ($this->nmgp_botoes['xml'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_xml_res = "n";
          $Xml_mod_export = "grid";
          if ($Tem_xml_res == "n")
          {
              $Xml_mod_export = "grid";
          }
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bxml", "nm_gp_xml_conf('attribute','N','$Xml_mod_export','');", "nm_gp_xml_conf('attribute','N','$Xml_mod_export','');", "xml_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + M)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
      if ($this->nmgp_botoes['csv'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_csv_res = "n";
          $Csv_mod_export = "";
          if ($Tem_csv_res == "n")
          {
              $Csv_mod_export = "grid";
          }
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcsv", "nm_gp_csv_conf('1','1','1','N','$Csv_mod_export','');", "nm_gp_csv_conf('1','1','1','N','$Csv_mod_export','');", "csv_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + C)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
      if ($this->nmgp_botoes['rtf'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "brtf", "nm_gp_rtf_conf();", "nm_gp_rtf_conf();", "rtf_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + R)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          if ($NM_Gbtn)
          {
                  $nm_saida->saida("           </td></tr><tr><td class=\"scBtnGrpBackground\">\r\n");
              $NM_Gbtn = false;
          }
      if ($this->nmgp_botoes['print'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $Tem_pdf_res = "n";
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bprint", "", "", "print_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + P)", "thickbox", "" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_config_print.php?script_case_init=" . $this->Ini->sc_page . "&summary_export_columns=N&nm_opc=PC&nm_cor=PB&password=n&language=es&nm_page=" . NM_encode_input($this->Ini->sc_page) . "&nm_res_cons=" . $Tem_pdf_res . "&nm_ini_prt_res=grid&nm_all_modules=grid&origem=cons&KeepThis=true&TB_iframe=true&modal=true", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          $Cod_Btn = nmButtonGroupTableOutput($this->arr_buttons, "group_group_1", 'group_1', 'top', 'list', 'fim');
          $nm_saida->saida("           $Cod_Btn\r\n");
          $nm_saida->saida("           <script type=\"text/javascript\">\r\n");
          $nm_saida->saida("             if (!sc_itens_btgp_group_1_top) {\r\n");
          $nm_saida->saida("                 document.getElementById('sc_btgp_btn_group_1_top').style.display='none'; }\r\n");
          $nm_saida->saida("           </script>\r\n");
      }
      if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_grid))
      {
          if ($NM_btn)
          {
              $NM_btn = false;
              $NM_ult_sep = "NM_sep_2";
              $nm_saida->saida("          <img id=\"NM_sep_2\" src=\"" . $this->Ini->path_img_global . $this->Ini->Img_sep_grid . "\" align=\"absmiddle\" style=\"vertical-align: middle;\">\r\n");
          }
      }
      if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['sync_dian'] == "on" && !$this->grid_emb_form) 
      { 
          $Cod_Btn = nmButtonOutput($this->arr_buttons, "sync_dian", "sc_btn_sync_dian();", "sc_btn_sync_dian();", "sc_sync_dian_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
          $nm_saida->saida("          $Cod_Btn \r\n");
          $NM_btn = true;
      } 
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"right\" width=\"33%\"> \r\n");
        if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['new'] == "on" && $this->nmgp_botoes['insert'] == "on" && !$this->grid_emb_form)
        {
           $Sc_parent = ($this->grid_emb_form_full) ? "S" : "";
           if (isset($this->Ini->sc_lig_md5["form_resoluciones"]) && $this->Ini->sc_lig_md5["form_resoluciones"] == "S") {
               $Parms_Lig  = "NM_cancel_insert_new*scin1*scoutNM_cancel_return_new*scin1*scoutnmgp_opcao*scinnovo*scoutNM_btn_insert*scinS*scoutNM_btn_new*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
               $Md5_Lig    = "@SC_par@" . NM_encode_input($this->Ini->sc_page) . "@SC_par@grid_resoluciones@SC_par@" . md5($Parms_Lig);
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
           } else {
               $Md5_Lig  = "NM_cancel_insert_new*scin1*scoutNM_cancel_return_new*scin1*scoutnmgp_opcao*scinnovo*scoutNM_btn_insert*scinS*scoutNM_btn_new*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
           }
         $Cod_Btn = nmButtonOutput($this->arr_buttons, "bnovo", "nm_gp_submit1('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location', '$Md5_Lig', '_self', 'form_resoluciones'); return false;;", "nm_gp_submit1('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location', '$Md5_Lig', '_self', 'form_resoluciones'); return false;;", "sc_b_new_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
         $nm_saida->saida("           $Cod_Btn \r\n");
         $NM_btn = true;
        }
          if (is_file("grid_resoluciones_help.txt") && !$this->grid_emb_form)
          {
             $Arq_WebHelp = file("grid_resoluciones_help.txt"); 
             if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
             {
                 $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
                 $Tmp = explode(";", $Arq_WebHelp[0]); 
                 foreach ($Tmp as $Cada_help)
                 {
                     $Tmp1 = explode(":", $Cada_help); 
                     if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "cons" && is_file($this->Ini->root . $this->Ini->path_help . $Tmp1[1]))
                     {
                        $Cod_Btn = nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "help_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                        $nm_saida->saida("           $Cod_Btn \r\n");
                        $NM_btn = true;
                     }
                 }
             }
          }
      }
      $nm_saida->saida("         </td> \r\n");
      $nm_saida->saida("        </tr> \r\n");
      $nm_saida->saida("       </table> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_toobar_top', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td> \r\n");
      $nm_saida->saida("     </form> \r\n");
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      if (!$NM_btn && isset($NM_ult_sep))
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
          { 
              $this->Ini->Arr_result['setDisplay'][] = array('field' => $NM_ult_sep, 'value' => 'none');
          } 
          $nm_saida->saida("     <script language=\"javascript\">\r\n");
          $nm_saida->saida("        document.getElementById('" . $NM_ult_sep . "').style.display='none';\r\n");
          $nm_saida->saida("     </script>\r\n");
      }
   }
   function nmgp_barra_bot_normal()
   {
      global 
             $nm_saida, $nm_url_saida, $nm_apl_dependente;
      $NM_btn  = false;
      $NM_Gbtn = false;
      $this->NM_calc_span();
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td>\r\n");
      $nm_saida->saida("      <form id=\"id_F0_bot\" name=\"F0_bot\" method=\"post\" action=\"./\" target=\"_self\"> \r\n");
      $nm_saida->saida("      <input type=\"text\" id=\"id_sc_truta_f0_bot\" name=\"sc_truta_f0_bot\" value=\"\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"script_init_f0_bot\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"opcao_f0_bot\" name=\"nmgp_opcao\" value=\"muda_qt_linhas\"/> \r\n");
      $nm_saida->saida("      </td></tr><tr>\r\n");
      $nm_saida->saida("       <td id=\"sc_grid_toobar_bot\"  colspan=3 class=\"" . $this->css_scGridTabelaTd . "\" valign=\"top\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("        <table class=\"" . $this->css_scGridToolbar . "\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" width=\"100%\" valign=\"top\">\r\n");
      $nm_saida->saida("         <tr> \r\n");
      $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"left\" width=\"33%\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
      {
          if (empty($this->nm_grid_sem_reg) && $this->nmgp_botoes['goto'] == "on" && $this->Ini->Apl_paginacao != "FULL" )
          {
              $Reg_Page  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'];
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "birpara", "var rec_nav = ((document.getElementById('rec_f0_bot').value - 1) * " . NM_encode_input($Reg_Page) . ") + 1; nm_gp_submit_ajax('muda_rec_linhas', rec_nav);", "var rec_nav = ((document.getElementById('rec_f0_bot').value - 1) * " . NM_encode_input($Reg_Page) . ") + 1; nm_gp_submit_ajax('muda_rec_linhas', rec_nav);", "brec_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
              $Page_Atu   = ceil($this->nmgp_reg_inicial / $Reg_Page);
              $nm_saida->saida("          <input id=\"rec_f0_bot\" type=\"text\" class=\"" . $this->css_css_toolbar_obj . "\" name=\"rec\" value=\"" . NM_encode_input($Page_Atu) . "\" style=\"width:25px;vertical-align: middle;\"/> \r\n");
              $NM_btn = true;
          }
          if (empty($this->nm_grid_sem_reg) && $this->nmgp_botoes['qtline'] == "on" && $this->Ini->Apl_paginacao != "FULL")
          {
              $nm_saida->saida("          <span class=\"" . $this->css_css_toolbar_obj . "\" style=\"border: 0px;vertical-align: middle;\">" . $this->Ini->Nm_lang['lang_btns_rows'] . "</span>\r\n");
              $nm_saida->saida("          <select class=\"" . $this->css_css_toolbar_obj . "\" style=\"vertical-align: middle;\" id=\"quant_linhas_f0_bot\" name=\"nmgp_quant_linhas\" onchange=\"sc_ind = document.getElementById('quant_linhas_f0_bot').selectedIndex; nm_gp_submit_ajax('muda_qt_linhas', document.getElementById('quant_linhas_f0_bot').options[sc_ind].value);\"> \r\n");
              $obj_sel = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] == 10) ? " selected" : "";
              $nm_saida->saida("           <option value=\"10\" " . $obj_sel . ">10</option>\r\n");
              $obj_sel = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] == 20) ? " selected" : "";
              $nm_saida->saida("           <option value=\"20\" " . $obj_sel . ">20</option>\r\n");
              $obj_sel = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] == 50) ? " selected" : "";
              $nm_saida->saida("           <option value=\"50\" " . $obj_sel . ">50</option>\r\n");
              $nm_saida->saida("          </select>\r\n");
              $NM_btn = true;
          }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"center\" width=\"33%\"> \r\n");
          if ($this->nmgp_botoes['first'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              if ($this->Rec_ini == 0)
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_inicio", "nm_gp_submit_rec('ini');", "nm_gp_submit_rec('ini');", "first_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "disabled", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
              else
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_inicio", "nm_gp_submit_rec('ini');", "nm_gp_submit_rec('ini');", "first_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
                  $NM_btn = true;
          }
          if ($this->nmgp_botoes['back'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              if ($this->Rec_ini == 0)
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_retorna", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "back_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "disabled", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
              else
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_retorna", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "back_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
                  $NM_btn = true;
          }
          if (empty($this->nm_grid_sem_reg) && $this->nmgp_botoes['navpage'] == "on" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']) && $this->Ini->Apl_paginacao != "FULL" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] != "all")
          {
              $Reg_Page  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'];
              $Max_link   = 5;
              $Mid_link   = ceil($Max_link / 2);
              $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
              $Qtd_Pages  = ceil($this->count_ger / $Reg_Page);
              $Page_Atu   = ceil($this->nmgp_reg_final / $Reg_Page);
              $Link_ini   = 1;
              if ($Page_Atu > $Max_link)
              {
                  $Link_ini = $Page_Atu - $Mid_link + $Corr_link;
              }
              elseif ($Page_Atu > $Mid_link)
              {
                  $Link_ini = $Page_Atu - $Mid_link + $Corr_link;
              }
              if (($Qtd_Pages - $Link_ini) < $Max_link)
              {
                  $Link_ini = ($Qtd_Pages - $Max_link) + 1;
              }
              if ($Link_ini < 1)
              {
                  $Link_ini = 1;
              }
              for ($x = 0; $x < $Max_link && $Link_ini <= $Qtd_Pages; $x++)
              {
                  $rec = (($Link_ini - 1) * $Reg_Page) + 1;
                  if ($Link_ini == $Page_Atu)
                  {
                      $nm_saida->saida("            <span class=\"scGridToolbarNavOpen\" style=\"vertical-align: middle;\">" . $Link_ini . "</span>\r\n");
                  }
                  else
                  {
                      $nm_saida->saida("            <a class=\"scGridToolbarNav\" style=\"vertical-align: middle;\" href=\"javascript: nm_gp_submit_rec(" . $rec . ");\">" . $Link_ini . "</a>\r\n");
                  }
                  $Link_ini++;
                  if (($x + 1) < $Max_link && $Link_ini <= $Qtd_Pages && '' != $this->Ini->Str_toolbarnav_separator && @is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Str_toolbarnav_separator))
                  {
                      $nm_saida->saida("            <img src=\"" . $this->Ini->path_img_global . $this->Ini->Str_toolbarnav_separator . "\" align=\"absmiddle\" style=\"vertical-align: middle;\">\r\n");
                  }
              }
              $NM_btn = true;
          }
          if ($this->nmgp_botoes['forward'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_avanca", "nm_gp_submit_rec('" . $this->Rec_fim . "');", "nm_gp_submit_rec('" . $this->Rec_fim . "');", "forward_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
              $NM_btn = true;
          }
          if ($this->nmgp_botoes['last'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_final", "nm_gp_submit_rec('fim');", "nm_gp_submit_rec('fim');", "last_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
              $NM_btn = true;
          }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"right\" width=\"33%\"> \r\n");
          if ($this->nmgp_botoes['rows'] == "on" && empty($this->nm_grid_sem_reg))
          {
              $nm_sumario = "[" . $this->Ini->Nm_lang['lang_othr_smry_info'] . "]";
              $nm_sumario = str_replace("?start?", $this->nmgp_reg_inicial, $nm_sumario);
              if ($this->Ini->Apl_paginacao == "FULL")
              {
                  $nm_sumario = str_replace("?final?", $this->count_ger, $nm_sumario);
              }
              else
              {
                  $nm_sumario = str_replace("?final?", $this->nmgp_reg_final, $nm_sumario);
              }
              $nm_sumario = str_replace("?total?", $this->count_ger, $nm_sumario);
              $nm_saida->saida("           <span class=\"" . $this->css_css_toolbar_obj . "\" style=\"border:0px;\">" . $nm_sumario . "</span>\r\n");
              $NM_btn = true;
          }
          if (is_file("grid_resoluciones_help.txt") && !$this->grid_emb_form)
          {
             $Arq_WebHelp = file("grid_resoluciones_help.txt"); 
             if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
             {
                 $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
                 $Tmp = explode(";", $Arq_WebHelp[0]); 
                 foreach ($Tmp as $Cada_help)
                 {
                     $Tmp1 = explode(":", $Cada_help); 
                     if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "cons" && is_file($this->Ini->root . $this->Ini->path_help . $Tmp1[1]))
                     {
                        $Cod_Btn = nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "help_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                        $nm_saida->saida("           $Cod_Btn \r\n");
                        $NM_btn = true;
                     }
                 }
             }
          }
      }
      $nm_saida->saida("         </td> \r\n");
      $nm_saida->saida("        </tr> \r\n");
      $nm_saida->saida("       </table> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_toobar_bot', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td> \r\n");
      $nm_saida->saida("     </form> \r\n");
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      if (!$NM_btn && isset($NM_ult_sep))
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
          { 
              $this->Ini->Arr_result['setDisplay'][] = array('field' => $NM_ult_sep, 'value' => 'none');
          } 
          $nm_saida->saida("     <script language=\"javascript\">\r\n");
          $nm_saida->saida("        document.getElementById('" . $NM_ult_sep . "').style.display='none';\r\n");
          $nm_saida->saida("     </script>\r\n");
      }
   }
   function nmgp_barra_top_mobile()
   {
      global 
             $nm_saida, $nm_url_saida, $nm_apl_dependente;
      $NM_btn  = false;
      $NM_Gbtn = false;
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td>\r\n");
      $nm_saida->saida("      <form id=\"id_F0_top\" name=\"F0_top\" method=\"post\" action=\"./\" target=\"_self\"> \r\n");
      $nm_saida->saida("      <input type=\"text\" id=\"id_sc_truta_f0_top\" name=\"sc_truta_f0_top\" value=\"\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"script_init_f0_top\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"opcao_f0_top\" name=\"nmgp_opcao\" value=\"muda_qt_linhas\"/> \r\n");
      $nm_saida->saida("      </td></tr><tr>\r\n");
      $nm_saida->saida("       <td id=\"sc_grid_toobar_top\"  colspan=3 class=\"" . $this->css_scGridTabelaTd . "\" valign=\"top\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("        <table class=\"" . $this->css_scGridToolbar . "\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" width=\"100%\" valign=\"top\">\r\n");
      $nm_saida->saida("         <tr> \r\n");
      $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"left\" width=\"33%\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
      {
      if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['qsearch'] == "on")
      {
          $nm_saida->saida("           <script type=\"text/javascript\">var change_fast_top = \"\";</script>\r\n");
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['fast_search'][2] : "";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
          {
              $this->Ini->Arr_result['setVar'][] = array('var' => 'change_fast_top', 'value' => "");
          }
          if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($OPC_cmp))
          {
              $OPC_cmp = NM_conv_charset($OPC_cmp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($OPC_arg))
          {
              $OPC_arg = NM_conv_charset($OPC_arg, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($OPC_dat))
          {
              $OPC_dat = NM_conv_charset($OPC_dat, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $stateSearchIconClose  = 'none';
          $stateSearchIconSearch = '';
          if(!empty($OPC_dat))
          {
              $stateSearchIconClose  = '';
              $stateSearchIconSearch = 'none';
          }
          $nm_saida->saida("          <input type=\"hidden\"  id=\"fast_search_f0_top\" name=\"nmgp_fast_search\" value=\"SC_all_Cmp\">\r\n");
          $nm_saida->saida("          <select id=\"cond_fast_search_f0_top\" class=\"" . $this->css_css_toolbar_obj . "\" style=\"vertical-align: middle;display:none;\" name=\"nmgp_cond_fast_search\" onChange=\"change_fast_top = 'CH';\">\r\n");
          $OPC_sel = " selected='selected'";
          $nm_saida->saida("           <option value=\"qp\"$OPC_sel>" . $this->Ini->Nm_lang['lang_srch_like'] . "</option>\r\n");
          $nm_saida->saida("          </select>\r\n");
          $nm_saida->saida("          <span id=\"quicksearchph_top\" class=\"" . $this->css_css_toolbar_obj . "\" style='display: inline-block; vertical-align: inherit;'>\r\n");
          $nm_saida->saida("           <span>\r\n");
          $nm_saida->saida("             <input type=\"text\" id=\"SC_fast_search_top\" class=\"" . $this->css_css_toolbar_obj . "_text\" style=\"border-width: 0px;\" name=\"nmgp_arg_fast_search\" value=\"" . NM_encode_input($OPC_dat) . "\" size=\"10\" onChange=\"change_fast_top = 'CH';\" alt=\"{maxLength: 255}\" placeholder=\"" . $this->Ini->Nm_lang['lang_othr_qk_watermark'] . "\">&nbsp;\r\n");
          $nm_saida->saida("             <img style=\"display: " . $stateSearchIconSearch . "\" id=\"SC_fast_search_submit_top\" class='css_toolbar_obj_qs_search_img' src=\"" . $this->Ini->path_botoes . "/" . $this->Ini->Img_qs_search . "\" onclick=\"nm_gp_submit_qsearch('top');\">\r\n");
          $nm_saida->saida("             <img style=\"display: " . $stateSearchIconClose . "\" class='css_toolbar_obj_qs_search_img' id=\"SC_fast_search_close_top\" src=\"" . $this->Ini->path_botoes . "/" . $this->Ini->Img_qs_clean . "\" onclick=\"document.getElementById('SC_fast_search_top').value = '__Clear_Fast__'; nm_gp_submit_qsearch('top');\">\r\n");
          $nm_saida->saida("            </span>\r\n");
          $nm_saida->saida("          </span>");
          $NM_btn = true;
      }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"center\" width=\"33%\"> \r\n");
      if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['filter'] == "on"  && !$this->grid_emb_form)
      {
           $Cod_Btn = nmButtonOutput($this->arr_buttons, "bpesquisa", "nm_gp_move('busca', '0', 'grid');", "nm_gp_move('busca', '0', 'grid');", "pesq_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + F)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
           $nm_saida->saida("           $Cod_Btn \r\n");
           $NM_btn = true;
      }
      if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_grid))
      {
          if ($NM_btn)
          {
              $NM_btn = false;
              $NM_ult_sep = "NM_sep_3";
              $nm_saida->saida("          <img id=\"NM_sep_3\" src=\"" . $this->Ini->path_img_global . $this->Ini->Img_sep_grid . "\" align=\"absmiddle\" style=\"vertical-align: middle;\">\r\n");
          }
      }
      if ($this->nmgp_botoes['group_1'] == "on" && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">var sc_itens_btgp_group_1_top = false;</script>\r\n");
          $Cod_Btn = nmButtonOutput($this->arr_buttons, "group_group_1", "scBtnGrpShow('group_1_top')", "scBtnGrpShow('group_1_top')", "sc_btgp_btn_group_1_top", "", "" . $this->Ini->Nm_lang['lang_btns_expt'] . "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_expt'] . "", "", "", "__sc_grp__", "text_img", "text_right", "", "", "", "", "", "", "");
          $nm_saida->saida("           $Cod_Btn\r\n");
          $NM_btn  = true;
          $NM_Gbtn = false;
          $Cod_Btn = nmButtonGroupTableOutput($this->arr_buttons, "group_group_1", 'group_1', 'top', 'list', 'ini');
          $nm_saida->saida("           $Cod_Btn\r\n");
      if ($this->nmgp_botoes['pdf'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
      $Tem_gb_pdf  = "s";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $Tem_gb_pdf = "n";
      }
      $Tem_pdf_res = "n";
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bpdf", "", "", "pdf_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + P)", "thickbox", "" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_config_pdf.php?nm_opc=pdf&nm_target=0&nm_cor=cor&papel=1&lpapel=279&apapel=216&orientacao=1&bookmarks=1&largura=1200&conf_larg=S&conf_fonte=10&grafico=XX&sc_ver_93=" . s . "&nm_tem_gb=" . $Tem_gb_pdf . "&nm_res_cons=" . $Tem_pdf_res . "&nm_ini_pdf_res=grid&nm_all_modules=grid&nm_label_group=S&nm_all_cab=N&nm_all_label=N&nm_orient_grid=2&password=n&summary_export_columns=N&pdf_zip=N&origem=cons&language=es&conf_socor=S&script_case_init=" . $this->Ini->sc_page . "&app_name=grid_resoluciones&KeepThis=true&TB_iframe=true&modal=true", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          if ($NM_Gbtn)
          {
                  $nm_saida->saida("           </td></tr><tr><td class=\"scBtnGrpBackground\">\r\n");
              $NM_Gbtn = false;
          }
      if ($this->nmgp_botoes['word'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_word_res = "n";
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bword", "", "", "word_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + W)", "thickbox", "" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_config_word.php?script_case_init=" . $this->Ini->sc_page . "&summary_export_columns=N&nm_cor=AM&nm_res_cons=" . $Tem_word_res . "&nm_ini_word_res=grid&nm_all_modules=grid&password=n&origem=cons&language=es&KeepThis=true&TB_iframe=true&modal=true", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
      if ($this->nmgp_botoes['xls'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_xls_res = "n";
          $Xls_mod_export = "grid";
          if ($Tem_xls_res == "n")
          {
              $Xls_mod_export = "grid";
          }
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bexcel", "nm_gp_xls_conf('xls', '$Xls_mod_export', '','N');", "nm_gp_xls_conf('xls', '$Xls_mod_export', '','N');", "xls_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + X)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          if ($NM_Gbtn)
          {
                  $nm_saida->saida("           </td></tr><tr><td class=\"scBtnGrpBackground\">\r\n");
              $NM_Gbtn = false;
          }
      if ($this->nmgp_botoes['xml'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_xml_res = "n";
          $Xml_mod_export = "grid";
          if ($Tem_xml_res == "n")
          {
              $Xml_mod_export = "grid";
          }
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bxml", "nm_gp_xml_conf('attribute','N','$Xml_mod_export','');", "nm_gp_xml_conf('attribute','N','$Xml_mod_export','');", "xml_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + M)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
      if ($this->nmgp_botoes['csv'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $Tem_csv_res = "n";
          $Csv_mod_export = "";
          if ($Tem_csv_res == "n")
          {
              $Csv_mod_export = "grid";
          }
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcsv", "nm_gp_csv_conf('1','1','1','N','$Csv_mod_export','');", "nm_gp_csv_conf('1','1','1','N','$Csv_mod_export','');", "csv_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + C)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
      if ($this->nmgp_botoes['rtf'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "brtf", "nm_gp_rtf_conf();", "nm_gp_rtf_conf();", "rtf_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + R)", "", "", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          if ($NM_Gbtn)
          {
                  $nm_saida->saida("           </td></tr><tr><td class=\"scBtnGrpBackground\">\r\n");
              $NM_Gbtn = false;
          }
      if ($this->nmgp_botoes['print'] == "on" && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'] && empty($this->nm_grid_sem_reg) && !$this->grid_emb_form)
      {
          $Tem_pdf_res = "n";
          $nm_saida->saida("           <script type=\"text/javascript\">sc_itens_btgp_group_1_top = true;</script>\r\n");
          $nm_saida->saida("            <div class=\"scBtnGrpText scBtnGrpClick\">\r\n");
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bprint", "", "", "print_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + P)", "thickbox", "" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_config_print.php?script_case_init=" . $this->Ini->sc_page . "&summary_export_columns=N&nm_opc=PC&nm_cor=PB&password=n&language=es&nm_page=" . NM_encode_input($this->Ini->sc_page) . "&nm_res_cons=" . $Tem_pdf_res . "&nm_ini_prt_res=grid&nm_all_modules=grid&origem=cons&KeepThis=true&TB_iframe=true&modal=true", "group_1", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
          $nm_saida->saida("            </div>\r\n");
              $NM_Gbtn = true;
      }
          $Cod_Btn = nmButtonGroupTableOutput($this->arr_buttons, "group_group_1", 'group_1', 'top', 'list', 'fim');
          $nm_saida->saida("           $Cod_Btn\r\n");
          $nm_saida->saida("           <script type=\"text/javascript\">\r\n");
          $nm_saida->saida("             if (!sc_itens_btgp_group_1_top) {\r\n");
          $nm_saida->saida("                 document.getElementById('sc_btgp_btn_group_1_top').style.display='none'; }\r\n");
          $nm_saida->saida("           </script>\r\n");
      }
      if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_grid))
      {
          if ($NM_btn)
          {
              $NM_btn = false;
              $NM_ult_sep = "NM_sep_4";
              $nm_saida->saida("          <img id=\"NM_sep_4\" src=\"" . $this->Ini->path_img_global . $this->Ini->Img_sep_grid . "\" align=\"absmiddle\" style=\"vertical-align: middle;\">\r\n");
          }
      }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"right\" width=\"33%\"> \r\n");
        if (!$this->Ini->SC_Link_View && $this->nmgp_botoes['new'] == "on" && $this->nmgp_botoes['insert'] == "on" && !$this->grid_emb_form)
        {
           $Sc_parent = ($this->grid_emb_form_full) ? "S" : "";
           if (isset($this->Ini->sc_lig_md5["form_resoluciones"]) && $this->Ini->sc_lig_md5["form_resoluciones"] == "S") {
               $Parms_Lig  = "NM_cancel_insert_new*scin1*scoutNM_cancel_return_new*scin1*scoutnmgp_opcao*scinnovo*scoutNM_btn_insert*scinS*scoutNM_btn_new*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
               $Md5_Lig    = "@SC_par@" . NM_encode_input($this->Ini->sc_page) . "@SC_par@grid_resoluciones@SC_par@" . md5($Parms_Lig);
               $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
           } else {
               $Md5_Lig  = "NM_cancel_insert_new*scin1*scoutNM_cancel_return_new*scin1*scoutnmgp_opcao*scinnovo*scoutNM_btn_insert*scinS*scoutNM_btn_new*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
           }
         $Cod_Btn = nmButtonOutput($this->arr_buttons, "bnovo", "nm_gp_submit1('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location', '$Md5_Lig', '_self', 'form_resoluciones'); return false;;", "nm_gp_submit1('" .  $this->Ini->link_form_resoluciones . "', '$this->nm_location', '$Md5_Lig', '_self', 'form_resoluciones'); return false;;", "sc_b_new_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
         $nm_saida->saida("           $Cod_Btn \r\n");
         $NM_btn = true;
        }
          if (is_file("grid_resoluciones_help.txt") && !$this->grid_emb_form)
          {
             $Arq_WebHelp = file("grid_resoluciones_help.txt"); 
             if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
             {
                 $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
                 $Tmp = explode(";", $Arq_WebHelp[0]); 
                 foreach ($Tmp as $Cada_help)
                 {
                     $Tmp1 = explode(":", $Cada_help); 
                     if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "cons" && is_file($this->Ini->root . $this->Ini->path_help . $Tmp1[1]))
                     {
                        $Cod_Btn = nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "help_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                        $nm_saida->saida("           $Cod_Btn \r\n");
                        $NM_btn = true;
                     }
                 }
             }
          }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['b_sair'] || $this->grid_emb_form || $this->grid_emb_form_full || (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['dashboard_info']['under_dashboard']))
      {
         $this->nmgp_botoes['exit'] = "off"; 
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_psq'])
      {
         if ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") 
         { 
            $Cod_Btn = nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='$nm_url_saida'; document.F5.submit();", "document.F5.action='$nm_url_saida'; document.F5.submit();", "sai_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
            $nm_saida->saida("           $Cod_Btn \r\n");
            $NM_btn = true;
         } 
         elseif (!$this->Ini->SC_Link_View && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") 
         { 
            $Cod_Btn = nmButtonOutput($this->arr_buttons, "bsair", "document.F5.action='$nm_url_saida'; document.F5.submit();", "document.F5.action='$nm_url_saida'; document.F5.submit();", "sai_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
            $nm_saida->saida("           $Cod_Btn \r\n");
            $NM_btn = true;
         } 
      }
      elseif ($this->nmgp_botoes['exit'] == "on")
      {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_modal'])
        {
           $Cod_Btn = nmButtonOutput($this->arr_buttons, "bvoltar", "self.parent.tb_remove()", "self.parent.tb_remove()", "sai_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
        }
        else
        {
           $Cod_Btn = nmButtonOutput($this->arr_buttons, "bvoltar", "window.close();", "window.close();", "sai_top", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
        }
         $nm_saida->saida("           $Cod_Btn \r\n");
         $NM_btn = true;
      }
      }
      $nm_saida->saida("         </td> \r\n");
      $nm_saida->saida("        </tr> \r\n");
      $nm_saida->saida("       </table> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_toobar_top', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td> \r\n");
      $nm_saida->saida("     </form> \r\n");
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      if (!$NM_btn && isset($NM_ult_sep))
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
          { 
              $this->Ini->Arr_result['setDisplay'][] = array('field' => $NM_ult_sep, 'value' => 'none');
          } 
          $nm_saida->saida("     <script language=\"javascript\">\r\n");
          $nm_saida->saida("        document.getElementById('" . $NM_ult_sep . "').style.display='none';\r\n");
          $nm_saida->saida("     </script>\r\n");
      }
   }
   function nmgp_barra_bot_mobile()
   {
      global 
             $nm_saida, $nm_url_saida, $nm_apl_dependente;
      $NM_btn  = false;
      $NM_Gbtn = false;
      $this->NM_calc_span();
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td>\r\n");
      $nm_saida->saida("      <form id=\"id_F0_bot\" name=\"F0_bot\" method=\"post\" action=\"./\" target=\"_self\"> \r\n");
      $nm_saida->saida("      <input type=\"text\" id=\"id_sc_truta_f0_bot\" name=\"sc_truta_f0_bot\" value=\"\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"script_init_f0_bot\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
      $nm_saida->saida("      <input type=\"hidden\" id=\"opcao_f0_bot\" name=\"nmgp_opcao\" value=\"muda_qt_linhas\"/> \r\n");
      $nm_saida->saida("      </td></tr><tr>\r\n");
      $nm_saida->saida("       <td id=\"sc_grid_toobar_bot\"  colspan=3 class=\"" . $this->css_scGridTabelaTd . "\" valign=\"top\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("        <table class=\"" . $this->css_scGridToolbar . "\" style=\"padding: 0px; border-spacing: 0px; border-width: 0px; vertical-align: top;\" width=\"100%\" valign=\"top\">\r\n");
      $nm_saida->saida("         <tr> \r\n");
      $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"left\" width=\"33%\"> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print") 
      {
          if (empty($this->nm_grid_sem_reg) && $this->nmgp_botoes['goto'] == "on" && $this->Ini->Apl_paginacao != "FULL" )
          {
              $Reg_Page  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'];
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "birpara", "var rec_nav = ((document.getElementById('rec_f0_bot').value - 1) * " . NM_encode_input($Reg_Page) . ") + 1; nm_gp_submit_ajax('muda_rec_linhas', rec_nav);", "var rec_nav = ((document.getElementById('rec_f0_bot').value - 1) * " . NM_encode_input($Reg_Page) . ") + 1; nm_gp_submit_ajax('muda_rec_linhas', rec_nav);", "brec_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
              $Page_Atu   = ceil($this->nmgp_reg_inicial / $Reg_Page);
              $nm_saida->saida("          <input id=\"rec_f0_bot\" type=\"text\" class=\"" . $this->css_css_toolbar_obj . "\" name=\"rec\" value=\"" . NM_encode_input($Page_Atu) . "\" style=\"width:25px;vertical-align: middle;\"/> \r\n");
              $NM_btn = true;
          }
          if (empty($this->nm_grid_sem_reg) && $this->nmgp_botoes['qtline'] == "on" && $this->Ini->Apl_paginacao != "FULL")
          {
              $nm_saida->saida("          <span class=\"" . $this->css_css_toolbar_obj . "\" style=\"border: 0px;vertical-align: middle;\">" . $this->Ini->Nm_lang['lang_btns_rows'] . "</span>\r\n");
              $nm_saida->saida("          <select class=\"" . $this->css_css_toolbar_obj . "\" style=\"vertical-align: middle;\" id=\"quant_linhas_f0_bot\" name=\"nmgp_quant_linhas\" onchange=\"sc_ind = document.getElementById('quant_linhas_f0_bot').selectedIndex; nm_gp_submit_ajax('muda_qt_linhas', document.getElementById('quant_linhas_f0_bot').options[sc_ind].value);\"> \r\n");
              $obj_sel = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] == 10) ? " selected" : "";
              $nm_saida->saida("           <option value=\"10\" " . $obj_sel . ">10</option>\r\n");
              $obj_sel = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] == 20) ? " selected" : "";
              $nm_saida->saida("           <option value=\"20\" " . $obj_sel . ">20</option>\r\n");
              $obj_sel = ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] == 50) ? " selected" : "";
              $nm_saida->saida("           <option value=\"50\" " . $obj_sel . ">50</option>\r\n");
              $nm_saida->saida("          </select>\r\n");
              $NM_btn = true;
          }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"center\" width=\"33%\"> \r\n");
          if ($this->nmgp_botoes['first'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              if ($this->Rec_ini == 0)
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_inicio", "nm_gp_submit_rec('ini');", "nm_gp_submit_rec('ini');", "first_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "disabled", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
              else
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_inicio", "nm_gp_submit_rec('ini');", "nm_gp_submit_rec('ini');", "first_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
                  $NM_btn = true;
          }
          if ($this->nmgp_botoes['back'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              if ($this->Rec_ini == 0)
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_retorna", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "back_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "disabled", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
              else
              {
                  $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_retorna", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "nm_gp_submit_rec('" . $this->Rec_ini . "');", "back_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                  $nm_saida->saida("           $Cod_Btn \r\n");
              }
                  $NM_btn = true;
          }
          if (empty($this->nm_grid_sem_reg) && $this->nmgp_botoes['navpage'] == "on" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']) && $this->Ini->Apl_paginacao != "FULL" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'] != "all")
          {
              $Reg_Page  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['qt_lin_grid'];
              $Max_link   = 5;
              $Mid_link   = ceil($Max_link / 2);
              $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
              $Qtd_Pages  = ceil($this->count_ger / $Reg_Page);
              $Page_Atu   = ceil($this->nmgp_reg_final / $Reg_Page);
              $Link_ini   = 1;
              if ($Page_Atu > $Max_link)
              {
                  $Link_ini = $Page_Atu - $Mid_link + $Corr_link;
              }
              elseif ($Page_Atu > $Mid_link)
              {
                  $Link_ini = $Page_Atu - $Mid_link + $Corr_link;
              }
              if (($Qtd_Pages - $Link_ini) < $Max_link)
              {
                  $Link_ini = ($Qtd_Pages - $Max_link) + 1;
              }
              if ($Link_ini < 1)
              {
                  $Link_ini = 1;
              }
              for ($x = 0; $x < $Max_link && $Link_ini <= $Qtd_Pages; $x++)
              {
                  $rec = (($Link_ini - 1) * $Reg_Page) + 1;
                  if ($Link_ini == $Page_Atu)
                  {
                      $nm_saida->saida("            <span class=\"scGridToolbarNavOpen\" style=\"vertical-align: middle;\">" . $Link_ini . "</span>\r\n");
                  }
                  else
                  {
                      $nm_saida->saida("            <a class=\"scGridToolbarNav\" style=\"vertical-align: middle;\" href=\"javascript: nm_gp_submit_rec(" . $rec . ");\">" . $Link_ini . "</a>\r\n");
                  }
                  $Link_ini++;
                  if (($x + 1) < $Max_link && $Link_ini <= $Qtd_Pages && '' != $this->Ini->Str_toolbarnav_separator && @is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Str_toolbarnav_separator))
                  {
                      $nm_saida->saida("            <img src=\"" . $this->Ini->path_img_global . $this->Ini->Str_toolbarnav_separator . "\" align=\"absmiddle\" style=\"vertical-align: middle;\">\r\n");
                  }
              }
              $NM_btn = true;
          }
          if ($this->nmgp_botoes['forward'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_avanca", "nm_gp_submit_rec('" . $this->Rec_fim . "');", "nm_gp_submit_rec('" . $this->Rec_fim . "');", "forward_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
              $NM_btn = true;
          }
          if ($this->nmgp_botoes['last'] == "on" && empty($this->nm_grid_sem_reg) && $this->Ini->Apl_paginacao != "FULL" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']))
          {
              $Cod_Btn = nmButtonOutput($this->arr_buttons, "bcons_final", "nm_gp_submit_rec('fim');", "nm_gp_submit_rec('fim');", "last_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
              $nm_saida->saida("           $Cod_Btn \r\n");
              $NM_btn = true;
          }
          $nm_saida->saida("         </td> \r\n");
          $nm_saida->saida("          <td class=\"" . $this->css_scGridToolbarPadd . "\" nowrap valign=\"middle\" align=\"right\" width=\"33%\"> \r\n");
          if ($this->nmgp_botoes['rows'] == "on" && empty($this->nm_grid_sem_reg))
          {
              $nm_sumario = "[" . $this->Ini->Nm_lang['lang_othr_smry_info'] . "]";
              $nm_sumario = str_replace("?start?", $this->nmgp_reg_inicial, $nm_sumario);
              if ($this->Ini->Apl_paginacao == "FULL")
              {
                  $nm_sumario = str_replace("?final?", $this->count_ger, $nm_sumario);
              }
              else
              {
                  $nm_sumario = str_replace("?final?", $this->nmgp_reg_final, $nm_sumario);
              }
              $nm_sumario = str_replace("?total?", $this->count_ger, $nm_sumario);
              $nm_saida->saida("           <span class=\"" . $this->css_css_toolbar_obj . "\" style=\"border:0px;\">" . $nm_sumario . "</span>\r\n");
              $NM_btn = true;
          }
          if (is_file("grid_resoluciones_help.txt") && !$this->grid_emb_form)
          {
             $Arq_WebHelp = file("grid_resoluciones_help.txt"); 
             if (isset($Arq_WebHelp[0]) && !empty($Arq_WebHelp[0]))
             {
                 $Arq_WebHelp[0] = str_replace("\r\n" , "", trim($Arq_WebHelp[0]));
                 $Tmp = explode(";", $Arq_WebHelp[0]); 
                 foreach ($Tmp as $Cada_help)
                 {
                     $Tmp1 = explode(":", $Cada_help); 
                     if (!empty($Tmp1[0]) && isset($Tmp1[1]) && !empty($Tmp1[1]) && $Tmp1[0] == "cons" && is_file($this->Ini->root . $this->Ini->path_help . $Tmp1[1]))
                     {
                        $Cod_Btn = nmButtonOutput($this->arr_buttons, "bhelp", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "nm_open_popup('" . $this->Ini->path_help . $Tmp1[1] . "');", "help_bot", "", "", "", "absmiddle", "", "0px", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
                        $nm_saida->saida("           $Cod_Btn \r\n");
                        $NM_btn = true;
                     }
                 }
             }
          }
      }
      $nm_saida->saida("         </td> \r\n");
      $nm_saida->saida("        </tr> \r\n");
      $nm_saida->saida("       </table> \r\n");
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
      { 
          $this->Ini->Arr_result['setValue'][] = array('field' => 'sc_grid_toobar_bot', 'value' => NM_charset_to_utf8($_SESSION['scriptcase']['saida_html']));
          $_SESSION['scriptcase']['saida_html'] = "";
      } 
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      $nm_saida->saida("      <tr style=\"display: none\">\r\n");
      $nm_saida->saida("      <td> \r\n");
      $nm_saida->saida("     </form> \r\n");
      $nm_saida->saida("      </td> \r\n");
      $nm_saida->saida("     </tr> \r\n");
      if (!$NM_btn && isset($NM_ult_sep))
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
          { 
              $this->Ini->Arr_result['setDisplay'][] = array('field' => $NM_ult_sep, 'value' => 'none');
          } 
          $nm_saida->saida("     <script language=\"javascript\">\r\n");
          $nm_saida->saida("        document.getElementById('" . $NM_ult_sep . "').style.display='none';\r\n");
          $nm_saida->saida("     </script>\r\n");
      }
   }
   function nmgp_barra_top()
   {
       if(isset($_SESSION['scriptcase']['proc_mobile']) && $_SESSION['scriptcase']['proc_mobile'])
       {
           $this->nmgp_barra_top_mobile();
       }
       else
       {
           $this->nmgp_barra_top_normal();
       }
   }
   function nmgp_barra_bot()
   {
       if(isset($_SESSION['scriptcase']['proc_mobile']) && $_SESSION['scriptcase']['proc_mobile'])
       {
           $this->nmgp_barra_bot_mobile();
       }
       else
       {
           $this->nmgp_barra_bot_normal();
       }
   }
   function nmgp_embbed_placeholder_top()
   {
      global $nm_saida;
      $nm_saida->saida("     <tr id=\"sc_id_save_grid_placeholder_top\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_groupby_placeholder_top\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_sel_campos_placeholder_top\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_export_email_placeholder_top\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_order_campos_placeholder_top\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
   }
   function nmgp_embbed_placeholder_bot()
   {
      global $nm_saida;
      $nm_saida->saida("     <tr id=\"sc_id_save_grid_placeholder_bot\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_groupby_placeholder_bot\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_sel_campos_placeholder_bot\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_export_email_placeholder_bot\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
      $nm_saida->saida("     <tr id=\"sc_id_order_campos_placeholder_bot\" style=\"display: none\">\r\n");
      $nm_saida->saida("      <td colspan=3>\r\n");
      $nm_saida->saida("      </td>\r\n");
      $nm_saida->saida("     </tr>\r\n");
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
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
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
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
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
 function check_btns()
 {
 }
 function nm_fim_grid($flag_apaga_pdf_log = TRUE)
 {
   global
   $nm_saida, $nm_url_saida, $NMSC_modal;
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css']))
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css']);
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['SC_sub_css_bw']);
   }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
        return;
   } 
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'] && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" &&
        $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "print" && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao_print'] != "print" && !$this->Print_All) 
   { 
      $nm_saida->saida("     <tr><td colspan=3  class=\"" . $this->css_scGridTabelaTd . "\" style=\"vertical-align: top\"> \r\n");
      $nm_saida->saida("     <iframe class=\"css_iframes\" id=\"nmsc_iframe_liga_B_grid_resoluciones\" marginWidth=\"0px\" marginHeight=\"0px\" frameborder=\"0\" valign=\"top\" height=\"0px\" width=\"0px\" name=\"nm_iframe_liga_B_grid_resoluciones\" scrolling=\"auto\" src=\"NM_Blank_Page.htm\"></iframe>\r\n");
      $nm_saida->saida("     </td></tr> \r\n");
   } 
   $nm_saida->saida("   </TABLE>\r\n");
   $nm_saida->saida("   </div>\r\n");
   $nm_saida->saida("   </TR>\r\n");
   $nm_saida->saida("   </TD>\r\n");
   $nm_saida->saida("   </TABLE>\r\n");
   $nm_saida->saida("   <div id=\"sc-id-fixedheaders-placeholder\" style=\"display: none; position: fixed; top: 0\"></div>\r\n");
   $nm_saida->saida("   </body>\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] == "pdf" || $this->Print_All)
   { 
   $nm_saida->saida("   </HTML>\r\n");
        return;
   } 
   $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
   $nm_saida->saida("   NM_ancor_ult_lig = '';\r\n");
   if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['embutida'])
   { 
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['NM_arr_tree']))
       {
           $temp = array();
           foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['NM_arr_tree'] as $NM_aplic => $resto)
           {
               $temp[] = $NM_aplic;
           }
           $temp = array_unique($temp);
           foreach ($temp as $NM_aplic)
           {
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
               { 
                   $this->Ini->Arr_result['setArr'][] = array('var' => ' NM_tab_' . $NM_aplic, 'value' => '');
               } 
               $nm_saida->saida("   NM_tab_" . $NM_aplic . " = new Array();\r\n");
           }
           foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['NM_arr_tree'] as $NM_aplic => $resto)
           {
               foreach ($resto as $NM_ind => $NM_quebra)
               {
                   foreach ($NM_quebra as $NM_nivel => $NM_tipo)
                   {
                       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
                       { 
                           $this->Ini->Arr_result['setVar'][] = array('var' => ' NM_tab_' . $NM_aplic . '[' . $NM_ind . ']', 'value' => $NM_tipo . $NM_nivel);
                       } 
                       $nm_saida->saida("   NM_tab_" . $NM_aplic . "[" . $NM_ind . "] = '" . $NM_tipo . $NM_nivel . "';\r\n");
                   }
               }
           }
       }
   }
   $nm_saida->saida("   function NM_liga_tbody(tbody, Obj, Apl)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("      Nivel = parseInt (Obj[tbody].substr(3));\r\n");
   $nm_saida->saida("      for (ind = tbody + 1; ind < Obj.length; ind++)\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("           Nv = parseInt (Obj[ind].substr(3));\r\n");
   $nm_saida->saida("           Tp = Obj[ind].substr(0, 3);\r\n");
   $nm_saida->saida("           if (Nivel == Nv && Tp == 'top')\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               break;\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           if (((Nivel + 1) == Nv && Tp == 'top') || (Nivel == Nv && Tp == 'bot'))\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               document.getElementById('tbody_' + Apl + '_' + ind + '_' + Tp).style.display='';\r\n");
   $nm_saida->saida("           } \r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function NM_apaga_tbody(tbody, Obj, Apl)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("      Nivel = Obj[tbody].substr(3);\r\n");
   $nm_saida->saida("      for (ind = tbody + 1; ind < Obj.length; ind++)\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("           Nv = Obj[ind].substr(3);\r\n");
   $nm_saida->saida("           Tp = Obj[ind].substr(0, 3);\r\n");
   $nm_saida->saida("           if ((Nivel == Nv && Tp == 'top') || Nv < Nivel)\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               break;\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           if ((Nivel != Nv) || (Nivel == Nv && Tp == 'bot'))\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               document.getElementById('tbody_' + Apl + '_' + ind + '_' + Tp).style.display='none';\r\n");
   $nm_saida->saida("               if (Tp == 'top')\r\n");
   $nm_saida->saida("               {\r\n");
   $nm_saida->saida("                   document.getElementById('b_open_' + Apl + '_' + ind).style.display='';\r\n");
   $nm_saida->saida("                   document.getElementById('b_close_' + Apl + '_' + ind).style.display='none';\r\n");
   $nm_saida->saida("               } \r\n");
   $nm_saida->saida("           } \r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   NM_obj_ant = '';\r\n");
   $nm_saida->saida("   function NM_apaga_div_lig(obj_nome)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("      if (NM_obj_ant != '')\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          NM_obj_ant.style.display='none';\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      obj = document.getElementById(obj_nome);\r\n");
   $nm_saida->saida("      NM_obj_ant = obj;\r\n");
   $nm_saida->saida("      ind_time = setTimeout(\"obj.style.display='none'\", 300);\r\n");
   $nm_saida->saida("      return ind_time;\r\n");
   $nm_saida->saida("   }\r\n");
   $str_pbfile = $this->Ini->root . $this->Ini->path_imag_temp . '/sc_pb_' . session_id() . '.tmp';
   if (@is_file($str_pbfile) && $flag_apaga_pdf_log)
   {
      @unlink($str_pbfile);
   }
   if ($this->Rec_ini == 0 && empty($this->nm_grid_sem_reg) && !$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !$_SESSION['scriptcase']['proc_mobile'])
   { 
       $nm_saida->saida("   document.getElementById('first_bot').disabled = true;\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
       {
           $this->Ini->Arr_result['setDisabled'][] = array('field' => 'first_bot', 'value' => "true");
       }
       $nm_saida->saida("   document.getElementById('back_bot').disabled = true;\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
       {
           $this->Ini->Arr_result['setDisabled'][] = array('field' => 'back_bot', 'value' => "true");
       }
   } 
   elseif ($this->Rec_ini == 0 && empty($this->nm_grid_sem_reg) && !$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && $_SESSION['scriptcase']['proc_mobile'])
   { 
       $nm_saida->saida("   document.getElementById('first_bot').disabled = true;\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
       {
           $this->Ini->Arr_result['setDisabled'][] = array('field' => 'first_bot', 'value' => "true");
       }
       $nm_saida->saida("   document.getElementById('back_bot').disabled = true;\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
       {
           $this->Ini->Arr_result['setDisabled'][] = array('field' => 'back_bot', 'value' => "true");
       }
   } 
   $nm_saida->saida("  $(window).scroll(function() {\r\n");
   $nm_saida->saida("   if (typeof(scSetFixedHeaders) === typeof(function(){})) scSetFixedHeaders();\r\n");
   $nm_saida->saida("  }).resize(function() {\r\n");
   $nm_saida->saida("   if (typeof(scSetFixedHeaders) === typeof(function(){})) scSetFixedHeaders();\r\n");
   $nm_saida->saida("  });\r\n");
   if ($this->rs_grid->EOF && empty($this->nm_grid_sem_reg) && !$this->Print_All && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf")
   {
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']) && !$_SESSION['scriptcase']['proc_mobile'])
       { 
           { 
               $nm_saida->saida("   document.getElementById('forward_bot').disabled = true;\r\n");
               $nm_saida->saida("   document.getElementById('forward_bot').className = \"scButton_" . $this->arr_buttons['bcons_avanca']['style'] . " disabled\";\r\n");
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
               {
                   $this->Ini->Arr_result['setDisabled'][] = array('field' => 'forward_bot', 'value' => "true");
                   $this->Ini->Arr_result['setClass'][] = array('field' => 'forward_bot', 'value' => "scButton_" . $this->arr_buttons['bcons_avanca']['style'] . ' disabled');
               }
               if ($this->arr_buttons['bcons_avanca']['display'] == 'only_img' || $this->arr_buttons['bcons_avanca']['display'] == 'text_img')
               { 
                   $nm_saida->saida("   document.getElementById('id_img_forward_bot').src = \"" . $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_avanca']['image'] . "\";\r\n");
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
                   {
                       $this->Ini->Arr_result['setSrc'][] = array('field' => 'id_img_forward_bot', 'value' => $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_avanca']['image']);
                   }
               } 
           } 
           { 
               $nm_saida->saida("   document.getElementById('last_bot').disabled = true;\r\n");
               $nm_saida->saida("   document.getElementById('last_bot').className = \"scButton_" . $this->arr_buttons['bcons_final']['style'] . " disabled\";\r\n");
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
               {
                  $this->Ini->Arr_result['setDisabled'][] = array('field' => 'last_bot', 'value' => "true");
                  $this->Ini->Arr_result['setClass'][] = array('field' => 'last_bot', 'value' => "scButton_" . $this->arr_buttons['bcons_final']['style'] . ' disabled');
               }
               if ($this->arr_buttons['bcons_final']['display'] == 'only_img' || $this->arr_buttons['bcons_final']['display'] == 'text_img')
               { 
                   $nm_saida->saida("   document.getElementById('id_img_last_bot').src = \"" . $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_final']['image'] . "\";\r\n");
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
                   {
                       $this->Ini->Arr_result['setSrc'][] = array('field' => 'id_img_last_bot', 'value' => $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_final']['image']);
                   }
               } 
           } 
       } 
       elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opcao'] != "pdf" && !isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['opc_liga']['nav']) && $_SESSION['scriptcase']['proc_mobile'])
       { 
           { 
               $nm_saida->saida("   document.getElementById('forward_bot').disabled = true;\r\n");
               $nm_saida->saida("   document.getElementById('forward_bot').className = \"scButton_" . $this->arr_buttons['bcons_avanca']['style'] . " disabled\";\r\n");
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
               {
                   $this->Ini->Arr_result['setDisabled'][] = array('field' => 'forward_bot', 'value' => "true");
                   $this->Ini->Arr_result['setClass'][] = array('field' => 'forward_bot', 'value' => "scButton_" . $this->arr_buttons['bcons_avanca']['style'] . ' disabled');
               }
               if ($this->arr_buttons['bcons_avanca']['display'] == 'only_img' || $this->arr_buttons['bcons_avanca']['display'] == 'text_img')
               { 
                   $nm_saida->saida("   document.getElementById('id_img_forward_bot').src = \"" . $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_avanca']['image'] . "\";\r\n");
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
                   {
                       $this->Ini->Arr_result['setSrc'][] = array('field' => 'id_img_forward_bot', 'value' => $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_avanca']['image']);
                   }
               } 
           } 
           { 
               $nm_saida->saida("   document.getElementById('last_bot').disabled = true;\r\n");
               $nm_saida->saida("   document.getElementById('last_bot').className = \"scButton_" . $this->arr_buttons['bcons_final']['style'] . " disabled\";\r\n");
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
               {
                  $this->Ini->Arr_result['setDisabled'][] = array('field' => 'last_bot', 'value' => "true");
                  $this->Ini->Arr_result['setClass'][] = array('field' => 'last_bot', 'value' => "scButton_" . $this->arr_buttons['bcons_final']['style'] . ' disabled');
               }
               if ($this->arr_buttons['bcons_final']['display'] == 'only_img' || $this->arr_buttons['bcons_final']['display'] == 'text_img')
               { 
                   $nm_saida->saida("   document.getElementById('id_img_last_bot').src = \"" . $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_final']['image'] . "\";\r\n");
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
                   {
                       $this->Ini->Arr_result['setSrc'][] = array('field' => 'id_img_last_bot', 'value' => $this->Ini->path_botoes . "/" . $this->arr_buttons['bcons_final']['image']);
                   }
               } 
           } 
       } 
       $nm_saida->saida("   nm_gp_fim = \"fim\";\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
       {
           $this->Ini->Arr_result['setVar'][] = array('var' => 'nm_gp_fim', 'value' => "fim");
           $this->Ini->Arr_result['scrollEOF'] = true;
       }
   }
   else
   {
       $nm_saida->saida("   nm_gp_fim = \"\";\r\n");
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
       {
           $this->Ini->Arr_result['setVar'][] = array('var' => 'nm_gp_fim', 'value' => "");
       }
   }
   if (isset($this->redir_modal) && !empty($this->redir_modal))
   {
       echo $this->redir_modal;
   }
   $nm_saida->saida("   </script>\r\n");
   if ($this->grid_emb_form || $this->grid_emb_form_full)
   {
       $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
       $nm_saida->saida("      window.onload = function() {\r\n");
       $nm_saida->saida("         setTimeout(\"parent.scAjaxDetailHeight('grid_resoluciones', $(document).innerHeight())\",50);\r\n");
       $nm_saida->saida("      }\r\n");
       $nm_saida->saida("   </script>\r\n");
   }
   $nm_saida->saida("   </HTML>\r\n");
 }
//--- 
//--- 
 function form_navegacao()
 {
   global
   $nm_saida, $nm_url_saida;
   $str_pbfile = $this->Ini->root . $this->Ini->path_imag_temp . '/sc_pb_' . session_id() . '.tmp';
   $nm_saida->saida("   <form name=\"F3\" method=\"post\" \r\n");
   $nm_saida->saida("                     action=\"./\" \r\n");
   $nm_saida->saida("                     target=\"_self\" style=\"display: none\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_chave\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_opcao\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_ordem\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"SC_lig_apl_orig\" value=\"grid_resoluciones\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_parm_acum\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_quant_linhas\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_url_saida\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_parms\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_tipo_pdf\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_outra_jan\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_orig_pesq\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"SC_module_export\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("   </form> \r\n");
   $nm_saida->saida("   <form name=\"F4\" method=\"post\" \r\n");
   $nm_saida->saida("                     action=\"./\" \r\n");
   $nm_saida->saida("                     target=\"_self\" style=\"display: none\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_opcao\" value=\"rec\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"rec\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_call_php\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("   </form> \r\n");
   $nm_saida->saida("   <form name=\"F5\" method=\"post\" \r\n");
   $nm_saida->saida("                     action=\"grid_resoluciones_pesq.class.php\" \r\n");
   $nm_saida->saida("                     target=\"_self\" style=\"display: none\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("   </form> \r\n");
   $nm_saida->saida("   <form name=\"F6\" method=\"post\" \r\n");
   $nm_saida->saida("                     action=\"./\" \r\n");
   $nm_saida->saida("                     target=\"_self\" style=\"display: none\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("   </form> \r\n");
   $nm_saida->saida("   <form name=\"Fprint\" method=\"post\" \r\n");
   $nm_saida->saida("                     action=\"grid_resoluciones_iframe_prt.php\" \r\n");
   $nm_saida->saida("                     target=\"jan_print\" style=\"display: none\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"path_botoes\" value=\"" . $this->Ini->path_botoes . "\"/> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"opcao\" value=\"print\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_opcao\" value=\"print\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"tp_print\" value=\"PC\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"cor_print\" value=\"PB\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_opcao\" value=\"print\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_tipo_print\" value=\"PC\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_cor_print\" value=\"PB\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"SC_module_export\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_password\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("   </form> \r\n");
   $nm_saida->saida("   <form name=\"Fexport\" method=\"post\" \r\n");
   $nm_saida->saida("                     action=\"./\" \r\n");
   $nm_saida->saida("                     target=\"_self\" style=\"display: none\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_opcao\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_tp_xls\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_tot_xls\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"SC_module_export\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_delim_line\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_delim_col\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_delim_dados\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_label_csv\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_xml_tag\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_xml_label\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_json_format\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nm_json_label\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_password\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("   </form> \r\n");
   $nm_saida->saida("  <form name=\"Fdoc_word\" method=\"post\" \r\n");
   $nm_saida->saida("        action=\"./\" \r\n");
   $nm_saida->saida("        target=\"_self\"> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_opcao\" value=\"doc_word\"/> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_cor_word\" value=\"AM\"/> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"SC_module_export\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_password\" value=\"\"/>\r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"nmgp_navegator_print\" value=\"\"/> \r\n");
   $nm_saida->saida("    <input type=\"hidden\" name=\"script_case_init\" value=\"" . NM_encode_input($this->Ini->sc_page) . "\"/> \r\n");
   $nm_saida->saida("  </form> \r\n");
   $nm_saida->saida("   <script type=\"text/javascript\">\r\n");
   $nm_saida->saida("    document.Fdoc_word.nmgp_navegator_print.value = navigator.appName;\r\n");
   $nm_saida->saida("   function nm_gp_word_conf(cor, SC_module_export, password, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\"+ str_type +\"&sAdd=__E__nmgp_cor_word=\" + cor + \"__E__SC_module_export=\" + SC_module_export + \"__E__nmgp_password=\" + password + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.Fdoc_word.nmgp_cor_word.value = cor;\r\n");
   $nm_saida->saida("           document.Fdoc_word.nmgp_password.value = password;\r\n");
   $nm_saida->saida("           document.Fdoc_word.SC_module_export.value = SC_module_export;\r\n");
   $nm_saida->saida("           document.Fdoc_word.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("           document.Fdoc_word.submit();\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   var obj_tr      = \"\";\r\n");
   $nm_saida->saida("   var css_tr      = \"\";\r\n");
   $nm_saida->saida("   var field_over  = " . $this->NM_field_over . ";\r\n");
   $nm_saida->saida("   var field_click = " . $this->NM_field_click . ";\r\n");
   $nm_saida->saida("   function over_tr(obj, class_obj)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (field_over != 1)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       if (obj_tr == obj)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       obj.className = '" . $this->css_scGridFieldOver . "';\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function out_tr(obj, class_obj)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (field_over != 1)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       if (obj_tr == obj)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       obj.className = class_obj;\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function click_tr(obj, class_obj)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (field_click != 1)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       if (obj_tr != \"\")\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           obj_tr.className = css_tr;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       css_tr        = class_obj;\r\n");
   $nm_saida->saida("       if (obj_tr == obj)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           obj_tr     = '';\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       obj_tr        = obj;\r\n");
   $nm_saida->saida("       css_tr        = class_obj;\r\n");
   $nm_saida->saida("       obj.className = '" . $this->css_scGridFieldClick . "';\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   var Crtl_btn_sync_dian = false;\r\n");
   $nm_saida->saida("   function sc_btn_sync_dian()\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (Crtl_btn_sync_dian) {return;}\r\n");
   $nm_saida->saida("       document.F4.target = \"_self\";\r\n");
   $nm_saida->saida("       Crtl_btn_sync_dian = true;\r\n");
   $nm_saida->saida("       document.F4.rec.value = \"\";\r\n");
   $nm_saida->saida("       document.F4.nm_call_php.value = \"sync_dian\";\r\n");
   $nm_saida->saida("       document.F4.nmgp_opcao.value = \"formphp\" ;\r\n");
   $nm_saida->saida("       document.F4.submit() ;\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   var tem_hint;\r\n");
   $nm_saida->saida("   function nm_mostra_hint(nm_obj, nm_evt, nm_mens)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (nm_mens == \"\")\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       tem_hint = true;\r\n");
   $nm_saida->saida("       if (document.layers)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           theString=\"<DIV CLASS='ttip'>\" + nm_mens + \"</DIV>\";\r\n");
   $nm_saida->saida("           document.tooltip.document.write(theString);\r\n");
   $nm_saida->saida("           document.tooltip.document.close();\r\n");
   $nm_saida->saida("           document.tooltip.left = nm_evt.pageX + 14;\r\n");
   $nm_saida->saida("           document.tooltip.top = nm_evt.pageY + 2;\r\n");
   $nm_saida->saida("           document.tooltip.visibility = \"show\";\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           if(document.getElementById)\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("              nmdg_nav = navigator.appName;\r\n");
   $nm_saida->saida("              elm = document.getElementById(\"tooltip\");\r\n");
   $nm_saida->saida("              elml = nm_obj;\r\n");
   $nm_saida->saida("              elm.innerHTML = nm_mens;\r\n");
   $nm_saida->saida("              if (nmdg_nav == \"Netscape\")\r\n");
   $nm_saida->saida("              {\r\n");
   $nm_saida->saida("                  elm.style.height = elml.style.height;\r\n");
   $nm_saida->saida("                  elm.style.top = nm_evt.pageY + 2 + 'px';\r\n");
   $nm_saida->saida("                  elm.style.left = nm_evt.pageX + 14 + 'px';\r\n");
   $nm_saida->saida("              }\r\n");
   $nm_saida->saida("              else\r\n");
   $nm_saida->saida("              {\r\n");
   $nm_saida->saida("                  elm.style.top = nm_evt.y + document.body.scrollTop + 10 + 'px';\r\n");
   $nm_saida->saida("                  elm.style.left = nm_evt.x + document.body.scrollLeft + 10 + 'px';\r\n");
   $nm_saida->saida("              }\r\n");
   $nm_saida->saida("              elm.style.visibility = \"visible\";\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_apaga_hint()\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (!tem_hint)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           return;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       tem_hint = false;\r\n");
   $nm_saida->saida("       if (document.layers)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.tooltip.visibility = \"hidden\";\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           if(document.getElementById)\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("              elm.style.visibility = \"hidden\";\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   if ($this->Rec_ini == 0)
   {
       $nm_saida->saida("   nm_gp_ini = \"ini\";\r\n");
   }
   else
   {
       $nm_saida->saida("   nm_gp_ini = \"\";\r\n");
   }
   $nm_saida->saida("   nm_gp_rec_ini = \"" . $this->Rec_ini . "\";\r\n");
   $nm_saida->saida("   nm_gp_rec_fim = \"" . $this->Rec_fim . "\";\r\n");
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['ajax_nav'])
   {
       if ($this->Rec_ini == 0)
       {
           $this->Ini->Arr_result['setVar'][] = array('var' => 'nm_gp_ini', 'value' => "ini");
       }
       else
       {
           $this->Ini->Arr_result['setVar'][] = array('var' => 'nm_gp_ini', 'value' => "");
       }
       $this->Ini->Arr_result['setVar'][] = array('var' => 'nm_gp_rec_ini', 'value' => $this->Rec_ini);
       $this->Ini->Arr_result['setVar'][] = array('var' => 'nm_gp_rec_fim', 'value' => $this->Rec_fim);
   }
   $nm_saida->saida("   function nm_gp_submit_rec(campo) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      if (nm_gp_ini == \"ini\" && (campo == \"ini\" || campo == nm_gp_rec_ini)) \r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("          return; \r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("      if (nm_gp_fim == \"fim\" && (campo == \"fim\" || campo == nm_gp_rec_fim)) \r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("          return; \r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("      nm_gp_submit_ajax(\"rec\", campo); \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_open_qsearch_div(pos)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("        if($('#SC_fast_search_dropdown_' + pos).hasClass('fa-caret-down'))\r\n");
   $nm_saida->saida("        {\r\n");
   $nm_saida->saida("            if(($('#quicksearchph_' + pos).offset().top+$('#id_qs_div_' + pos).height()+10) >= $(document).height())\r\n");
   $nm_saida->saida("            {\r\n");
   $nm_saida->saida("                $('#id_qs_div_' + pos).offset({top:($('#quicksearchph_' + pos).offset().top-($('#quicksearchph_' + pos).height()/2)-$('#id_qs_div_' + pos).height()-4)});\r\n");
   $nm_saida->saida("            }\r\n");
   $nm_saida->saida("            nm_gp_open_qsearch_div_store_temp(pos);\r\n");
   $nm_saida->saida("            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-down').addClass('fa-caret-up');\r\n");
   $nm_saida->saida("        }\r\n");
   $nm_saida->saida("        else\r\n");
   $nm_saida->saida("        {\r\n");
   $nm_saida->saida("            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-up').addClass('fa-caret-down');\r\n");
   $nm_saida->saida("        }\r\n");
   $nm_saida->saida("        $('#id_qs_div_' + pos).toggle();\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   var tmp_qs_arr_fields = [], tmp_qs_arr_cond = \"\";\r\n");
   $nm_saida->saida("   function nm_gp_open_qsearch_div_store_temp(pos)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("        tmp_qs_arr_fields = [], tmp_qs_str_cond = \"\";\r\n");
   $nm_saida->saida("        if($('#fast_search_f0_' + pos).prop('type') == 'select-multiple')\r\n");
   $nm_saida->saida("        {\r\n");
   $nm_saida->saida("            tmp_qs_arr_fields = $('#fast_search_f0_' + pos).val();\r\n");
   $nm_saida->saida("        }\r\n");
   $nm_saida->saida("        else\r\n");
   $nm_saida->saida("        {\r\n");
   $nm_saida->saida("            tmp_qs_arr_fields.push($('#fast_search_f0_' + pos).val());\r\n");
   $nm_saida->saida("        }\r\n");
   $nm_saida->saida("        tmp_qs_str_cond = $('#cond_fast_search_f0_' + pos).val();\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_cancel_qsearch_div_store_temp(pos)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("        $('#fast_search_f0_' + pos).val('');\r\n");
   $nm_saida->saida("        $(\"#fast_search_f0_\" + pos + \" option\").prop('selected', false);\r\n");
   $nm_saida->saida("        for(it=0; it<tmp_qs_arr_fields.length; it++)\r\n");
   $nm_saida->saida("        {\r\n");
   $nm_saida->saida("            $(\"#fast_search_f0_\" + pos + \" option[value='\"+ tmp_qs_arr_fields[it] +\"']\").prop('selected', true);\r\n");
   $nm_saida->saida("        }\r\n");
   $nm_saida->saida("        $(\"#fast_search_f0_\" + pos).change();\r\n");
   $nm_saida->saida("        tmp_qs_arr_fields = [];\r\n");
   $nm_saida->saida("        $('#cond_fast_search_f0_' + pos).val(tmp_qs_str_cond);\r\n");
   $nm_saida->saida("        $('#cond_fast_search_f0_' + pos).change();\r\n");
   $nm_saida->saida("        tmp_qs_str_cond = \"\";\r\n");
   $nm_saida->saida("        nm_gp_open_qsearch_div(pos);\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_submit_qsearch(pos) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("       var out_qsearch = \"\";\r\n");
   $nm_saida->saida("       var ver_ch = eval('change_fast_' + pos);\r\n");
   $nm_saida->saida("       if (document.getElementById('SC_fast_search_' + pos).value == '' && ver_ch == '')\r\n");
   $nm_saida->saida("       { \r\n");
   $nm_saida->saida("           scJs_alert(\"" . $this->Ini->Nm_lang['lang_srch_req_field'] . "\");\r\n");
   $nm_saida->saida("           document.getElementById('SC_fast_search_' + pos).focus();\r\n");
   $nm_saida->saida("           return false;\r\n");
   $nm_saida->saida("       } \r\n");
   $nm_saida->saida("       if (document.getElementById('SC_fast_search_' + pos).value == '__Clear_Fast__')\r\n");
   $nm_saida->saida("       { \r\n");
   $nm_saida->saida("           document.getElementById('SC_fast_search_' + pos).value = '';\r\n");
   $nm_saida->saida("       } \r\n");
   $nm_saida->saida("       out_qsearch = $('#fast_search_f0_' + pos).val();\r\n");
   $nm_saida->saida("       out_qsearch += \"_SCQS_\" + $('#cond_fast_search_f0_' + pos).val();\r\n");
   $nm_saida->saida("       out_qsearch += \"_SCQS_\" + document.getElementById('SC_fast_search_' + pos).value;\r\n");
   $nm_saida->saida("       out_qsearch = out_qsearch.replace(/[+]/g, \"__NM_PLUS__\");\r\n");
   $nm_saida->saida("       out_qsearch = out_qsearch.replace(/[&]/g, \"__NM_AMP__\");\r\n");
   $nm_saida->saida("       out_qsearch = out_qsearch.replace(/[%]/g, \"__NM_PRC__\");\r\n");
   $nm_saida->saida("       ajax_navigate('fast_search', out_qsearch); \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_submit_ajax(opc, parm) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      return ajax_navigate(opc, parm); \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_submit1(apl_lig, apl_saida, parms, target, apl_name) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      document.F3.target               = \"_self\"; \r\n");
   $nm_saida->saida("      if (target != null) \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.target = target; \r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.action               = apl_lig  ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_url_saida.value = apl_saida ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_chave.value     = \"\" ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_opcao.value     = \"edit_novo\" ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_parms.value     = parms ;\r\n");
   $nm_saida->saida("      if (target == '_blank') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_outra_jan.value = \"true\" ;\r\n");
   $nm_saida->saida("         window.open('','jan_sc','location=no,menubar=no,resizable,scrollbars,status=no,toolbar=no');\r\n");
   $nm_saida->saida("          document.F3.target = \"jan_sc\"; \r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.submit() ;\r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_submit2(campo) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      nm_gp_submit_ajax(\"ordem\", campo); \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_submit3(parms, parm_acum, opc, ancor) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      document.F3.target               = \"_self\"; \r\n");
   $nm_saida->saida("      document.F3.nmgp_parms.value     = parms ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_parm_acum.value = parm_acum ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_opcao.value     = opc ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_url_saida.value = \"\";\r\n");
   $nm_saida->saida("      document.F3.action               = \"./\"  ;\r\n");
   $nm_saida->saida("      if (ancor != null) {\r\n");
   $nm_saida->saida("         ajax_save_ancor(\"F3\", ancor);\r\n");
   $nm_saida->saida("      } else {\r\n");
   $nm_saida->saida("          document.F3.submit() ;\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_submit4(apl_lig, apl_saida, parms, target, opc, apl_name, ancor) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      document.F3.target = target; \r\n");
   $nm_saida->saida("      if (\"dbifrm_widget\" == target.substr(0, 13)) {\r\n");
   $nm_saida->saida("          var targetIframe = $(parent.document).find(\"[name='\" + target + \"']\");\r\n");
   $nm_saida->saida("          apl_lig = parent.scIframeSCInit && parent.scIframeSCInit[target] ? addUrlParam(apl_lig, \"script_case_init\", parent.scIframeSCInit[target]) : apl_lig;\r\n");
   $nm_saida->saida("          targetIframe.attr(\"src\", apl_lig);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.action = apl_lig  ;\r\n");
   $nm_saida->saida("      if (opc == 'igual' || opc == 'novo') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = opc;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      else\r\n");
   $nm_saida->saida("      if (opc != null && opc != '') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = \"grid\" ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      else\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = \"igual\" ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.nmgp_url_saida.value   = apl_saida ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_parms.value       = parms ;\r\n");
   $nm_saida->saida("      if (target == '_blank') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          NM_ancor_ult_lig = ancor;\r\n");
   $nm_saida->saida("          document.F3.nmgp_outra_jan.value = \"true\" ;\r\n");
   $nm_saida->saida("          window.open('','jan_sc','location=no,menubar=no,resizable,scrollbars,status=no,toolbar=no');\r\n");
   $nm_saida->saida("          document.F3.target = \"jan_sc\"; \r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (ancor != null && target == '_self') {\r\n");
   $nm_saida->saida("         ajax_save_ancor(\"F3\", ancor);\r\n");
   $nm_saida->saida("      } else {\r\n");
   $nm_saida->saida("          document.F3.submit() ;\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_submit5(apl_lig, apl_saida, parms, target, opc, modal_h, modal_w, m_confirm, apl_name, ancor) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      parms = parms.replace(/@percent@/g, \"%\"); \r\n");
   $nm_saida->saida("      if (m_confirm != null && m_confirm != '') \r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("          if (confirm(m_confirm))\r\n");
   $nm_saida->saida("          { }\r\n");
   $nm_saida->saida("          else\r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("             return;\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (apl_lig.substr(0, 7) == \"http://\" || apl_lig.substr(0, 8) == \"https://\")\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          if (target == '_blank') \r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              window.open (apl_lig);\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          else\r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              window.location = apl_lig;\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          return;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (target == 'modal' || target == 'modal_rpdf') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          NM_ancor_ult_lig = ancor;\r\n");
   $nm_saida->saida("          par_modal = '?&nmgp_outra_jan=true&nmgp_url_saida=modal&SC_lig_apl_orig=grid_resoluciones';\r\n");
   $nm_saida->saida("          if (opc != null && opc != '') \r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              par_modal += '&nmgp_opcao=grid';\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          if (parms != null && parms != '') \r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              par_modal += '&nmgp_parms=' + parms;\r\n");
   $nm_saida->saida("          }\r\n");
   $Sc_parent = "";
   if ($this->grid_emb_form || $this->grid_emb_form_full)
   {
       $Sc_parent = "parent.";
   }
   $nm_saida->saida("          if (target == 'modal') \r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("               " . $Sc_parent . "tb_show('', apl_lig + par_modal + '&TB_iframe=true&modal=true&height=' + modal_h + '&width=' + modal_w, '');\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          else \r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("               " . $Sc_parent . "tb_show('', apl_lig + par_modal + '&TB_iframe=true&height=' + modal_h + '&width=' + modal_w, '');\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          return;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.target = target; \r\n");
   $nm_saida->saida("      if (target == '_blank') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          NM_ancor_ult_lig = ancor;\r\n");
   $nm_saida->saida("          document.F3.nmgp_outra_jan.value = \"true\" ;\r\n");
   $nm_saida->saida("          window.open('','jan_sc','location=no,menubar=no,resizable,scrollbars,status=no,toolbar=no');\r\n");
   $nm_saida->saida("          document.F3.target = \"jan_sc\"; \r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (\"dbifrm_widget\" == target.substr(0, 13)) {\r\n");
   $nm_saida->saida("          var targetIframe = $(parent.document).find(\"[name='\" + target + \"']\");\r\n");
   $nm_saida->saida("          apl_lig = parent.scIframeSCInit && parent.scIframeSCInit[target] ? addUrlParam(apl_lig, \"script_case_init\", parent.scIframeSCInit[target]) : apl_lig;\r\n");
   $nm_saida->saida("          targetIframe.attr(\"src\", apl_lig);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.action = apl_lig;\r\n");
   $nm_saida->saida("      if (opc != null && opc != '') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = \"grid\" ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      else\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = \"\" ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.nmgp_url_saida.value = apl_saida ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_parms.value     = parms ;\r\n");
   $nm_saida->saida("      if (ancor != null && target == '_self') {\r\n");
   $nm_saida->saida("         ajax_save_ancor(\"F3\", ancor);\r\n");
   $nm_saida->saida("      } else {\r\n");
   $nm_saida->saida("          document.F3.submit() ;\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("      document.F3.nmgp_outra_jan.value   = \"\" ;\r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function addUrlParam(sUrl, sParam, sValue) {\r\n");
   $nm_saida->saida("           var baseUrl, urlParams = [], objParams = {}, tmp, i;\r\n");
   $nm_saida->saida("           tmp = sUrl.split(\"?\");\r\n");
   $nm_saida->saida("           baseUrl = tmp[0];\r\n");
   $nm_saida->saida("           if (tmp[1]) {\r\n");
   $nm_saida->saida("                   urlParams = tmp[1].split(\"&\");\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           for (i = 0; i < urlParams.length; i++) {\r\n");
   $nm_saida->saida("                   tmp = urlParams[i].split(\"=\");\r\n");
   $nm_saida->saida("                   objParams[ tmp[0] ] = tmp[1] ? tmp[1] : \"\";\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           objParams[sParam] = sValue;\r\n");
   $nm_saida->saida("           urlParams = [];\r\n");
   $nm_saida->saida("           for (tmp in objParams) {\r\n");
   $nm_saida->saida("                   urlParams.push(tmp + \"=\" + objParams[tmp]);\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           return baseUrl + \"?\" + urlParams.join(\"&\");\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_submit6(apl_lig, apl_saida, parms, target, pos, alt, larg, opc, modal_h, modal_w, m_confirm, apl_name, ancor) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      if (apl_lig.substr(0, 7) == \"http://\" || apl_lig.substr(0, 8) == \"https://\")\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          if (target == '_blank') \r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              window.open (apl_lig);\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          else\r\n");
   $nm_saida->saida("          {\r\n");
   $nm_saida->saida("              window.location = apl_lig;\r\n");
   $nm_saida->saida("          }\r\n");
   $nm_saida->saida("          return;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (pos == \"A\") {obj = document.getElementById('nmsc_iframe_liga_A_grid_resoluciones');} \r\n");
   $nm_saida->saida("      if (pos == \"B\") {obj = document.getElementById('nmsc_iframe_liga_B_grid_resoluciones');} \r\n");
   $nm_saida->saida("      if (pos == \"E\") {obj = document.getElementById('nmsc_iframe_liga_E_grid_resoluciones');} \r\n");
   $nm_saida->saida("      if (pos == \"D\") {obj = document.getElementById('nmsc_iframe_liga_D_grid_resoluciones');} \r\n");
   $nm_saida->saida("      obj.style.height = (alt == parseInt(alt)) ? alt + 'px' : alt;\r\n");
   $nm_saida->saida("      obj.style.width  = (larg == parseInt(larg)) ? larg + 'px' : larg;\r\n");
   $nm_saida->saida("      document.F3.target = target; \r\n");
   $nm_saida->saida("      document.F3.action = apl_lig  ;\r\n");
   $nm_saida->saida("      if (opc != null && opc != '') \r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = \"grid\" ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      else\r\n");
   $nm_saida->saida("      {\r\n");
   $nm_saida->saida("          document.F3.nmgp_opcao.value = \"\" ;\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      document.F3.nmgp_url_saida.value = apl_saida ;\r\n");
   $nm_saida->saida("      document.F3.nmgp_parms.value     = parms ;\r\n");
   $nm_saida->saida("      if (ancor != null && target == '_self') {\r\n");
   $nm_saida->saida("         ajax_save_ancor(\"F3\", ancor);\r\n");
   $nm_saida->saida("      } else {\r\n");
   $nm_saida->saida("          document.F3.submit() ;\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_open_export(arq_export) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      window.location = arq_export;\r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_submit_modal(parms, t_parent) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      if (t_parent == 'S' && typeof parent.tb_show == 'function')\r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("           parent.tb_show('', parms, '');\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("      else\r\n");
   $nm_saida->saida("      { \r\n");
   $nm_saida->saida("         tb_show('', parms, '');\r\n");
   $nm_saida->saida("      } \r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_move(tipo) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("      document.F6.target = \"_self\"; \r\n");
   $nm_saida->saida("      document.F6.submit() ;\r\n");
   $nm_saida->saida("      return;\r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_move(x, y, z, p, g, crt, ajax, chart_level, page_break_pdf, SC_module_export, use_pass_pdf, pdf_all_cab, pdf_all_label, pdf_label_group, pdf_zip) \r\n");
   $nm_saida->saida("   { \r\n");
   $nm_saida->saida("       document.F3.action           = \"./\"  ;\r\n");
   $nm_saida->saida("       document.F3.nmgp_parms.value = \"SC_null\" ;\r\n");
   $nm_saida->saida("       document.F3.nmgp_orig_pesq.value = \"\" ;\r\n");
   $nm_saida->saida("       document.F3.nmgp_url_saida.value = \"\" ;\r\n");
   $nm_saida->saida("       document.F3.nmgp_opcao.value = x; \r\n");
   $nm_saida->saida("       document.F3.nmgp_outra_jan.value = \"\" ;\r\n");
   $nm_saida->saida("       document.F3.target = \"_self\"; \r\n");
   $nm_saida->saida("       if (y == 1) \r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.F3.target = \"_blank\"; \r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       if (\"busca\" == x)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.F3.nmgp_orig_pesq.value = z; \r\n");
   $nm_saida->saida("           z = '';\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       if (z != null && z != '') \r\n");
   $nm_saida->saida("       { \r\n");
   $nm_saida->saida("           document.F3.nmgp_tipo_pdf.value = z; \r\n");
   $nm_saida->saida("       } \r\n");
   $nm_saida->saida("       if (\"xls\" == x)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.F3.SC_module_export.value = z;\r\n");
   if (!extension_loaded("zip"))
   {
       $nm_saida->saida("           alert (\"" . html_entity_decode($this->Ini->Nm_lang['lang_othr_prod_xtzp'], ENT_COMPAT, $_SESSION['scriptcase']['charset']) . "\");\r\n");
       $nm_saida->saida("           return false;\r\n");
   } 
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       if (\"xml\" == x)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.F3.SC_module_export.value = z;\r\n");
   $nm_saida->saida("       }\r\n");
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['grid_resoluciones_iframe_params'] = array(
       'str_tmp'          => $this->Ini->path_imag_temp,
       'str_prod'         => $this->Ini->path_prod,
       'str_btn'          => $this->Ini->Str_btn_css,
       'str_lang'         => $this->Ini->str_lang,
       'str_schema'       => $this->Ini->str_schema_all,
       'str_google_fonts' => $this->Ini->str_google_fonts,
   );
   $prep_parm_pdf = "scsess?#?" . session_id() . "?@?str_tmp?#?" . $this->Ini->path_imag_temp . "?@?str_prod?#?" . $this->Ini->path_prod . "?@?str_btn?#?" . $this->Ini->Str_btn_css . "?@?str_lang?#?" . $this->Ini->str_lang . "?@?str_schema?#?"  . $this->Ini->str_schema_all . "?@?script_case_init?#?" . $this->Ini->sc_page . "?@?jspath?#?" . $this->Ini->path_js . "?#?";
   $Md5_pdf    = "@SC_par@" . NM_encode_input($this->Ini->sc_page) . "@SC_par@grid_resoluciones@SC_par@" . md5($prep_parm_pdf);
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['Md5_pdf'][md5($prep_parm_pdf)] = $prep_parm_pdf;
   $nm_saida->saida("       if (\"pdf\" == x)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           if (\"S\" == ajax)\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               $('#TB_window').remove();\r\n");
   $nm_saida->saida("               $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=pdf&sAdd=__E__nmgp_tipo_pdf=\" + z + \"__E__sc_parms_pdf=\" + p + \"__E__sc_create_charts=\" + crt + \"__E__sc_graf_pdf=\" + g + \"__E__chart_level=\" + chart_level + \"__E__page_break_pdf=\" + page_break_pdf + \"__E__SC_module_export=\" + SC_module_export + \"__E__use_pass_pdf=\" + use_pass_pdf + \"__E__pdf_all_cab=\" + pdf_all_cab + \"__E__pdf_all_label=\" +  pdf_all_label + \"__E__pdf_label_group=\" +  pdf_label_group + \"__E__pdf_zip=\" +  pdf_zip + \"&nm_opc=pdf&KeepThis=true&TB_iframe=true&modal=true\", '');\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           else\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               window.location = \"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_iframe.php?nmgp_parms=" . $Md5_pdf . "&sc_tp_pdf=\" + z + \"&sc_parms_pdf=\" + p + \"&sc_create_charts=\" + crt + \"&sc_graf_pdf=\" + g + '&chart_level=' + chart_level + '&page_break_pdf=' + page_break_pdf + '&SC_module_export=' + SC_module_export + '&use_pass_pdf=' + use_pass_pdf + '&pdf_all_cab=' + pdf_all_cab + '&pdf_all_label=' +  pdf_all_label + '&pdf_label_group=' +  pdf_label_group + '&pdf_zip=' +  pdf_zip;\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           if ((x == 'igual' || x == 'edit') && NM_ancor_ult_lig != \"\")\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("                ajax_save_ancor(\"F3\", NM_ancor_ult_lig);\r\n");
   $nm_saida->saida("                NM_ancor_ult_lig = \"\";\r\n");
   $nm_saida->saida("            } else {\r\n");
   $nm_saida->saida("                document.F3.submit() ;\r\n");
   $nm_saida->saida("            } \r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   } \r\n");
   $nm_saida->saida("   function nm_gp_print_conf(tp, cor, SC_module_export, password, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\"+ str_type +\"&sAdd=__E__nmgp_tipo_print=\" + tp + \"__E__cor_print=\" + cor + \"__E__SC_module_export=\" + SC_module_export + \"__E__nmgp_password=\" + password + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.Fprint.tp_print.value = tp;\r\n");
   $nm_saida->saida("           document.Fprint.cor_print.value = cor;\r\n");
   $nm_saida->saida("           document.Fprint.nmgp_tipo_print.value = tp;\r\n");
   $nm_saida->saida("           document.Fprint.nmgp_cor_print.value = cor;\r\n");
   $nm_saida->saida("           document.Fprint.SC_module_export.value = SC_module_export;\r\n");
   $nm_saida->saida("           document.Fprint.nmgp_password.value = password;\r\n");
   $nm_saida->saida("           if (password != \"\")\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               document.Fprint.target = '_self';\r\n");
   $nm_saida->saida("               document.Fprint.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           else\r\n");
   $nm_saida->saida("           {\r\n");
   $nm_saida->saida("               window.open('','jan_print','location=no,menubar=no,resizable,scrollbars,status=no,toolbar=no');\r\n");
   $nm_saida->saida("           }\r\n");
   $nm_saida->saida("           document.Fprint.submit() ;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_xls_conf(tp_xls, SC_module_export, password, tot_xls, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\" + str_type +\"&sAdd=__E__SC_module_export=\" + SC_module_export + \"__E__nmgp_tp_xls=\" + tp_xls + \"__E__nmgp_tot_xls=\" + tot_xls + \"__E__nmgp_password=\" + password + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_opcao.value = \"xls\";\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_tp_xls.value = tp_xls;\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_tot_xls.value = tot_xls;\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_password.value = password;\r\n");
   $nm_saida->saida("           document.Fexport.SC_module_export.value = SC_module_export;\r\n");
   $nm_saida->saida("           document.Fexport.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("           document.Fexport.submit() ;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_csv_conf(delim_line, delim_col, delim_dados, label_csv, SC_module_export, password, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\" + str_type +\"&sAdd=__E__nm_delim_line=\" + delim_line + \"__E__nm_delim_col=\" + delim_col + \"__E__nm_delim_dados=\" + delim_dados + \"__E__nm_label_csv=\" + label_csv + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_opcao.value = \"csv\";\r\n");
   $nm_saida->saida("           document.Fexport.nm_delim_line.value = delim_line;\r\n");
   $nm_saida->saida("           document.Fexport.nm_delim_col.value = delim_col;\r\n");
   $nm_saida->saida("           document.Fexport.nm_delim_dados.value = delim_dados;\r\n");
   $nm_saida->saida("           document.Fexport.nm_label_csv.value = label_csv;\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_password.value = password;\r\n");
   $nm_saida->saida("           document.Fexport.SC_module_export.value = SC_module_export;\r\n");
   $nm_saida->saida("           document.Fexport.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("           document.Fexport.submit() ;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_xml_conf(xml_tag, xml_label, SC_module_export, password, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\" + str_type +\"&sAdd=__E__nm_xml_tag=\" + xml_tag + \"__E__nm_xml_label=\" + xml_label + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_opcao.value   = \"xml\";\r\n");
   $nm_saida->saida("           document.Fexport.nm_xml_tag.value   = xml_tag;\r\n");
   $nm_saida->saida("           document.Fexport.nm_xml_label.value = xml_label;\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_password.value = password;\r\n");
   $nm_saida->saida("           document.Fexport.SC_module_export.value = SC_module_export;\r\n");
   $nm_saida->saida("           document.Fexport.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("           document.Fexport.submit() ;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_json_conf(json_format, json_label, SC_module_export, password, ajax, str_type, bol_param)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       if (\"S\" == ajax)\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           $('#TB_window').remove();\r\n");
   $nm_saida->saida("           $('body').append(\"<div id='TB_window'></div>\");\r\n");
   $nm_saida->saida("               nm_submit_modal(\"" . $this->Ini->path_link . "grid_resoluciones/grid_resoluciones_export_email.php?script_case_init={$this->Ini->sc_page}&path_img={$this->Ini->path_img_global}&path_btn={$this->Ini->path_botoes}&sType=\" + str_type +\"&sAdd=__E__nm_json_format=\" + json_format + \"__E__nm_json_label=\" + json_label + \"&KeepThis=true&TB_iframe=true&modal=true\", bol_param);\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("       else\r\n");
   $nm_saida->saida("       {\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_opcao.value       = \"json\";\r\n");
   $nm_saida->saida("           document.Fexport.nm_json_format.value   = json_format;\r\n");
   $nm_saida->saida("           document.Fexport.nm_json_label.value    = json_label;\r\n");
   $nm_saida->saida("           document.Fexport.nmgp_password.value    = password;\r\n");
   $nm_saida->saida("           document.Fexport.SC_module_export.value = SC_module_export;\r\n");
   $nm_saida->saida("           document.Fexport.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("           document.Fexport.submit() ;\r\n");
   $nm_saida->saida("       }\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_gp_rtf_conf()\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       document.Fexport.nmgp_opcao.value   = \"rtf\";\r\n");
   $nm_saida->saida("       document.Fexport.action = \"grid_resoluciones_export_ctrl.php\";\r\n");
   $nm_saida->saida("       document.Fexport.submit() ;\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   nm_img = new Image();\r\n");
   $nm_saida->saida("   function nm_mostra_img(imagem, altura, largura)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       tb_show(\"\", imagem, \"\");\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_mostra_doc(campo1, campo2)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       NovaJanela = window.open (campo2 + \"?nmgp_parms=\" + campo1, \"ScriptCase\", \"resizable\");\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_escreve_window()\r\n");
   $nm_saida->saida("   {\r\n");
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret']) )
   {
      $nm_saida->saida("      if (document.Fpesq.nm_ret_psq.value != \"\")\r\n");
      $nm_saida->saida("      {\r\n");
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['sc_modal'])
      {
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['iframe_ret_cap']))
         {
             $Iframe_cap = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['iframe_ret_cap'];
             unset($_SESSION['sc_session'][$script_case_init]['grid_resoluciones']['iframe_ret_cap']);
             $nm_saida->saida("           var Obj_Form  = parent.document.getElementById('" . $Iframe_cap . "').contentWindow.document." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret'] . "." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . ";\r\n");
             $nm_saida->saida("           var Obj_Form1 = parent.document.getElementById('" . $Iframe_cap . "').contentWindow.document." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret'] . "." . str_replace("_autocomp", "_", $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret']) . ";\r\n");
             $nm_saida->saida("           var Obj_Doc   = parent.document.getElementById('" . $Iframe_cap . "').contentWindow;\r\n");
             $nm_saida->saida("           if (parent.document.getElementById('" . $Iframe_cap . "').contentWindow.document.getElementById(\"id_read_on_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . "\"))\r\n");
             $nm_saida->saida("           {\r\n");
             $nm_saida->saida("               var Obj_Readonly = parent.document.getElementById('" . $Iframe_cap . "').contentWindow.document.getElementById(\"id_read_on_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . "\");\r\n");
             $nm_saida->saida("           }\r\n");
         }
         else
         {
             $nm_saida->saida("          var Obj_Form  = parent.document." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret'] . "." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . ";\r\n");
             $nm_saida->saida("          var Obj_Form1 = parent.document." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret'] . "." . str_replace("_autocomp", "_", $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret']) . ";\r\n");
             $nm_saida->saida("          var Obj_Doc   = parent;\r\n");
             $nm_saida->saida("          if (parent.document.getElementById(\"id_read_on_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . "\"))\r\n");
             $nm_saida->saida("          {\r\n");
             $nm_saida->saida("              var Obj_Readonly = parent.document.getElementById(\"id_read_on_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . "\");\r\n");
             $nm_saida->saida("          }\r\n");
         }
      }
      else
      {
          $nm_saida->saida("          var Obj_Form  = opener.document." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret'] . "." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . ";\r\n");
          $nm_saida->saida("          var Obj_Form1 = opener.document." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['form_psq_ret'] . "." . str_replace("_autocomp", "_", $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret']) . ";\r\n");
          $nm_saida->saida("          var Obj_Doc   = opener;\r\n");
          $nm_saida->saida("          if (opener.document.getElementById(\"id_read_on_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . "\"))\r\n");
          $nm_saida->saida("          {\r\n");
          $nm_saida->saida("              var Obj_Readonly = opener.document.getElementById(\"id_read_on_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['campo_psq_ret'] . "\");\r\n");
          $nm_saida->saida("          }\r\n");
      }
          $nm_saida->saida("          else\r\n");
          $nm_saida->saida("          {\r\n");
          $nm_saida->saida("              var Obj_Readonly = null;\r\n");
          $nm_saida->saida("          }\r\n");
      $nm_saida->saida("          if (Obj_Form.value != document.Fpesq.nm_ret_psq.value)\r\n");
      $nm_saida->saida("          {\r\n");
      $nm_saida->saida("              Obj_Form.value = document.Fpesq.nm_ret_psq.value;\r\n");
      $nm_saida->saida("              if (Obj_Form != Obj_Form1 && Obj_Form1)\r\n");
      $nm_saida->saida("              {\r\n");
      $nm_saida->saida("                  Obj_Form1.value = document.Fpesq.nm_ret_psq.value;\r\n");
      $nm_saida->saida("              }\r\n");
      $nm_saida->saida("              if (null != Obj_Readonly)\r\n");
      $nm_saida->saida("              {\r\n");
      $nm_saida->saida("                  Obj_Readonly.innerHTML = document.Fpesq.nm_ret_psq.value;\r\n");
      $nm_saida->saida("              }\r\n");
     if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['js_apos_busca']))
     {
      $nm_saida->saida("              if (Obj_Doc." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['js_apos_busca'] . ")\r\n");
      $nm_saida->saida("              {\r\n");
      $nm_saida->saida("                  Obj_Doc." . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['js_apos_busca'] . "();\r\n");
      $nm_saida->saida("              }\r\n");
      $nm_saida->saida("              else if (Obj_Form.onchange && Obj_Form.onchange != '')\r\n");
      $nm_saida->saida("              {\r\n");
      $nm_saida->saida("                  Obj_Form.onchange();\r\n");
      $nm_saida->saida("              }\r\n");
     }
     else
     {
      $nm_saida->saida("              if (Obj_Form.onchange && Obj_Form.onchange != '')\r\n");
      $nm_saida->saida("              {\r\n");
      $nm_saida->saida("                  Obj_Form.onchange();\r\n");
      $nm_saida->saida("              }\r\n");
     }
      $nm_saida->saida("          }\r\n");
      $nm_saida->saida("      }\r\n");
   }
   $nm_saida->saida("      document.F5.action = \"grid_resoluciones_fim.php\";\r\n");
   $nm_saida->saida("      document.F5.submit();\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   function nm_open_popup(parms)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("       NovaJanela = window.open (parms, '', 'resizable, scrollbars');\r\n");
   $nm_saida->saida("   }\r\n");
   if (($this->grid_emb_form || $this->grid_emb_form_full) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_resoluciones']['reg_start']))
   {
       $nm_saida->saida("      $(document).ready(function(){\r\n");
       $nm_saida->saida("         setTimeout(\"parent.scAjaxDetailStatus('grid_resoluciones')\",50);\r\n");
       $nm_saida->saida("         setTimeout(\"parent.scAjaxDetailHeight('grid_resoluciones', $(document).innerHeight())\",50);\r\n");
       $nm_saida->saida("      })\r\n");
   }
   $nm_saida->saida("   function process_hotkeys(hotkey)\r\n");
   $nm_saida->saida("   {\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_fil') { \r\n");
   $nm_saida->saida("         var output =  $('#pesq_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_pdf') { \r\n");
   $nm_saida->saida("         var output =  $('#pdf_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_word') { \r\n");
   $nm_saida->saida("         var output =  $('#word_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_xls') { \r\n");
   $nm_saida->saida("         var output =  $('#xls_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_xml') { \r\n");
   $nm_saida->saida("         var output =  $('#xml_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_csv') { \r\n");
   $nm_saida->saida("         var output =  $('#csv_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_rtf') { \r\n");
   $nm_saida->saida("         var output =  $('#rtf_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_imp') { \r\n");
   $nm_saida->saida("         var output =  $('#print_top').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_webh') { \r\n");
   $nm_saida->saida("         var output =  $('#help_bot').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_ini') { \r\n");
   $nm_saida->saida("         var output =  $('#first_bot').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_ret') { \r\n");
   $nm_saida->saida("         var output =  $('#back_bot').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_ava') { \r\n");
   $nm_saida->saida("         var output =  $('#forward_bot').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("      if (hotkey == 'sys_format_fim') { \r\n");
   $nm_saida->saida("         var output =  $('#last_bot').click();\r\n");
   $nm_saida->saida("         return (0 < output.length);\r\n");
   $nm_saida->saida("      }\r\n");
   $nm_saida->saida("   return false;\r\n");
   $nm_saida->saida("   }\r\n");
   $nm_saida->saida("   </script>\r\n");
 }
function get_datos_api() {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			tokenEmp, 
			tokenPass, 
			prefijo, 
			ambiente, 
			nomina 
		FROM 
			config_facturacion 
		WHERE 
			emproser = 3 
		LIMIT 1
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dat_fel = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dat_fel[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dat_fel = false;
          $this->dat_fel_erro = $this->Db->ErrorMsg();
      } 
;

	return [
		"path" => $this->dat_fel[0][0], 
		"token" => $this->dat_fel[0][1], 
		"con_prefijo" => $this->dat_fel[0][2],
		"ambiente" => $this->dat_fel[0][3], 
		"amb_nomina" => $this->dat_fel[0][4],
	];
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_observaciones($string_observaciones) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$array_observaciones = explode("\n", trim($string_observaciones) . " \n.");

	$map_observaciones = array_map(function ($item) {
		$texto = trim($item);
		if (!empty($texto)) return ["text" => $texto];
	}, $array_observaciones);

	$filter_observaciones = array_filter($map_observaciones, function ($value) {
		return !empty($value);
	});

	$observaciones = array_values($filter_observaciones);

	return $observaciones;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function factura_electonica ($id_factura_new,$id_resulucion, $doc_aux = '', $pie_de_pagina = '') {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$retefue_x = 0;
	$reteica_x = 0;
	$reteiva_x = 0;
	$concept_x = 0;
	$ica_sucur_x = 0;
	$cliente_cuenta_x = 0;
	$cliente_idx = 0;
	$otrdsto2_x = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$tipo_venta_x = 0;
	$factura_doc_x = '';

	$obj_resolucion_x = $this->get_resolucion_x($id_resulucion);
	
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$prefijox = $obj_resolucion_x["prefijo"];
	$this->es_pos_electronico = $obj_resolucion_x["es_pos_electronico"];
	
	if ($this->es_pos_electronico) {
		$EF["resolution"] = [
			"prefix" 			=> $obj_resolucion_x["prefijo"],
			"resolution" 		=> $obj_resolucion_x["numero"],
			"resolution_date" 	=> $obj_resolucion_x["fecha_exp"],
			"from" 				=> $obj_resolucion_x["conse_inicial"],
			"to" 				=> $obj_resolucion_x["conse_final"],
			"date_from" 		=> $obj_resolucion_x["fecha_exp"],
			"date_to" 			=> $obj_resolucion_x["fecha_ven"],
		];
	}

	 
      $nm_select = "
		SELECT 
			TRIM(f.observacion),
			f.retefuente,
			f.reteica,
			f.reteiva,
			(SELECT tc.total_concepto FROM tipo_cuenta tc WHERE tc.id_t = f.tipo_cuenta),
			f.id_sucursal,
			f.tipo_cuenta,
			f.cliente,
			f.otros_dscto_excento,
			date(f.fecha_fact),
			f.tipo_venta,
			date(f.fecha_vence),
			f.doc_factura,
			f.datos_adicionales,
			f.id_ptv,
			f.subtotal
		FROM 
			factura_caja f 
		WHERE 
			f.id_t = $id_factura_new
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->datos )){
		$data = $this->datos[0];
		$observ_x		= $data[0] ." ". $pie_de_pagina;
		$retefue_x		= $data[1];
		$reteica_x		= $data[2];
		$reteiva_x		= $data[3];
		$concept_x		= $data[4];
		$ica_sucur_x	= $data[5];
		$cliente_cuenta_x= $data[6];
		$cliente_idx	= $data[7];
		$otrdsto2_x		= $data[8];
		$fecha_doc_x 	= $data[9];
		$tipo_venta_x 	= $data[10];
		$fecha_ven_x 	= $data[11];
		$factura_doc_x 	= $data[12];
		$datos_aux 		= json_decode($data[13],true);
		$fact_idptv 	= $data[14];
		$fact_subttal 	= $data[15];
		
		if ($this->es_pos_electronico) {
			 
      $nm_select = "
				SELECT 
					p.sigla AS box_plate,
					(SELECT cc.razonsocial FROM centrocostos cc WHERE cc.codigoempresa = p.centro_costo) AS location_box,
					IF(p.cajero = 0, 'VENDEDOR 01', (SELECT CONCAT(e.primer_nombre, ' ', e.primer_apellido) FROM empleados e WHERE e.id_t = p.cajero)) AS cashier
				FROM 
					ptv p 
				WHERE 
					p.id_ptv = $fact_idptv
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cajdatos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cajdatos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cajdatos = false;
          $this->ds_cajdatos_erro = $this->Db->ErrorMsg();
      } 
;
			
			$EF["point_sale"] = [
				"box_plate" 	=> !empty($this->ds_cajdatos ) ? $this->ds_cajdatos[0][0] : "N/A",
				"location_box" 	=> !empty($this->ds_cajdatos ) ? $this->ds_cajdatos[0][1] : "N/A",
				"cashier" 		=> !empty($this->ds_cajdatos ) ? $this->ds_cajdatos[0][2] : "N/A",
				"type_box" 		=> "POS",
				"sale_code" 	=> $factura_doc_x,
				"subtotal" 		=> $fact_subttal,
			];
		}
	}

	$items_arr = [];

	 
      $nm_select = "
		SELECT 	
			cd.articulo,
			cd.cant,
			(ROUND(((if(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.cant) / cd.porbase) + (cd.dscto_apli / cd.porbase), 2)) vlr,
			TRIM(cd.nombre),
			(SELECT a.referencia_anter FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			cd.grupo_art,
			cd.porbase,
			(ROUND((cd.dscto_apli / cd.porbase), 2)) dsto,
			(ROUND(((IF(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.cant) / cd.porbase), 2)) vlr_dsto,
			IF(cd.gratis = 0, (ROUND(((cd.preciofinal / cd.cant) / cd.porbase), 2) * (cd.apliva / 100)), ivaobs) ivax,
			cd.apliva,
			COALESCE((SELECT nemonico FROM medidas WHERE id = unidad), 'UNI'),
			(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo = cd.grupo_art),
			(SELECT g.excluido FROM grupo as g WHERE g.idgrupo = cd.grupo_art),
			cd.incobs,
			cd.otrobs,
			cd.gratis,
			(SELECT a.tipo_articulo FROM articulo a WHERE a.idarticulo = cd.articulo LIMIT 1),
			(ROUND((IF(cd.gratis = 3, cd.pre_real, cd.preciofinal) / cd.porbase), 2)),
			IF(cd.gratis = 3, ivaobs, 0) regalo
		FROM 
			factura_detalle_caja cd 
			left join factura_caja f ON (f.id_t=cd.id_factura)
		WHERE cd.id_factura = $id_factura_new 
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_items = false;
          $this->ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_items )){

		$orderDetails = $this->ds_items ;
		$m_items = [];
		$regalos = 0;
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$id_art_x 		= $detail[0];
			$cantidad_x 	= $detail[1];
			$product_price 	= ($detail[12] == 1) ? ($detail[15] / $detail[1]) : $detail[2];
			$nombre_x 		= $detail[3];
			$ref_x 			= $detail[4];
			$grupo_x 		= $detail[5];
			$basee_x		= $detail[6];
			$dscto_x		= $detail[7];
			$price_dsto		= ($detail[12] == 1) ? 0 : $detail[8];
			$vlr_iva_x		= $detail[9];
			$prx_iva		= $detail[10];
			$uni_arti		= $detail[11];
			$bols_x			= $detail[12];
			$exluid_x		= $detail[13];
			$tot_imp_bol	= $detail[14];
			$tot_imp_tas	= $detail[15];
			$obsequio		= $detail[16];
			$tipo_art_x		= $detail[17];
			$regalos		+= $detail[19];

			
			$imp_cons = $this->impuesto_otro_articulox($id_art_x);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x 	+= $detail[18];
			$sub_aux 	+= ($bols_x == 1) ? $cantidad_x : $detail[18];
			$total_x 	+= $detail[18] + ($vlr_iva_x*$cantidad_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id" 			=> ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> ($obsequio == 0) ? strval($price_dsto*$cantidad_x) : 0,
				"free_of_charge_indicator" 	=> ($exluid_x == 0) ? true : false,
				"description"				=> $nombre_x,
				"code" 						=> $ref_x,
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount" 				=> strval($aux_obs),
				"base_quantity" 			=> strval($cantidad_x)
			];

			


			if($obsequio > 0 or $bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x*$cantidad_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($exluid_x == 0){
				if($bols_x == 0){
					$impuestox = [
						"tax_id" => "1",
						"tax_amount" => strval($vlr_iva_x*$cantidad_x),
						"taxable_amount" => strval($price_dsto*$cantidad_x),
						"percent" => strval($prx_iva)
					]; 
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_bol > 0){
					if($bols_x == 1){
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "10",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "886",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}else{

						$prx_otro = (int)($impopor1*100);
						if($prx_otro > 0){
							$impuestox = [
								"tax_id" => "4",
								"tax_amount" => strval($tot_imp_bol),
								"taxable_amount" => strval($price_dsto*$cantidad_x),
								"percent" => strval($prx_otro)
							];
						}else{
							$price_imp = ($tot_imp_bol/$cantidad_x);
							$impuestox = [
								"tax_id" => "2",
								"tax_amount"=> strval($tot_imp_bol),
								"taxable_amount" => strval($cantidad_x),
								"unit_measure_id" => "70",
								"per_unit_amount" => strval($price_imp),
								"base_unit_measure" => "1.00"
							];
						}
					}
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_tas > 0){
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
					array_push($item_imp, $impuestox); 
				}

				$itemm["tax_totals"] = $item_imp;
			}

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($concept_x == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje 
				FROM (
					SELECT t.base, (GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje, SUM((SELECT SUM((preciofinal/porbase)) 
					FROM factura_detalle_caja where id_factura=$id_factura_new AND grupo_art=gr.idgrupo)) as BT
					FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo_vta) 
					WHERE gr.idgrupo IN (select grupo_art from factura_detalle_caja where id_factura=$id_factura_new group by grupo_art) 
					GROUP BY gr.retegrupo_vta) r 
				WHERE r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retencion = false;
          $this->ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;


				foreach($this->ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret = false;
          $this->dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($this->dsret[0][0]/100))); 
				$prx_rete = $this->dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret1 = false;
          $this->dsret1_erro = $this->Db->ErrorMsg();
      } 
;


			$tot_base =(int)($reteiva_x/(($this->dsret1[0][0]/100))); 
			$prx_rete = $this->dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "SELECT if($ica_sucur_x > 0, (SELECT ciudad FROM clientes_sucursales WHERE idt = $ica_sucur_x limit 1), municipio)
			FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_surica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_surica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_surica = false;
          $this->ds_surica_erro = $this->Db->ErrorMsg();
      } 
;

			$id_reteica=$this->ds_surica[0][0];

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where sw_reteica = 1 and municipio=$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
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
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->ds_retica )){
				$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
				$prx_rete = $this->ds_retica[0][0];
			}else{
				 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
				tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
				$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
				$prx_rete = $this->ds_retica[0][0]*10;
			}

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($regalos > 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"amount" => strval($regalos),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($otrdsto2_x > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){
			$EF["withholding_tax_totals"] = $retenciones2;
		}	

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$tot_aux = $total_x;
		$total_x -= ($otrdsto2_x + $regalos);


		 
      $nm_select = "
			SELECT
			   SUM(IF(cd.gratis = 0, ROUND(((cd.preciofinal / cd.cant) / cd.porbase), 2) * (cd.apliva / 100), cd.ivaobs) * cd.cant) AS ivax,
			   SUM(ROUND(((if(cd.gratis = 3, 0, cd.preciofinal) / cd.cant) / cd.porbase), 2) * cd.cant),
			   SUM(cd.incobs),
			   SUM(cd.otrobs),
			   SUM(IF(cd.gratis = 3, cd.ivaobs, 0)) regalo,
			   SUM(
			   		IF(
						(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo = cd.grupo_art) = 1, 
						cd.cant, 
						IF((SELECT g.excluido FROM grupo as g WHERE g.idgrupo = cd.grupo_art) = 1, 0, (ROUND(((if(cd.gratis = 3,cd.pre_real,cd.preciofinal) / cd.cant) / cd.porbase), 2) * cd.cant)) 
					)
				)
			FROM
			   factura_caja f
			   JOIN factura_detalle_caja cd ON cd.id_factura = f.id_t
			WHERE 
				f.id_t = $id_factura_new
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_monetary_totals = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_monetary_totals[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_monetary_totals = false;
          $this->ds_monetary_totals_erro = $this->Db->ErrorMsg();
      } 
;

		$total_iva = 0;
		$total_inc = 0;
		$total_otros_impuestos = 0;
		$total_regalo = 0;

		$line_extension_amount = 0;
		$tax_exclusive_amount = 0;
		$tax_inclusive_amount = 0;
		$payable_amount = 0;

		if (!empty($this->ds_monetary_totals )) {
			$total_iva = $this->ds_monetary_totals[0][0];
			$total_inc = $this->ds_monetary_totals[0][2];
			$total_otros_impuestos = $this->ds_monetary_totals[0][3];
			$total_regalo = $this->ds_monetary_totals[0][4];

			$line_extension_amount = $this->ds_monetary_totals[0][1];	
			$tax_exclusive_amount = $this->ds_monetary_totals[0][5]; 		
			$tax_inclusive_amount = $total_iva + $line_extension_amount + $total_inc + $total_otros_impuestos;	


			$payable_amount = $tax_inclusive_amount - $otrdsto2_x;
		}



		$EF["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($line_extension_amount), 
			"tax_exclusive_amount" 	  => strval($tax_exclusive_amount), 
			"tax_inclusive_amount" 	  => strval($tax_inclusive_amount), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" 		  => strval($payable_amount) 
		];

		

		if(!empty($datos_aux["orden_pedido"])){
			$EF["order_reference"] = [
				"id"   		=> $datos_aux["orden_pedido"], 
				"issue_date"=> isset($datos_aux["fecha_orden"]) ? $datos_aux["fecha_orden"] : ''
			];
		}

		$EF["invoice_lines"] 	= $m_items;
		$EF["number"] 			= str_replace($prefijox,'',$factura_doc_x);
		
		$EF["sync"] 			= true;
		$EF["pdf"] 				= false;
		
		if ($this->es_pos_electronico) {
			$EF["type_document_id"] = 14;
		} else {
			$EF["type_document_id"] = 1;
			$EF["resolution_id"] 	= $id_cloudx;
		}

		$mensajj = '';

		 
      $nm_select = "
			SELECT 
				COALESCE(obligaciones,''),
				COALESCE(mail,''),
				COALESCE(direccion,''),
				LENGTH(identificacion),
				COALESCE(tributos,'ZY'),
				digito_verifica,
				identificacion,
				municipio,
				FIND_IN_SET(tipo_identi,'8,10,11'), 
				plazo
			FROM 
				clientes 
			WHERE 
				id_cliente = $cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->clival = false;
          $this->clival_erro = $this->Db->ErrorMsg();
      } 
;

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		if($tipo_venta_x == 2){
			$EF["due_date"] = $fecha_ven_x;
			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 2,
				"payment_method_id" => 30,
				"payment_due_date" 	=> $fecha_ven_x, 
				"duration_measure" 	=> $this->clival[0][9] 
			]];
		}else{
			 
      $nm_select = "SELECT 
			CASE
				WHEN m.tipo_medio = 6 THEN '31'
				WHEN m.tipo_medio = 4 THEN '48'
				WHEN m.tipo_medio = 2 THEN '49'
				ELSE '10'
			END
			FROM factura_detalle_pago p join medios_pago m on (m.id_medio=p.medio_pago)
			WHERE p.id_factura=$id_factura_new LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pago = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_pago[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pago = false;
          $this->ds_pago_erro = $this->Db->ErrorMsg();
      } 
;

			$EF["payment_forms"] = [[
				"payment_form_id" 	=> 1,
				"payment_method_id" => $this->ds_pago[0][0]
			]];
		}

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				COALESCE(tributos, 'ZZ'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
			id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($this->ds_cliente )){
			$datacli= $this->ds_cliente[0];

			$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';
			
			$client_nam = str_replace("'", "", $datacli[1]);

			$EF["customer"] = [
				"identification_number" => $datacli[0],
				"name" 					=> $client_nam,
				"phone"				 	=> $tlf,
				"address" 				=> str_replace("'", "", $datacli[4]),
				"email"	 				=> $datacli[5],
				/*"merchant_registration" => "",*/
				/*"tax_detail_id" => "",*/
				"type_document_identification_id" => $this->type_identifity($datacli[6]),
				"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, /*1-> juridica, 2-> natural*/
				"type_liability_id" 	=> $datacli[10],
				"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
				"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
				"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2, /*1-> responsable, 2->no responsable iva*/
				"tax_detail_id"			=> ($datacli[8] == '48') ? 1 : 5, 
			];
			
			if ($this->es_pos_electronico) {
				$EF["buyer_benefit"] = [
					"code"	=> $datacli[0],
					"names_and_surnames" => $client_nam,
					"points" => 0,
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, 1, $doc_aux);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_factura_new,$cliente_idx, $EF["type_document_id"], $doc_aux); 

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_tributos($tributo) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch($tributo) {
		case "01":
			return 1;
		case "04":
			return 2;
		case "ZA":
			return 4;
		case "ZZ":
			return 5;
		default:
			return 5;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_credito_electonica ($id_dev_new, $tipo_operacion_x = 13, $es_pos_electox = 0) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$retefue_x = 0;
	$reteica_x = 0;
	$reteiva_x = 0;
	$concept_x = 0;
	$ica_sucur_x = 0;
	$cliente_cuenta_x = 0;
	$cliente_idx = 0;
	$otrdsto2_x = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$dd_pp = 0;
	$factura_doc_x='';
	
	$respara_prefi = "NTCP";
	$respara_from = 1;
	$respara_to = 10000;
	
	$condici_parmefact = empty($es_pos_electox) ? "and id_cloud>0" : "and es_pos_electronico = 1";

	 
      $nm_select = "
		SELECT 
			TRIM(d.observacion),
			d.retefuente,
			d.reteica,
			d.reteiva,
			(select total_concepto from tipo_cuenta where id_t=d.tipocuenta),
			d.id_sucursal,
			d.tipocuenta,
			d.cliente,
			d.otros_dscto_excento,
			date(f.fecha_fact),
			date(d.fecha),
			f.tipo_venta,
			(select factura from factura_dian where tipo IN (1,4,14) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
			(select cufe_cude from factura_dian where tipo IN (1,4,14) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
			coalesce((select id_factp from factura_parametros where idcentrocosto in (0,d.centro_costo) AND movimiento=3 $condici_parmefact order by idcentrocosto desc limit 1),0),
			d.tipo_devolucion_venta,
			d.descuento_pronto,
			d.factura,
			f.valor_neto
		FROM 
			devolucion_venta d 
			JOIN factura_caja f ON d.factura = f.id_t 
		WHERE 
			d.id_t = $id_dev_new
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->datos )){
		$data = $this->datos[0];
		$observ_x		= $data[0];
		$retefue_x		= $data[1];
		$reteica_x		= $data[2];
		$reteiva_x		= $data[3];
		$concept_x		= $data[4];
		$ica_sucur_x	= $data[5];
		$cliente_cuenta_x= $data[6];
		$cliente_idx	= $data[7];
		$otrdsto2_x		= $data[8];
		$fecha_fact 	= $data[9];
		$fecha_doc_x 	= $data[10];
		$tipo_venta_x 	= $data[11];
		$doc_factura 	= $data[12];
		$cufe 			= $data[13];
		$tipodev 		= $data[15];
		$dd_pp 			= $data[16];
		$id_factura		= $data[17];
		$vlr_neto_fta	= $data[18];

		 
      $nm_select = "Select sum(d.valor) from devolucion_venta d where d.factura=$id_factura and d.estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->v_saldo = array();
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
                        $this->v_saldo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->v_saldo = false;
          $this->v_saldo_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->v_saldo )){
			if($vlr_neto_fta < $this->v_saldo[0][0]){
				return 'La devolucion sobrepasa el valor de la factura';
			}
		}

		if($data[14] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}
		
		if (empty($es_pos_electox)) {
			$v_cufe = $this->estado_documento($cufe,2);
			
			if($v_cufe > 0 & $tipo_operacion_x == 13){
				return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
			}
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[14]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[14].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aux = false;
          $this->ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $this->ds_aux[0][0];
		$this->consecutivo = str_replace($prefijox,'',$factura_doc_x);
		
		$respara_prefi = $obj_resolucion_x["prefijo"];
		$respara_from = $obj_resolucion_x["conse_inicial"];
		$respara_to = $obj_resolucion_x["conse_final"];
	}

	$items_arr = [];

	 
      $nm_select = "
		SELECT 	
			cd.articulo,
			cd.cant,
			(ROUND(((cd.pre_real/cd.cant)/cd.basepor) + (cd.dscto_apli/cd.basepor),2)) vlr,
			TRIM(cd.nombre),
			(SELECT a.referencia_anter FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			cd.grupo_art,
			cd.basepor,
			(ROUND((cd.dscto_apli/cd.basepor),2)) dsto,
			(ROUND(((cd.pre_real/cd.cant)/cd.basepor),2)) vlr_dsto,
			if(cd.gratis = 0,(ROUND(((cd.pre_real/cd.cant)/cd.basepor),2)*(cd.utiva/100)),cd.ivaobs) ivax,
			cd.utiva,
			cd.unidad,
			(SELECT g.impuesto_bolsa FROM grupo as g WHERE g.idgrupo=cd.grupo_art),
			(SELECT g.excluido FROM grupo as g WHERE g.idgrupo=cd.grupo_art),
			cd.incobs,
			cd.otrobs,
			cd.gratis,
			(SELECT a.tipo_articulo FROM articulo a WHERE a.idarticulo=cd.articulo LIMIT 1),
			(ROUND((cd.pre_real/cd.basepor),2)),
			if(cd.gratis = 3,cd.ivaobs, 0) regalo
		FROM 
			devolucion_venta_detalle cd 
			left join devolucion_venta f ON (f.id_t=cd.id_devolucion)
		WHERE cd.id_devolucion = $id_dev_new 
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_items = false;
          $this->ds_items_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_items )){

		$orderDetails = $this->ds_items ;
		$m_items = [];
		$regalos = 0;
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$id_art_x 		= $detail[0];
			$cantidad_x 	= $detail[1];
			$product_price 	= ($detail[12] == 1) ? ($detail[15] / $detail[1]) : $detail[2];
			$nombre_x 		= $detail[3];
			$ref_x 			= $detail[4];
			$grupo_x 		= $detail[5];
			$basee_x		= $detail[6];
			$dscto_x		= $detail[7];
			$price_dsto		= ($detail[12] == 1) ? 0 : $detail[8];
			$vlr_iva_x		= $detail[9];
			$prx_iva		= $detail[10];
			$uni_arti		= $detail[11];
			$bols_x 		= $detail[12];
			$exluid_x		= $detail[13];
			$tot_imp_bol	= $detail[14];
			$tot_imp_tas	= $detail[15];
			$obsequio		= $detail[16];
			$tipo_art_x		= $detail[17];
			$regalos		+= $detail[19];


			/********************************************/
			$imp_cons = $this->impuesto_otro_articulox($id_art_x);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x 	+= $detail[18];
			$sub_aux 	+= ($bols_x == 1) ? $cantidad_x : $detail[18];
			$total_x 		+= $detail[18] + ($vlr_iva_x*$cantidad_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id" 			=> ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> ($obsequio == 0) ? strval($price_dsto*$cantidad_x) : 0,
				"free_of_charge_indicator" 	=> ($exluid_x == 0) ? true : false,
				"description"				=> $nombre_x,
				"code" 						=> $ref_x,
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount" 				=> strval($aux_obs),
				"base_quantity" 			=> strval($cantidad_x)
			];

			if($obsequio > 0 or $bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x*$cantidad_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($exluid_x == 0){

				if($bols_x == 0){
					$impuestox = [
						"tax_id" => "1",
						"tax_amount" => strval($vlr_iva_x*$cantidad_x),
						"taxable_amount" => strval($price_dsto*$cantidad_x),
						"percent" => strval($prx_iva)
					]; 
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_bol > 0){
					if($bols_x == 1){
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "10",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "886",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}else{

						$prx_otro = (int)($impopor1*100);
						if($prx_otro > 0){
							$impuestox = [
								"tax_id" => "4",
								"tax_amount" => strval($tot_imp_bol),
								"taxable_amount" => strval($price_dsto*$cantidad_x),
								"percent" => strval($prx_otro)
							];
						}else{
							$price_imp = ($tot_imp_bol/$cantidad_x);
							$impuestox = [
								"tax_id" => "2",
								"tax_amount"=> strval($tot_imp_bol),
								"taxable_amount" => strval($cantidad_x),
								"unit_measure_id" => "70",
								"per_unit_amount" => strval($price_imp),
								"base_unit_measure" => "1.00"
							];
						}
					}
					array_push($item_imp, $impuestox); 
				}

				if($tot_imp_tas > 0){
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
					array_push($item_imp, $impuestox); 
				}

				$itemm["tax_totals"] = $item_imp;
			}

			array_push($m_items, $itemm);
		}

		if($regalos > 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO POR IMPUESTO ASUMIDO",
					"amount" => strval($regalos),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($otrdsto2_x > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		if($dd_pp > 0 and $regalos == 0){
			$EF["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($dd_pp),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$tot_aux = $total_x;
		$total_x -= ($otrdsto2_x + $regalos);

		$EF["legal_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($tot_aux), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["credit_note_lines"] = $m_items;
		
		$ncrcorrection_concept_id = ($tipodev != 4) ? '1' : '2';
		$ncrcorrection_concept_id = empty($es_pos_electox) ? $ncrcorrection_concept_id : 17;
		
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => $ncrcorrection_concept_id
		];

		if ($tipo_operacion_x == 13) {
			$EF["billing_reference"] = [
				"number" 		=> strval($doc_factura),
				"uuid" 			=> strval($cufe),	
				"issue_date" 	=> strval($fecha_fact) 
			];
		}
		
		if ($tipo_operacion_x == 14) {
			$start_date = date('Y-m-01', strtotime($fecha_fact));
			$end_date = date('Y-m-t', strtotime($fecha_fact));
			
			$EF["invoice_period"] = [
				"start_date" => $start_date,
				"end_date"	=> $end_date
			];
		}

		$EF["number"] = $this->consecutivo;
		
		$EF["type_document_id"] = empty($es_pos_electox) ? 5 : 15;
		$EF["sync"] = true;
		
		if (empty($es_pos_electox)) {
			$EF["resolution_id"] = $id_cloudx;
		} else {
			$EF["resolution"] = [
				"prefix" => $respara_prefi,
				"from" => $respara_from,
				"to" => $respara_to,
			];
		}
		
		$EF["type_operation_id"] = empty($es_pos_electox) ? $tipo_operacion_x : 33;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		$mensajj = '';

		 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
		length(identificacion),coalesce(tributos,'ZY'),
		digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
		FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->clival = false;
          $this->clival_erro = $this->Db->ErrorMsg();
      } 
;

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}

		if($mensajj != ''){ return $mensajj; }

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social, 1, 100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				COALESCE(direccion, ''),
				COALESCE(TRIM(mail), ''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				CONCAT(IF(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				IF(regimen = 1, '48', '49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				IF(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($this->ds_cliente )){
			$datacli= $this->ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf = (filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, 2, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/
		
		$tipoxxDoc = empty($es_pos_electox) ? 2 : 15;

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_dev_new,$cliente_idx, $tipoxxDoc, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_debito_electonica ($id_deb_new){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$cliente_idx = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$id_cloudx = '0';
	$prefijox = '';
	$factura_doc_x = '';
	$this->consecutivo = '';

	 
      $nm_select = "Select 
	TRIM(d.observacion),
	d.cliente,
	date(f.fecha_fact),
	date(d.fecha),
	(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	coalesce((select id_factp from factura_parametros where idcentrocosto in (0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=d.subcentro limit 1)) 
	AND movimiento=4 order by idcentrocosto desc limit 1),0),
	CASE
		WHEN d.concepto_fel = '1' THEN '7'
		WHEN d.concepto_fel = '2' THEN '8'
		WHEN d.concepto_fel = '3' THEN '9'
		ELSE '10'
	END
	from ndebito_fact_cliente d join factura_caja f on (d.fact=f.id_t) where d.id=$id_deb_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->datos )){
		$data = $this->datos[0];
		$observ_x		= $data[0];
		$cliente_idx	= $data[1];
		$fecha_fact 	= $data[2];
		$fecha_doc_x 	= $data[3];
		$doc_factura 	= $data[4];
		$cufe 			= $data[5];
		$tipodev 		= $data[7];

		if($data[6] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}

		$v_cufe = $this->estado_documento($cufe,2);
		if($v_cufe > 0){
			return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[6]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[6].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aux = false;
          $this->ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $this->ds_aux[0][0];
		$this->consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->clival = false;
          $this->clival_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->clival )){

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}
	}else{
		$mensajj .= "Cliente No existe";
	}

	if($mensajj != ''){ return $mensajj; }

	$items_arr = [];

	 
      $nm_select = "Select (d.vl_unitario*d.cant),d.vr_iva,d.vr_otro,d.vr_ret,d.cant,d.tipo_item,
	(d.vl_unitario),d.total from ndebito_detalle d where d.idmaestro=$id_deb_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->detalles = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detalles = false;
          $this->detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->detalles )){

		$orderDetails = $this->detalles ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			 
      $nm_select = " select LPAD(id, 5, '0'), nombre,
			coalesce((select porcentaje from tipo_retenciones where id = concepto_ret),0),
			coalesce((select porcentaje from tabla_iva where id = concepto_iva),0),
			coalesce((select porcentaje from tabla_otros_impuestos where id = otros_imp),0)
			from tabla_notas_deb_cre where id = ".$detail[5]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dats = false;
          $this->dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $this->dats[0][1];
			$prx_iva		= ($this->dats[0][3]);
			$prx_otro 		= ($this->dats[0][4]);
			$product_price  = $detail[6];
			$pre_tot    	= $detail[7];

			$subtot_x 	+= $price_dsto;
			$sub_aux 	+= $price_dsto;
			$total_x 		+= $price_dsto + $vlr_iva_x + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$itemm  = [
				"unit_measure_id" 			=> "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> strval($price_dsto),
				"free_of_charge_indicator" 	=> true,
				"description"				=> $nombre_x,
				"code" 						=> strval($this->dats[0][0]),
				"type_item_identification_id" => "3",
				"price_amount" 				=> strval($product_price),
				"base_quantity" 			=> strval($cantidad_x)
			];

			$impuestox = [
				"tax_id" => "1",
				"tax_amount" => strval($vlr_iva_x),
				"taxable_amount" => strval($price_dsto),
				"percent" => strval($prx_iva)
			]; 
			array_push($item_imp, $impuestox); 

			if($tot_imp_tas > 0){
				if($prx_otro > 0){
					$impuestox = [
						"tax_id" => "4",
						"tax_amount" => strval($tot_imp_tas),
						"taxable_amount" => strval($price_dsto),
						"percent" => strval($prx_otro)
					];
				}else{
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;
			array_push($m_items, $itemm);
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$EF["requested_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["debit_note_lines"] = $m_items;
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => $tipodev
		];
		$EF["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),
			"issue_date" 	=> strval($fecha_fact) 
		];

		$EF["number"] = $this->consecutivo;
		$EF["type_document_id"] = 6;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		 
      $nm_select = "
			SELECT 
				TRIM(identificacion), 
				SUBSTRING(razon_social, 1, 100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),
				coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


		if(!empty($this->ds_cliente )){
			$datacli= $this->ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF, $factura_doc_x, $id_deb_new, $cliente_idx, 3, $doc_factura);

		return '';
	}else{
		return 'error';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_credito_directa_electonica ($id_cre_new){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;
	$observ_x = '';
	$cliente_idx = 0;
	$fecha_doc_x = '';
	$fecha_ven_x = '';
	$cufe = '';
	$doc_factura = '';
	$tipodev = 0;
	$id_cloudx = '0';
	$prefijox = '';
	$factura_doc_x = '';
	$this->consecutivo = '';
	$fecha_fact = '';

	 
      $nm_select = "Select 
	TRIM(d.observacion),
	f.cliente,
	date(d.fecha),
	date(f.fecha_fact),
	(select factura from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select cufe_cude from factura_dian where tipo IN (1,4) and (factura=f.doc_factura or pos=f.doc_factura) limit 1),
	(select id_factp from factura_parametros where idcentrocosto in (0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=d.subcentro limit 1)) 
	AND movimiento=3 order by idcentrocosto desc limit 1),
	d.concepto_dian,
	f.valor_neto,
	d.valor
	from notas_credito d join factura_caja f on (d.id_factura=f.id_t) where d.idnota=$id_cre_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datos = false;
          $this->datos_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->datos )){
		$data = $this->datos[0];
		$observ_x		= $data[0];
		$cliente_idx	= $data[1];
		$fecha_fact 	= $data[2];
		$fecha_doc_x 	= $data[3];
		$doc_factura 	= $data[4];
		$cufe 			= $data[5];
		$tipodev 		= $data[7];
		$vlr_neto_fta 	= $data[8];
		$vlr_note		= $data[9];


		if($vlr_neto_fta < $vlr_note){
			return 'La Nota sobrepasa el valor de la factura';
		}

		if($data[6] == 0){
			return 'No existe resolucion asociada y sincronizada';
		}

		$v_cufe = $this->estado_documento($cufe,2);
		if($v_cufe > 0){
			return ($v_cufe == 2) ? 'Rechazo factura no de puede anular, tiene aceptacion express' : 'error al consultar estado de factura en dian';
		}

		$obj_resolucion_x = $this->get_resolucion_x($data[6]);
		$id_cloudx 	 = $obj_resolucion_x["id_cloud"];
		$prefijox 	 = $obj_resolucion_x["prefijo"];
		 
      $nm_select = "SELECT ACF(".$data[6].")"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_aux = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_aux[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aux = false;
          $this->ds_aux_erro = $this->Db->ErrorMsg();
      } 
;
		$factura_doc_x = $this->ds_aux[0][0];
		$this->consecutivo = str_replace($prefijox,'',$factura_doc_x);
	}

	$mensajj = '';

	 
      $nm_select = "select coalesce(obligaciones,''),coalesce(mail,''),coalesce(direccion,''),
	length(identificacion),coalesce(tributos,'ZY'),
	digito_verifica,identificacion,municipio,FIND_IN_SET(tipo_identi,'8,10,11')
	FROM clientes WHERE id_cliente=$cliente_idx"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->clival = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 $SCrx->fields[8] = (strpos(strtolower($SCrx->fields[8]), "e")) ? (float)$SCrx->fields[8] : $SCrx->fields[8];
                 $SCrx->fields[8] = (string)$SCrx->fields[8];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->clival[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->clival = false;
          $this->clival_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->clival )){

		if(($this->clival[0][1]) == '' or (filter_var($this->clival[0][1], FILTER_VALIDATE_EMAIL)) == false){
			$mensajj .= 'Verifique En El Cliente El Correo o Email. <br>';
		}

		if($this->clival[0][2] == ''){
			$mensajj .= 'Verifique En El Cliente Direccion. <br>';
		}

		if($this->clival[0][3] < 5 or $this->clival[0][3] > 12){
			$mensajj .= 'El Numero De Identificacion Del Cliente No Es Valido. <br>';
		}

		if($this->clival[0][4] == ''){
			$mensajj .= 'Verifique En El Cliente El Campo Tributo. <br>';
		}

		if(($this->clival[0][5] == '' or $this->clival[0][5] != $this->digito_verificacionx($this->clival[0][6])) and $this->clival[0][8] == 0){
			$mensajj .= 'Verifique En El Cliente El Digito Verificacion. <br> ';
		}

		if($this->clival[0][7] == 0 ){
			$mensajj .= 'Verifique En El Cliente El Municipio. <br> ';
		}
	}else{
		$mensajj .= "Cliente No existe";
	}

	if($mensajj != ''){ return $mensajj; }

	$items_arr = [];

	 
      $nm_select = "Select (d.vl_unitario*d.cant),d.vr_iva,d.vr_otro,d.vr_ret,d.cant,d.tipo_item,
	(d.vl_unitario),d.total from notas_credito_detalle d where d.idmaestro=$id_cre_new"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->detalles = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detalles = false;
          $this->detalles_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->detalles )){

		$orderDetails = $this->detalles ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			 
      $nm_select = " select LPAD(id, 5, '0'), nombre,
			coalesce((select porcentaje from tipo_retenciones where id = concepto_ret),0),
			coalesce((select porcentaje from tabla_iva where id = concepto_iva),0),
			coalesce((select porcentaje from tabla_otros_impuestos where id = otros_imp),0)
			from tabla_notas_deb_cre where id = ".$detail[5]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dats = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dats[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dats = false;
          $this->dats_erro = $this->Db->ErrorMsg();
      } 
;

			$price_dsto 	= $detail[0];
			$vlr_iva_x    	= $detail[1];
			$tot_imp_tas	= $detail[2];
			$retenc 		= $detail[3];
			$cantidad_x 	= $detail[4];
			$nombre_x   	= $this->dats[0][1];
			$prx_iva		= ($this->dats[0][3]);
			$prx_otro 		= ($this->dats[0][4]);
			$product_price  = $detail[6];
			$pre_tot    	= $detail[7];

			$subtot_x 	+= $price_dsto;
			$sub_aux 	+= $price_dsto;
			$total_x 	+= $price_dsto + $vlr_iva_x + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$itemm  = [
				"unit_measure_id" 			=> "70",
				"invoiced_quantity" 		=> strval($cantidad_x),
				"line_extension_amount" 	=> strval($price_dsto),
				"free_of_charge_indicator" 	=> true,
				"description"				=> $nombre_x,
				"code" 						=> strval($this->dats[0][0]),
				"type_item_identification_id" => "3",
				"price_amount" 				=> strval($product_price),
				"base_quantity" 			=> strval($cantidad_x)
			];

			$impuestox = [
				"tax_id" => "1",
				"tax_amount" => strval($vlr_iva_x),
				"taxable_amount" => strval($price_dsto),
				"percent" => strval($prx_iva)
			]; 
			array_push($item_imp, $impuestox); 

			if($tot_imp_tas > 0){
				if($prx_otro > 0){
					$impuestox = [
						"tax_id" => "4",
						"tax_amount" => strval($tot_imp_tas),
						"taxable_amount" => strval($price_dsto),
						"percent" => strval($prx_otro)
					];
				}else{
					$price_imp = ($tot_imp_tas/$cantidad_x);
					$impuestox = [
						"tax_id" => "16",
						"tax_amount"=> strval($tot_imp_tas),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "70",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;
			array_push($m_items, $itemm);
		}

		/*if($observ_x != ''){
			$nots  = [];
			$notsz = [];
			$notsz = explode("\n",trim($observ_x)." \n.");
			$nots = array_map(function ($item) {
				return ["text" => $item];
			}, $notsz);

			$EF["notes"] = $nots;
		}*/

		if (!empty($observ_x)) {
			$EF["notes"] = $this->obtener_observaciones($observ_x);
		}

		$EF["legal_monetary_totals"] = [
			"line_extension_amount" => strval($subtot_x), 
			"tax_exclusive_amount" => strval($sub_aux), 
			"tax_inclusive_amount" => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount" => strval($total_x) 
		];

		$EF["credit_note_lines"] = $m_items;
		$EF["discrepancy_response"] = [
			"reference_id" => "0",
			"correction_concept_id" => ($tipodev != 4) ? '1' : '2'
		];
		$EF["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),	
			"issue_date" 	=> strval($fecha_fact)
		];

		$EF["number"] = str_replace($prefijox,'',$factura_doc_x);
		$EF["type_document_id"] = 5;
		$EF["sync"] = true;
		$EF["resolution_id"] = $id_cloudx;

		$EF["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		 
      $nm_select = "
			select 
				TRIM(identificacion), 
				SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
			FROM 
				clientes 
			WHERE 
				id_cliente=$cliente_idx
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		if(!empty($this->ds_cliente )){
			$datacli= $this->ds_cliente[0];

			$consumidor_final = "222222222222";

			if (substr($datacli[0], 0, 12) != $consumidor_final) {
				$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

				$EF["customer"] = [
					"identification_number" => $datacli[0],
					"name" 					=> $datacli[1],
					"phone"				 	=> $tlf,
					"address" 				=> $datacli[4],
					"email"	 				=> $datacli[5],
					"type_document_identification_id" => $this->type_identifity($datacli[6]),
					"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
					"type_liability_id" 	=> $datacli[10],
					"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
					"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
					"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
				];	
			}
		}	

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($EF,$factura_doc_x,$id_cre_new,$cliente_idx, 2, $doc_factura);

		return '';
	}else{
		return 'error al generar nota credito';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function documento_soporte_x($idcausa, $provee, $id_resulucion){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x 	= 0;
	$sub_aux 	= 0;
	$total_x 	= 0;
	$msgx 	= '';

	$obj_resolucion_x = $this->get_resolucion_x($id_resulucion);
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$conse_x   = $obj_resolucion_x["conse_actual"];
	$prefijox = $obj_resolucion_x["prefijo"];

	 
      $nm_select = "SELECT cuenta,imp_consumo,sobretasa,retefuente,reteiva,reteica,iva,fecha_facturap,fecha_limite, 
	(otros_dscto_excento + otros_dscto_gravado), TRIM(SUBSTRING(serial, locate('>',serial) + 1, LENGTH(serial))) AS serial_x
	FROM _tmp_orden_compra  WHERE id=$idcausa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_maest = array();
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
                 $SCrx->fields[9] = str_replace(',', '.', $SCrx->fields[9]);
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
                 $SCrx->fields[9] = (strpos(strtolower($SCrx->fields[9]), "e")) ? (float)$SCrx->fields[9] : $SCrx->fields[9];
                 $SCrx->fields[9] = (string)$SCrx->fields[9];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_maest = false;
          $this->ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_maest )){
		$mae_causa  = $this->ds_maest[0];
		$cliente_cuenta_x = $mae_causa[0];
		$retefue_x  = $mae_causa[3];
		$reteiva_x  = $mae_causa[4];
		$reteica_x  = $mae_causa[5];
		$ivamae     = $mae_causa[6];
		$fecha_doc_x   = $mae_causa[7];
		$fecha_ven_x   = $mae_causa[8];
		$otrdsto2_x = $mae_causa[9];
		$factura_doc_x = $mae_causa[10];
		$conse = str_replace($prefijox,'',$factura_doc_x);

		 
      $nm_select = "SELECT d.articulo, a.referencia_anter, TRIM(a.nombre), d.recibida,
		(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo), d.valor, d.dscto, d.imp_consumo_valor, d.sobretasa_valor, 
		if($ivamae > 0, d.porcentaje_iva, 0), if($ivamae > 0,d.iva,0), a.tipo_articulo, (d.valor-(d.dscto/d.recibida)), a.codigo_bar
		FROM _tmp_detalle_orden_compra d JOIN articulo a ON (d.articulo = a.idarticulo) WHERE d.idcausacion=$idcausa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_items = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_items[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_items = false;
          $this->ds_items_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT 
			TRIM(identificacion), 
			coalesce(TRIM(correo_contacto),''),
			(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
			(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
			if(regimen=1,'48','49'),
			(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
			(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
			coalesce(direccion,''),
			SUBSTRING(TRIM(razon_social),1,100),
			concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,'')),
			termino_pago

		FROM proveedores WHERE idproveedores=$provee"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cta = array();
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
                        $this->ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cta = false;
          $this->ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($this->ds_cta )) ? $this->ds_cta[0][0] : 1;
		$termino_pago = 0;

		if(!empty($this->ds_cliente )){

			$datacli= $this->ds_cliente[0];
			$termino_pago = !empty($datacli[10]) ? $datacli[10] : 1;

			$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

			$Ecompra["customer"] = [
				"identification_number" => $datacli[0],
				"name"                  => $datacli[8],
				"phone"                 => $tlf,
				"address"               => $datacli[7],
				"email"                 => $datacli[1],
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1,
				"country_id"            => 46,
				"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
				"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2
			];
		}

		$orderDetails = $this->ds_items ;
		$m_items = [];
		$retenciones2 = [];

		foreach($orderDetails as $detail){

			$grts           = 0;
			$art_id         = $detail[0];
			$nombre_x       = $detail[2];       
			$ref_x          = $detail[1];
			$cantidad_x     = $detail[3];
			$bols_x         = $detail[4];
			$product_price  = $detail[5];
			$dscto_x        = $detail[6];
			$tot_imp_bol    = $detail[7];
			$tot_imp_tas    = $detail[8];
			$prx_iva        = $detail[9];
			$vlr_iva_x      = $detail[10];
			$tipo_art_x     = $detail[11];
			$price_dsto     = $detail[12];

			$imp_cons = $this->otros_impuestos_compras_x($art_id);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x   += $price_dsto*$cantidad_x;
			$sub_aux    += ($bols_x == 1) ? $cantidad_x : ($price_dsto*$cantidad_x);
			$total_x    += ($price_dsto*$cantidad_x) + ($vlr_iva_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id"           => ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity"         => strval($cantidad_x),
				"line_extension_amount"     => strval($price_dsto*$cantidad_x),
				"free_of_charge_indicator"  => true,
				"description"               => $nombre_x,
				"code"                      => $ref_x,
				"vendor_code"               => $detail[13],
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount"              => strval($aux_obs),
				"base_quantity"             => strval($cantidad_x)
			];

			$itemm["invoice_period"] = [
				"start_date" => $fecha_doc_x,
				"form_generation_transmission_id" => 2
			];

			if($bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]
											  ];
			}

			if($bols_x == 0){
				$impuestox = [
					"tax_id" => "1",
					"tax_amount" => strval($vlr_iva_x),
					"taxable_amount" => strval($price_dsto*$cantidad_x),
					"percent" => strval($prx_iva)
				]; 
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_bol > 0){
				if($bols_x == 1){
					$price_imp = ($tot_imp_bol/$cantidad_x);
					$impuestox = [
						"tax_id" => "10",
						"tax_amount"=> strval($tot_imp_bol),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "886",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}else{

					$prx_otro = (int)($impopor1*100);
					if($prx_otro > 0){
						$impuestox = [
							"tax_id" => "4",
							"tax_amount" => strval($tot_imp_bol),
							"taxable_amount" => strval($price_dsto*$cantidad_x),
							"percent" => strval($prx_otro)
						];
					}else{
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "2",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "70",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}
				}
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_tas > 0){
				$price_imp = ($tot_imp_tas/$cantidad_x);
				$impuestox = [
					"tax_id" => "16",
					"tax_amount"=> strval($tot_imp_tas),
					"taxable_amount" => strval($cantidad_x),
					"unit_measure_id" => "70",
					"per_unit_amount" => strval($price_imp),
					"base_unit_measure" => "1.00"
				];
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($tip_p == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
				SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
				SUM((SELECT SUM((recibida*valor)-dscto) FROM _tmp_detalle_orden_compra where idcausacion=$idcausa AND grupo_art=gr.idgrupo)) as BT
				FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo) 
				WHERE gr.idgrupo IN (select grupo_art from _tmp_detalle_orden_compra where idcausacion=$idcausa group by grupo_art) 
				GROUP BY gr.retegrupo) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retencion = false;
          $this->ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($this->ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret = false;
          $this->dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($this->dsret[0][0]/100))); 
				$prx_rete = $this->dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret1 = false;
          $this->dsret1_erro = $this->Db->ErrorMsg();
      } 
;

			$tot_base =(int)($reteiva_x/(($this->dsret1[0][0]/100))); 
			$prx_rete = $this->dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
			tipo_cuenta WHERE id_t=$cliente_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
			$prx_rete = $this->ds_retica[0][0]*10;

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){

			$Ecompra["withholding_tax_totals"] = $retenciones2;
		}  

		if($otrdsto2_x > 0){
			$Ecompra["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		$Ecompra["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($subtot_x), 
			"tax_exclusive_amount"    => strval($sub_aux), 
			"tax_inclusive_amount"    => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount"          => strval($total_x) 
		];

		$Ecompra["invoice_lines"] 	 = $m_items;
		$Ecompra["number"]           = $conse;
		$Ecompra["type_document_id"] = 12; 
		$Ecompra["sync"]             = true;
		$Ecompra["resolution_id"]    = $id_cloudx;
		$Ecompra["type_operation_id"]= 28;

		$Ecompra["due_date"] = $fecha_ven_x;
		$Ecompra["payment_forms"] = [[
			"payment_form_id"   => 2,
			"payment_method_id" => 30,
			"payment_due_date"  => $fecha_ven_x, 
			"duration_measure"  => $termino_pago 
		]];

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$idcausa,$provee, 4, '');

		return '';
	}else{
		return 'error al generar documento soporte';
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function nota_doc_soporte_x($id_nota, $prov_nota, $idresulucion){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$subtot_x = 0;
	$sub_aux = 0;
	$total_x = 0;

	$obj_resolucion_x = $this->get_resolucion_x($idresulucion);
	$id_cloudx = $obj_resolucion_x["id_cloud"];
	$conse_x   = $obj_resolucion_x["conse_actual"];
	$prefijox = $obj_resolucion_x["prefijo"];

	 
      $nm_select = "SELECT n.tipo_cuenta,n.imp_consumo,n.sobretasa,n.retefuente,n.reteiva,n.reteica,n.iva,n.fechanotaprovee,n.fechanotaprovee,
	(n.otros_dscto_excento + n.otros_dscto_gravado) as otr,
	(select f.factura from factura_dian f where f.tipo IN (5) AND f.fta=n.documento_factura limit 1) as doc_comp,
	(select f.cufe_cude from factura_dian f where f.tipo IN (5) AND f.fta=n.documento_factura limit 1) as cufe,
	(select t.fecha_facturap from _tmp_orden_compra t where t.id = n.documento_factura limit 1) as fec_comp,
	n.serial FROM notacredito n WHERE n.idt=$id_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_maest = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_maest[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_maest = false;
          $this->ds_maest_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->ds_maest )){
		$mae_causa  = $this->ds_maest[0];
		$prov_cuenta_x = $mae_causa[0];
		$retefue_x  = $mae_causa[3];
		$reteiva_x  = $mae_causa[4];
		$reteica_x  = $mae_causa[5];
		$ivamae     = $mae_causa[6];
		$fecha_doc_x= $mae_causa[7];
		$fecha_ven_x= $mae_causa[8];
		$otrdsto2_x = $mae_causa[9];
		$doc_factura= $mae_causa[10];
		$cufe 		= $mae_causa[11];
		$fecha_fact = $mae_causa[12];
		$factura_doc_x = $mae_causa[13];

		 
      $nm_select = "SELECT d.articulo, a.referencia_anter, (TRIM(a.nombre)) as nom, d.cant,
		(select g.impuesto_bolsa from grupo as g where g.idgrupo=a.grupo) as grp, d.vruni, (d.descuento*d.cant), d.impoconsumo_valor, d.sobretasa_valor, 
		if($ivamae > 0, d.porcentaje_iva, 0), if($ivamae > 0,d.iva,0), a.tipo_articulo, (d.vruni-d.descuento), a.codigo_bar
		FROM notacredito_detalle d JOIN articulo a ON (d.articulo = a.idarticulo) WHERE d.notacreditoid=$id_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_detalle = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_detalle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_detalle = false;
          $this->ds_detalle_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT 
		TRIM(identificacion), 
		coalesce(TRIM(correo_contacto),''),
		(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
		(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
		if(regimen=1,'48','49'),
		(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
		(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
		coalesce(direccion,''),
		SUBSTRING(TRIM(razon_social),1,100),
		concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,'')),
		termino_pago
		FROM proveedores WHERE idproveedores=$prov_nota"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_provee = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_provee[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_provee = false;
          $this->ds_provee_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "select total_concepto from tipo_cuenta where id_t=".$mae_causa[0]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cta = array();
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
                        $this->ds_cta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cta = false;
          $this->ds_cta_erro = $this->Db->ErrorMsg();
      } 
;
		$tip_p = (!empty($this->ds_cta )) ? $this->ds_cta[0][0] : 1;

		if(!empty($this->ds_provee )){

			$datacli= $this->ds_provee[0];

			$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

			$Ecompra["customer"] = [
				"identification_number" => $datacli[0],
				"name"                  => $datacli[8],
				"phone"                 => $tlf,
				"address"               => $datacli[7],
				"email"                 => $datacli[1],
				"type_document_identification_id" => $this->type_identifity('31'),
				"type_organization_id"  => 1, 
				"country_id"            => 46,
				"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
				"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2 
			];
		}

		$detalle = $this->ds_detalle ;
		$m_items = [];
		$retenciones2 = [];

		foreach($detalle as $vlr){

			$grts           = 0;
			$art_id         = $vlr[0];
			$nombre_x       = $vlr[2];        
			$ref_x          = $vlr[1];
			$cantidad_x     = $vlr[3];
			$bols_x         = $vlr[4];
			$product_price  = $vlr[5];
			$dscto_x        = $vlr[6];
			$tot_imp_bol    = $vlr[7];
			$tot_imp_tas    = $vlr[8];
			$prx_iva        = $vlr[9];
			$vlr_iva_x      = $vlr[10];
			$tipo_art_x     = $vlr[11];
			$price_dsto     = $vlr[12];

			$imp_cons = $this->otros_impuestos_compras_x($art_id);
			$impopor1 = (float)$imp_cons["porcc"];

			$subtot_x   += $price_dsto*$cantidad_x;
			$sub_aux    += ($bols_x == 1) ? $cantidad_x : ($price_dsto*$cantidad_x);
			$total_x    += ($price_dsto*$cantidad_x) + ($vlr_iva_x) + $tot_imp_bol + $tot_imp_tas;

			$dporx = 0;
			$item_imp = [];

			$aux_obs = ($bols_x == 1) ? ($tot_imp_bol/$cantidad_x) : $product_price;
			$itemm  = [
				"unit_measure_id"           => ($bols_x == 1) ? "886" : "70",
				"invoiced_quantity"         => strval($cantidad_x),
				"line_extension_amount"     => strval($price_dsto*$cantidad_x),
				"free_of_charge_indicator"  => true,
				"description"               => $nombre_x,
				"code"                      => $ref_x,
				"vendor_code"               => $vlr[13],
				"type_item_identification_id" => ($tipo_art_x == 3) ? "3" : "4",
				"price_amount"              => strval($aux_obs),
				"base_quantity"             => strval($cantidad_x)
			];

			if($bols_x == 1){
				$itemm["reference_price_id"] = 1;
			}
			if($dscto_x > 0){
				$itemm["allowance_charges"] = [[
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO",
					"amount" => strval($dscto_x), 
					"base_amount" => strval($product_price*$cantidad_x)
				]];
			}

			if($bols_x == 0){
				$impuestox = [
					"tax_id" => "1",
					"tax_amount" => strval($vlr_iva_x),
					"taxable_amount" => strval($price_dsto*$cantidad_x),
					"percent" => strval($prx_iva)
				]; 
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_bol > 0){
				if($bols_x == 1){
					$price_imp = ($tot_imp_bol/$cantidad_x);
					$impuestox = [
						"tax_id" => "10",
						"tax_amount"=> strval($tot_imp_bol),
						"taxable_amount" => strval($cantidad_x),
						"unit_measure_id" => "886",
						"per_unit_amount" => strval($price_imp),
						"base_unit_measure" => "1.00"
					];
				}else{

					$prx_otro = (int)($impopor1*100);
					if($prx_otro > 0){
						$impuestox = [
							"tax_id" => "4",
							"tax_amount" => strval($tot_imp_bol),
							"taxable_amount" => strval($price_dsto*$cantidad_x),
							"percent" => strval($prx_otro)
						];
					}else{
						$price_imp = ($tot_imp_bol/$cantidad_x);
						$impuestox = [
							"tax_id" => "2",
							"tax_amount"=> strval($tot_imp_bol),
							"taxable_amount" => strval($cantidad_x),
							"unit_measure_id" => "70",
							"per_unit_amount" => strval($price_imp),
							"base_unit_measure" => "1.00"
						];
					}
				}
				array_push($item_imp, $impuestox); 
			}

			if($tot_imp_tas > 0){
				$price_imp = ($tot_imp_tas/$cantidad_x);
				$impuestox = [
					"tax_id" => "16",
					"tax_amount"=> strval($tot_imp_tas),
					"taxable_amount" => strval($cantidad_x),
					"unit_measure_id" => "70",
					"per_unit_amount" => strval($price_imp),
					"base_unit_measure" => "1.00"
				];
				array_push($item_imp, $impuestox); 
			}

			$itemm["tax_totals"] = $item_imp;

			array_push($m_items, $itemm);
		}

		if($retefue_x > 0){
			if($tip_p == 2){

				 
      $nm_select = "SELECT sum(r.base), sum(r.BT),r.porcentaje FROM (
				SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
				SUM((SELECT SUM((d.vruni*d.cant)-d.descuento) FROM notacredito_detalle where notacreditoid=$id_nota AND grupo_art=gr.idgrupo)) as BT
				FROM grupo gr JOIN tipo_retenciones t ON (t.id=gr.retegrupo) 
				WHERE gr.idgrupo IN (select grupo_art from notacredito_detalle where notacreditoid=$id_nota group by grupo_art) 
				GROUP BY gr.retegrupo) r where r.BT>r.base group by r.porcentaje "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retencion = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retencion[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retencion = false;
          $this->ds_retencion_erro = $this->Db->ErrorMsg();
      } 
;

				foreach($this->ds_retencion  as $retes){

					$prx_rete = round($retes[2], 2);
					$vlr_rete = round((($retes[2]*$retes[1])/100), 2);
					$impuestox = [
						"tax_id" => "6",
						"tax_amount" => strval($vlr_rete),
						"taxable_amount" => strval($retes[1]),
						"percent" => strval($prx_rete)
					];           
					array_push($retenciones2, $impuestox); 
				}
			}else{

				 
      $nm_select = "select porcentaje from tipo_retenciones where id in (select rete_fuente from tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret = false;
          $this->dsret_erro = $this->Db->ErrorMsg();
      } 
;

				$tot_base =(int)($retefue_x/(($this->dsret[0][0]/100))); 
				$prx_rete = $this->dsret[0][0];

				$impuestox = [
					"tax_id" => "6",
					"tax_amount" => strval($retefue_x),
					"taxable_amount" => strval($tot_base),
					"percent" => strval($prx_rete)
				];           
				array_push($retenciones2, $impuestox); 
			}
		}

		if($reteiva_x  > 0){

			 
      $nm_select = "select porcentaje from tabla_iva where id in (select iva_rete from tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsret1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dsret1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsret1 = false;
          $this->dsret1_erro = $this->Db->ErrorMsg();
      } 
;

			$tot_base =(int)($reteiva_x/(($this->dsret1[0][0]/100))); 
			$prx_rete = $this->dsret1[0][0];

			$impuestox = [
				"tax_id" => "5",
				"tax_amount" => strval($reteiva_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		} 

		if($reteica_x > 0){

			 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id in (select indu_come from 
			tipo_cuenta WHERE id_t=$prov_cuenta_x)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_retica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_retica = false;
          $this->ds_retica_erro = $this->Db->ErrorMsg();
      } 
;
			$tot_base =(int)($reteica_x/(($this->ds_retica[0][0]/100))); 
			$prx_rete = $this->ds_retica[0][0]*10;

			$impuestox = [
				"tax_id" => "7",
				"tax_amount" => strval($reteica_x),
				"taxable_amount" => strval($tot_base),
				"percent" => strval($prx_rete)
			];           
			array_push($retenciones2, $impuestox); 
		}

		if($retefue_x > 0 or $reteiva_x > 0 or $reteica_x > 0){

			$Ecompra["withholding_tax_totals"] = $retenciones2;
		}   

		if($otrdsto2_x > 0){
			$Ecompra["allowance_charges"] = [
				[
					"discount_id" => 1,
					"charge_indicator" => false,
					"allowance_charge_reason" => "DESCUENTO GENERAL",
					"amount" => strval($otrdsto2_x),
					"base_amount" => strval($subtot_x)
				]
			];
		}

		$Ecompra["legal_monetary_totals"] = [
			"line_extension_amount"   => strval($subtot_x), 
			"tax_exclusive_amount"    => strval($sub_aux), 
			"tax_inclusive_amount"    => strval($total_x), 
			"payable_rounding_amount" => "0.00", 
			"payable_amount"          => strval($total_x)
		];

		$Ecompra["discrepancy_response"] = [
			"correction_concept_id" => 15
		];
		$Ecompra["billing_reference"] = [
			"number" 		=> strval($doc_factura),
			"uuid" 			=> strval($cufe),	
			"issue_date" 	=> strval($fecha_fact) 
		];

		$Ecompra["payment_forms"] = [[
			"payment_form_id" => 1,
			"payment_method_id" => 10
		]];

		$Ecompra["credit_note_lines"]= $m_items;
		$Ecompra["number"]           = str_replace($prefijox,'',$factura_doc_x);
		$Ecompra["type_document_id"] = 13; 
		$Ecompra["sync"]             = true;
		$Ecompra["resolution_id"]    = $id_cloudx;
		$Ecompra["type_operation_id"]= 28;

		/*$i = 503;
		$j = 1;
		while ($i == 503) {
			$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);
			if($j == 3 and $i == 503){
				$i = 200;
			}
			$j += 1;
		}*/

		$i = $this->enviar_documento($Ecompra,$factura_doc_x,$id_nota,$prov_nota, 5, $doc_factura);

		return '';
	}else{
		return 'error al generar nota de ajuste';	
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function enviar_documento($datax, $factura_x, $new_id, $cliente_idx, $tipox, $doc_aux = ''){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$datax["environment"] = ["type_environment_id" => $ambiente];

	switch($tipox){
		case 1:
			$tipo_doc = 'invoice/';
			break;
		case 2:
			$tipo_doc = 'credit-note/';
			break;
		case 3:
			$tipo_doc = 'debit-note/';
			break;
		case 4:
			$tipo_doc = 'document-support';
			$tipox = 5;
			break;
		case 5:
			$tipo_doc = 'note-document-support';
			$tipox = 6;
			break;
		
		case 14:
			$tipo_doc = 'pos/';
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
		case 15:
			$tipo_doc = 'pos/credit-note/';
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
		case 16:
			$tipo_doc = 'pos/debit-note/';
			
			$pos_env_config = $this->getAPICloudConfiguracion();
			
			if (!empty($pos_env_config["pos"])) {
				$datax["environment"] = [
					"type_environment_id" => $pos_env_config["pos"]["type_environment_id"],
					"id" => $pos_env_config["pos"]["id"],
					"pin" => $pos_env_config["pos"]["pin"],
				];
			}
			
			break;
	}
	
	$datos = json_encode($datax,JSON_UNESCAPED_UNICODE);

	$curl_x = curl_init();

	curl_setopt_array($curl_x, array(
		CURLOPT_URL => $path_url.'/ubl2.1/' . $tipo_doc,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $datos,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl_x),true);
	$cod_curl_doc  = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
	curl_close($curl_x);

	$response["xml_base64_bytes"] = '';
	$response["application_response_base64_bytes"] = '';
	$response["attached_document_base64_bytes"] = '';
	$response["pdf_base64_bytes"] = '';
	$response["zip_base64_bytes"] = '';
	$tcude = json_encode($response,JSON_UNESCAPED_UNICODE); 
	$tcude = str_replace("'","",$tcude);

	if (substr($cod_curl_doc, 0, 1) === "2") {

		if (!empty($response["is_valid"])) {
			
			$cufee 	= $response["uuid"]; 
			$qrr   	= $response["qr_data"]; 

			if (
				($tipox <= 6 || in_array($tipox, [14, 15, 16])) && 
				isset($response["payload"]["customer"])
			) {
				$emails = $response["payload"]["customer"];
				$this->envio_correo($cufee, $emails["email"], $tipox, $new_id, $response); 
			}

			
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cufe_cude,cod_dian,qr,datos,mensaje,estado,fta,client,pos)              VALUES ('$tipox','$factura_x','$cufee','$cod_curl_doc','$qrr','$datos','',2,$new_id,$cliente_idx,'$doc_aux')"; 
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

			return $cod_curl_doc;
		} else {
			$msgg = '';
			if (!empty($response['mail_sending_message']) || !empty($response['errors_messages'])) {
				if (is_array($response['errors_messages'])) {
					foreach($response['errors_messages'] as $value) {
						$msgg .= $value.PHP_EOL;
					}
				} else { 
					$msgg .= empty($msgg) ? json_encode($response['errors_messages'],JSON_UNESCAPED_UNICODE)  : $msgg;
				}

				if (is_array($response['mail_sending_message'])) {
					foreach ($response['mail_sending_message'] as $value) {
						$msgg .= $value.PHP_EOL;
					}
				} else {
					$msgg .= empty($msgg) ? json_encode($response['mail_sending_message'],JSON_UNESCAPED_UNICODE) : $msgg;
				}
			}

			if (isset($response['status_message'])) {
				$msgg .= $response['status_message'];
			}

			$msgg = addslashes($msgg);

			
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)              	VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','$msgg',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

			return $cod_curl_doc;
		}
	}

	if (substr($cod_curl_doc, 0, 1) === "4") {

		$msgg = '';

		if (isset($response['errors'])) {
			if (is_array($response['errors'])) {
				foreach($response['errors'] as $value){
					$msgg .= json_encode($value,JSON_UNESCAPED_UNICODE).PHP_EOL;
				}
			}
		}

		if (isset($response['message'])) {
			$msgg .= $response['message'];
		}

		$msgg = addslashes($msgg);

		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','$msgg',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

		return $cod_curl_doc;
	}

	if (substr($cod_curl_doc, 0, 1) === "5") {

		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

		return $cod_curl_doc;
	} else {
		
     $nm_select = "INSERT INTO factura_dian (tipo,factura,cod_dian,tipocufe,datos,mensaje,estado,fta,client,pos)  		VALUES ('$tipox','$factura_x','$cod_curl_doc','$tcude','$datos','',1,'$new_id','$cliente_idx','$doc_aux')"; 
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

		return $cod_curl_doc;
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function reenviar_documento($id_doc){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];
	$tipo_doc = '';

	 
      $nm_select = "SELECT tipo, cufe_cude, datos, client FROM factura_dian WHERE id=$id_doc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datosx = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datosx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datosx = false;
          $this->datosx_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->datosx )){
		$datax = $this->datosx[0];

		if(!$this->estado_documento($datax[1], 1)){
			$datos = json_decode($datax[2],true);

			if($datax[0] < 5){
				 
      $nm_select = "select TRIM(identificacion), SUBSTRING(razon_social,1,100),
				pais,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS ciu,
				coalesce(direccion,''),coalesce(TRIM(mail),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica=tipo_identi) AS tip,
				concat(if(telefono REGEXP '[0123456789]' AND LENGTH(telefono)>6,telefono,celular)),
				if(regimen=1,'48','49'),
				coalesce(tributos,'ZY'),
				CASE
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-13' THEN '5'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-15' THEN '7'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-23' THEN '12'
					WHEN SUBSTRING_INDEX(obligaciones, ';', 1) = 'O-47' THEN '20'
					ELSE '29'
				END,
				if(FIND_IN_SET(tipo_identi,'8,10,11')>0,1,0),
				COALESCE((select p.iso from country p where p.id=pais),0)
				FROM clientes WHERE id_cliente=".$datax[3]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;


				if(!empty($this->ds_cliente )){
					$datacli= $this->ds_cliente[0];

					$tlf=(filter_var($datacli[7],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[7]) : '301';

					$datos["customer"] = [
						"identification_number" => $datacli[0],
						"name" 					=> $datacli[1],
						"phone"				 	=> $tlf,
						"address" 				=> $datacli[4],
						"email"	 				=> $datacli[5],
						"type_document_identification_id" => $this->type_identifity($datacli[6]),
						"type_organization_id" 	=> ($datacli[6] == '31') ? 1 : 2, 
						"type_liability_id" 	=> $datacli[10],
						"country_id" 			=> $this->getCountry($datacli[11])["id"] ?? 46,
						"municipality_id" 		=> $this->getMunicipality($datacli[3])["id"] ?? 429,
						"type_regime_id" 		=> ($datacli[8] == '48') ? 1 : 2 
					];
				}
			}else{

				 
      $nm_select = "SELECT 
				TRIM(identificacion), 
				coalesce(TRIM(correo_contacto),''),
				(SELECT t.cod FROM tipo_identifica t WHERE t.idtipo_identifica = tipoidentificacion) AS tip,
				(SELECT t.cod2 FROM tipo_identifica t WHERE t.idtipo_identifica= tipoidentificacion),
				if(regimen=1,'48','49'),
				(SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento=departamento) AS coddep,
				(SELECT m.cod_dane_mun FROM municipio m WHERE m.idmunicipios=municipio) AS codciu,
				coalesce(direccion,''),
				SUBSTRING(TRIM(razon_social),1,100),
				concat(if(telefono_empresa REGEXP '[0123456789]' AND LENGTH(telefono_empresa)>6,telefono_empresa,''))
				FROM proveedores WHERE idproveedores=".$datax[3]; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

				if(!empty($this->ds_cliente )){

					$datacli= $this->ds_cliente[0];
					$tlf = (filter_var($datacli[9],FILTER_VALIDATE_INT)) ? str_replace(' ','',$datacli[9]) : '301';

					$datos["customer"] = [
						"identification_number" => $datacli[0],
						"name"                  => $datacli[8],
						"phone"                 => $tlf,
						"address"               => $datacli[7],
						"email"                 => $datacli[1],
						"type_document_identification_id" => $this->type_identifity('31'),
						"type_organization_id"  => 1,
						"country_id"            => 46,
						"municipality_id"       => $this->getMunicipality($datacli[6])["id"] ?? 429,
						"type_regime_id"        => ($datacli[4] == '48') ? 1 : 2
					];
				}
			}

			$datos = json_encode($datos,JSON_UNESCAPED_UNICODE); 


			switch($datax[0]){
				case 1:
					$tipo_doc = 'invoice/';
					break;
				case 2:
					$tipo_doc = 'credit-note/';
					break;
				case 3:
					$tipo_doc = 'debit-note/';
					break;
				case 5:
					$tipo_doc = 'document-support';
					break;
				case 6:
					$tipo_doc = 'note-document-support';
					break;
					
				case 14:
					$tipo_doc = 'pos/';
					break;
				case 15:
					$tipo_doc = 'pos/credit-note/';
					break;
				case 16:
					$tipo_doc = 'pos/debit-note/';
					break;
			}

			$curl_x = curl_init();

			curl_setopt_array($curl_x, array(
				CURLOPT_URL => $path_url.'/ubl2.1/'.$tipo_doc,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 120,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $datos,
				CURLOPT_HTTPHEADER => array(
					'Accept: application/json',
					'Content-Type: application/json',
					'X-CSRF-TOKEN: ',
					'Authorization: Bearer '.$token
				),
			));

			$response = json_decode(curl_exec($curl_x),true);
			$cod_curl_doc  = curl_getinfo($curl_x, CURLINFO_HTTP_CODE);
			curl_close($curl_x);

			$response["xml_base64_bytes"] = '';
			$response["application_response_base64_bytes"] = '';
			$response["attached_document_base64_bytes"] = '';
			$response["pdf_base64_bytes"] = '';
			$response["zip_base64_bytes"] = '';
			$tcude = json_encode($response,JSON_UNESCAPED_UNICODE); 
			$tcude = str_replace("'","",$tcude);

			if (substr($cod_curl_doc, 0, 1) === "2") {
				
				if(!empty($response["is_valid"])){
					
					$cufee 	= $response["uuid"]; 
					$qrr   	= $response["qr_data"]; 

					if ($datax[0] < 4 && isset($response["payload"]["customer"])) {
						$emails = $response["payload"]["customer"];
						$this->envio_correo($cufee,$emails["email"]);
					}

					
     $nm_select = "UPDATE factura_dian SET tipocufe='', mensaje='', cufe_cude='$cufee', qr='$qrr', estado=2 WHERE id=$id_doc"; 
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
					return 1;
				}else{

					$msgg='';
					if(!empty($response['mail_sending_message']) or !empty($response['errors_messages'])){
						if(is_array($response['errors_messages'])){
							foreach($response['errors_messages'] as $value){$msgg .=$value.PHP_EOL;}
						}else{  
							$msgg .= ($msgg=='') ? json_encode($response['errors_messages'],JSON_UNESCAPED_UNICODE) : $msgg;
						}

						if(is_array($response['mail_sending_message'])){
							foreach($response['mail_sending_message'] as $value){$msgg.=$value.PHP_EOL;}
						}else{  
							$msgg .= ($msgg=='') ? json_encode($response['mail_sending_message'],JSON_UNESCAPED_UNICODE) : $msgg;
						}
					}
					if(isset($response['status_message'])){
						$msgg .= $response['status_message'];
					}

					
     $nm_select = "UPDATE factura_dian SET tipocufe='$tcude', mensaje='$msgg', cod_dian='$cod_curl_doc' WHERE id=$id_doc"; 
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
					return 0;
				}
			}

			if (substr($cod_curl_doc, 0, 1) === "4" || substr($cod_curl_doc, 0, 1) === "5") {

				$msgg='';
				if(isset($response['errors'])){
					if(is_array($response['errors'])){
						foreach($response['errors'] as $value){$msgg .= json_encode($value,JSON_UNESCAPED_UNICODE).PHP_EOL;}
					}
				}
				if(isset($response['message'])){
					$msgg .= $response['message'];
				}

				
     $nm_select = "UPDATE factura_dian SET tipocufe='$tcude', mensaje='$msgg', cod_dian='$cod_curl_doc' WHERE id=$id_doc"; 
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

			return 0;
		}
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function crear_resolucion($tipo_doc_x, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	/*
		'resolution' 		=> $num_resolucion,
		'resolution_date' 	=> $fec_ini,
		'date_from'  		=> $fec_ini,
		'date_to'  			=> $fec_fin
	*/

	$data2 = array(
		'type_document_id' 	=> $tipo_doc_x,
		'prefix'			=> $prefijo_x,
		'from'  			=> $desde,
		'to'  				=> $hasta
	);
	$data = json_encode($data2,JSON_UNESCAPED_UNICODE);

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolution',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => $data,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
	if($cod_curl_doc == 200){
		$this->sincronizar_resolucion();
	}

	return $cod_curl_doc;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function update_resolucion($id_api, $tipo_docx, $prefijo_x, $desde, $hasta, $num_resolucion, $fec_ini, $fec_fin){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	$data2 = array(
		'type_document_id' 	=> $tipo_docx,
		'prefix'			=> $prefijo_x,
		'from'  			=> $desde,
		'to'  				=> $hasta
	);
	$data = json_encode($data2,JSON_UNESCAPED_UNICODE);

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolution/'.$id_api,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'PUT',
		CURLOPT_POSTFIELDS => $data,
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'X-CSRF-TOKEN: ',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	return $cod_curl_doc;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function sincronizar_resolucion(){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/resolutions',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	foreach($response as $value){

		switch($value['type_document_id']){
			case 1:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and n_resolucion ='".$value['resolution']."' and movimiento in (5,6,99)"; 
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
				break;
			case 5:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (3)"; 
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
				break;
			case 6:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (4)"; 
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
				break;
			case 12:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and n_resolucion ='".$value['resolution']."' and movimiento in (8)"; 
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
				break;
			case 13:
				
     $nm_select = "UPDATE factura_parametros SET id_cloud = ".$value['id']."  				WHERE prefijo='".$value['prefix']."' and movimiento in (10)"; 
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
				break;
		}
	}
	return 1;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function sincronizar_resolucion_dian(){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/config/environment',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'PUT',
		CURLOPT_POSTFIELDS =>'{"type_environment_id": '.$ambiente.'}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	foreach($response["resolutions"] as $value){
		if ($value["prefix"] != "SETP" && $value["resolution"] != "18760000001") {
			$tipo_doc 	= $value["type_document_id"];
			$prefijo_x 	= $value["prefix"];
			$num_resoln = $value["resolution"]; 
			$fec_ini 	= $value["resolution_date"];
			$desde 		= $value["from"];  	
			$hasta 		= $value["to"];  		
			$fec_ini 	= $value["date_from"];  
			$fec_fi 	= $value["date_to"];
			$id_clx		= $value['id'];
			$id_key		= $value['technical_key'];

			$this->consecutivo = $desde - 1;

			$text_rsl = "RESOLUCION DIAN #".$num_resoln." DEL $fec_ini RANGO DEL $prefijo_x $desde AL $prefijo_x $hasta";
			if($fec_ini != '0001-01-01'){
				switch($value['type_document_id']){
					case 1:
						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (5,6,99)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '99', '$this->consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx',TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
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

						break;
					case 12:

						$sql_aux = "(SELECT 1 FROM factura_parametros WHERE prefijo='$prefijo_x' AND n_resolucion ='$num_resoln' 
					AND movimiento in (8)) AND '$fec_fi' > CURDATE()";

						
     $nm_select = "INSERT INTO factura_parametros(idcentrocosto, prefijo, resolucion, movimiento, consecutivo, valor_inicial, valor_final, 					fecha_vence, noti_dias, noti_consecu, res_electronica, n_resolucion, fecha_exp, id_cloud, vigencia)   					SELECT '0', '$prefijo_x', '$text_rsl', '8', '$this->consecutivo', '$desde', '$hasta', '$fec_fi', '10', '100', '1', '$num_resoln', '$fec_ini', 					'$id_clx', TIMESTAMPDIFF(MONTH, '$fec_ini', '$fec_fi') WHERE NOT EXISTS $sql_aux"; 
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
						break;
				}
			}
		}
	}

	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT CASE 				WHEN movimiento = 3 THEN '5' 				WHEN movimiento = 4 THEN '6' 				ELSE '13' 			END, prefijo, valor_inicial, valor_final, if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()) as sc_alias_0, '-01-01') as sc_alias_1, fecha_exp) as sc_alias_2, str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20) FROM  			factura_parametros  		WHERE  			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED)  			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT CASE 				WHEN movimiento = 3 THEN '5' 				WHEN movimiento = 4 THEN '6' 				ELSE '13' 			END, prefijo, valor_inicial, valor_final, if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()) as sc_alias_0, '-01-01') as sc_alias_1, fecha_exp) as sc_alias_2, convert(char(23),fecha_vence,121) FROM  			factura_parametros  		WHERE  			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED)  			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)"; 
      }
      else
      { 
          $nm_select = "
		SELECT  
			CASE
				WHEN movimiento = 3 THEN '5'
				WHEN movimiento = 4 THEN '6'
				ELSE '13'
			END,
			prefijo,
			valor_inicial,
			valor_final,
			if(fecha_exp = '0000-00-00',concat(YEAR(CURDATE()),'-01-01'),fecha_exp),
			fecha_vence
		FROM 
			factura_parametros 
		WHERE 
			movimiento in (3,4,10) AND res_electronica=1 AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) 
			AND fecha_vence >= DATE(NOW()) AND (id_cloud IS NULL OR id_cloud < 1)
	"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->data_rsl = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->data_rsl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->data_rsl = false;
          $this->data_rsl_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($this->data_rsl )) {
		foreach($this->data_rsl  as $aux_vlr) {
			$this->crear_resolucion($aux_vlr[0], $aux_vlr[1], $aux_vlr[2], $aux_vlr[3], '', $aux_vlr[4], $aux_vlr[5]);
		}
	} else {
		$this->sincronizar_resolucion();
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function estado_documento($cufe, $tipo_aux){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$tipo_a = ($tipo_aux == 2) ? 'events' : 'document';

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/status/'.$tipo_a.'/'.$cufe,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": '.$ambiente.'
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	$tipo_evento = 0;
	if($tipo_aux == 2){
		if(!empty($response['is_valid']) && is_array($response['events'])) {
			foreach($response['events'] as $value){
				if($value['response_code'] == '033'){
					$tipo_evento = 2;
					break;
				}
			}
			return $tipo_evento;
		}else if(isset($response['status_code'])){
			return ($response['status_code'] == '66') ? 1 : 0; 
		}else{
			return 1;
		}
	}
	if($tipo_aux == 1){
		if (isset($response['is_valid'])) {

			if (isset($response['class']) && $response['class'] == 'Payroll') {
				return $response; 
			}

			return ($response['is_valid'] == true) ? 1 : 0; 

		}else{
			return 0;
		}
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function estado_documento_x($cufex){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://tti.apifacturacionelectronica.com/api/ubl2.1/status/events/'.$cufex,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": 1
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer KhAL4k66xgk1YNPmHmObQpC8mBzSnXoS6u15A4jlRV0brGuEnU2tsL8EfJcKFXjGkGl5NbDryibNwKfw'
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	$tipo_evento = 0;

	if(!empty($response['is_valid']) && is_array($response['events'])){
		foreach($response['events'] as $value){
			if($value['response_code'] == '033'){
				$tipo_evento = 2;
				break;
			}
		}
		return $tipo_evento;
	}else if(isset($response['status_code'])){
		return ($response['status_code'] == '66') ? 1 : 0; 
	}else{
		return 1;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function documento_download($cufe, $tipo_aux){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/status/document/'.$cufe,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
		"environment": {
			"type_environment_id": '.$ambiente.'
		  }
		}',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		),
	));

	$response = json_decode(curl_exec($curl),true);
	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);

	if($cod_curl_doc == 200){
		if($tipo_aux == 'pdf'){
			return $response['pdf_base64_bytes']; 
		}else{
			return $response['xml_base64_bytes']; 
		}
	}
	return '';

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function obtener_factura_adjuntos($factura_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			fc.datos_adicionales 
		FROM 
			factura_caja fc 
		WHERE 
			fc.id_t = '".$factura_id."' AND
			fc.datos_adicionales LIKE '%file_name%'
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_factura_caja_adicionales = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_factura_caja_adicionales[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_factura_caja_adicionales = false;
          $this->ds_factura_caja_adicionales_erro = $this->Db->ErrorMsg();
      } 
;

	if (empty($this->ds_factura_caja_adicionales ) && empty($this->ds_factura_caja_adicionales[0][0])) return [];

	$adicionales = json_decode($this->ds_factura_caja_adicionales[0][0], true);

	return !empty($adicionales['archivos']) ? $adicionales['archivos'] : [];
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function comprimir_adjuntos($factura_documento_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$anexos = [];
	$arr_archivos_adjuntos = $this->obtener_factura_adjuntos($factura_documento_id);

	if (empty($arr_archivos_adjuntos)) {
		return $anexos;
	}

	$zip_obj = new ZipArchive();
	$zipFilePath = '../_lib/tmp/archivos_adjuntos.zip';

	if ($zip_obj->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
		foreach ($arr_archivos_adjuntos as $file) {
			if (file_exists($file["path"])) {
				$zip_obj->addFile($file["path"], basename($file["path"]));
			}
		}

		$zip_obj->close();

		foreach ($arr_archivos_adjuntos as $file) {
			if (file_exists($file["path"])) unlink($file["path"]);
		}
	}

	if (file_exists($zipFilePath)) {
		$zipFileBase64 = base64_encode(file_get_contents($zipFilePath));

		$anexos = [
			"name" => "archivos_adjuntos.zip",
			"base64_bytes" => $zipFileBase64,
		];

		unlink($zipFilePath);
	}

	return $anexos;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function usar_pdf_proveedor($documento_id, $documento_tipo) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch ($documento_tipo) {
		case 1:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM 
					factura_caja fc 
					JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE 
					fc.id_t = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_fta_factura_caja = array();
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
                        $this->ds_fta_factura_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_fta_factura_caja = false;
          $this->ds_fta_factura_caja_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($this->ds_fta_factura_caja ) ? $this->ds_fta_factura_caja[0][0] : 0;

		case 2:

			$nota_directa = 0;

			 
      $nm_select = "SELECT fd.nota_directa FROM factura_dian fd WHERE fd.tipo = '$documento_tipo' AND 
					fd.fta = '$documento_id';
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nota_credito_directa = array();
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
                        $this->ds_nota_credito_directa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nota_credito_directa = false;
          $this->ds_nota_credito_directa_erro = $this->Db->ErrorMsg();
      } 
;

			if(!empty($this->ds_nota_credito_directa )){
				$nota_directa = $this->ds_nota_credito_directa[0][0];
			}

			if($nota_directa == 0){
				 
      $nm_select = "
					SELECT 
						e.deo_elect_formato_pdf
					FROM 
						devolucion_venta dv
					JOIN centrocostos cc ON cc.codigoempresa = dv.centro_costo
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
					WHERE dv.id_t = '$documento_id'
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_devol = array();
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
                        $this->ds_devol[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_devol = false;
          $this->ds_devol_erro = $this->Db->ErrorMsg();
      } 
;
				return !empty($this->ds_devol ) ? $this->ds_devol[0][0] : 0;

			} else {

				 
      $nm_select = "
					SELECT 
						e.deo_elect_formato_pdf
					FROM 
						notas_credito nc
					JOIN centrocostos cc ON cc.codigoempresa = nc.sede
					JOIN empresa e ON e.codigoempresa = cc.idmatriz
					WHERE nc.idnota = '$documento_id'
				"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_not_credito_dir = array();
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
                        $this->ds_not_credito_dir[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_not_credito_dir = false;
          $this->ds_not_credito_dir_erro = $this->Db->ErrorMsg();
      } 
;

				return !empty($this->ds_not_credito_dir ) ? $this->ds_not_credito_dir[0][0] : 0;

			}


		case 3:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM ndebito_fact_cliente ndfc
				JOIN empresa_subcentrocosto esub ON esub.id = ndfc.subcentro
				JOIN centrocostos cc ON cc.codigoempresa = esub.id_sede
				JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE ndfc.id = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ndebito_client = array();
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
                        $this->ds_ndebito_client[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ndebito_client = false;
          $this->ds_ndebito_client_erro = $this->Db->ErrorMsg();
      } 
;

			return !empty($this->ds_ndebito_client ) ? $this->ds_ndebito_client[0][0] : 0;

		case 5:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM _tmp_orden_compra toc 
				JOIN centrocostos cc ON cc.codigoempresa = toc.ccostos
				JOIN empresa e ON e.codigoempresa = cc.codigoempresa
				WHERE toc.id = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_docsoporte = array();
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
                        $this->ds_docsoporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_docsoporte = false;
          $this->ds_docsoporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($this->ds_docsoporte ) ? $this->ds_docsoporte[0][0] : 0;

		case 6:
			 
      $nm_select = "
				SELECT 
					e.deo_elect_formato_pdf
				FROM notacredito nc 
				JOIN centrocostos cc ON cc.codigoempresa = nc.centrocosto
				JOIN empresa e ON e.codigoempresa = cc.idmatriz
				WHERE nc.idt = '$documento_id'
			"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nota_doc_soporte = array();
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
                        $this->ds_nota_doc_soporte[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nota_doc_soporte = false;
          $this->ds_nota_doc_soporte_erro = $this->Db->ErrorMsg();
      } 
;
			return !empty($this->ds_nota_doc_soporte ) ? $this->ds_nota_doc_soporte[0][0] : 0;
	}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function generar_pdf_base64($documento_id, $documento_tipo, $respuesta) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$x_document_base64 = '';

	$usa_pdf_proveedor = $this->usar_pdf_proveedor($documento_id, $documento_tipo);

	if ($usa_pdf_proveedor == 0) {
		return $x_document_base64;
	}

	if (!empty($documento_id) && !empty($documento_tipo)) {
		$ruta_pdf_s = "";
		switch ($documento_tipo) {

			case 1:
				$ruta_pdf_s = generar_pdf_factura_server($documento_id, $respuesta);
				break;
			case 2:
				$ruta_pdf_s = generar_pdf_nota_credito_server($documento_id, $respuesta);
				break;
			case 3:
				$ruta_pdf_s = generar_pdf_nota_debito_server($documento_id, $respuesta);
				break;
			case 5:
				$ruta_pdf_s = generar_pdf_doc_soporte_server($documento_id, $respuesta);
				break;
			case 6:
				$ruta_pdf_s	= generar_pdf_nota_doc_soporte_server($documento_id, $respuesta);
				break;

		}

		if(!empty($ruta_pdf_s)) {

			$x_document_base64 = convertir_factura_base64($ruta_pdf_s);


			unlink($ruta_pdf_s);
		}
	}

	return $x_document_base64;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function envio_correo($cufe, $correo, $documento_tipo = 0, $documento_id = 0, $respuesta=[]) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  


	$datos_api 	= $this->get_datos_api();
	$path_url 	= $datos_api["path"];
	$token 		= $datos_api["token"];
	$ambiente 	= $datos_api["ambiente"];

	if($correo != ''){
		$emails = [];

		if ($documento_tipo == 1 && !empty($documento_id)) {
			$anexos_comprmidos = $this->comprimir_adjuntos($documento_id);

			if (!empty($anexos_comprmidos)) {
				$emails["annexes"] = $anexos_comprmidos;
			}
		}

		$pdf_base64 = $this->generar_pdf_base64($documento_id, $documento_tipo, $respuesta);

		if (!empty($pdf_base64)) {
			$emails["pdf_base64_bytes"] = $pdf_base64;
		}


		$curlx = curl_init();

		$correo = trim($correo);

		$emails["to"] = [["email" => $correo]];
		$emails["page_link"] = "https://terapps.net";

		$datax = json_encode($emails,JSON_UNESCAPED_UNICODE);

		curl_setopt_array($curlx, array(
			CURLOPT_URL => $path_url.'/ubl2.1/mail/send/'.$cufe,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 120,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>$datax,
			CURLOPT_HTTPHEADER => array(
				'Accept: application/json',
				'Content-Type: application/json',
				'Authorization: Bearer '.$token
			),
		));

		$response = json_decode(curl_exec($curlx),true);
		$cod_curl_x  = curl_getinfo($curlx, CURLINFO_HTTP_CODE);
		curl_close($curlx);

		if($cod_curl_x == 200){
			return 1; 
		}

	}else{
		return 0;
	}


$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function type_identifity($num){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch($num){
		case "11":
			return 1;
			break; 
		case "12":
			return 2;
			break; 
		case "13":
			return 3;
			break; 
		case "21":   
			return 4;
			break; 
		case "22":
			return 5;
			break; 
		case "31":
			return 6; 
			break;
		case "41":
			return 7;
			break; 
		case "42":
			return 8;
			break; 
		case "50":
			return 9;
			break; 
		case "91":
			return 11;
			break;
		case "47":
			return 24;
			break;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function type_operations($text){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	switch($text){
		case "09":
			return 9;  
			/*AIU*/
			break;
		case "10":
			return 10;
			/*Estandar*/
			break;
		case "11":
			return 11;
			/*Mandatos*/
			break;
		case "12":
			return 12;
			/*Transporte*/
			break;
		case "20":
			return 13;
			/*Nota Crédito que referencia una factura electrónica.*/
			break;
		case "22":
			return 14;
			/*Nota Crédito sin referencia a facturas.*/
			break;
		case "30":
			return 16;
			/*Nota Débito que referencia una factura electrónica.*/
			break;
		case "32":
			return 17;
			/*Nota Débito sin referencia a facturas.*/
			break;
		case "13":
			return 25;
			/*Cambiario*/
			break;
		case "20-POS":
			return 27;
			/*Día Sin IVA*/
			break;
		case "DS10": 
			return 28;
			/*Residente*/
			break;
		case "DS11":
			return 29;
			/*No Residente*/
			break;
	}

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function impuesto_otro_articulox($productoart){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  	
	 
      $nm_select = "select  IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_porcentaje, 0),
	IF(FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0, a.inc_valor, 0), 
	IF(FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0, a.sobretasa, 0)
	FROM articulo a JOIN grupo g on (a.grupo=g.idgrupo)
	WHERE a.idarticulo=$productoart"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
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
                        $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

	$resultt = [];
	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc"] = ($this->ds_ivart[0][0]/100);
		$resultt["diner"] = $this->ds_ivart[0][1];
	}
	else
	{
		$resultt["porcc"] = 0;
		$resultt["diner"] = 0;
	}

	if(!empty ($this->ds_ivart ))	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = $this->ds_ivart[0][2];
	}
	else
	{
		$resultt["porcc2"] = 0;
		$resultt["diner2"] = 0;
	}


	return $resultt;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function otros_impuestos_compras_x($art){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  	

	 
      $nm_select = "SELECT a.inc_porcentaje, a.inc_valor, 0 as p, a.sobretasa, 
	if(FIND_IN_SET('3',replace(g.impuestos_compra,';',',')) > 0, 1 , 0),
	if(FIND_IN_SET('4',replace(g.impuestos_compra,';',',')) > 0, 1 , 0) 
	FROM articulo a join grupo g ON (g.idgrupo=a.grupo)
	WHERE a.idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->imp_x = array();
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->imp_x[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->imp_x = false;
          $this->imp_x_erro = $this->Db->ErrorMsg();
      } 
;

	$ret_imp = $this->imp_x[0][4];
	$ret_sob = $this->imp_x[0][5];

	$datoxx = [];
	if(!empty ($this->imp_x )){
		$datoxx["porcc"] 	= ($this->imp_x[0][0]/100)*$ret_imp;
		$datoxx["diner"] 	= $this->imp_x[0][1]*$ret_imp;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= $this->imp_x[0][3]*$ret_sob;
	}else{
		$datoxx["porcc"] 	= 0;
		$datoxx["diner"] 	= 0;
		$datoxx["porcc2"] 	= 0;
		$datoxx["diner2"] 	= 0;
	}

	return $datoxx;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function digito_verificacionx($nit){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function get_resolucion_x($id){
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_resolid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_resolid = false;
          $this->ds_resolid_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_resolid )){

		$conse_actual = $this->ds_resolid[0][5];
		$conse_fin = $this->ds_resolid[0][7];
		$fecha_act = date("Y-m-d");
		$fecha_ven_xce = $this->ds_resolid[0][8];

		$result_res["vencida_fecha"] = ($fecha_act <= $fecha_ven_xce) ? false : true ;
		$result_res["vencida_conse"] = ($conse_actual >= $conse_fin ) ? true : false ;

		if($result_res["vencida_fecha"] == false && $result_res["vencida_conse"] == false){
			$result_res["vigente"] = true;
		}else{
			$result_res["vigente"] = false;
		}

		$result_res["fecha_exp"] = $this->ds_resolid[0][16];
		$result_res["fecha_ven"] = $fecha_ven_xce;
		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $this->ds_resolid[0][6];
		$result_res["conse_final"] = $this->ds_resolid[0][7];
		$result_res["prefijo"] = $this->ds_resolid[0][2];
		$result_res["centro_costo"] = $this->ds_resolid[0][1];
		$result_res["observacion"] = $this->ds_resolid[0][9];
		$result_res["resolucion"] = $this->ds_resolid[0][3]." de ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][6]." a ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][7];
		$result_res["electronica"] = $this->ds_resolid[0][12];
		$result_res["numero"] = $this->ds_resolid[0][13];
		$result_res["id_cloud"] = $this->ds_resolid[0][19];
		$result_res["es_pos_electronico"] = $this->ds_resolid[0][20];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function verificar_documento($factura_dian_id) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  

	$status = false;

	 
      $nm_select = "SELECT factura FROM factura_dian WHERE id=$factura_dian_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verificar = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_verificar[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verificar = false;
          $this->ds_verificar_erro = $this->Db->ErrorMsg();
      } 
;

	$value_fact = !empty($this->ds_verificar ) ? $this->ds_verificar[0][0] : '';

	if(empty($value_fact)){
		return $status;
	}

	$datos_api = $this->get_datos_api();
	$path_url  = $datos_api["path"];
	$token     = $datos_api["token"];
	$ambiente  = $datos_api["ambiente"];

	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $path_url.'/ubl2.1/logs/'.$value_fact,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_HTTPHEADER => array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer '.$token
		)
	));

	$response = json_decode(curl_exec($curl), true);

	$cod_curl_doc  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);


	if(!empty($response[0]["is_valid"])){

		if($cod_curl_doc == 200) {

			$status = true;
			$cufe_cude = $response[0]["uuid"];
			$qr = $response[0]["qr_data"];
			$tipocufe = '';
			$mensaje = '';
			$estado = 2;

			$update_table  = 'factura_dian';
			$update_where  = "id = '". $factura_dian_id ."'";
			$update_fields = [
				"cufe_cude = '". $cufe_cude ."'",
				"qr = '". $qr ."'",
				"tipocufe = '". $tipocufe ."'",
				"mensaje = '". $mensaje ."'",
				"estado = '". $estado ."'"
			];

			$update_sql = 'UPDATE ' . $update_table
				. ' SET '   . implode(', ', $update_fields)
				. ' WHERE ' . $update_where;
			
     $nm_select = $update_sql; 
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

	return $status;
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getCountry($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$countries = [
		["id" => 1, "name" => "Afganistán", "code" => "AF"],
		["id" => 2, "name" => "Åland", "code" => "AX"],
		["id" => 3, "name" => "Albania", "code" => "AL"],
		["id" => 4, "name" => "Alemania", "code" => "DE"],
		["id" => 5, "name" => "Andorra", "code" => "AD"],
		["id" => 6, "name" => "Angola", "code" => "AO"],
		["id" => 7, "name" => "Anguila", "code" => "AI"],
		["id" => 8, "name" => "Antártida", "code" => "AQ"],
		["id" => 9, "name" => "Antigua y Barbuda", "code" => "AG"],
		["id" => 10, "name" => "Arabia Saudita", "code" => "SA"],
		["id" => 11, "name" => "Argelia", "code" => "DZ"],
		["id" => 12, "name" => "Argentina", "code" => "AR"],
		["id" => 13, "name" => "Armenia", "code" => "AM"],
		["id" => 14, "name" => "Aruba", "code" => "AW"],
		["id" => 15, "name" => "Australia", "code" => "AU"],
		["id" => 16, "name" => "Austria", "code" => "AT"],
		["id" => 17, "name" => "Azerbaiyán", "code" => "AZ"],
		["id" => 18, "name" => "Bahamas", "code" => "BS"],
		["id" => 19, "name" => "Bangladés", "code" => "BD"],
		["id" => 20, "name" => "Barbados", "code" => "BB"],
		["id" => 21, "name" => "Baréin", "code" => "BH"],
		["id" => 22, "name" => "Bélgica", "code" => "BE"],
		["id" => 23, "name" => "Belice", "code" => "BZ"],
		["id" => 24, "name" => "Benín", "code" => "BJ"],
		["id" => 25, "name" => "Bermudas", "code" => "BM"],
		["id" => 26, "name" => "Bielorrusia", "code" => "BY"],
		["id" => 27, "name" => "Bolivia", "code" => "BO"],
		["id" => 28, "name" => "Bonaire, San Eustaquio y Saba", "code" => "BQ"],
		["id" => 29, "name" => "Bosnia y Herzegovina", "code" => "BA"],
		["id" => 30, "name" => "Botsuana", "code" => "BW"],
		["id" => 31, "name" => "Brasil", "code" => "BR"],
		["id" => 32, "name" => "Brunéi", "code" => "BN"],
		["id" => 33, "name" => "Bulgaria", "code" => "BG"],
		["id" => 34, "name" => "Burkina Faso", "code" => "BF"],
		["id" => 35, "name" => "Burundi", "code" => "BI"],
		["id" => 36, "name" => "Bután", "code" => "BT"],
		["id" => 37, "name" => "Cabo Verde", "code" => "CV"],
		["id" => 38, "name" => "Camboya", "code" => "KH"],
		["id" => 39, "name" => "Camerún", "code" => "CM"],
		["id" => 40, "name" => "Canadá", "code" => "CA"],
		["id" => 41, "name" => "Catar", "code" => "QA"],
		["id" => 42, "name" => "Chad", "code" => "TD"],
		["id" => 43, "name" => "Chile", "code" => "CL"],
		["id" => 44, "name" => "China", "code" => "CN"],
		["id" => 45, "name" => "Chipre", "code" => "CY"],
		["id" => 46, "name" => "Colombia", "code" => "CO"],
		["id" => 47, "name" => "Comoras", "code" => "KM"],
		["id" => 48, "name" => "Corea del Norte", "code" => "KP"],
		["id" => 49, "name" => "Corea del Sur", "code" => "KR"],
		["id" => 50, "name" => "Costa de Marfil", "code" => "CI"],
		["id" => 51, "name" => "Costa Rica", "code" => "CR"],
		["id" => 52, "name" => "Croacia", "code" => "HR"],
		["id" => 53, "name" => "Cuba", "code" => "CU"],
		["id" => 54, "name" => "Curazao", "code" => "CW"],
		["id" => 55, "name" => "Dinamarca", "code" => "DK"],
		["id" => 56, "name" => "Dominica", "code" => "DM"],
		["id" => 57, "name" => "Ecuador", "code" => "EC"],
		["id" => 58, "name" => "Egipto", "code" => "EG"],
		["id" => 59, "name" => "El Salvador", "code" => "SV"],
		["id" => 60, "name" => "Emiratos Árabes Unidos", "code" => "AE"],
		["id" => 61, "name" => "Eritrea", "code" => "ER"],
		["id" => 62, "name" => "Eslovaquia", "code" => "SK"],
		["id" => 63, "name" => "Suecia", "code" => "SI"],
		["id" => 64, "name" => "España", "code" => "ES"],
		["id" => 65, "name" => "Estados Unidos", "code" => "US"],
		["id" => 66, "name" => "Estonia", "code" => "EE"],
		["id" => 67, "name" => "Etiopía", "code" => "ET"],
		["id" => 68, "name" => "Filipinas", "code" => "PH"],
		["id" => 69, "name" => "Finlandia", "code" => "FI"],
		["id" => 70, "name" => "Fiyi", "code" => "FJ"],
		["id" => 71, "name" => "Francia", "code" => "FR"],
		["id" => 72, "name" => "Gabón", "code" => "GA"],
		["id" => 73, "name" => "Gambia", "code" => "GM"],
		["id" => 74, "name" => "Georgia", "code" => "GE"],
		["id" => 75, "name" => "Ghana", "code" => "GH"],
		["id" => 76, "name" => "Gibraltar", "code" => "GI"],
		["id" => 77, "name" => "Granada", "code" => "GD"],
		["id" => 78, "name" => "Grecia", "code" => "GR"],
		["id" => 79, "name" => "Groenlandia", "code" => "GL"],
		["id" => 80, "name" => "Guadalupe", "code" => "GP"],
		["id" => 81, "name" => "Guam", "code" => "GU"],
		["id" => 82, "name" => "Guatemala", "code" => "GT"],
		["id" => 83, "name" => "Guayana Francesa", "code" => "GF"],
		["id" => 84, "name" => "Guernsey", "code" => "GG"],
		["id" => 85, "name" => "Guinea", "code" => "GN"],
		["id" => 86, "name" => "Guinea-Bisáu", "code" => "GW"],
		["id" => 87, "name" => "Guinea Ecuatorial", "code" => "GQ"],
		["id" => 88, "name" => "Guyana", "code" => "GY"],
		["id" => 89, "name" => "Haití", "code" => "HT"],
		["id" => 90, "name" => "Honduras", "code" => "HN"],
		["id" => 91, "name" => "Hong Kong", "code" => "HK"],
		["id" => 92, "name" => "Hungría", "code" => "HU"],
		["id" => 93, "name" => "India", "code" => "IN"],
		["id" => 94, "name" => "Indonesia", "code" => "ID"],
		["id" => 95, "name" => "Irak", "code" => "IQ"],
		["id" => 96, "name" => "Irán", "code" => "IR"],
		["id" => 97, "name" => "Irlanda", "code" => "IE"],
		["id" => 98, "name" => "Isla Bouvet", "code" => "BV"],
		["id" => 99, "name" => "Isla de Man", "code" => "IM"],
		["id" => 100, "name" => "Isla de Navidad", "code" => "CX"],
		["id" => 101, "name" => "Islandia", "code" => "IS"],
		["id" => 102, "name" => "Islas Caimán", "code" => "KY"],
		["id" => 103, "name" => "Islas Cocos", "code" => "CC"],
		["id" => 104, "name" => "Islas Cook", "code" => "CK"],
		["id" => 105, "name" => "Islas Feroe", "code" => "FO"],
		[
			"id" => 106,
			"name" => "Islas Georgias del Sur y Sandwich del Sur",
			"code" => "GS",
		],
		["id" => 107, "name" => "Islas Heard y McDonald", "code" => "HM"],
		["id" => 108, "name" => "Islas Malvinas", "code" => "FK"],
		["id" => 109, "name" => "Islas Marianas del Norte", "code" => "MP"],
		["id" => 110, "name" => "Islas Marshall", "code" => "MH"],
		["id" => 111, "name" => "Islas Pitcairn", "code" => "PN"],
		["id" => 112, "name" => "Islas Salomón", "code" => "SB"],
		["id" => 113, "name" => "Islas Turcas y Caicos", "code" => "TC"],
		[
			"id" => 114,
			"name" => "Islas ultramarinas de Estados Unidos",
			"code" => "UM",
		],
		["id" => 115, "name" => "Islas Vírgenes Británicas", "code" => "VG"],
		[
			"id" => 116,
			"name" => "Islas Vírgenes de los Estados Unidos",
			"code" => "VI",
		],
		["id" => 117, "name" => "Israel", "code" => "IL"],
		["id" => 118, "name" => "Italia", "code" => "IT"],
		["id" => 119, "name" => "Jamaica", "code" => "JM"],
		["id" => 120, "name" => "Japón", "code" => "JP"],
		["id" => 121, "name" => "Jersey", "code" => "JE"],
		["id" => 122, "name" => "Jordania", "code" => "JO"],
		["id" => 123, "name" => "Kazajistán", "code" => "KZ"],
		["id" => 124, "name" => "Kenia", "code" => "KE"],
		["id" => 125, "name" => "Kirguistán", "code" => "KG"],
		["id" => 126, "name" => "Kiribati", "code" => "KI"],
		["id" => 127, "name" => "Kuwait", "code" => "KW"],
		["id" => 128, "name" => "Laos", "code" => "LA"],
		["id" => 129, "name" => "Lesoto", "code" => "LS"],
		["id" => 130, "name" => "Letonia", "code" => "LV"],
		["id" => 131, "name" => "Líbano", "code" => "LB"],
		["id" => 132, "name" => "Liberia", "code" => "LR"],
		["id" => 133, "name" => "Libia", "code" => "LY"],
		["id" => 134, "name" => "Liechtenstein", "code" => "LI"],
		["id" => 135, "name" => "Lituania", "code" => "LT"],
		["id" => 136, "name" => "Luxemburgo", "code" => "LU"],
		["id" => 137, "name" => "Macao", "code" => "MO"],
		["id" => 138, "name" => "Macedonia", "code" => "MK"],
		["id" => 139, "name" => "Madagascar", "code" => "MG"],
		["id" => 140, "name" => "Malasia", "code" => "MY"],
		["id" => 141, "name" => "Malaui", "code" => "MW"],
		["id" => 142, "name" => "Maldivas", "code" => "MV"],
		["id" => 143, "name" => "Malí", "code" => "ML"],
		["id" => 144, "name" => "Malta", "code" => "MT"],
		["id" => 145, "name" => "Marruecos", "code" => "MA"],
		["id" => 146, "name" => "Martinica", "code" => "MQ"],
		["id" => 147, "name" => "Mauricio", "code" => "MU"],
		["id" => 148, "name" => "Mauritania", "code" => "MR"],
		["id" => 149, "name" => "Mayotte", "code" => "YT"],
		["id" => 150, "name" => "México", "code" => "MX"],
		["id" => 151, "name" => "Micronesia", "code" => "FM"],
		["id" => 152, "name" => "Moldavia", "code" => "MD"],
		["id" => 153, "name" => "Mónaco", "code" => "MC"],
		["id" => 154, "name" => "Mongolia", "code" => "MN"],
		["id" => 155, "name" => "Montenegro", "code" => "ME"],
		["id" => 156, "name" => "Montserrat", "code" => "MS"],
		["id" => 157, "name" => "Mozambique", "code" => "MZ"],
		["id" => 158, "name" => "Myanmar", "code" => "MM"],
		["id" => 159, "name" => "Namibia", "code" => "NA"],
		["id" => 160, "name" => "Nauru", "code" => "NR"],
		["id" => 161, "name" => "Nepal", "code" => "NP"],
		["id" => 162, "name" => "Nicaragua", "code" => "NI"],
		["id" => 163, "name" => "Níger", "code" => "NE"],
		["id" => 164, "name" => "Nigeria", "code" => "NG"],
		["id" => 165, "name" => "Niue", "code" => "UN"],
		["id" => 166, "name" => "Norfolk", "code" => "NF"],
		["id" => 167, "name" => "Noruega", "code" => "NO"],
		["id" => 168, "name" => "Nueva Caledonia", "code" => "NC"],
		["id" => 169, "name" => "Nueva Zelanda", "code" => "NZ"],
		["id" => 170, "name" => "Omán", "code" => "OM"],
		["id" => 171, "name" => "Países Bajos", "code" => "NL"],
		["id" => 172, "name" => "Pakistán", "code" => "PK"],
		["id" => 173, "name" => "Palaos", "code" => "PW"],
		["id" => 174, "name" => "Palestina", "code" => "PS"],
		["id" => 175, "name" => "Panamá", "code" => "PA"],
		["id" => 176, "name" => "Papúa Nueva Guinea", "code" => "PG"],
		["id" => 177, "name" => "Paraguay", "code" => "PY"],
		["id" => 178, "name" => "Perú", "code" => "PE"],
		["id" => 179, "name" => "Polinesia Francesa", "code" => "PF"],
		["id" => 180, "name" => "Polonia", "code" => "PL"],
		["id" => 181, "name" => "Portugal", "code" => "PT"],
		["id" => 182, "name" => "Puerto Rico", "code" => "PR"],
		["id" => 183, "name" => "Reino Unido", "code" => "GB"],
		[
			"id" => 184,
			"name" => "República Árabe Saharaui Democrática",
			"code" => "EH",
		],
		["id" => 185, "name" => "República Centroafricana", "code" => "CF"],
		["id" => 186, "name" => "República Checa", "code" => "CZ"],
		["id" => 187, "name" => "República del Congo", "code" => "CG"],
		[
			"id" => 188,
			"name" => "República Democrática del Congo",
			"code" => "CD",
		],
		["id" => 189, "name" => "República Dominicana", "code" => "DO"],
		["id" => 190, "name" => "Reunión", "code" => "RE"],
		["id" => 191, "name" => "Ruanda", "code" => "RW"],
		["id" => 192, "name" => "Rumania", "code" => "RO"],
		["id" => 193, "name" => "Rusia", "code" => "RU"],
		["id" => 194, "name" => "Samoa", "code" => "WS"],
		["id" => 195, "name" => "Samoa Americana", "code" => "AS"],
		["id" => 196, "name" => "San Bartolomé", "code" => "BL"],
		["id" => 197, "name" => "San Cristóbal y Nieves", "code" => "KN"],
		["id" => 198, "name" => "San Marino", "code" => "SM"],
		["id" => 199, "name" => "San Martín", "code" => "MF"],
		["id" => 200, "name" => "San Pedro y Miquelón", "code" => "PM"],
		["id" => 201, "name" => "San Vicente y las Granadinas", "code" => "VC"],
		[
			"id" => 202,
			"name" => "Santa Elena, Ascensión y Tristán de Acuña",
			"code" => "SH",
		],
		["id" => 203, "name" => "Santa Lucía", "code" => "LC"],
		["id" => 204, "name" => "Santo Tomé y Príncipe", "code" => "ST"],
		["id" => 205, "name" => "Senegal", "code" => "SN"],
		["id" => 206, "name" => "Serbia", "code" => "RS"],
		["id" => 207, "name" => "Seychelles", "code" => "SC"],
		["id" => 208, "name" => "Sierra Leona", "code" => "SL"],
		["id" => 209, "name" => "Singapur", "code" => "SG"],
		["id" => 210, "name" => "Sint Maarten", "code" => "SX"],
		["id" => 211, "name" => "Siria", "code" => "SY"],
		["id" => 212, "name" => "Somalia", "code" => "SO"],
		["id" => 213, "name" => "Sri Lanka", "code" => "LK"],
		["id" => 214, "name" => "Suazilandia", "code" => "SZ"],
		["id" => 215, "name" => "Sudáfrica", "code" => "ZA"],
		["id" => 216, "name" => "Sudán", "code" => "SD"],
		["id" => 217, "name" => "Sudán del Sur", "code" => "SS"],
		["id" => 219, "name" => "Suiza", "code" => "CH"],
		["id" => 220, "name" => "Surinam", "code" => "SR"],
		["id" => 221, "name" => "Svalbard y Jan Mayen", "code" => "SJ"],
		["id" => 222, "name" => "Tailandia", "code" => "TH"],
		["id" => 223, "name" => "Taiwán (República de China)", "code" => "TW"],
		["id" => 224, "name" => "Tanzania", "code" => "TZ"],
		["id" => 225, "name" => "Tayikistán", "code" => "TJ"],
		[
			"id" => 226,
			"name" => "Territorio Británico del Océano Índico",
			"code" => "IO",
		],
		[
			"id" => 227,
			"name" => "Tierras Australes y Antárticas Francesas",
			"code" => "TF",
		],
		["id" => 228, "name" => "Timor Oriental", "code" => "TL"],
		["id" => 229, "name" => "Togo", "code" => "TG"],
		["id" => 230, "name" => "Tokelau", "code" => "TK"],
		["id" => 231, "name" => "Tonga", "code" => "TO"],
		["id" => 232, "name" => "Trinidad y Tobago", "code" => "TT"],
		["id" => 233, "name" => "Túnez", "code" => "TN"],
		["id" => 234, "name" => "Turkmenistán", "code" => "TM"],
		["id" => 235, "name" => "Turquía", "code" => "TR"],
		["id" => 236, "name" => "Tuvalu", "code" => "TV"],
		["id" => 237, "name" => "Ucrania", "code" => "UA"],
		["id" => 238, "name" => "Uganda", "code" => "UG"],
		["id" => 239, "name" => "Uruguay", "code" => "UY"],
		["id" => 240, "name" => "Uzbekistán", "code" => "UZ"],
		["id" => 241, "name" => "Vanuatu", "code" => "VU"],
		["id" => 242, "name" => "Vaticano, Ciudad del", "code" => "VA"],
		["id" => 243, "name" => "Venezuela", "code" => "VE"],
		["id" => 244, "name" => "Vietnam", "code" => "VN"],
		["id" => 245, "name" => "Wallis y Futuna", "code" => "WF"],
		["id" => 246, "name" => "Yemen", "code" => "YE"],
		["id" => 247, "name" => "Yibuti", "code" => "DJ"],
		["id" => 248, "name" => "Zambia", "code" => "ZM"],
		["id" => 249, "name" => "Zimbabue", "code" => "ZW"],
	];

	return $this->getValueFromArray($countries, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getDepartment($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$departments = [
		["id" => 1, "name" => "Amazonas", "code" => "91"],
		["id" => 2, "name" => "Antioquia", "code" => "05"],
		["id" => 3, "name" => "Arauca", "code" => "81"],
		["id" => 4, "name" => "Atlántico", "code" => "08"],
		["id" => 5, "name" => "Bogotá", "code" => "11"],
		["id" => 6, "name" => "Bolívar", "code" => "13"],
		["id" => 7, "name" => "Boyacá", "code" => "15"],
		["id" => 8, "name" => "Caldas", "code" => "17"],
		["id" => 9, "name" => "Caquetá", "code" => "18"],
		["id" => 10, "name" => "Casanare", "code" => "85"],
		["id" => 11, "name" => "Cauca", "code" => "19"],
		["id" => 12, "name" => "Cesar", "code" => "20"],
		["id" => 13, "name" => "Chocó", "code" => "27"],
		["id" => 14, "name" => "Córdoba", "code" => "23"],
		["id" => 15, "name" => "Cundinamarca", "code" => "25"],
		["id" => 16, "name" => "Guainía", "code" => "94"],
		["id" => 17, "name" => "Guaviare", "code" => "95"],
		["id" => 18, "name" => "Huila", "code" => "41"],
		["id" => 19, "name" => "La Guajira", "code" => "44"],
		["id" => 20, "name" => "Magdalena", "code" => "47"],
		["id" => 21, "name" => "Meta", "code" => "50"],
		["id" => 22, "name" => "Nariño", "code" => "52"],
		["id" => 23, "name" => "Norte de Santander", "code" => "54"],
		["id" => 24, "name" => "Putumayo", "code" => "86"],
		["id" => 25, "name" => "Quindío", "code" => "63"],
		["id" => 26, "name" => "Risaralda", "code" => "66"],
		["id" => 27, "name" => "San Andrés y Providencia", "code" => "88"],
		["id" => 28, "name" => "Santander", "code" => "68"],
		["id" => 29, "name" => "Sucre", "code" => "70"],
		["id" => 30, "name" => "Tolima", "code" => "73"],
		["id" => 31, "name" => "Valle del Cauca", "code" => "76"],
		["id" => 32, "name" => "Vaupés", "code" => "97"],
		["id" => 33, "name" => "Vichada", "code" => "99"],
	];

	return $this->getValueFromArray($departments, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getMunicipality($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$municipalities = [
		["id" => 1, "name" => "Medellín", "code" => "05001"],
		["id" => 2, "name" => "Abejorral", "code" => "05002"],
		["id" => 3, "name" => "Abriaquí", "code" => "05004"],
		["id" => 4, "name" => "Alejandría", "code" => "05021"],
		["id" => 5, "name" => "Amagá", "code" => "05030"],
		["id" => 6, "name" => "Amalfi", "code" => "05031"],
		["id" => 7, "name" => "Andes", "code" => "05034"],
		["id" => 8, "name" => "Angelópolis", "code" => "05036"],
		["id" => 9, "name" => "Angostura", "code" => "05038"],
		["id" => 10, "name" => "Anorí", "code" => "05040"],
		["id" => 11, "name" => "Santa Fé De Antioquia", "code" => "05042"],
		["id" => 12, "name" => "Anzá", "code" => "05044"],
		["id" => 13, "name" => "Apartadó", "code" => "05045"],
		["id" => 14, "name" => "Arboletes", "code" => "05051"],
		["id" => 15, "name" => "Argelia", "code" => "05055"],
		["id" => 16, "name" => "Armenia", "code" => "05059"],
		["id" => 17, "name" => "Barbosa", "code" => "05079"],
		["id" => 18, "name" => "Belmira", "code" => "05086"],
		["id" => 19, "name" => "Bello", "code" => "05088"],
		["id" => 20, "name" => "Betania", "code" => "05091"],
		["id" => 21, "name" => "Betulia", "code" => "05093"],
		["id" => 22, "name" => "Ciudad Bolívar ", "code" => "05101"],
		["id" => 23, "name" => "Briceño", "code" => "05107"],
		["id" => 24, "name" => "Buriticá", "code" => "05113"],
		["id" => 25, "name" => "Cáceres", "code" => "05120"],
		["id" => 26, "name" => "Caicedo", "code" => "05125"],
		["id" => 27, "name" => "Caldas", "code" => "05129"],
		["id" => 28, "name" => "Campamento", "code" => "05134"],
		["id" => 29, "name" => "Cañasgordas", "code" => "05138"],
		["id" => 30, "name" => "Caracolí", "code" => "05142"],
		["id" => 31, "name" => "Caramanta", "code" => "05145"],
		["id" => 32, "name" => "Carepa", "code" => "05147"],
		["id" => 33, "name" => "El Carmen De Viboral", "code" => "05148"],
		["id" => 34, "name" => "Carolina", "code" => "05150"],
		["id" => 35, "name" => "Caucasia", "code" => "05154"],
		["id" => 36, "name" => "Chigorodó", "code" => "05172"],
		["id" => 37, "name" => "Cisneros", "code" => "05190"],
		["id" => 38, "name" => "Cocorná", "code" => "05197"],
		["id" => 39, "name" => "Concepción", "code" => "05206"],
		["id" => 40, "name" => "Concordia", "code" => "05209"],
		["id" => 41, "name" => "Copacabana", "code" => "05212"],
		["id" => 42, "name" => "Dabeiba", "code" => "05234"],
		["id" => 43, "name" => "Donmatías", "code" => "05237"],
		["id" => 44, "name" => "Ebéjico", "code" => "05240"],
		["id" => 45, "name" => "El Bagre ", "code" => "05250"],
		["id" => 46, "name" => "Entrerríos", "code" => "05264"],
		["id" => 47, "name" => "Envigado", "code" => "05266"],
		["id" => 48, "name" => "Fredonia", "code" => "05282"],
		["id" => 49, "name" => "Frontino", "code" => "05284"],
		["id" => 50, "name" => "Giraldo", "code" => "05306"],
		["id" => 51, "name" => "Girardota", "code" => "05308"],
		["id" => 52, "name" => "Gómez Plata ", "code" => "05310"],
		["id" => 53, "name" => "Granada", "code" => "05313"],
		["id" => 54, "name" => "Guadalupe", "code" => "05315"],
		["id" => 55, "name" => "Guarne", "code" => "05318"],
		["id" => 56, "name" => "Guatapé", "code" => "05321"],
		["id" => 57, "name" => "Heliconia", "code" => "05347"],
		["id" => 58, "name" => "Hispania", "code" => "05353"],
		["id" => 59, "name" => "Itagüí", "code" => "05360"],
		["id" => 60, "name" => "Ituango", "code" => "05361"],
		["id" => 61, "name" => "Jardín", "code" => "05364"],
		["id" => 62, "name" => "Jericó", "code" => "05368"],
		["id" => 63, "name" => "La Ceja ", "code" => "05376"],
		["id" => 64, "name" => "La Estrella ", "code" => "05380"],
		["id" => 65, "name" => "La Pintada ", "code" => "05390"],
		["id" => 66, "name" => "La Unión ", "code" => "05400"],
		["id" => 67, "name" => "Liborina", "code" => "05411"],
		["id" => 68, "name" => "Maceo", "code" => "05425"],
		["id" => 69, "name" => "Marinilla", "code" => "05440"],
		["id" => 70, "name" => "Montebello", "code" => "05467"],
		["id" => 71, "name" => "Murindó", "code" => "05475"],
		["id" => 72, "name" => "Mutatá", "code" => "05480"],
		["id" => 73, "name" => "Nariño", "code" => "05483"],
		["id" => 74, "name" => "Necoclí", "code" => "05490"],
		["id" => 75, "name" => "Nechí", "code" => "05495"],
		["id" => 76, "name" => "Olaya", "code" => "05501"],
		["id" => 77, "name" => "Peñol", "code" => "05541"],
		["id" => 78, "name" => "Peque", "code" => "05543"],
		["id" => 79, "name" => "Pueblorrico", "code" => "05576"],
		["id" => 80, "name" => "Puerto Berrío ", "code" => "05579"],
		["id" => 81, "name" => "Puerto Nare ", "code" => "05585"],
		["id" => 82, "name" => "Puerto Triunfo ", "code" => "05591"],
		["id" => 83, "name" => "Remedios", "code" => "05604"],
		["id" => 84, "name" => "Retiro", "code" => "05607"],
		["id" => 85, "name" => "Rionegro", "code" => "05615"],
		["id" => 86, "name" => "Sabanalarga", "code" => "05628"],
		["id" => 87, "name" => "Sabaneta", "code" => "05631"],
		["id" => 88, "name" => "Salgar", "code" => "05642"],
		["id" => 89, "name" => "San Andrés De Cuerquía", "code" => "05647"],
		["id" => 90, "name" => "San Carlos ", "code" => "05649"],
		["id" => 91, "name" => "San Francisco ", "code" => "05652"],
		["id" => 92, "name" => "San Jerónimo ", "code" => "05656"],
		["id" => 93, "name" => "San José De La Montaña ", "code" => "05658"],
		["id" => 94, "name" => "San Juan De Urabá", "code" => "05659"],
		["id" => 95, "name" => "San Luis ", "code" => "05660"],
		["id" => 96, "name" => "San Pedro De Los Milagros ", "code" => "05664"],
		["id" => 97, "name" => "San Pedro De Urabá", "code" => "05665"],
		["id" => 98, "name" => "San Rafael ", "code" => "05667"],
		["id" => 99, "name" => "San Roque ", "code" => "05670"],
		["id" => 100, "name" => "San Vicente Ferrer", "code" => "05674"],
		["id" => 101, "name" => "Santa Bárbara ", "code" => "05679"],
		["id" => 102, "name" => "Santa Rosa De Osos", "code" => "05686"],
		["id" => 103, "name" => "Santo Domingo ", "code" => "05690"],
		["id" => 104, "name" => "El Santuario ", "code" => "05697"],
		["id" => 105, "name" => "Segovia", "code" => "05736"],
		["id" => 106, "name" => "Sonsón", "code" => "05756"],
		["id" => 107, "name" => "Sopetrán", "code" => "05761"],
		["id" => 108, "name" => "Támesis", "code" => "05789"],
		["id" => 109, "name" => "Tarazá", "code" => "05790"],
		["id" => 110, "name" => "Tarso", "code" => "05792"],
		["id" => 111, "name" => "Titiribí", "code" => "05809"],
		["id" => 112, "name" => "Toledo", "code" => "05819"],
		["id" => 113, "name" => "Turbo", "code" => "05837"],
		["id" => 114, "name" => "Uramita", "code" => "05842"],
		["id" => 115, "name" => "Urrao", "code" => "05847"],
		["id" => 116, "name" => "Valdivia", "code" => "05854"],
		["id" => 117, "name" => "Valparaíso", "code" => "05856"],
		["id" => 118, "name" => "Vegachí", "code" => "05858"],
		["id" => 119, "name" => "Venecia", "code" => "05861"],
		["id" => 120, "name" => "Vigía Del Fuerte", "code" => "05873"],
		["id" => 121, "name" => "Yalí", "code" => "05885"],
		["id" => 122, "name" => "Yarumal", "code" => "05887"],
		["id" => 123, "name" => "Yolombó", "code" => "05890"],
		["id" => 124, "name" => "Yondó", "code" => "05893"],
		["id" => 125, "name" => "Zaragoza", "code" => "05895"],
		["id" => 126, "name" => "Barranquilla", "code" => "08001"],
		["id" => 127, "name" => "Baranoa", "code" => "08078"],
		["id" => 128, "name" => "Campo De La Cruz", "code" => "08137"],
		["id" => 129, "name" => "Candelaria", "code" => "08141"],
		["id" => 130, "name" => "Galapa", "code" => "08296"],
		["id" => 131, "name" => "Juan De Acosta", "code" => "08372"],
		["id" => 132, "name" => "Luruaco", "code" => "08421"],
		["id" => 133, "name" => "Malambo", "code" => "08433"],
		["id" => 134, "name" => "Manatí", "code" => "08436"],
		["id" => 135, "name" => "Palmar De Varela", "code" => "08520"],
		["id" => 136, "name" => "Piojó", "code" => "08549"],
		["id" => 137, "name" => "Polonuevo", "code" => "08558"],
		["id" => 138, "name" => "Ponedera", "code" => "08560"],
		["id" => 139, "name" => "Puerto Colombia ", "code" => "08573"],
		["id" => 140, "name" => "Repelón", "code" => "08606"],
		["id" => 141, "name" => "Sabanagrande", "code" => "08634"],
		["id" => 142, "name" => "Sabanalarga", "code" => "08638"],
		["id" => 143, "name" => "Santa Lucía ", "code" => "08675"],
		["id" => 144, "name" => "Santo Tomás ", "code" => "08685"],
		["id" => 145, "name" => "Soledad", "code" => "08758"],
		["id" => 146, "name" => "Suan", "code" => "08770"],
		["id" => 147, "name" => "Tubará", "code" => "08832"],
		["id" => 148, "name" => "Usiacurí", "code" => "08849"],
		["id" => 149, "name" => "Bogotá, D.C. ", "code" => "11001"],
		["id" => 150, "name" => "Cartagena De Indias", "code" => "13001"],
		["id" => 151, "name" => "Achí", "code" => "13006"],
		["id" => 152, "name" => "Altos Del Rosario", "code" => "13030"],
		["id" => 153, "name" => "Arenal", "code" => "13042"],
		["id" => 154, "name" => "Arjona", "code" => "13052"],
		["id" => 155, "name" => "Arroyohondo", "code" => "13062"],
		["id" => 156, "name" => "Barranco De Loba", "code" => "13074"],
		["id" => 157, "name" => "Calamar", "code" => "13140"],
		["id" => 158, "name" => "Cantagallo", "code" => "13160"],
		["id" => 159, "name" => "Cicuco", "code" => "13188"],
		["id" => 160, "name" => "Córdoba", "code" => "13212"],
		["id" => 161, "name" => "Clemencia", "code" => "13222"],
		["id" => 162, "name" => "El Carmen De Bolívar", "code" => "13244"],
		["id" => 163, "name" => "El Guamo ", "code" => "13248"],
		["id" => 164, "name" => "El Peñón ", "code" => "13268"],
		["id" => 165, "name" => "Hatillo De Loba", "code" => "13300"],
		["id" => 166, "name" => "Magangué", "code" => "13430"],
		["id" => 167, "name" => "Mahates", "code" => "13433"],
		["id" => 168, "name" => "Margarita", "code" => "13440"],
		["id" => 169, "name" => "María La Baja", "code" => "13442"],
		["id" => 170, "name" => "Montecristo", "code" => "13458"],
		["id" => 171, "name" => "Mompós", "code" => "13468"],
		["id" => 172, "name" => "Morales", "code" => "13473"],
		["id" => 173, "name" => "Norosí", "code" => "13490"],
		["id" => 174, "name" => "Pinillos", "code" => "13549"],
		["id" => 175, "name" => "Regidor", "code" => "13580"],
		["id" => 176, "name" => "Río Viejo ", "code" => "13600"],
		["id" => 177, "name" => "San Cristóbal ", "code" => "13620"],
		["id" => 178, "name" => "San Estanislao ", "code" => "13647"],
		["id" => 179, "name" => "San Fernando ", "code" => "13650"],
		["id" => 180, "name" => "San Jacinto ", "code" => "13654"],
		["id" => 181, "name" => "San Jacinto Del Cauca", "code" => "13655"],
		["id" => 182, "name" => "San Juan Nepomuceno", "code" => "13657"],
		["id" => 183, "name" => "San Martín De Loba", "code" => "13667"],
		["id" => 184, "name" => "San Pablo ", "code" => "13670"],
		["id" => 185, "name" => "Santa Catalina ", "code" => "13673"],
		["id" => 186, "name" => "Santa Rosa ", "code" => "13683"],
		["id" => 187, "name" => "Santa Rosa Del Sur", "code" => "13688"],
		["id" => 188, "name" => "Simití", "code" => "13744"],
		["id" => 189, "name" => "Soplaviento", "code" => "13760"],
		["id" => 190, "name" => "Talaigua Nuevo ", "code" => "13780"],
		["id" => 191, "name" => "Tiquisio", "code" => "13810"],
		["id" => 192, "name" => "Turbaco", "code" => "13836"],
		["id" => 193, "name" => "Turbaná", "code" => "13838"],
		["id" => 194, "name" => "Villanueva", "code" => "13873"],
		["id" => 195, "name" => "Zambrano", "code" => "13894"],
		["id" => 196, "name" => "Tunja", "code" => "15001"],
		["id" => 197, "name" => "Almeida", "code" => "15022"],
		["id" => 198, "name" => "Aquitania", "code" => "15047"],
		["id" => 199, "name" => "Arcabuco", "code" => "15051"],
		["id" => 200, "name" => "Belén", "code" => "15087"],
		["id" => 201, "name" => "Berbeo", "code" => "15090"],
		["id" => 202, "name" => "Betéitiva", "code" => "15092"],
		["id" => 203, "name" => "Boavita", "code" => "15097"],
		["id" => 204, "name" => "Boyacá", "code" => "15104"],
		["id" => 205, "name" => "Briceño", "code" => "15106"],
		["id" => 206, "name" => "Buenavista", "code" => "15109"],
		["id" => 207, "name" => "Busbanzá", "code" => "15114"],
		["id" => 208, "name" => "Caldas", "code" => "15131"],
		["id" => 209, "name" => "Campohermoso", "code" => "15135"],
		["id" => 210, "name" => "Cerinza", "code" => "15162"],
		["id" => 211, "name" => "Chinavita", "code" => "15172"],
		["id" => 212, "name" => "Chiquinquirá", "code" => "15176"],
		["id" => 213, "name" => "Chiscas", "code" => "15180"],
		["id" => 214, "name" => "Chita", "code" => "15183"],
		["id" => 215, "name" => "Chitaraque", "code" => "15185"],
		["id" => 216, "name" => "Chivatá", "code" => "15187"],
		["id" => 217, "name" => "Ciénega", "code" => "15189"],
		["id" => 218, "name" => "Cómbita", "code" => "15204"],
		["id" => 219, "name" => "Coper", "code" => "15212"],
		["id" => 220, "name" => "Corrales", "code" => "15215"],
		["id" => 221, "name" => "Covarachía", "code" => "15218"],
		["id" => 222, "name" => "Cubará", "code" => "15223"],
		["id" => 223, "name" => "Cucaita", "code" => "15224"],
		["id" => 224, "name" => "Cuítiva", "code" => "15226"],
		["id" => 225, "name" => "Chíquiza", "code" => "15232"],
		["id" => 226, "name" => "Chivor", "code" => "15236"],
		["id" => 227, "name" => "Duitama", "code" => "15238"],
		["id" => 228, "name" => "El Cocuy ", "code" => "15244"],
		["id" => 229, "name" => "El Espino ", "code" => "15248"],
		["id" => 230, "name" => "Firavitoba", "code" => "15272"],
		["id" => 231, "name" => "Floresta", "code" => "15276"],
		["id" => 232, "name" => "Gachantivá", "code" => "15293"],
		["id" => 233, "name" => "Gámeza", "code" => "15296"],
		["id" => 234, "name" => "Garagoa", "code" => "15299"],
		["id" => 235, "name" => "Guacamayas", "code" => "15317"],
		["id" => 236, "name" => "Guateque", "code" => "15322"],
		["id" => 237, "name" => "Guayatá", "code" => "15325"],
		["id" => 238, "name" => "Güicán De La Sierra", "code" => "15332"],
		["id" => 239, "name" => "Iza", "code" => "15362"],
		["id" => 240, "name" => "Jenesano", "code" => "15367"],
		["id" => 241, "name" => "Jericó", "code" => "15368"],
		["id" => 242, "name" => "Labranzagrande", "code" => "15377"],
		["id" => 243, "name" => "La Capilla ", "code" => "15380"],
		["id" => 244, "name" => "La Victoria ", "code" => "15401"],
		["id" => 245, "name" => "La Uvita ", "code" => "15403"],
		["id" => 246, "name" => "Villa De Leyva", "code" => "15407"],
		["id" => 247, "name" => "Macanal", "code" => "15425"],
		["id" => 248, "name" => "Maripí", "code" => "15442"],
		["id" => 249, "name" => "Miraflores", "code" => "15455"],
		["id" => 250, "name" => "Mongua", "code" => "15464"],
		["id" => 251, "name" => "Monguí", "code" => "15466"],
		["id" => 252, "name" => "Moniquirá", "code" => "15469"],
		["id" => 253, "name" => "Motavita", "code" => "15476"],
		["id" => 254, "name" => "Muzo", "code" => "15480"],
		["id" => 255, "name" => "Nobsa", "code" => "15491"],
		["id" => 256, "name" => "Nuevo Colón ", "code" => "15494"],
		["id" => 257, "name" => "Oicatá", "code" => "15500"],
		["id" => 258, "name" => "Otanche", "code" => "15507"],
		["id" => 259, "name" => "Pachavita", "code" => "15511"],
		["id" => 260, "name" => "Páez", "code" => "15514"],
		["id" => 261, "name" => "Paipa", "code" => "15516"],
		["id" => 262, "name" => "Pajarito", "code" => "15518"],
		["id" => 263, "name" => "Panqueba", "code" => "15522"],
		["id" => 264, "name" => "Pauna", "code" => "15531"],
		["id" => 265, "name" => "Paya", "code" => "15533"],
		["id" => 266, "name" => "Paz De Río", "code" => "15537"],
		["id" => 267, "name" => "Pesca", "code" => "15542"],
		["id" => 268, "name" => "Pisba", "code" => "15550"],
		["id" => 269, "name" => "Puerto Boyacá ", "code" => "15572"],
		["id" => 270, "name" => "Quípama", "code" => "15580"],
		["id" => 271, "name" => "Ramiriquí", "code" => "15599"],
		["id" => 272, "name" => "Ráquira", "code" => "15600"],
		["id" => 273, "name" => "Rondón", "code" => "15621"],
		["id" => 274, "name" => "Saboyá", "code" => "15632"],
		["id" => 275, "name" => "Sáchica", "code" => "15638"],
		["id" => 276, "name" => "Samacá", "code" => "15646"],
		["id" => 277, "name" => "San Eduardo ", "code" => "15660"],
		["id" => 278, "name" => "San José De Pare", "code" => "15664"],
		["id" => 279, "name" => "San Luis De Gaceno", "code" => "15667"],
		["id" => 280, "name" => "San Mateo ", "code" => "15673"],
		["id" => 281, "name" => "San Miguel De Sema", "code" => "15676"],
		["id" => 282, "name" => "San Pablo De Borbur", "code" => "15681"],
		["id" => 283, "name" => "Santana", "code" => "15686"],
		["id" => 284, "name" => "Santa María ", "code" => "15690"],
		["id" => 285, "name" => "Santa Rosa De Viterbo", "code" => "15693"],
		["id" => 286, "name" => "Santa Sofía ", "code" => "15696"],
		["id" => 287, "name" => "Sativanorte", "code" => "15720"],
		["id" => 288, "name" => "Sativasur", "code" => "15723"],
		["id" => 289, "name" => "Siachoque", "code" => "15740"],
		["id" => 290, "name" => "Soatá", "code" => "15753"],
		["id" => 291, "name" => "Socotá", "code" => "15755"],
		["id" => 292, "name" => "Socha", "code" => "15757"],
		["id" => 293, "name" => "Sogamoso", "code" => "15759"],
		["id" => 294, "name" => "Somondoco", "code" => "15761"],
		["id" => 295, "name" => "Sora", "code" => "15762"],
		["id" => 296, "name" => "Sotaquirá", "code" => "15763"],
		["id" => 297, "name" => "Soracá", "code" => "15764"],
		["id" => 298, "name" => "Susacón", "code" => "15774"],
		["id" => 299, "name" => "Sutamarchán", "code" => "15776"],
		["id" => 300, "name" => "Sutatenza", "code" => "15778"],
		["id" => 301, "name" => "Tasco", "code" => "15790"],
		["id" => 302, "name" => "Tenza", "code" => "15798"],
		["id" => 303, "name" => "Tibaná", "code" => "15804"],
		["id" => 304, "name" => "Tibasosa", "code" => "15806"],
		["id" => 305, "name" => "Tinjacá", "code" => "15808"],
		["id" => 306, "name" => "Tipacoque", "code" => "15810"],
		["id" => 307, "name" => "Toca", "code" => "15814"],
		["id" => 308, "name" => "Togüí", "code" => "15816"],
		["id" => 309, "name" => "Tópaga", "code" => "15820"],
		["id" => 310, "name" => "Tota", "code" => "15822"],
		["id" => 311, "name" => "Tununguá", "code" => "15832"],
		["id" => 312, "name" => "Turmequé", "code" => "15835"],
		["id" => 313, "name" => "Tuta", "code" => "15837"],
		["id" => 314, "name" => "Tutazá", "code" => "15839"],
		["id" => 315, "name" => "Úmbita", "code" => "15842"],
		["id" => 316, "name" => "Ventaquemada", "code" => "15861"],
		["id" => 317, "name" => "Viracachá", "code" => "15879"],
		["id" => 318, "name" => "Zetaquira", "code" => "15897"],
		["id" => 319, "name" => "Manizales", "code" => "17001"],
		["id" => 320, "name" => "Aguadas", "code" => "17013"],
		["id" => 321, "name" => "Anserma", "code" => "17042"],
		["id" => 322, "name" => "Aranzazu", "code" => "17050"],
		["id" => 323, "name" => "Belalcázar", "code" => "17088"],
		["id" => 324, "name" => "Chinchiná", "code" => "17174"],
		["id" => 325, "name" => "Filadelfia", "code" => "17272"],
		["id" => 326, "name" => "La Dorada ", "code" => "17380"],
		["id" => 327, "name" => "La Merced ", "code" => "17388"],
		["id" => 328, "name" => "Manzanares", "code" => "17433"],
		["id" => 329, "name" => "Marmato", "code" => "17442"],
		["id" => 330, "name" => "Marquetalia", "code" => "17444"],
		["id" => 331, "name" => "Marulanda", "code" => "17446"],
		["id" => 332, "name" => "Neira", "code" => "17486"],
		["id" => 333, "name" => "Norcasia", "code" => "17495"],
		["id" => 334, "name" => "Pácora", "code" => "17513"],
		["id" => 335, "name" => "Palestina", "code" => "17524"],
		["id" => 336, "name" => "Pensilvania", "code" => "17541"],
		["id" => 337, "name" => "Riosucio", "code" => "17614"],
		["id" => 338, "name" => "Risaralda", "code" => "17616"],
		["id" => 339, "name" => "Salamina", "code" => "17653"],
		["id" => 340, "name" => "Samaná", "code" => "17662"],
		["id" => 341, "name" => "San José ", "code" => "17665"],
		["id" => 342, "name" => "Supía", "code" => "17777"],
		["id" => 343, "name" => "Victoria", "code" => "17867"],
		["id" => 344, "name" => "Villamaría", "code" => "17873"],
		["id" => 345, "name" => "Viterbo", "code" => "17877"],
		["id" => 346, "name" => "Florencia", "code" => "18001"],
		["id" => 347, "name" => "Albania", "code" => "18029"],
		["id" => 348, "name" => "Belén De Los Andaquíes", "code" => "18094"],
		["id" => 349, "name" => "Cartagena Del Chairá", "code" => "18150"],
		["id" => 350, "name" => "Curillo", "code" => "18205"],
		["id" => 351, "name" => "El Doncello ", "code" => "18247"],
		["id" => 352, "name" => "El Paujíl ", "code" => "18256"],
		["id" => 353, "name" => "La Montañita ", "code" => "18410"],
		["id" => 354, "name" => "Milán", "code" => "18460"],
		["id" => 355, "name" => "Morelia", "code" => "18479"],
		["id" => 356, "name" => "Puerto Rico ", "code" => "18592"],
		["id" => 357, "name" => "San José Del Fragua", "code" => "18610"],
		["id" => 358, "name" => "San Vicente Del Caguán", "code" => "18753"],
		["id" => 359, "name" => "Solano", "code" => "18756"],
		["id" => 360, "name" => "Solita", "code" => "18785"],
		["id" => 361, "name" => "Valparaíso", "code" => "18860"],
		["id" => 362, "name" => "Popayán", "code" => "19001"],
		["id" => 363, "name" => "Almaguer", "code" => "19022"],
		["id" => 364, "name" => "Argelia", "code" => "19050"],
		["id" => 365, "name" => "Balboa", "code" => "19075"],
		["id" => 366, "name" => "Bolívar", "code" => "19100"],
		["id" => 367, "name" => "Buenos Aires ", "code" => "19110"],
		["id" => 368, "name" => "Cajibío", "code" => "19130"],
		["id" => 369, "name" => "Caldono", "code" => "19137"],
		["id" => 370, "name" => "Caloto", "code" => "19142"],
		["id" => 371, "name" => "Corinto", "code" => "19212"],
		["id" => 372, "name" => "El Tambo ", "code" => "19256"],
		["id" => 373, "name" => "Florencia", "code" => "19290"],
		["id" => 374, "name" => "Guachené", "code" => "19300"],
		["id" => 375, "name" => "Guapí", "code" => "19318"],
		["id" => 376, "name" => "Inzá", "code" => "19355"],
		["id" => 377, "name" => "Jambaló", "code" => "19364"],
		["id" => 378, "name" => "La Sierra ", "code" => "19392"],
		["id" => 379, "name" => "La Vega ", "code" => "19397"],
		["id" => 380, "name" => "López De Micay", "code" => "19418"],
		["id" => 381, "name" => "Mercaderes", "code" => "19450"],
		["id" => 382, "name" => "Miranda", "code" => "19455"],
		["id" => 383, "name" => "Morales", "code" => "19473"],
		["id" => 384, "name" => "Padilla", "code" => "19513"],
		["id" => 385, "name" => "Páez", "code" => "19517"],
		["id" => 386, "name" => "Patía", "code" => "19532"],
		["id" => 387, "name" => "Piamonte", "code" => "19533"],
		["id" => 388, "name" => "Piendamó - Tunía", "code" => "19548"],
		["id" => 389, "name" => "Puerto Tejada ", "code" => "19573"],
		["id" => 390, "name" => "Puracé", "code" => "19585"],
		["id" => 391, "name" => "Rosas", "code" => "19622"],
		["id" => 392, "name" => "San Sebastián ", "code" => "19693"],
		["id" => 393, "name" => "Santander De Quilichao", "code" => "19698"],
		["id" => 394, "name" => "Santa Rosa ", "code" => "19701"],
		["id" => 395, "name" => "Silvia", "code" => "19743"],
		["id" => 396, "name" => "Sotara", "code" => "19760"],
		["id" => 397, "name" => "Suárez", "code" => "19780"],
		["id" => 398, "name" => "Sucre", "code" => "19785"],
		["id" => 399, "name" => "Timbío", "code" => "19807"],
		["id" => 400, "name" => "Timbiquí", "code" => "19809"],
		["id" => 401, "name" => "Toribío", "code" => "19821"],
		["id" => 402, "name" => "Totoró", "code" => "19824"],
		["id" => 403, "name" => "Villa Rica ", "code" => "19845"],
		["id" => 404, "name" => "Valledupar", "code" => "20001"],
		["id" => 405, "name" => "Aguachica", "code" => "20011"],
		["id" => 406, "name" => "Agustín Codazzi ", "code" => "20013"],
		["id" => 407, "name" => "Astrea", "code" => "20032"],
		["id" => 408, "name" => "Becerril", "code" => "20045"],
		["id" => 409, "name" => "Bosconia", "code" => "20060"],
		["id" => 410, "name" => "Chimichagua", "code" => "20175"],
		["id" => 411, "name" => "Chiriguaná", "code" => "20178"],
		["id" => 412, "name" => "Curumaní", "code" => "20228"],
		["id" => 413, "name" => "El Copey ", "code" => "20238"],
		["id" => 414, "name" => "El Paso ", "code" => "20250"],
		["id" => 415, "name" => "Gamarra", "code" => "20295"],
		["id" => 416, "name" => "González", "code" => "20310"],
		["id" => 417, "name" => "La Gloria ", "code" => "20383"],
		["id" => 418, "name" => "La Jagua De Ibirico", "code" => "20400"],
		["id" => 419, "name" => "Manaure Balcón Del Cesar", "code" => "20443"],
		["id" => 420, "name" => "Pailitas", "code" => "20517"],
		["id" => 421, "name" => "Pelaya", "code" => "20550"],
		["id" => 422, "name" => "Pueblo Bello ", "code" => "20570"],
		["id" => 423, "name" => "Río De Oro", "code" => "20614"],
		["id" => 424, "name" => "La Paz ", "code" => "20621"],
		["id" => 425, "name" => "San Alberto ", "code" => "20710"],
		["id" => 426, "name" => "San Diego ", "code" => "20750"],
		["id" => 427, "name" => "San Martín ", "code" => "20770"],
		["id" => 428, "name" => "Tamalameque", "code" => "20787"],
		["id" => 429, "name" => "Montería", "code" => "23001"],
		["id" => 430, "name" => "Ayapel", "code" => "23068"],
		["id" => 431, "name" => "Buenavista", "code" => "23079"],
		["id" => 432, "name" => "Canalete", "code" => "23090"],
		["id" => 433, "name" => "Cereté", "code" => "23162"],
		["id" => 434, "name" => "Chimá", "code" => "23168"],
		["id" => 435, "name" => "Chinú", "code" => "23182"],
		["id" => 436, "name" => "Ciénaga De Oro", "code" => "23189"],
		["id" => 437, "name" => "Cotorra", "code" => "23300"],
		["id" => 438, "name" => "La Apartada ", "code" => "23350"],
		["id" => 439, "name" => "Lorica", "code" => "23417"],
		["id" => 440, "name" => "Los Córdobas ", "code" => "23419"],
		["id" => 441, "name" => "Momil", "code" => "23464"],
		["id" => 442, "name" => "Montelíbano", "code" => "23466"],
		["id" => 443, "name" => "Moñitos", "code" => "23500"],
		["id" => 444, "name" => "Planeta Rica ", "code" => "23555"],
		["id" => 445, "name" => "Pueblo Nuevo ", "code" => "23570"],
		["id" => 446, "name" => "Puerto Escondido ", "code" => "23574"],
		["id" => 447, "name" => "Puerto Libertador ", "code" => "23580"],
		["id" => 448, "name" => "Purísima De La Concepción", "code" => "23586"],
		["id" => 449, "name" => "Sahagún", "code" => "23660"],
		["id" => 450, "name" => "San Andrés De Sotavento", "code" => "23670"],
		["id" => 451, "name" => "San Antero ", "code" => "23672"],
		["id" => 452, "name" => "San Bernardo Del Viento", "code" => "23675"],
		["id" => 453, "name" => "San Carlos ", "code" => "23678"],
		["id" => 454, "name" => "San José De Uré", "code" => "23682"],
		["id" => 455, "name" => "San Pelayo ", "code" => "23686"],
		["id" => 456, "name" => "Tierralta", "code" => "23807"],
		["id" => 457, "name" => "Tuchín", "code" => "23815"],
		["id" => 458, "name" => "Valencia", "code" => "23855"],
		["id" => 459, "name" => "Agua De Dios", "code" => "25001"],
		["id" => 460, "name" => "Albán", "code" => "25019"],
		["id" => 461, "name" => "Anapoima", "code" => "25035"],
		["id" => 462, "name" => "Anolaima", "code" => "25040"],
		["id" => 463, "name" => "Arbeláez", "code" => "25053"],
		["id" => 464, "name" => "Beltrán", "code" => "25086"],
		["id" => 465, "name" => "Bituima", "code" => "25095"],
		["id" => 466, "name" => "Bojacá", "code" => "25099"],
		["id" => 467, "name" => "Cabrera", "code" => "25120"],
		["id" => 468, "name" => "Cachipay", "code" => "25123"],
		["id" => 469, "name" => "Cajicá", "code" => "25126"],
		["id" => 470, "name" => "Caparrapí", "code" => "25148"],
		["id" => 471, "name" => "Cáqueza", "code" => "25151"],
		["id" => 472, "name" => "Carmen De Carupa", "code" => "25154"],
		["id" => 473, "name" => "Chaguaní", "code" => "25168"],
		["id" => 474, "name" => "Chía", "code" => "25175"],
		["id" => 475, "name" => "Chipaque", "code" => "25178"],
		["id" => 476, "name" => "Choachí", "code" => "25181"],
		["id" => 477, "name" => "Chocontá", "code" => "25183"],
		["id" => 478, "name" => "Cogua", "code" => "25200"],
		["id" => 479, "name" => "Cota", "code" => "25214"],
		["id" => 480, "name" => "Cucunubá", "code" => "25224"],
		["id" => 481, "name" => "El Colegio ", "code" => "25245"],
		["id" => 482, "name" => "El Peñón ", "code" => "25258"],
		["id" => 483, "name" => "El Rosal ", "code" => "25260"],
		["id" => 484, "name" => "Facatativá", "code" => "25269"],
		["id" => 485, "name" => "Fómeque", "code" => "25279"],
		["id" => 486, "name" => "Fosca", "code" => "25281"],
		["id" => 487, "name" => "Funza", "code" => "25286"],
		["id" => 488, "name" => "Fúquene", "code" => "25288"],
		["id" => 489, "name" => "Fusagasugá", "code" => "25290"],
		["id" => 490, "name" => "Gachalá", "code" => "25293"],
		["id" => 491, "name" => "Gachancipá", "code" => "25295"],
		["id" => 492, "name" => "Gachetá", "code" => "25297"],
		["id" => 493, "name" => "Gama", "code" => "25299"],
		["id" => 494, "name" => "Girardot", "code" => "25307"],
		["id" => 495, "name" => "Granada", "code" => "25312"],
		["id" => 496, "name" => "Guachetá", "code" => "25317"],
		["id" => 497, "name" => "Guaduas", "code" => "25320"],
		["id" => 498, "name" => "Guasca", "code" => "25322"],
		["id" => 499, "name" => "Guataquí", "code" => "25324"],
		["id" => 500, "name" => "Guatavita", "code" => "25326"],
		["id" => 501, "name" => "Guayabal De Síquima", "code" => "25328"],
		["id" => 502, "name" => "Guayabetal", "code" => "25335"],
		["id" => 503, "name" => "Gutiérrez", "code" => "25339"],
		["id" => 504, "name" => "Jerusalén", "code" => "25368"],
		["id" => 505, "name" => "Junín", "code" => "25372"],
		["id" => 506, "name" => "La Calera ", "code" => "25377"],
		["id" => 507, "name" => "La Mesa ", "code" => "25386"],
		["id" => 508, "name" => "La Palma ", "code" => "25394"],
		["id" => 509, "name" => "La Peña ", "code" => "25398"],
		["id" => 510, "name" => "La Vega ", "code" => "25402"],
		["id" => 511, "name" => "Lenguazaque", "code" => "25407"],
		["id" => 512, "name" => "Machetá", "code" => "25426"],
		["id" => 513, "name" => "Madrid", "code" => "25430"],
		["id" => 514, "name" => "Manta", "code" => "25436"],
		["id" => 515, "name" => "Medina", "code" => "25438"],
		["id" => 516, "name" => "Mosquera", "code" => "25473"],
		["id" => 517, "name" => "Nariño", "code" => "25483"],
		["id" => 518, "name" => "Nemocón", "code" => "25486"],
		["id" => 519, "name" => "Nilo", "code" => "25488"],
		["id" => 520, "name" => "Nimaima", "code" => "25489"],
		["id" => 521, "name" => "Nocaima", "code" => "25491"],
		["id" => 522, "name" => "Venecia", "code" => "25506"],
		["id" => 523, "name" => "Pacho", "code" => "25513"],
		["id" => 524, "name" => "Paime", "code" => "25518"],
		["id" => 525, "name" => "Pandi", "code" => "25524"],
		["id" => 526, "name" => "Paratebueno", "code" => "25530"],
		["id" => 527, "name" => "Pasca", "code" => "25535"],
		["id" => 528, "name" => "Puerto Salgar ", "code" => "25572"],
		["id" => 529, "name" => "Pulí", "code" => "25580"],
		["id" => 530, "name" => "Quebradanegra", "code" => "25592"],
		["id" => 531, "name" => "Quetame", "code" => "25594"],
		["id" => 532, "name" => "Quipile", "code" => "25596"],
		["id" => 533, "name" => "Apulo", "code" => "25599"],
		["id" => 534, "name" => "Ricaurte", "code" => "25612"],
		[
			"id" => 535,
			"name" => "San Antonio Del Tequendama",
			"code" => "25645",
		],
		["id" => 536, "name" => "San Bernardo ", "code" => "25649"],
		["id" => 537, "name" => "San Cayetano ", "code" => "25653"],
		["id" => 538, "name" => "San Francisco ", "code" => "25658"],
		["id" => 539, "name" => "San Juan De Rioseco", "code" => "25662"],
		["id" => 540, "name" => "Sasaima", "code" => "25718"],
		["id" => 541, "name" => "Sesquilé", "code" => "25736"],
		["id" => 542, "name" => "Sibaté", "code" => "25740"],
		["id" => 543, "name" => "Silvania", "code" => "25743"],
		["id" => 544, "name" => "Simijaca", "code" => "25745"],
		["id" => 545, "name" => "Soacha", "code" => "25754"],
		["id" => 546, "name" => "Sopó", "code" => "25758"],
		["id" => 547, "name" => "Subachoque", "code" => "25769"],
		["id" => 548, "name" => "Suesca", "code" => "25772"],
		["id" => 549, "name" => "Supatá", "code" => "25777"],
		["id" => 550, "name" => "Susa", "code" => "25779"],
		["id" => 551, "name" => "Sutatausa", "code" => "25781"],
		["id" => 552, "name" => "Tabio", "code" => "25785"],
		["id" => 553, "name" => "Tausa", "code" => "25793"],
		["id" => 554, "name" => "Tena", "code" => "25797"],
		["id" => 555, "name" => "Tenjo", "code" => "25799"],
		["id" => 556, "name" => "Tibacuy", "code" => "25805"],
		["id" => 557, "name" => "Tibirita", "code" => "25807"],
		["id" => 558, "name" => "Tocaima", "code" => "25815"],
		["id" => 559, "name" => "Tocancipá", "code" => "25817"],
		["id" => 560, "name" => "Topaipí", "code" => "25823"],
		["id" => 561, "name" => "Ubalá", "code" => "25839"],
		["id" => 562, "name" => "Ubaque", "code" => "25841"],
		[
			"id" => 563,
			"name" => "Villa De San Diego De Ubaté",
			"code" => "25843",
		],
		["id" => 564, "name" => "Une", "code" => "25845"],
		["id" => 565, "name" => "Útica", "code" => "25851"],
		["id" => 566, "name" => "Vergara", "code" => "25862"],
		["id" => 567, "name" => "Vianí", "code" => "25867"],
		["id" => 568, "name" => "Villagómez", "code" => "25871"],
		["id" => 569, "name" => "Villapinzón", "code" => "25873"],
		["id" => 570, "name" => "Villeta", "code" => "25875"],
		["id" => 571, "name" => "Viotá", "code" => "25878"],
		["id" => 572, "name" => "Yacopí", "code" => "25885"],
		["id" => 573, "name" => "Zipacón", "code" => "25898"],
		["id" => 574, "name" => "Zipaquirá", "code" => "25899"],
		["id" => 575, "name" => "Quibdó", "code" => "27001"],
		["id" => 576, "name" => "Acandí", "code" => "27006"],
		["id" => 577, "name" => "Alto Baudó ", "code" => "27025"],
		["id" => 578, "name" => "Atrato", "code" => "27050"],
		["id" => 579, "name" => "Bagadó", "code" => "27073"],
		["id" => 580, "name" => "Bahía Solano ", "code" => "27075"],
		["id" => 581, "name" => "Bajo Baudó ", "code" => "27077"],
		["id" => 582, "name" => "Bojayá", "code" => "27099"],
		["id" => 583, "name" => "El Cantón Del San Pablo ", "code" => "27135"],
		["id" => 584, "name" => "Carmen Del Darién", "code" => "27150"],
		["id" => 585, "name" => "Cértegui", "code" => "27160"],
		["id" => 586, "name" => "Condoto", "code" => "27205"],
		["id" => 587, "name" => "El Carmen De Atrato", "code" => "27245"],
		["id" => 588, "name" => "El Litoral Del San Juan ", "code" => "27250"],
		["id" => 589, "name" => "Istmina", "code" => "27361"],
		["id" => 590, "name" => "Juradó", "code" => "27372"],
		["id" => 591, "name" => "Lloró", "code" => "27413"],
		["id" => 592, "name" => "Medio Atrato ", "code" => "27425"],
		["id" => 593, "name" => "Medio Baudó ", "code" => "27430"],
		["id" => 594, "name" => "Medio San Juan", "code" => "27450"],
		["id" => 595, "name" => "Nóvita", "code" => "27491"],
		["id" => 596, "name" => "Nuquí", "code" => "27495"],
		["id" => 597, "name" => "Río Iró ", "code" => "27580"],
		["id" => 598, "name" => "Río Quito ", "code" => "27600"],
		["id" => 599, "name" => "Riosucio", "code" => "27615"],
		["id" => 600, "name" => "San José Del Palmar", "code" => "27660"],
		["id" => 601, "name" => "Sipí", "code" => "27745"],
		["id" => 602, "name" => "Tadó", "code" => "27787"],
		["id" => 603, "name" => "Unguía", "code" => "27800"],
		["id" => 604, "name" => "Unión Panamericana ", "code" => "27810"],
		["id" => 605, "name" => "Neiva", "code" => "41001"],
		["id" => 606, "name" => "Acevedo", "code" => "41006"],
		["id" => 607, "name" => "Agrado", "code" => "41013"],
		["id" => 608, "name" => "Aipe", "code" => "41016"],
		["id" => 609, "name" => "Algeciras", "code" => "41020"],
		["id" => 610, "name" => "Altamira", "code" => "41026"],
		["id" => 611, "name" => "Baraya", "code" => "41078"],
		["id" => 612, "name" => "Campoalegre", "code" => "41132"],
		["id" => 613, "name" => "Colombia", "code" => "41206"],
		["id" => 614, "name" => "Elías", "code" => "41244"],
		["id" => 615, "name" => "Garzón", "code" => "41298"],
		["id" => 616, "name" => "Gigante", "code" => "41306"],
		["id" => 617, "name" => "Guadalupe", "code" => "41319"],
		["id" => 618, "name" => "Hobo", "code" => "41349"],
		["id" => 619, "name" => "Íquira", "code" => "41357"],
		["id" => 620, "name" => "Isnos", "code" => "41359"],
		["id" => 621, "name" => "La Argentina ", "code" => "41378"],
		["id" => 622, "name" => "La Plata ", "code" => "41396"],
		["id" => 623, "name" => "Nátaga", "code" => "41483"],
		["id" => 624, "name" => "Oporapa", "code" => "41503"],
		["id" => 625, "name" => "Paicol", "code" => "41518"],
		["id" => 626, "name" => "Palermo", "code" => "41524"],
		["id" => 627, "name" => "Palestina", "code" => "41530"],
		["id" => 628, "name" => "Pital", "code" => "41548"],
		["id" => 629, "name" => "Pitalito", "code" => "41551"],
		["id" => 630, "name" => "Rivera", "code" => "41615"],
		["id" => 631, "name" => "Saladoblanco", "code" => "41660"],
		["id" => 632, "name" => "San Agustín ", "code" => "41668"],
		["id" => 633, "name" => "Santa María ", "code" => "41676"],
		["id" => 634, "name" => "Suaza", "code" => "41770"],
		["id" => 635, "name" => "Tarqui", "code" => "41791"],
		["id" => 636, "name" => "Tesalia", "code" => "41797"],
		["id" => 637, "name" => "Tello", "code" => "41799"],
		["id" => 638, "name" => "Teruel", "code" => "41801"],
		["id" => 639, "name" => "Timaná", "code" => "41807"],
		["id" => 640, "name" => "Villavieja", "code" => "41872"],
		["id" => 641, "name" => "Yaguará", "code" => "41885"],
		["id" => 642, "name" => "Riohacha", "code" => "44001"],
		["id" => 643, "name" => "Albania", "code" => "44035"],
		["id" => 644, "name" => "Barrancas", "code" => "44078"],
		["id" => 645, "name" => "Dibulla", "code" => "44090"],
		["id" => 646, "name" => "Distracción", "code" => "44098"],
		["id" => 647, "name" => "El Molino ", "code" => "44110"],
		["id" => 648, "name" => "Fonseca", "code" => "44279"],
		["id" => 649, "name" => "Hatonuevo", "code" => "44378"],
		["id" => 650, "name" => "La Jagua Del Pilar", "code" => "44420"],
		["id" => 651, "name" => "Maicao", "code" => "44430"],
		["id" => 652, "name" => "Manaure", "code" => "44560"],
		["id" => 653, "name" => "San Juan Del Cesar", "code" => "44650"],
		["id" => 654, "name" => "Uribia", "code" => "44847"],
		["id" => 655, "name" => "Urumita", "code" => "44855"],
		["id" => 656, "name" => "Villanueva", "code" => "44874"],
		["id" => 657, "name" => "Santa Marta ", "code" => "47001"],
		["id" => 658, "name" => "Algarrobo", "code" => "47030"],
		["id" => 659, "name" => "Aracataca", "code" => "47053"],
		["id" => 660, "name" => "Ariguaní", "code" => "47058"],
		["id" => 661, "name" => "Cerro De San Antonio", "code" => "47161"],
		["id" => 662, "name" => "Chivolo", "code" => "47170"],
		["id" => 663, "name" => "Ciénaga", "code" => "47189"],
		["id" => 664, "name" => "Concordia", "code" => "47205"],
		["id" => 665, "name" => "El Banco ", "code" => "47245"],
		["id" => 666, "name" => "El Piñón ", "code" => "47258"],
		["id" => 667, "name" => "El Retén ", "code" => "47268"],
		["id" => 668, "name" => "Fundación", "code" => "47288"],
		["id" => 669, "name" => "Guamal", "code" => "47318"],
		["id" => 670, "name" => "Nueva Granada ", "code" => "47460"],
		["id" => 671, "name" => "Pedraza", "code" => "47541"],
		["id" => 672, "name" => "Pijiño Del Carmen", "code" => "47545"],
		["id" => 673, "name" => "Pivijay", "code" => "47551"],
		["id" => 674, "name" => "Plato", "code" => "47555"],
		["id" => 675, "name" => "Puebloviejo", "code" => "47570"],
		["id" => 676, "name" => "Remolino", "code" => "47605"],
		["id" => 677, "name" => "Sabanas De San Ángel", "code" => "47660"],
		["id" => 678, "name" => "Salamina", "code" => "47675"],
		[
			"id" => 679,
			"name" => "San Sebastián De Buenavista",
			"code" => "47692",
		],
		["id" => 680, "name" => "San Zenón ", "code" => "47703"],
		["id" => 681, "name" => "Santa Ana ", "code" => "47707"],
		["id" => 682, "name" => "Santa Bárbara De Pinto", "code" => "47720"],
		["id" => 683, "name" => "Sitionuevo", "code" => "47745"],
		["id" => 684, "name" => "Tenerife", "code" => "47798"],
		["id" => 685, "name" => "Zapayán", "code" => "47960"],
		["id" => 686, "name" => "Zona Bananera ", "code" => "47980"],
		["id" => 687, "name" => "Villavicencio", "code" => "50001"],
		["id" => 688, "name" => "Acacías", "code" => "50006"],
		["id" => 689, "name" => "Barranca De Upía", "code" => "50110"],
		["id" => 690, "name" => "Cabuyaro", "code" => "50124"],
		["id" => 691, "name" => "Castilla La Nueva", "code" => "50150"],
		["id" => 692, "name" => "Cubarral", "code" => "50223"],
		["id" => 693, "name" => "Cumaral", "code" => "50226"],
		["id" => 694, "name" => "El Calvario ", "code" => "50245"],
		["id" => 695, "name" => "El Castillo ", "code" => "50251"],
		["id" => 696, "name" => "El Dorado ", "code" => "50270"],
		["id" => 697, "name" => "Fuente De Oro", "code" => "50287"],
		["id" => 698, "name" => "Granada", "code" => "50313"],
		["id" => 699, "name" => "Guamal", "code" => "50318"],
		["id" => 700, "name" => "Mapiripán", "code" => "50325"],
		["id" => 701, "name" => "Mesetas", "code" => "50330"],
		["id" => 702, "name" => "La Macarena ", "code" => "50350"],
		["id" => 703, "name" => "Uribe", "code" => "50370"],
		["id" => 704, "name" => "Lejanías", "code" => "50400"],
		["id" => 705, "name" => "Puerto Concordia ", "code" => "50450"],
		["id" => 706, "name" => "Puerto Gaitán ", "code" => "50568"],
		["id" => 707, "name" => "Puerto López ", "code" => "50573"],
		["id" => 708, "name" => "Puerto Lleras ", "code" => "50577"],
		["id" => 709, "name" => "Puerto Rico ", "code" => "50590"],
		["id" => 710, "name" => "Restrepo", "code" => "50606"],
		["id" => 711, "name" => "San Carlos De Guaroa", "code" => "50680"],
		["id" => 712, "name" => "San Juan De Arama", "code" => "50683"],
		["id" => 713, "name" => "San Juanito ", "code" => "50686"],
		["id" => 714, "name" => "San Martín ", "code" => "50689"],
		["id" => 715, "name" => "Vistahermosa", "code" => "50711"],
		["id" => 716, "name" => "Pasto", "code" => "52001"],
		["id" => 717, "name" => "Albán", "code" => "52019"],
		["id" => 718, "name" => "Aldana", "code" => "52022"],
		["id" => 719, "name" => "Ancuyá", "code" => "52036"],
		["id" => 720, "name" => "Arboleda", "code" => "52051"],
		["id" => 721, "name" => "Barbacoas", "code" => "52079"],
		["id" => 722, "name" => "Belén", "code" => "52083"],
		["id" => 723, "name" => "Buesaco", "code" => "52110"],
		["id" => 724, "name" => "Colón", "code" => "52203"],
		["id" => 725, "name" => "Consacá", "code" => "52207"],
		["id" => 726, "name" => "Contadero", "code" => "52210"],
		["id" => 727, "name" => "Córdoba", "code" => "52215"],
		["id" => 728, "name" => "Cuaspúd", "code" => "52224"],
		["id" => 729, "name" => "Cumbal", "code" => "52227"],
		["id" => 730, "name" => "Cumbitara", "code" => "52233"],
		["id" => 731, "name" => "Chachagüí", "code" => "52240"],
		["id" => 732, "name" => "El Charco ", "code" => "52250"],
		["id" => 733, "name" => "El Peñol ", "code" => "52254"],
		["id" => 734, "name" => "El Rosario ", "code" => "52256"],
		["id" => 735, "name" => "El Tablón De Gómez", "code" => "52258"],
		["id" => 736, "name" => "El Tambo ", "code" => "52260"],
		["id" => 737, "name" => "Funes", "code" => "52287"],
		["id" => 738, "name" => "Guachucal", "code" => "52317"],
		["id" => 739, "name" => "Guaitarilla", "code" => "52320"],
		["id" => 740, "name" => "Gualmatán", "code" => "52323"],
		["id" => 741, "name" => "Iles", "code" => "52352"],
		["id" => 742, "name" => "Imués", "code" => "52354"],
		["id" => 743, "name" => "Ipiales", "code" => "52356"],
		["id" => 744, "name" => "La Cruz ", "code" => "52378"],
		["id" => 745, "name" => "La Florida ", "code" => "52381"],
		["id" => 746, "name" => "La Llanada ", "code" => "52385"],
		["id" => 747, "name" => "La Tola ", "code" => "52390"],
		["id" => 748, "name" => "La Unión ", "code" => "52399"],
		["id" => 749, "name" => "Leiva", "code" => "52405"],
		["id" => 750, "name" => "Linares", "code" => "52411"],
		["id" => 751, "name" => "Los Andes ", "code" => "52418"],
		["id" => 752, "name" => "Magüí", "code" => "52427"],
		["id" => 753, "name" => "Mallama", "code" => "52435"],
		["id" => 754, "name" => "Mosquera", "code" => "52473"],
		["id" => 755, "name" => "Nariño", "code" => "52480"],
		["id" => 756, "name" => "Olaya Herrera ", "code" => "52490"],
		["id" => 757, "name" => "Ospina", "code" => "52506"],
		["id" => 758, "name" => "Francisco Pizarro ", "code" => "52520"],
		["id" => 759, "name" => "Policarpa", "code" => "52540"],
		["id" => 760, "name" => "Potosí", "code" => "52560"],
		["id" => 761, "name" => "Providencia", "code" => "52565"],
		["id" => 762, "name" => "Puerres", "code" => "52573"],
		["id" => 763, "name" => "Pupiales", "code" => "52585"],
		["id" => 764, "name" => "Ricaurte", "code" => "52612"],
		["id" => 765, "name" => "Roberto Payán ", "code" => "52621"],
		["id" => 766, "name" => "Samaniego", "code" => "52678"],
		["id" => 767, "name" => "Sandoná", "code" => "52683"],
		["id" => 768, "name" => "San Bernardo ", "code" => "52685"],
		["id" => 769, "name" => "San Lorenzo ", "code" => "52687"],
		["id" => 770, "name" => "San Pablo ", "code" => "52693"],
		["id" => 771, "name" => "San Pedro De Cartago", "code" => "52694"],
		["id" => 772, "name" => "Santa Bárbara ", "code" => "52696"],
		["id" => 773, "name" => "Santacruz", "code" => "52699"],
		["id" => 774, "name" => "Sapuyes", "code" => "52720"],
		["id" => 775, "name" => "Taminango", "code" => "52786"],
		["id" => 776, "name" => "Tangua", "code" => "52788"],
		["id" => 777, "name" => "San Andrés De Tumaco", "code" => "52835"],
		["id" => 778, "name" => "Túquerres", "code" => "52838"],
		["id" => 779, "name" => "Yacuanquer", "code" => "52885"],
		["id" => 780, "name" => "San José De Cúcuta", "code" => "54001"],
		["id" => 781, "name" => "Ábrego", "code" => "54003"],
		["id" => 782, "name" => "Arboledas", "code" => "54051"],
		["id" => 783, "name" => "Bochalema", "code" => "54099"],
		["id" => 784, "name" => "Bucarasica", "code" => "54109"],
		["id" => 785, "name" => "Cácota", "code" => "54125"],
		["id" => 786, "name" => "Cáchira", "code" => "54128"],
		["id" => 787, "name" => "Chinácota", "code" => "54172"],
		["id" => 788, "name" => "Chitagá", "code" => "54174"],
		["id" => 789, "name" => "Convención", "code" => "54206"],
		["id" => 790, "name" => "Cucutilla", "code" => "54223"],
		["id" => 791, "name" => "Durania", "code" => "54239"],
		["id" => 792, "name" => "El Carmen ", "code" => "54245"],
		["id" => 793, "name" => "El Tarra ", "code" => "54250"],
		["id" => 794, "name" => "El Zulia ", "code" => "54261"],
		["id" => 795, "name" => "Gramalote", "code" => "54313"],
		["id" => 796, "name" => "Hacarí", "code" => "54344"],
		["id" => 797, "name" => "Herrán", "code" => "54347"],
		["id" => 798, "name" => "Labateca", "code" => "54377"],
		["id" => 799, "name" => "La Esperanza ", "code" => "54385"],
		["id" => 800, "name" => "La Playa ", "code" => "54398"],
		["id" => 801, "name" => "Los Patios ", "code" => "54405"],
		["id" => 802, "name" => "Lourdes", "code" => "54418"],
		["id" => 803, "name" => "Mutiscua", "code" => "54480"],
		["id" => 804, "name" => "Ocaña", "code" => "54498"],
		["id" => 805, "name" => "Pamplona", "code" => "54518"],
		["id" => 806, "name" => "Pamplonita", "code" => "54520"],
		["id" => 807, "name" => "Puerto Santander ", "code" => "54553"],
		["id" => 808, "name" => "Ragonvalia", "code" => "54599"],
		["id" => 809, "name" => "Salazar", "code" => "54660"],
		["id" => 810, "name" => "San Calixto ", "code" => "54670"],
		["id" => 811, "name" => "San Cayetano ", "code" => "54673"],
		["id" => 812, "name" => "Santiago", "code" => "54680"],
		["id" => 813, "name" => "Sardinata", "code" => "54720"],
		["id" => 814, "name" => "Silos", "code" => "54743"],
		["id" => 815, "name" => "Teorama", "code" => "54800"],
		["id" => 816, "name" => "Tibú", "code" => "54810"],
		["id" => 817, "name" => "Toledo", "code" => "54820"],
		["id" => 818, "name" => "Villa Caro ", "code" => "54871"],
		["id" => 819, "name" => "Villa Del Rosario", "code" => "54874"],
		["id" => 820, "name" => "Armenia", "code" => "63001"],
		["id" => 821, "name" => "Buenavista", "code" => "63111"],
		["id" => 822, "name" => "Calarcá", "code" => "63130"],
		["id" => 823, "name" => "Circasia", "code" => "63190"],
		["id" => 824, "name" => "Córdoba", "code" => "63212"],
		["id" => 825, "name" => "Filandia", "code" => "63272"],
		["id" => 826, "name" => "Génova", "code" => "63302"],
		["id" => 827, "name" => "La Tebaida ", "code" => "63401"],
		["id" => 828, "name" => "Montenegro", "code" => "63470"],
		["id" => 829, "name" => "Pijao", "code" => "63548"],
		["id" => 830, "name" => "Quimbaya", "code" => "63594"],
		["id" => 831, "name" => "Salento", "code" => "63690"],
		["id" => 832, "name" => "Pereira", "code" => "66001"],
		["id" => 833, "name" => "Apía", "code" => "66045"],
		["id" => 834, "name" => "Balboa", "code" => "66075"],
		["id" => 835, "name" => "Belén De Umbría", "code" => "66088"],
		["id" => 836, "name" => "Dosquebradas", "code" => "66170"],
		["id" => 837, "name" => "Guática", "code" => "66318"],
		["id" => 838, "name" => "La Celia ", "code" => "66383"],
		["id" => 839, "name" => "La Virginia ", "code" => "66400"],
		["id" => 840, "name" => "Marsella", "code" => "66440"],
		["id" => 841, "name" => "Mistrató", "code" => "66456"],
		["id" => 842, "name" => "Pueblo Rico ", "code" => "66572"],
		["id" => 843, "name" => "Quinchía", "code" => "66594"],
		["id" => 844, "name" => "Santa Rosa De Cabal", "code" => "66682"],
		["id" => 845, "name" => "Santuario", "code" => "66687"],
		["id" => 846, "name" => "Bucaramanga", "code" => "68001"],
		["id" => 847, "name" => "Aguada", "code" => "68013"],
		["id" => 848, "name" => "Albania", "code" => "68020"],
		["id" => 849, "name" => "Aratoca", "code" => "68051"],
		["id" => 850, "name" => "Barbosa", "code" => "68077"],
		["id" => 851, "name" => "Barichara", "code" => "68079"],
		["id" => 852, "name" => "Barrancabermeja", "code" => "68081"],
		["id" => 853, "name" => "Betulia", "code" => "68092"],
		["id" => 854, "name" => "Bolívar", "code" => "68101"],
		["id" => 855, "name" => "Cabrera", "code" => "68121"],
		["id" => 856, "name" => "California", "code" => "68132"],
		["id" => 857, "name" => "Capitanejo", "code" => "68147"],
		["id" => 858, "name" => "Carcasí", "code" => "68152"],
		["id" => 859, "name" => "Cepitá", "code" => "68160"],
		["id" => 860, "name" => "Cerrito", "code" => "68162"],
		["id" => 861, "name" => "Charalá", "code" => "68167"],
		["id" => 862, "name" => "Charta", "code" => "68169"],
		["id" => 863, "name" => "Chima", "code" => "68176"],
		["id" => 864, "name" => "Chipatá", "code" => "68179"],
		["id" => 865, "name" => "Cimitarra", "code" => "68190"],
		["id" => 866, "name" => "Concepción", "code" => "68207"],
		["id" => 867, "name" => "Confines", "code" => "68209"],
		["id" => 868, "name" => "Contratación", "code" => "68211"],
		["id" => 869, "name" => "Coromoro", "code" => "68217"],
		["id" => 870, "name" => "Curití", "code" => "68229"],
		["id" => 871, "name" => "El Carmen De Chucurí", "code" => "68235"],
		["id" => 872, "name" => "El Guacamayo ", "code" => "68245"],
		["id" => 873, "name" => "El Peñón ", "code" => "68250"],
		["id" => 874, "name" => "El Playón ", "code" => "68255"],
		["id" => 875, "name" => "Encino", "code" => "68264"],
		["id" => 876, "name" => "Enciso", "code" => "68266"],
		["id" => 877, "name" => "Florián", "code" => "68271"],
		["id" => 878, "name" => "Floridablanca", "code" => "68276"],
		["id" => 879, "name" => "Galán", "code" => "68296"],
		["id" => 880, "name" => "Gámbita", "code" => "68298"],
		["id" => 881, "name" => "Girón", "code" => "68307"],
		["id" => 882, "name" => "Guaca", "code" => "68318"],
		["id" => 883, "name" => "Guadalupe", "code" => "68320"],
		["id" => 884, "name" => "Guapotá", "code" => "68322"],
		["id" => 885, "name" => "Guavatá", "code" => "68324"],
		["id" => 886, "name" => "Güepsa", "code" => "68327"],
		["id" => 887, "name" => "Hato", "code" => "68344"],
		["id" => 888, "name" => "Jesús María ", "code" => "68368"],
		["id" => 889, "name" => "Jordán", "code" => "68370"],
		["id" => 890, "name" => "La Belleza ", "code" => "68377"],
		["id" => 891, "name" => "Landázuri", "code" => "68385"],
		["id" => 892, "name" => "La Paz ", "code" => "68397"],
		["id" => 893, "name" => "Lebrija", "code" => "68406"],
		["id" => 894, "name" => "Los Santos ", "code" => "68418"],
		["id" => 895, "name" => "Macaravita", "code" => "68425"],
		["id" => 896, "name" => "Málaga", "code" => "68432"],
		["id" => 897, "name" => "Matanza", "code" => "68444"],
		["id" => 898, "name" => "Mogotes", "code" => "68464"],
		["id" => 899, "name" => "Molagavita", "code" => "68468"],
		["id" => 900, "name" => "Ocamonte", "code" => "68498"],
		["id" => 901, "name" => "Oiba", "code" => "68500"],
		["id" => 902, "name" => "Onzaga", "code" => "68502"],
		["id" => 903, "name" => "Palmar", "code" => "68522"],
		["id" => 904, "name" => "Palmas Del Socorro", "code" => "68524"],
		["id" => 905, "name" => "Páramo", "code" => "68533"],
		["id" => 906, "name" => "Piedecuesta", "code" => "68547"],
		["id" => 907, "name" => "Pinchote", "code" => "68549"],
		["id" => 908, "name" => "Puente Nacional ", "code" => "68572"],
		["id" => 909, "name" => "Puerto Parra ", "code" => "68573"],
		["id" => 910, "name" => "Puerto Wilches ", "code" => "68575"],
		["id" => 911, "name" => "Rionegro", "code" => "68615"],
		["id" => 912, "name" => "Sabana De Torres", "code" => "68655"],
		["id" => 913, "name" => "San Andrés ", "code" => "68669"],
		["id" => 914, "name" => "San Benito ", "code" => "68673"],
		["id" => 915, "name" => "San Gil ", "code" => "68679"],
		["id" => 916, "name" => "San Joaquín ", "code" => "68682"],
		["id" => 917, "name" => "San José De Miranda", "code" => "68684"],
		["id" => 918, "name" => "San Miguel ", "code" => "68686"],
		["id" => 919, "name" => "San Vicente De Chucurí", "code" => "68689"],
		["id" => 920, "name" => "Santa Bárbara ", "code" => "68705"],
		["id" => 921, "name" => "Santa Helena Del Opón", "code" => "68720"],
		["id" => 922, "name" => "Simacota", "code" => "68745"],
		["id" => 923, "name" => "Socorro", "code" => "68755"],
		["id" => 924, "name" => "Suaita", "code" => "68770"],
		["id" => 925, "name" => "Sucre", "code" => "68773"],
		["id" => 926, "name" => "Suratá", "code" => "68780"],
		["id" => 927, "name" => "Tona", "code" => "68820"],
		["id" => 928, "name" => "Valle De San José", "code" => "68855"],
		["id" => 929, "name" => "Vélez", "code" => "68861"],
		["id" => 930, "name" => "Vetas", "code" => "68867"],
		["id" => 931, "name" => "Villanueva", "code" => "68872"],
		["id" => 932, "name" => "Zapatoca", "code" => "68895"],
		["id" => 933, "name" => "Sincelejo", "code" => "70001"],
		["id" => 934, "name" => "Buenavista", "code" => "70110"],
		["id" => 935, "name" => "Caimito", "code" => "70124"],
		["id" => 936, "name" => "Colosó", "code" => "70204"],
		["id" => 937, "name" => "Corozal", "code" => "70215"],
		["id" => 938, "name" => "Coveñas", "code" => "70221"],
		["id" => 939, "name" => "Chalán", "code" => "70230"],
		["id" => 940, "name" => "El Roble ", "code" => "70233"],
		["id" => 941, "name" => "Galeras", "code" => "70235"],
		["id" => 942, "name" => "Guaranda", "code" => "70265"],
		["id" => 943, "name" => "La Unión ", "code" => "70400"],
		["id" => 944, "name" => "Los Palmitos ", "code" => "70418"],
		["id" => 945, "name" => "Majagual", "code" => "70429"],
		["id" => 946, "name" => "Morroa", "code" => "70473"],
		["id" => 947, "name" => "Ovejas", "code" => "70508"],
		["id" => 948, "name" => "Palmito", "code" => "70523"],
		["id" => 949, "name" => "Sampués", "code" => "70670"],
		["id" => 950, "name" => "San Benito Abad", "code" => "70678"],
		["id" => 951, "name" => "San Juan De Betulia", "code" => "70702"],
		["id" => 952, "name" => "San Marcos ", "code" => "70708"],
		["id" => 953, "name" => "San Onofre ", "code" => "70713"],
		["id" => 954, "name" => "San Pedro ", "code" => "70717"],
		["id" => 955, "name" => "San Luis De Sincé", "code" => "70742"],
		["id" => 956, "name" => "Sucre", "code" => "70771"],
		["id" => 957, "name" => "Santiago De Tolú", "code" => "70820"],
		["id" => 958, "name" => "Tolú Viejo ", "code" => "70823"],
		["id" => 959, "name" => "Ibagué", "code" => "73001"],
		["id" => 960, "name" => "Alpujarra", "code" => "73024"],
		["id" => 961, "name" => "Alvarado", "code" => "73026"],
		["id" => 962, "name" => "Ambalema", "code" => "73030"],
		["id" => 963, "name" => "Anzoátegui", "code" => "73043"],
		["id" => 964, "name" => "Armero", "code" => "73055"],
		["id" => 965, "name" => "Ataco", "code" => "73067"],
		["id" => 966, "name" => "Cajamarca", "code" => "73124"],
		["id" => 967, "name" => "Carmen De Apicalá", "code" => "73148"],
		["id" => 968, "name" => "Casabianca", "code" => "73152"],
		["id" => 969, "name" => "Chaparral", "code" => "73168"],
		["id" => 970, "name" => "Coello", "code" => "73200"],
		["id" => 971, "name" => "Coyaima", "code" => "73217"],
		["id" => 972, "name" => "Cunday", "code" => "73226"],
		["id" => 973, "name" => "Dolores", "code" => "73236"],
		["id" => 974, "name" => "Espinal", "code" => "73268"],
		["id" => 975, "name" => "Falan", "code" => "73270"],
		["id" => 976, "name" => "Flandes", "code" => "73275"],
		["id" => 977, "name" => "Fresno", "code" => "73283"],
		["id" => 978, "name" => "Guamo", "code" => "73319"],
		["id" => 979, "name" => "Herveo", "code" => "73347"],
		["id" => 980, "name" => "Honda", "code" => "73349"],
		["id" => 981, "name" => "Icononzo", "code" => "73352"],
		["id" => 982, "name" => "Lérida", "code" => "73408"],
		["id" => 983, "name" => "Líbano", "code" => "73411"],
		[
			"id" => 984,
			"name" => "San Sebastián De Mariquita",
			"code" => "73443",
		],
		["id" => 985, "name" => "Melgar", "code" => "73449"],
		["id" => 986, "name" => "Murillo", "code" => "73461"],
		["id" => 987, "name" => "Natagaima", "code" => "73483"],
		["id" => 988, "name" => "Ortega", "code" => "73504"],
		["id" => 989, "name" => "Palocabildo", "code" => "73520"],
		["id" => 990, "name" => "Piedras", "code" => "73547"],
		["id" => 991, "name" => "Planadas", "code" => "73555"],
		["id" => 992, "name" => "Prado", "code" => "73563"],
		["id" => 993, "name" => "Purificación", "code" => "73585"],
		["id" => 994, "name" => "Rioblanco", "code" => "73616"],
		["id" => 995, "name" => "Roncesvalles", "code" => "73622"],
		["id" => 996, "name" => "Rovira", "code" => "73624"],
		["id" => 997, "name" => "Saldaña", "code" => "73671"],
		["id" => 998, "name" => "San Antonio ", "code" => "73675"],
		["id" => 999, "name" => "San Luis ", "code" => "73678"],
		["id" => 1000, "name" => "Santa Isabel ", "code" => "73686"],
		["id" => 1001, "name" => "Suárez", "code" => "73770"],
		["id" => 1002, "name" => "Valle De San Juan", "code" => "73854"],
		["id" => 1003, "name" => "Venadillo", "code" => "73861"],
		["id" => 1004, "name" => "Villahermosa", "code" => "73870"],
		["id" => 1005, "name" => "Villarrica", "code" => "73873"],
		["id" => 1006, "name" => "Cali", "code" => "76001"],
		["id" => 1007, "name" => "Alcalá", "code" => "76020"],
		["id" => 1008, "name" => "Andalucía", "code" => "76036"],
		["id" => 1009, "name" => "Ansermanuevo", "code" => "76041"],
		["id" => 1010, "name" => "Argelia", "code" => "76054"],
		["id" => 1011, "name" => "Bolívar", "code" => "76100"],
		["id" => 1012, "name" => "Buenaventura", "code" => "76109"],
		["id" => 1013, "name" => "Guadalajara De Buga", "code" => "76111"],
		["id" => 1014, "name" => "Bugalagrande", "code" => "76113"],
		["id" => 1015, "name" => "Caicedonia", "code" => "76122"],
		["id" => 1016, "name" => "Calima", "code" => "76126"],
		["id" => 1017, "name" => "Candelaria", "code" => "76130"],
		["id" => 1018, "name" => "Cartago", "code" => "76147"],
		["id" => 1019, "name" => "Dagua", "code" => "76233"],
		["id" => 1020, "name" => "El Águila ", "code" => "76243"],
		["id" => 1021, "name" => "El Cairo ", "code" => "76246"],
		["id" => 1022, "name" => "El Cerrito ", "code" => "76248"],
		["id" => 1023, "name" => "El Dovio ", "code" => "76250"],
		["id" => 1024, "name" => "Florida", "code" => "76275"],
		["id" => 1025, "name" => "Ginebra", "code" => "76306"],
		["id" => 1026, "name" => "Guacarí", "code" => "76318"],
		["id" => 1027, "name" => "Jamundí", "code" => "76364"],
		["id" => 1028, "name" => "La Cumbre ", "code" => "76377"],
		["id" => 1029, "name" => "La Unión ", "code" => "76400"],
		["id" => 1030, "name" => "La Victoria ", "code" => "76403"],
		["id" => 1031, "name" => "Obando", "code" => "76497"],
		["id" => 1032, "name" => "Palmira", "code" => "76520"],
		["id" => 1033, "name" => "Pradera", "code" => "76563"],
		["id" => 1034, "name" => "Restrepo", "code" => "76606"],
		["id" => 1035, "name" => "Riofrío", "code" => "76616"],
		["id" => 1036, "name" => "Roldanillo", "code" => "76622"],
		["id" => 1037, "name" => "San Pedro ", "code" => "76670"],
		["id" => 1038, "name" => "Sevilla", "code" => "76736"],
		["id" => 1039, "name" => "Toro", "code" => "76823"],
		["id" => 1040, "name" => "Trujillo", "code" => "76828"],
		["id" => 1041, "name" => "Tuluá", "code" => "76834"],
		["id" => 1042, "name" => "Ulloa", "code" => "76845"],
		["id" => 1043, "name" => "Versalles", "code" => "76863"],
		["id" => 1044, "name" => "Vijes", "code" => "76869"],
		["id" => 1045, "name" => "Yotoco", "code" => "76890"],
		["id" => 1046, "name" => "Yumbo", "code" => "76892"],
		["id" => 1047, "name" => "Zarzal", "code" => "76895"],
		["id" => 1048, "name" => "Arauca", "code" => "81001"],
		["id" => 1049, "name" => "Arauquita", "code" => "81065"],
		["id" => 1050, "name" => "Cravo Norte ", "code" => "81220"],
		["id" => 1051, "name" => "Fortul", "code" => "81300"],
		["id" => 1052, "name" => "Puerto Rondón ", "code" => "81591"],
		["id" => 1053, "name" => "Saravena", "code" => "81736"],
		["id" => 1054, "name" => "Tame", "code" => "81794"],
		["id" => 1055, "name" => "Yopal", "code" => "85001"],
		["id" => 1056, "name" => "Aguazul", "code" => "85010"],
		["id" => 1057, "name" => "Chámeza", "code" => "85015"],
		["id" => 1058, "name" => "Hato Corozal ", "code" => "85125"],
		["id" => 1059, "name" => "La Salina ", "code" => "85136"],
		["id" => 1060, "name" => "Maní", "code" => "85139"],
		["id" => 1061, "name" => "Monterrey", "code" => "85162"],
		["id" => 1062, "name" => "Nunchía", "code" => "85225"],
		["id" => 1063, "name" => "Orocué", "code" => "85230"],
		["id" => 1064, "name" => "Paz De Ariporo", "code" => "85250"],
		["id" => 1065, "name" => "Pore", "code" => "85263"],
		["id" => 1066, "name" => "Recetor", "code" => "85279"],
		["id" => 1067, "name" => "Sabanalarga", "code" => "85300"],
		["id" => 1068, "name" => "Sácama", "code" => "85315"],
		["id" => 1069, "name" => "San Luis De Palenque", "code" => "85325"],
		["id" => 1070, "name" => "Támara", "code" => "85400"],
		["id" => 1071, "name" => "Tauramena", "code" => "85410"],
		["id" => 1072, "name" => "Trinidad", "code" => "85430"],
		["id" => 1073, "name" => "Villanueva", "code" => "85440"],
		["id" => 1074, "name" => "Mocoa", "code" => "86001"],
		["id" => 1075, "name" => "Colón", "code" => "86219"],
		["id" => 1076, "name" => "Orito", "code" => "86320"],
		["id" => 1077, "name" => "Puerto Asís ", "code" => "86568"],
		["id" => 1078, "name" => "Puerto Caicedo ", "code" => "86569"],
		["id" => 1079, "name" => "Puerto Guzmán ", "code" => "86571"],
		["id" => 1080, "name" => "Puerto Leguízamo ", "code" => "86573"],
		["id" => 1081, "name" => "Sibundoy", "code" => "86749"],
		["id" => 1082, "name" => "San Francisco ", "code" => "86755"],
		["id" => 1083, "name" => "San Miguel ", "code" => "86757"],
		["id" => 1084, "name" => "Santiago", "code" => "86760"],
		["id" => 1085, "name" => "Valle Del Guamuez", "code" => "86865"],
		["id" => 1086, "name" => "Villagarzón", "code" => "86885"],
		["id" => 1087, "name" => "San Andrés ", "code" => "88001"],
		["id" => 1088, "name" => "Providencia", "code" => "88564"],
		["id" => 1089, "name" => "Leticia", "code" => "91001"],
		["id" => 1090, "name" => "El Encanto ", "code" => "91263"],
		["id" => 1091, "name" => "La Chorrera ", "code" => "91405"],
		["id" => 1092, "name" => "La Pedrera ", "code" => "91407"],
		["id" => 1093, "name" => "La Victoria ", "code" => "91430"],
		["id" => 1094, "name" => "Mirití - Paraná", "code" => "91460"],
		["id" => 1095, "name" => "Puerto Alegría ", "code" => "91530"],
		["id" => 1096, "name" => "Puerto Arica ", "code" => "91536"],
		["id" => 1097, "name" => "Puerto Nariño ", "code" => "91540"],
		["id" => 1098, "name" => "Puerto Santander ", "code" => "91669"],
		["id" => 1099, "name" => "Tarapacá", "code" => "91798"],
		["id" => 1100, "name" => "Inírida", "code" => "94001"],
		["id" => 1101, "name" => "Barranco Minas ", "code" => "94343"],
		["id" => 1102, "name" => "Mapiripana", "code" => "94663"],
		["id" => 1103, "name" => "San Felipe ", "code" => "94883"],
		["id" => 1104, "name" => "Puerto Colombia ", "code" => "94884"],
		["id" => 1105, "name" => "La Guadalupe ", "code" => "94885"],
		["id" => 1106, "name" => "Cacahual", "code" => "94886"],
		["id" => 1107, "name" => "Pana Pana ", "code" => "94887"],
		["id" => 1108, "name" => "Morichal", "code" => "94888"],
		["id" => 1109, "name" => "San José Del Guaviare", "code" => "95001"],
		["id" => 1110, "name" => "Calamar", "code" => "95015"],
		["id" => 1111, "name" => "El Retorno ", "code" => "95025"],
		["id" => 1112, "name" => "Miraflores", "code" => "95200"],
		["id" => 1113, "name" => "Mitú", "code" => "97001"],
		["id" => 1114, "name" => "Carurú", "code" => "97161"],
		["id" => 1115, "name" => "Pacoa", "code" => "97511"],
		["id" => 1116, "name" => "Taraira", "code" => "97666"],
		["id" => 1117, "name" => "Papunahua", "code" => "97777"],
		["id" => 1118, "name" => "Yavaraté", "code" => "97889"],
		["id" => 1119, "name" => "Puerto Carreño ", "code" => "99001"],
		["id" => 1120, "name" => "La Primavera ", "code" => "99524"],
		["id" => 1121, "name" => "Santa Rosalía ", "code" => "99624"],
		["id" => 1122, "name" => "Cumaribo", "code" => "99773"],
	];

	return $this->getValueFromArray($municipalities, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getTypeWorker($value, $key = "code") {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	$type_workers =  [
		[
			"id" => 1, 
			"name" => "Dependiente", 
			"code" => "01" 
		], 
		[
			"id" => 2, 
			"name" => "Servicio domestico", 
			"code" => "02" 
		], 
		[
			"id" => 3, 
			"name" => "Madre comunitaria", 
			"code" => "04" 
		], 
		[
			"id" => 4, 
			"name" => "Aprendices del Sena en etapa lectiva", 
			"code" => "12" 
		], 
		[
			"id" => 5, 
			"name" => "Funcionarios públicos sin tope máximo de ibc", 
			"code" => "18" 
		], 
		[
			"id" => 6, 
			"name" => "Aprendices del SENA en etapa productiva", 
			"code" => "19" 
		], 
		[
			"id" => 7, 
			"name" => "Estudiantes de postgrado en salud", 
			"code" => "21" 
		], 
		[
			"id" => 8, 
			"name" => "Profesor de establecimiento particular", 
			"code" => "22" 
		], 
		[
			"id" => 9, 
			"name" => "Estudiantes aportes solo riesgos laborales", 
			"code" => "23" 
		], 
		[
			"id" => 10, 
			"name" => "Dependiente entidades o universidades públicas con régimen especial en salud", 
			"code" => "30" 
		], 
		[
			"id" => 11, 
			"name" => "Cooperados o pre cooperativas de trabajo asociado", 
			"code" => "31" 
		], 
		[
			"id" => 12, 
			"name" => "Trabajador dependiente de entidad beneficiaria del sistema general de participaciones - aportes patronales", 
			"code" => "47" 
		], 
		[
			"id" => 13, 
			"name" => "Trabajador de tiempo parcial", 
			"code" => "51" 
		], 
		[
			"id" => 14, 
			"name" => "Pre pensionado de entidad en liquidación.", 
			"code" => "54" 
		], 
		[
			"id" => 15, 
			"name" => "Pre pensionado con aporte voluntario a salud", 
			"code" => "56" 
		], 
		[
			"id" => 16, 
			"name" => "Estudiantes de prácticas laborales en el sector público", 
			"code" => "58" 
		] 
	] ;

	return $this->getValueFromArray($type_workers, $key, $value);

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getValueFromArray($data, $key, $value) {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
  
	foreach ($data as $item) {
		if ($item[$key] === $value) {
			return $item;
		}
	}
	return null;

$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
function getAPICloudConfiguracion() {
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'on';
if (!isset($_SESSION['nit_emp'])) {$_SESSION['nit_emp'] = "";}
if (!isset($this->sc_temp_nit_emp)) {$this->sc_temp_nit_emp = (isset($_SESSION['nit_emp'])) ? $_SESSION['nit_emp'] : "";}
  
	 
      $nm_select = "
		SELECT 
			funcionalidades_extras 
		FROM 
			erp_principal.empresas 
		WHERE 
			NIT = '$this->sc_temp_nit_emp' AND 
			funcionalidades_extras IS NOT NULL
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_config = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_config[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_config = false;
          $this->ds_config_erro = $this->Db->ErrorMsg();
      } 
;
	
	if (empty($this->ds_config )) return [];
	
	$decode_data = json_decode($this->ds_config[0][0], true);
	
	$data = [];	
	
	if (!empty($decode_data["nel_env"])) {
		$data["nomina"] = [
			"type_environment_id" => $decode_data["nel_env"]["nel_env_type_environment_id"],
		  	"id" => $decode_data["nel_env"]["nel_env_id"],
		  	"pin" => $decode_data["nel_env"]["nel_env_pin"],
		  	"test_set_id" => $decode_data["nel_env"]["nel_env_test_set_id"],
		];
	}
	
	if (!empty($decode_data["pos_env"])) {
		$data["pos"] = [
			"type_environment_id" => $decode_data["pos_env"]["pos_env_type_environment_id"],
		  	"id" => $decode_data["pos_env"]["pos_env_id"],
		  	"pin" => $decode_data["pos_env"]["pos_env_pin"],
		  	"test_set_id" => $decode_data["pos_env"]["pos_env_test_set_id"],
		];
	}
	
	return $data;
if (isset($this->sc_temp_nit_emp)) {$_SESSION['nit_emp'] = $this->sc_temp_nit_emp;}
$_SESSION['scriptcase']['grid_resoluciones']['contr_erro'] = 'off';
}
}
?>

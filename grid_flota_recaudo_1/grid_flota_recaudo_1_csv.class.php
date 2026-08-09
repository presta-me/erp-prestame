<?php

class grid_flota_recaudo_1_csv
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;

   var $Arquivo;
   var $Tit_doc;
   var $Delim_dados;
   var $Delim_line;
   var $Delim_col;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
   }

   //---- 
   function monta_csv()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Csv_f);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
          $Temp = ob_get_clean();
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->monta_html();
      }
   }

   //----- 
   function inicializa_vars()
   {
     global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->Arquivo     = "sc_csv";
      $this->Arquivo    .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo    .= "_grid_flota_recaudo_1";
      $this->Arquivo    .= ".csv";
      $this->Tit_doc    = "grid_flota_recaudo_1.csv";
      $this->Delim_dados = "\"";
      $this->Delim_col   = ";";
      $this->Delim_line  = "\r\n";
   }

   //----- 
   function grava_arquivo()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['csv_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['csv_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['csv_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['csv_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_recaudo_1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_recaudo_1']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_recaudo_1']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Csv_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $csv_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id = $Busca_temp['id']; 
          $tmp_pos = strpos($this->id, "##@@");
          if ($tmp_pos !== false && !is_array($this->id))
          {
              $this->id = substr($this->id, 0, $tmp_pos);
          }
          $this->id_2 = $Busca_temp['id_input_2']; 
          $this->programacion = $Busca_temp['programacion']; 
          $tmp_pos = strpos($this->programacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->programacion))
          {
              $this->programacion = substr($this->programacion, 0, $tmp_pos);
          }
          $this->programacion_2 = $Busca_temp['programacion_input_2']; 
          $this->tarifa = $Busca_temp['tarifa']; 
          $tmp_pos = strpos($this->tarifa, "##@@");
          if ($tmp_pos !== false && !is_array($this->tarifa))
          {
              $this->tarifa = substr($this->tarifa, 0, $tmp_pos);
          }
          $this->tarifa_2 = $Busca_temp['tarifa_input_2']; 
          $this->concepto_des = $Busca_temp['concepto_des']; 
          $tmp_pos = strpos($this->concepto_des, "##@@");
          if ($tmp_pos !== false && !is_array($this->concepto_des))
          {
              $this->concepto_des = substr($this->concepto_des, 0, $tmp_pos);
          }
          $this->concepto_des_2 = $Busca_temp['concepto_des_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'on';
if (!isset($_SESSION['idmas'])) {$_SESSION['idmas'] = "";}
if (!isset($this->sc_temp_idmas)) {$this->sc_temp_idmas = (isset($_SESSION['idmas'])) ? $_SESSION['idmas'] : "";}
 ?>
<style>
#sc_fin_top {
vertical-align: middle;
display: inline-block;
background: #7AEE63;
text-shadow: none;
}

</style>
<?php
$this->nmgp_botoes["fin"] = "off";;
 
      $nm_select = "SELECT estado FROM flota_programacion_maestro id = $this->sc_temp_idmas'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Data = array();
      $this->data = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->Data[$y] [$x] = $rx->fields[$x];
                        $this->data[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Data = false;
          $this->Data_erro = $this->Db->ErrorMsg();
          $this->data = false;
          $this->data_erro = $this->Db->ErrorMsg();
      } 
;
if(($this->data[0][0]) == 2){
	$this->nmgp_botoes["fin"] = "off";;

}
if (isset($this->sc_temp_idmas)) {$_SESSION['idmas'] = $this->sc_temp_idmas;}
$_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->csv_registro = "";
         $this->NM_prim_col  = 0;
         $this->programacion_ = $rs->fields[0] ;  
         $this->tarifa = $rs->fields[1] ;  
         $this->tarifa =  str_replace(",", ".", $this->tarifa);
         $this->tarifa = (strpos(strtolower($this->tarifa), "e")) ? (float)$this->tarifa : $this->tarifa; 
         $this->tarifa = (string)$this->tarifa;
         $this->concepto_des = $rs->fields[2] ;  
         $this->concepto_des = (string)$this->concepto_des;
         $this->valor_des = $rs->fields[3] ;  
         $this->valor_des =  str_replace(",", ".", $this->valor_des);
         $this->valor_des = (strpos(strtolower($this->valor_des), "e")) ? (float)$this->valor_des : $this->valor_des; 
         $this->valor_des = (string)$this->valor_des;
         $this->valor_rec = $rs->fields[4] ;  
         $this->valor_rec =  str_replace(",", ".", $this->valor_rec);
         $this->valor_rec = (strpos(strtolower($this->valor_rec), "e")) ? (float)$this->valor_rec : $this->valor_rec; 
         $this->valor_rec = (string)$this->valor_rec;
         $this->extra_concepto = $rs->fields[5] ;  
         $this->extra_concepto = (string)$this->extra_concepto;
         $this->extra_valor = $rs->fields[6] ;  
         $this->extra_valor =  str_replace(",", ".", $this->extra_valor);
         $this->extra_valor = (strpos(strtolower($this->extra_valor), "e")) ? (float)$this->extra_valor : $this->extra_valor; 
         $this->extra_valor = (string)$this->extra_valor;
         $this->abono_concepto = $rs->fields[7] ;  
         $this->abono_concepto = (string)$this->abono_concepto;
         $this->abono_deuda = $rs->fields[8] ;  
         $this->abono_deuda =  str_replace(",", ".", $this->abono_deuda);
         $this->abono_deuda = (strpos(strtolower($this->abono_deuda), "e")) ? (float)$this->abono_deuda : $this->abono_deuda; 
         $this->abono_deuda = (string)$this->abono_deuda;
         $this->usuario = $rs->fields[9] ;  
         $this->id = $rs->fields[10] ;  
         $this->id = (string)$this->id;
         $this->programacion = $rs->fields[11] ;  
         $this->programacion = (string)$this->programacion;
         //----- lookup - concepto_des
         $this->look_concepto_des = $this->concepto_des; 
         $this->Lookup->lookup_concepto_des($this->look_concepto_des, $this->concepto_des) ; 
         $this->look_concepto_des = ($this->look_concepto_des == "&nbsp;") ? "" : $this->look_concepto_des; 
         //----- lookup - extra_concepto
         $this->look_extra_concepto = $this->extra_concepto; 
         $this->Lookup->lookup_extra_concepto($this->look_extra_concepto, $this->extra_concepto) ; 
         $this->look_extra_concepto = ($this->look_extra_concepto == "&nbsp;") ? "" : $this->look_extra_concepto; 
         //----- lookup - abono_concepto
         $this->look_abono_concepto = $this->abono_concepto; 
         $this->Lookup->lookup_abono_concepto($this->look_abono_concepto, $this->abono_concepto) ; 
         $this->look_abono_concepto = ($this->look_abono_concepto == "&nbsp;") ? "" : $this->look_abono_concepto; 
         //----- lookup - programacion
         $this->look_programacion = $this->programacion; 
         $this->Lookup->lookup_programacion($this->look_programacion) ; 
         $this->look_programacion = ($this->look_programacion == "&nbsp;") ? "" : $this->look_programacion; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'on';
 $this->valor_entregar =$this->tarifa -$this->valor_des ;

$this->valor_deuda =$this->valor_entregar -$this->valor_rec ;



$_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->csv_registro .= $this->Delim_line;
         fwrite($csv_f, $this->csv_registro);
         $rs->MoveNext();
      }
      fclose($csv_f);
      $rs->Close();
   }
   //----- programacion_
   function NM_export_programacion_()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->programacion_);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- tarifa
   function NM_export_tarifa()
   {
         nmgp_Form_Num_Val($this->tarifa, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->tarifa);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- concepto_des
   function NM_export_concepto_des()
   {
         nmgp_Form_Num_Val($this->look_concepto_des, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_concepto_des);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- valor_des
   function NM_export_valor_des()
   {
         nmgp_Form_Num_Val($this->valor_des, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->valor_des);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- valor_entregar
   function NM_export_valor_entregar()
   {
         nmgp_Form_Num_Val($this->valor_entregar, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "", "", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->valor_entregar);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- valor_rec
   function NM_export_valor_rec()
   {
         nmgp_Form_Num_Val($this->valor_rec, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->valor_rec);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- valor_deuda
   function NM_export_valor_deuda()
   {
         nmgp_Form_Num_Val($this->valor_deuda, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->valor_deuda);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- extra_concepto
   function NM_export_extra_concepto()
   {
         nmgp_Form_Num_Val($this->look_extra_concepto, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_extra_concepto);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- extra_valor
   function NM_export_extra_valor()
   {
         nmgp_Form_Num_Val($this->extra_valor, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->extra_valor);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- abono_concepto
   function NM_export_abono_concepto()
   {
         nmgp_Form_Num_Val($this->look_abono_concepto, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_abono_concepto);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- abono_deuda
   function NM_export_abono_deuda()
   {
         nmgp_Form_Num_Val($this->abono_deuda, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->abono_deuda);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- usuario
   function NM_export_usuario()
   {
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->usuario);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- id
   function NM_export_id()
   {
         nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->id);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
   }
   //----- programacion
   function NM_export_programacion()
   {
         nmgp_Form_Num_Val($this->look_programacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
      $col_sep = ($this->NM_prim_col > 0) ? $this->Delim_col : "";
      $conteudo = str_replace($this->Delim_dados, $this->Delim_dados . $this->Delim_dados, $this->look_programacion);
      $this->csv_registro .= $col_sep . $this->Delim_dados . $conteudo . $this->Delim_dados;
      $this->NM_prim_col++;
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['csv_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['csv_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - Recaudo :: CSV</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT">
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?>" GMT">
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0">
 <META http-equiv="Pragma" content="no-cache">
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">CSV</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_flota_recaudo_1_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_flota_recaudo_1"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
</FORM> 
</BODY>
</HTML>
<?php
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
}

?>

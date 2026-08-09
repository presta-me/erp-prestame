<?php

class flota_grid_io_caja_total
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;

   var $nm_data;

   //----- 
   function __construct($sc_page)
   {
      $this->sc_page = $sc_page;
      $this->nm_data = new nm_data("es");
      if (isset($_SESSION['sc_session'][$this->sc_page]['flota_grid_io_caja']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['flota_grid_io_caja']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_caja = $Busca_temp['id_caja']; 
          $tmp_pos = strpos($this->id_caja, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_caja))
          {
              $this->id_caja = substr($this->id_caja, 0, $tmp_pos);
          }
          $id_caja_2 = $Busca_temp['id_caja_input_2']; 
          $this->id_caja_2 = $Busca_temp['id_caja_input_2']; 
          $this->fecha = $Busca_temp['fecha']; 
          $tmp_pos = strpos($this->fecha, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha))
          {
              $this->fecha = substr($this->fecha, 0, $tmp_pos);
          }
          $fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->fecha_2 = $Busca_temp['fecha_input_2']; 
          $this->centro_costo = $Busca_temp['centro_costo']; 
          $tmp_pos = strpos($this->centro_costo, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro_costo))
          {
              $this->centro_costo = substr($this->centro_costo, 0, $tmp_pos);
          }
          $centro_costo_2 = $Busca_temp['centro_costo_input_2']; 
          $this->centro_costo_2 = $Busca_temp['centro_costo_input_2']; 
          $this->tercero = $Busca_temp['tercero']; 
          $tmp_pos = strpos($this->tercero, "##@@");
          if ($tmp_pos !== false && !is_array($this->tercero))
          {
              $this->tercero = substr($this->tercero, 0, $tmp_pos);
          }
          $tercero_2 = $Busca_temp['tercero_input_2']; 
          $this->tercero_2 = $Busca_temp['tercero_input_2']; 
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $centro_costo, $tercero;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['where_pesq']; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['flota_grid_io_caja']['contr_total_geral'] = "OK";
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
function eliminar_basura()
{
$_SESSION['scriptcase']['flota_grid_io_caja']['contr_erro'] = 'on';
  
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from io_caja where tercero = 0 and id_caja > 0"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from io_caja where tercero = 0 and id_caja > 0"; 
      }
      else
      { 
          $nm_select = "select * from io_caja where tercero = 0 and id_caja > 0"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_datos = array();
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
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[14] = str_replace(',', '.', $rx->fields[14]);
                 $rx->fields[15] = str_replace(',', '.', $rx->fields[15]);
                 $rx->fields[16] = str_replace(',', '.', $rx->fields[16]);
                 $rx->fields[17] = str_replace(',', '.', $rx->fields[17]);
                 $rx->fields[18] = str_replace(',', '.', $rx->fields[18]);
                 $rx->fields[19] = str_replace(',', '.', $rx->fields[19]);
                 $rx->fields[20] = str_replace(',', '.', $rx->fields[20]);
                 $rx->fields[21] = str_replace(',', '.', $rx->fields[21]);
                 $rx->fields[22] = str_replace(',', '.', $rx->fields[22]);
                 $rx->fields[24] = str_replace(',', '.', $rx->fields[24]);
                 $rx->fields[26] = str_replace(',', '.', $rx->fields[26]);
                 $rx->fields[27] = str_replace(',', '.', $rx->fields[27]);
                 $rx->fields[28] = str_replace(',', '.', $rx->fields[28]);
                 $rx->fields[29] = str_replace(',', '.', $rx->fields[29]);
                 $rx->fields[30] = str_replace(',', '.', $rx->fields[30]);
                 $rx->fields[31] = str_replace(',', '.', $rx->fields[31]);
                 $rx->fields[32] = str_replace(',', '.', $rx->fields[32]);
                 $rx->fields[33] = str_replace(',', '.', $rx->fields[33]);
                 $rx->fields[34] = str_replace(',', '.', $rx->fields[34]);
                 $rx->fields[35] = str_replace(',', '.', $rx->fields[35]);
                 $rx->fields[36] = str_replace(',', '.', $rx->fields[36]);
                 $rx->fields[37] = str_replace(',', '.', $rx->fields[37]);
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
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[14] = (strpos(strtolower($rx->fields[14]), "e")) ? (float)$rx->fields[14] : $rx->fields[14];
                 $rx->fields[14] = (string)$rx->fields[14];
                 $rx->fields[15] = (strpos(strtolower($rx->fields[15]), "e")) ? (float)$rx->fields[15] : $rx->fields[15];
                 $rx->fields[15] = (string)$rx->fields[15];
                 $rx->fields[16] = (strpos(strtolower($rx->fields[16]), "e")) ? (float)$rx->fields[16] : $rx->fields[16];
                 $rx->fields[16] = (string)$rx->fields[16];
                 $rx->fields[17] = (strpos(strtolower($rx->fields[17]), "e")) ? (float)$rx->fields[17] : $rx->fields[17];
                 $rx->fields[17] = (string)$rx->fields[17];
                 $rx->fields[18] = (strpos(strtolower($rx->fields[18]), "e")) ? (float)$rx->fields[18] : $rx->fields[18];
                 $rx->fields[18] = (string)$rx->fields[18];
                 $rx->fields[19] = (strpos(strtolower($rx->fields[19]), "e")) ? (float)$rx->fields[19] : $rx->fields[19];
                 $rx->fields[19] = (string)$rx->fields[19];
                 $rx->fields[20] = (strpos(strtolower($rx->fields[20]), "e")) ? (float)$rx->fields[20] : $rx->fields[20];
                 $rx->fields[20] = (string)$rx->fields[20];
                 $rx->fields[21] = (strpos(strtolower($rx->fields[21]), "e")) ? (float)$rx->fields[21] : $rx->fields[21];
                 $rx->fields[21] = (string)$rx->fields[21];
                 $rx->fields[22] = (strpos(strtolower($rx->fields[22]), "e")) ? (float)$rx->fields[22] : $rx->fields[22];
                 $rx->fields[22] = (string)$rx->fields[22];
                 $rx->fields[24] = (strpos(strtolower($rx->fields[24]), "e")) ? (float)$rx->fields[24] : $rx->fields[24];
                 $rx->fields[24] = (string)$rx->fields[24];
                 $rx->fields[26] = (strpos(strtolower($rx->fields[26]), "e")) ? (float)$rx->fields[26] : $rx->fields[26];
                 $rx->fields[26] = (string)$rx->fields[26];
                 $rx->fields[27] = (strpos(strtolower($rx->fields[27]), "e")) ? (float)$rx->fields[27] : $rx->fields[27];
                 $rx->fields[27] = (string)$rx->fields[27];
                 $rx->fields[28] = (strpos(strtolower($rx->fields[28]), "e")) ? (float)$rx->fields[28] : $rx->fields[28];
                 $rx->fields[28] = (string)$rx->fields[28];
                 $rx->fields[29] = (strpos(strtolower($rx->fields[29]), "e")) ? (float)$rx->fields[29] : $rx->fields[29];
                 $rx->fields[29] = (string)$rx->fields[29];
                 $rx->fields[30] = (strpos(strtolower($rx->fields[30]), "e")) ? (float)$rx->fields[30] : $rx->fields[30];
                 $rx->fields[30] = (string)$rx->fields[30];
                 $rx->fields[31] = (strpos(strtolower($rx->fields[31]), "e")) ? (float)$rx->fields[31] : $rx->fields[31];
                 $rx->fields[31] = (string)$rx->fields[31];
                 $rx->fields[32] = (strpos(strtolower($rx->fields[32]), "e")) ? (float)$rx->fields[32] : $rx->fields[32];
                 $rx->fields[32] = (string)$rx->fields[32];
                 $rx->fields[33] = (strpos(strtolower($rx->fields[33]), "e")) ? (float)$rx->fields[33] : $rx->fields[33];
                 $rx->fields[33] = (string)$rx->fields[33];
                 $rx->fields[34] = (strpos(strtolower($rx->fields[34]), "e")) ? (float)$rx->fields[34] : $rx->fields[34];
                 $rx->fields[34] = (string)$rx->fields[34];
                 $rx->fields[35] = (strpos(strtolower($rx->fields[35]), "e")) ? (float)$rx->fields[35] : $rx->fields[35];
                 $rx->fields[35] = (string)$rx->fields[35];
                 $rx->fields[36] = (strpos(strtolower($rx->fields[36]), "e")) ? (float)$rx->fields[36] : $rx->fields[36];
                 $rx->fields[36] = (string)$rx->fields[36];
                 $rx->fields[37] = (strpos(strtolower($rx->fields[37]), "e")) ? (float)$rx->fields[37] : $rx->fields[37];
                 $rx->fields[37] = (string)$rx->fields[37];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_datos[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_datos = false;
          $this->ds_datos_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_datos1 )){
	foreach($ds_datos1  as $caja){
		$id_cajas = $caja[0];
		
     $nm_select = "DELETE FROM io_caja WHERE id_caja=$id_cajas"; 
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
		
     $nm_select = "DELETE FROM io_caja_detalle WHERE id_caja=".$id_cajas; 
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
		
     $nm_select = "DELETE FROM io_caja_pagos WHERE id_caja=".$id_cajas; 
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

 
      $nm_select = "select I.id_caja FROM io_caja as I WHERE ( (select count(*) FROM io_caja_detalle as C WHERE C.id_caja = I.id_caja) = 0 and (SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo=I.prefijo and id_formulario=9) = 19)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_datos = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_datos[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_datos = false;
          $this->ds_datos_erro = $this->Db->ErrorMsg();
      } 
;

	
if(!empty($ds_datos2 )){
	foreach($ds_datos2  as $caja){
		$id_cajas2 = $caja[0];
		
     $nm_select = "DELETE FROM io_caja WHERE id_caja=$id_cajas2"; 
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
		
     $nm_select = "DELETE FROM io_caja_detalle WHERE id_caja=".$id_cajas2; 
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
		
     $nm_select = "DELETE FROM io_caja_pagos WHERE id_caja=".$id_cajas2; 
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

 
      $nm_select = "select I.id_caja FROM io_caja as I WHERE ( (select count(*) FROM io_caja_pagos as C WHERE C.id_caja = I.id_caja) = 0 and (SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo=I.prefijo and id_formulario=9) != 19 )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_datos = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_datos[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_datos = false;
          $this->ds_datos_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($ds_datos3 )){
	foreach($ds_datos3  as $caja){
		$id_cajas3 = $caja[0];
		
     $nm_select = "DELETE FROM io_caja WHERE id_caja=$id_cajas3"; 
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
		
     $nm_select = "DELETE FROM io_caja_detalle WHERE id_caja=".$id_cajas3; 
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
		
     $nm_select = "DELETE FROM io_caja_pagos WHERE id_caja=".$id_cajas3; 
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
$_SESSION['scriptcase']['flota_grid_io_caja']['contr_erro'] = 'off';
}
}

?>

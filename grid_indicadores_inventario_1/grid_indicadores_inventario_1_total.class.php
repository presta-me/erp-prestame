<?php

class grid_indicadores_inventario_1_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_indicadores_inventario_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_indicadores_inventario_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->sede = $Busca_temp['sede']; 
          $tmp_pos = strpos($this->sede, "##@@");
          if ($tmp_pos !== false && !is_array($this->sede))
          {
              $this->sede = substr($this->sede, 0, $tmp_pos);
          }
          $this->periodo = $Busca_temp['periodo']; 
          $tmp_pos = strpos($this->periodo, "##@@");
          if ($tmp_pos !== false && !is_array($this->periodo))
          {
              $this->periodo = substr($this->periodo, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $sede;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*), sum(neto_ene), sum(neto_feb), sum(mar), sum(neto_abr), sum(neto_may), sum(neto_jun), sum(neto_jul), sum(neto_ago), sum(neto_sep), sum(neto_oct), sum(neto_nov), sum(neto_dic) from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*), sum(neto_ene), sum(neto_feb), sum(mar), sum(neto_abr), sum(neto_may), sum(neto_jun), sum(neto_jul), sum(neto_ago), sum(neto_sep), sum(neto_oct), sum(neto_nov), sum(neto_dic) from (SELECT      p.sede,     (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='01' and centro_costo=p.sede and  tipo_contabilidad=1) as neto_ene,       (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='02' and centro_costo=p.sede and tipo_contabilidad=1) as neto_feb,        (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='03' and centro_costo=p.sede and tipo_contabilidad=1) as mar,      (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='04' and centro_costo=p.sede and tipo_contabilidad=1) as neto_abr,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='05' and centro_costo=p.sede and tipo_contabilidad=1) as neto_may,   (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='06' and centro_costo=p.sede and tipo_contabilidad=1) neto_jun,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='07' and centro_costo=p.sede and tipo_contabilidad=1) neto_jul,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='08' and centro_costo=p.sede and tipo_contabilidad=1) neto_ago,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='09' and centro_costo=p.sede and tipo_contabilidad=1) neto_sep,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='10' and centro_costo=p.sede and tipo_contabilidad=1) neto_oct,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='11' and centro_costo=p.sede and tipo_contabilidad=1) neto_nov,  (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and month(fecha)='12' and centro_costo=p.sede and tipo_contabilidad=1) as neto_dic,      p.periodo, p.valor_meta,          (SELECT (coalesce(sum(cantidad*valor_un),0)) FROM existencia_x_cc WHERE year(fecha)=p.periodo and centro_costo=p.sede and tipo_contabilidad=1) as neto      FROM indicadores_inventario p  WHERE 1 ) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->fields[1] = str_replace(",", ".", $rt->fields[1]);
      $rt->fields[1] = (string)$rt->fields[1]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][2] = $rt->fields[1]; 
      $rt->fields[2] = str_replace(",", ".", $rt->fields[2]);
      $rt->fields[2] = (string)$rt->fields[2]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][3] = $rt->fields[2]; 
      $rt->fields[3] = str_replace(",", ".", $rt->fields[3]);
      $rt->fields[3] = (string)$rt->fields[3]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][4] = $rt->fields[3]; 
      $rt->fields[4] = str_replace(",", ".", $rt->fields[4]);
      $rt->fields[4] = (string)$rt->fields[4]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][5] = $rt->fields[4]; 
      $rt->fields[5] = str_replace(",", ".", $rt->fields[5]);
      $rt->fields[5] = (string)$rt->fields[5]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][6] = $rt->fields[5]; 
      $rt->fields[6] = str_replace(",", ".", $rt->fields[6]);
      $rt->fields[6] = (string)$rt->fields[6]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][7] = $rt->fields[6]; 
      $rt->fields[7] = str_replace(",", ".", $rt->fields[7]);
      $rt->fields[7] = (string)$rt->fields[7]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][8] = $rt->fields[7]; 
      $rt->fields[8] = str_replace(",", ".", $rt->fields[8]);
      $rt->fields[8] = (string)$rt->fields[8]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][9] = $rt->fields[8]; 
      $rt->fields[9] = str_replace(",", ".", $rt->fields[9]);
      $rt->fields[9] = (string)$rt->fields[9]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][10] = $rt->fields[9]; 
      $rt->fields[10] = str_replace(",", ".", $rt->fields[10]);
      $rt->fields[10] = (string)$rt->fields[10]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][11] = $rt->fields[10]; 
      $rt->fields[11] = str_replace(",", ".", $rt->fields[11]);
      $rt->fields[11] = (string)$rt->fields[11]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][12] = $rt->fields[11]; 
      $rt->fields[12] = str_replace(",", ".", $rt->fields[12]);
      $rt->fields[12] = (string)$rt->fields[12]; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['tot_geral'][13] = $rt->fields[12]; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_indicadores_inventario_1']['contr_total_geral'] = "OK";
   } 

   function Ajust_statistic($comando)
   {
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_vfp) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_odbc))
      {
          $comando = str_replace(array('count(distinct ','varp(','stdevp(','variance(','stddev('), array('sum(','sum(','sum(','sum(','sum('), $comando);
      }
      if ($this->Ini->nm_tp_variance == "P")
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          { 
              $comando = str_replace(array('count(distinct ','varp(','stdevp('), array('count(','var(','stdev('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite) && $this->Ini->sqlite_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) && $this->Ini->Ibase_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          {
                  $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_pop(','stddev_pop('), $comando);
          }
      }
      if ($this->Ini->nm_tp_variance == "A")
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          { 
              $comando = str_replace(array('count(distinct ','varp(','stdevp('), array('count(','var(','stdev('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite) && $this->Ini->sqlite_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) && $this->Ini->Ibase_version == "old")
          {
              $comando = str_replace(array('variance(','stddev('), array('sum(','sum('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          {
                  $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $comando = str_replace(array('varp(','stdevp('), array('var(','stdev('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $comando = str_replace('stddev(', 'stdev(', $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $comando = str_replace(array('variance(','stddev('), array('variance_samp(','stddev_samp('), $comando);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          {
              $comando = str_replace(array('variance(','stddev('), array('var_samp(','stddev_samp('), $comando);
          }
      }
      return $comando;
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
}

?>

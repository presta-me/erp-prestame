<?php

class grid_resumen_balance_prueba_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['grid_resumen_balance_prueba']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['grid_resumen_balance_prueba']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_resumen_balance_prueba']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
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
function mov_asientos($numcaracter, $num_menor)
{
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insql'])) {$_SESSION['insql'] = "";}
if (!isset($this->sc_temp_insql)) {$this->sc_temp_insql = (isset($_SESSION['insql'])) ? $_SESSION['insql'] : "";}
         
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro']='off';


if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp =='')

	{

if(strlen($this->cuenta )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 tipo_puc=1 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;
	
		$resul_deb3=$this->ds4[0][0];
		$resul_cre3=$this->ds4[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
		else
			{
				$this->debito2 =$this->ds4[0][0];
				$this->credito2 =$this->ds4[0][1];
			}
	}
	
	}

if($this->sc_temp_glo_complemento !=1)
	{

if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp =='')
	{

if(strlen($cuentapuc )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;
	
		$resul_deb3=$this->ds4[0][0];
		$resul_cre3=$this->ds4[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
		else
			{
				$this->debito2 =$this->ds4[0][0];
				$this->credito2 =$this->ds4[0][1];
			}
	}
	
	}
	}
else
	{
	
	if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp !='')
	{

if(strlen($this->cuenta )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;
	
		$resul_deb3=$this->ds4[0][0];
		$resul_cre3=$this->ds4[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
		else
			{
				$this->debito2 =$this->ds4[0][0];
				$this->credito2 =$this->ds4[0][1];
			}
	}
	
	}
	
	
	
	
	}
	



if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
	{

if(strlen($this->cuenta )==$numcaracter)
	{
		
		if($num_menor==11)
			$num_menor1=9;
		else
			$num_menor1=$num_menor;
			
		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor1 and tipo_puc=1 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;
	
	if($this->sc_temp_glo_complemento !=1)
		{
				 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
				where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 					tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}
	else{
		
				 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
				where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= 11 and 					tipo_puc=8 and anulacion=0 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		
		}
	
	
	
		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];
	
		

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
		else
			{
				$this->debito2 =$resul_deb3;
				$this->credito2 =$resul_cre3;
			}
	}
	
}
if (isset($this->sc_temp_insql)) {$_SESSION['insql'] = $this->sc_temp_insql;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'off';
}
function movimiento_aux()
{
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insql'])) {$_SESSION['insql'] = "";}
if (!isset($this->sc_temp_insql)) {$this->sc_temp_insql = (isset($_SESSION['insql'])) ? $_SESSION['insql'] : "";}
         
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro']='off';

if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp =='')


	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' 
and anulacion=0 and tipo_puc=1 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsm = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsm[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsm = false;
          $this->dsm_erro = $this->Db->ErrorMsg();
      } 
;
	

if($resul_deb==0 and  $resul_cre==0)
	{
		$this->debito2 =0;
		$this->credito2 =0;
	}
else
	{
		$this->debito2 =$this->dsm[0][0];
		$this->credito2 =$this->dsm[0][1];
	}
}


if($this->sc_temp_glo_complemento !=1)
	{

if($this->sc_temp_tipobalance==2  and $this->cuenta_cmp =='')
	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and anulacion=0 and tipo_puc=8 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsm = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsm[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsm = false;
          $this->dsm_erro = $this->Db->ErrorMsg();
      } 
;

$resul_deb=$this->dsm[0][0];
$resul_cre=$this->dsm[0][1];

if($resul_deb==0 and  $resul_cre==0)
	{
		$this->debito2 =0;
		$this->credito2 =0;
	}
else
	{
		$this->debito2 =$this->dsm[0][0];
		$this->credito2 =$this->dsm[0][1];
	}
}
}
else
	{
	
		if($this->sc_temp_tipobalance==2  and $this->cuenta_cmp  !='')
	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where 
SUBSTRING(cuenta, 3, 9) = SUBSTRING('$this->cuenta', 1, 9)  and anulacion=0 and tipo_puc=8 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsm = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsm[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsm = false;
          $this->dsm_erro = $this->Db->ErrorMsg();
      } 
;

$resul_deb=$this->dsm[0][0];
$resul_cre=$this->dsm[0][1];

if($resul_deb==0 and  $resul_cre==0)
	{
		$this->debito2 =0;
		$this->credito2 =0;
	}
else
	{
		$this->debito2 =$this->dsm[0][0];
		$this->credito2 =$this->dsm[0][1];
	}
}
	
	}



if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
	{



		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and anulacion=0 and tipo_puc=1 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;
	
	if($this->sc_temp_glo_complemento !=1)
		{	
	
			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where 
								cuenta='$this->cuenta' and anulacion=0 and tipo_puc=8 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}
	else
		{
			 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where 
								SUBSTRING(cuenta,3, 9)='$this->cuenta' and anulacion=0 and tipo_puc=8 and fecha_asiento $this->sc_temp_insql"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		
		}
	
	
	
	
	
		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];
	
		

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debito2 =0;
				$this->credito2 =0;
			}
		else
			{
				$this->debito2 =$resul_deb3;
				$this->credito2 =$resul_cre3;
			}
	
	
	}
if (isset($this->sc_temp_insql)) {$_SESSION['insql'] = $this->sc_temp_insql;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'off';
}
function saldos($numcaracter, $num_menor)
{
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insqlf'])) {$_SESSION['insqlf'] = "";}
if (!isset($this->sc_temp_insqlf)) {$this->sc_temp_insqlf = (isset($_SESSION['insqlf'])) ? $_SESSION['insqlf'] : "";}
         
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro']='off';

if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp =='')


	{


if(strlen($this->cuenta )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and tipo_puc=1  and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds3[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds3 = false;
          $this->ds3_erro = $this->Db->ErrorMsg();
      } 
;
	
	
		$resul_deb3=$this->ds3[0][0];
		$resul_cre3=$this->ds3[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	}

if($this->sc_temp_glo_complemento !=1)
	{

if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp =='')
	{


if(strlen($this->cuenta )==$numcaracter)
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=8 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds3[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds3 = false;
          $this->ds3_erro = $this->Db->ErrorMsg();
      } 
;
	
		$resul_deb3=$this->ds3[0][0];
		$resul_cre3=$this->ds3[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	}

}
else
	{
	
		if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp !='')
	{


if(strlen($this->cuenta )==$numcaracter)
	{


	 
      $nm_select = "SELECT ((select COALESCE(sum(debito),0) as deb 
from asientos where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=1 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf) - 
(select COALESCE(sum(debito),0) as deb 
from asientos where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and tipo_puc=8 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf)) AS debi,

((select COALESCE(sum(credito),0) as cre 
from asientos where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 			tipo_puc=1 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf) - (select COALESCE(sum(credito),0) as cre 
from asientos where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and tipo_puc=8 and anulacion=0 and  fecha_asiento < $this->sc_temp_insqlf)) as credi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds3[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds3 = false;
          $this->ds3_erro = $this->Db->ErrorMsg();
      } 
;
	
		$resul_deb3=$this->ds3[0][0];
		$resul_cre3=$this->ds3[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	}

	
	}



if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
	{

if(strlen($this->cuenta )==$numcaracter)
	{
	
	if($num_menor==11)
			$num_menor1=9;
		else
			$num_menor1=$num_menor;

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor1 and 		 		 tipo_puc=1 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;
	
	if($this->sc_temp_glo_complemento !=1)
		{
	
	     
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 1, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= $num_menor and 		 		 tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}
	else
		{
		
		  
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos
		where SUBSTRING(cuenta, 3, $numcaracter) = SUBSTRING('$this->cuenta', 1, $numcaracter) and LENGTH (cuenta)= 11 and 		 		 tipo_puc=8 and anulacion=0 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		
		}
	
	
		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];
	
		

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}
	}
	
	}
if (isset($this->sc_temp_insqlf)) {$_SESSION['insqlf'] = $this->sc_temp_insqlf;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'off';
}
function saldos_aux()
{
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_complemento'])) {$_SESSION['glo_complemento'] = "";}
if (!isset($this->sc_temp_glo_complemento)) {$this->sc_temp_glo_complemento = (isset($_SESSION['glo_complemento'])) ? $_SESSION['glo_complemento'] : "";}
if (!isset($_SESSION['tipobalance'])) {$_SESSION['tipobalance'] = "";}
if (!isset($this->sc_temp_tipobalance)) {$this->sc_temp_tipobalance = (isset($_SESSION['tipobalance'])) ? $_SESSION['tipobalance'] : "";}
if (!isset($_SESSION['insqlf'])) {$_SESSION['insqlf'] = "";}
if (!isset($this->sc_temp_insqlf)) {$this->sc_temp_insqlf = (isset($_SESSION['insqlf'])) ? $_SESSION['insqlf'] : "";}
         
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro']='off';


if($this->sc_temp_tipobalance==1 and $this->cuenta_cmp =='')
	{

 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta = '$this->cuenta' and anulacion=0 and tipo_puc=1 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsaux = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsaux[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsaux = false;
          $this->dsaux_erro = $this->Db->ErrorMsg();
      } 
;
	
		$resul_deb3=$this->dsaux[0][0];
		$resul_cre3=$this->dsaux[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}

}

if($this->sc_temp_glo_complemento !=1)
	{

if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp =='')
	{

	
 
      $nm_select = "SELECT ((select COALESCE(sum(debito),0) as deb 
from asientos where cuenta =$this->cuenta   and  anulacion=0 and tipo_puc=1 and fecha_asiento < $this->sc_temp_insqlf) - 
(select COALESCE(sum(debito),0) as deb 
from asientos where cuenta =$this->cuenta   and  anulacion=0 and  tipo_puc=8 and fecha_asiento < $this->sc_temp_insqlf)) AS debi,

((select COALESCE(sum(credito),0) as cre 
from asientos where cuenta =$this->cuenta   and  anulacion=0 and tipo_puc=1 and fecha_asiento < $this->sc_temp_insqlf) - (select COALESCE(sum(credito),0) as cre 
from asientos where cuenta =$this->cuenta   and anulacion=0 and  tipo_puc=8 and fecha_asiento < $this->sc_temp_insqlf)) as credi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsaux = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsaux[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsaux = false;
          $this->dsaux_erro = $this->Db->ErrorMsg();
      } 
;
	
	
		$resul_deb3=$this->dsaux[0][0];
		$resul_cre3=$this->dsaux[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}

}

}

else
	{
	
	if($this->sc_temp_tipobalance==2 and $this->cuenta_cmp !='')
	{


	 
      $nm_select = "SELECT ((select COALESCE(sum(debito),0) as deb 
from asientos where cuenta =$this->cuenta   and anulacion=0 and  tipo_puc=1 and fecha_asiento < $this->sc_temp_insqlf) - 
(select COALESCE(sum(debito),0) as deb 
from asientos where SUBSTRING(cuenta, 3, 9) = SUBSTRING('$this->cuenta', 1, 9) and  anulacion=0 and tipo_puc=8 and fecha_asiento < $this->sc_temp_insqlf)) AS debi,

((select COALESCE(sum(credito),0) as cre 
from asientos where cuenta =$this->cuenta   and anulacion=0 and  tipo_puc=1 and fecha_asiento < $this->sc_temp_insqlf) - (select COALESCE(sum(credito),0) as cre 
from asientos where SUBSTRING(cuenta, 3, 9) = SUBSTRING('$this->cuenta', 1, 9) and anulacion=0 and  tipo_puc=8 and fecha_asiento < $this->sc_temp_insqlf)) as credi"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsaux = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsaux[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsaux = false;
          $this->dsaux_erro = $this->Db->ErrorMsg();
      } 
;
		
		$resul_deb3=$this->dsaux[0][0];
		$resul_cre3=$this->dsaux[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}

}

	
	}




if($this->sc_temp_tipobalance==3 and $this->cuenta_cmp  =='')
	{

		 
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' and anulacion=0 and tipo_puc=1 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_col = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_col[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_col = false;
          $this->ds_col_erro = $this->Db->ErrorMsg();
      } 
;
	
	if($this->sc_temp_glo_complemento !=1)
		{	
	     
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where cuenta ='$this->cuenta' 		and anulacion=0 and tipo_puc=8 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}
	else
		{
		  
      $nm_select = "select COALESCE(sum(debito),0) as deb, COALESCE(sum(credito),0) as cre from asientos where  
		 SUBSTRING(cuenta,3, 9) ='$this->cuenta' and anulacion=0 and tipo_puc=8 and fecha_asiento < $this->sc_temp_insqlf"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nif = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_nif[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nif = false;
          $this->ds_nif_erro = $this->Db->ErrorMsg();
      } 
;
		}

		$resul_deb3=$this->ds_col[0][0]+$this->ds_nif[0][0];
		$resul_cre3=$this->ds_col[0][1]+$this->ds_nif[0][1];

		if($resul_deb3==0 and  $resul_cre3==0)
			{
				$this->debitosaldo =0;
				$this->creditosaldo =0;
			}
		else{
				if($resul_deb3>$resul_cre3)
					{
						$this->debitosaldo =$resul_deb3-$resul_cre3;
						$this->creditosaldo =0;
					}
				if($resul_cre3>$resul_deb3)
					{
						$this->debitosaldo =0;
						$this->creditosaldo =$resul_cre3-$resul_deb3;
					}
			}

}
if (isset($this->sc_temp_insqlf)) {$_SESSION['insqlf'] = $this->sc_temp_insqlf;}
if (isset($this->sc_temp_tipobalance)) {$_SESSION['tipobalance'] = $this->sc_temp_tipobalance;}
if (isset($this->sc_temp_glo_complemento)) {$_SESSION['glo_complemento'] = $this->sc_temp_glo_complemento;}
$_SESSION['scriptcase']['grid_resumen_balance_prueba']['contr_erro'] = 'off';
}
}

?>

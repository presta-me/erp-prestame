<?php
class grid_promociones_lookup
{
//  
   function lookup_tipo_venta(&$tipo_venta) 
   {
      $conteudo = "" ; 
      if ($tipo_venta == "1")
      { 
          $conteudo = "CONTADO Y CREDITO";
      } 
      if ($tipo_venta == "5")
      { 
          $conteudo = "SOLO CONTADO";
      } 
      if ($tipo_venta == "6")
      { 
          $conteudo = "SOLO CREDITO";
      } 
      if (!empty($conteudo)) 
      { 
          $tipo_venta = $conteudo; 
      } 
   }  
//  
   function lookup_tip_promo(&$tip_promo) 
   {
      $conteudo = "" ; 
      if ($tip_promo == "1")
      { 
          $conteudo = "PORCENTAJE";
      } 
      if ($tip_promo == "2")
      { 
          $conteudo = "OBSEQUIO (COBRO DE IVA)";
      } 
      if ($tip_promo == "3")
      { 
          $conteudo = "OBSEQUIO";
      } 
      if ($tip_promo == "7")
      { 
          $conteudo = "2x1";
      } 
      if ($tip_promo == "4")
      { 
          $conteudo = "MENOR AL COSTO";
      } 
      if ($tip_promo == "5")
      { 
          $conteudo = "PUNTOS FIDELIZACION";
      } 
      if ($tip_promo == "6")
      { 
          $conteudo = "FIDELIZACIÓN PRODUCTOS";
      } 
      if ($tip_promo == "8")
      { 
          $conteudo = "VENTAS CRUZADAS";
      } 
      if (!empty($conteudo)) 
      { 
          $tip_promo = $conteudo; 
      } 
   }  
//  
   function lookup_estado(&$estado) 
   {
      $conteudo = "" ; 
      if ($estado == "0")
      { 
          $conteudo = "NO.";
      } 
      if ($estado == "1")
      { 
          $conteudo = "SI.";
      } 
      if (!empty($conteudo)) 
      { 
          $estado = $conteudo; 
      } 
   }  
//  
   function lookup_tipo_promocion(&$conteudo) 
   {   
      static $save_conteudo = "" ; 
      static $save_conteudo1 = "" ; 
      $tst_cache = $conteudo; 
      if ($tst_cache === $save_conteudo && $conteudo != "&nbsp;") 
      { 
          $conteudo = $save_conteudo1 ; 
          return ; 
      } 
      $save_conteudo = $tst_cache ; 
      $nm_comando = "select id, nombre from nom_lista_precios_art order by nombre" ; 
      $conteudo = "" ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rx = $this->Db->Execute($nm_comando)) 
      { 
          if (isset($rx->fields[0]))  
          { 
              $rx->fields[0] = str_replace(',', '.', $rx->fields[0]); 
              $conteudo = trim($rx->fields[0]); 
          } 
          $save_conteudo1 = $conteudo ; 
          $rx->Close(); 
      } 
      elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit; 
      } 
      if ($conteudo === "") 
      { 
          $conteudo = "&nbsp;";
          $save_conteudo1 = $conteudo ; 
      } 
   }  
}
?>

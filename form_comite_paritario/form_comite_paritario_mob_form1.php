<div id="form_comite_paritario_mob_form1" style='<?php echo ($this->tabCssClass["form_comite_paritario_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acta']))
    {
        $this->nm_new_label['acta'] = "Acta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acta = $this->acta;
   $sStyleHidden_acta = '';
   if (isset($this->nmgp_cmp_hidden['acta']) && $this->nmgp_cmp_hidden['acta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acta']);
       $sStyleHidden_acta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acta = 'display: none;';
   $sStyleReadInp_acta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acta']) && $this->nmgp_cmp_readonly['acta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acta']);
       $sStyleReadLab_acta = '';
       $sStyleReadInp_acta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acta']) && $this->nmgp_cmp_hidden['acta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acta" value="<?php echo $this->form_encode_input($acta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acta_line" id="hidden_field_data_acta" style="<?php echo $sStyleHidden_acta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acta_line" style="vertical-align: top;padding: 0px"><span id="id_read_on_acta" style="<?php echo $sStyleReadLab_acta; ?>"><?php echo $this->form_encode_input($this->acta); ?></span><span id="id_read_off_acta" style="<?php echo $sStyleReadInp_acta; ?>"><textarea id="acta" name="acta" cols="50" rows="10" class="mceEditor_acta" style="width: 100%; height:500px;"><?php echo $this->form_encode_input($this->acta); ?></textarea>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>

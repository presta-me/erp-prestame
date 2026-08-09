<div id="form_inmuebles_mob_form1" style='<?php echo ($this->tabCssClass["form_inmuebles_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_inmuebles']))
           {
               $this->nmgp_cmp_readonly['id_inmuebles'] = 'on';
           }
?>
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>FOTOGRAFIAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fotos']))
    {
        $this->nm_new_label['fotos'] = "fotos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fotos = $this->fotos;
   $sStyleHidden_fotos = '';
   if (isset($this->nmgp_cmp_hidden['fotos']) && $this->nmgp_cmp_hidden['fotos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fotos']);
       $sStyleHidden_fotos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fotos = 'display: none;';
   $sStyleReadInp_fotos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fotos']) && $this->nmgp_cmp_readonly['fotos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fotos']);
       $sStyleReadLab_fotos = '';
       $sStyleReadInp_fotos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fotos']) && $this->nmgp_cmp_hidden['fotos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fotos" value="<?php echo $this->form_encode_input($fotos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fotos_line" id="hidden_field_data_fotos" style="<?php echo $sStyleHidden_fotos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fotos_line" style="vertical-align: top;padding: 0px"><span id="id_sc_mucontrol_fotos">
<span class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_add_files'] ?></span>
 <input type="file" title="<?php echo $this->Ini->Nm_lang['lang_add_files'] ?>" name="fotos[]" id="id_sc_field_fotos" multiple  />
</span>
<span title="<?php echo $this->Ini->Nm_lang['lang_start_upload'] ?>" class="btn btn-primary start fileinput-button-padding scButton_default scButtonMultiUploadSend" id="id_sc_submit_fotos">
 <span><?php echo $this->Ini->Nm_lang['lang_start_upload'] ?></span>
</span>
</span>
<br style="clear: both" />
<div id="id_sc_upload_done_fotos">
<?php
if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_fotos) && '' != $this->ul_info_fotos)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_fotos);
    foreach ($aTmpUploads as $i => $aTmpUploadInfo)
    {
        $aTmpUploadParts = explode('@sci@', $aTmpUploadInfo);
?>
<table id='id_sc_fileok_fotos_<?php echo $i + 1; ?>' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_fotos' style='padding: 1px 5px 1px 2px; white-space: nowrap'><?php echo $aTmpUploadParts[1]; ?>&nbsp;<a href='javascript:scJQMultiUploadCancel_fotos("<?php echo $i + 1; ?>")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table></div>
<?php
    }
}
?>
</div>
<div id="id_sc_upload_todo_fotos"></div>
<div id="id_sc_dragdrop_fotos" class="scFormDataDragNDrop"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragimg'] ?></div>
<input type="hidden" name="ul_info_fotos" />
<div id="id_img_loader_fotos" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_fotos" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /><div id="id_sc_loaded_fotos"><?php if (isset($this->NM_ajax_info['fldList']['fotos']['mulHtml'])) { echo $this->NM_ajax_info['fldList']['fotos']['mulHtml']; } ?></div>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fotos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fotos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>

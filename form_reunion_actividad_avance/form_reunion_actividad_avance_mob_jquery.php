
function scJQGeneralAdd() {
  scLoadScInput('input:text.sc-js-input');
  scLoadScInput('input:password.sc-js-input');
  scLoadScInput('input:checkbox.sc-js-input');
  scLoadScInput('input:radio.sc-js-input');
  scLoadScInput('select.sc-js-input');
  scLoadScInput('textarea.sc-js-input');

} // scJQGeneralAdd

function scFocusField(sField) {
  var $oField = $('#id_sc_field_' + sField);

  if (0 == $oField.length) {
    $oField = $('input[name=' + sField + ']');
  }

  if (0 == $oField.length && document.F1.elements[sField]) {
    $oField = $(document.F1.elements[sField]);
  }

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'observacion':
      case 'id_avance':
      case 'id_actividad':
      case 'porcentaje':
      case 'porc_act':
        sc_exib_ocult_pag('form_reunion_actividad_avance_mob_form0');
        break;
      case 'avance_doc':
        sc_exib_ocult_pag('form_reunion_actividad_avance_mob_form1');
        break;
      case 'avance_img':
        sc_exib_ocult_pag('form_reunion_actividad_avance_mob_form2');
        break;
    }
  }

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
    }
  }
  else {
    setTimeout(function() { scSetFocusOnField($oField); }, 500);
  }
} // scFocusField

function scSetFocusOnField($oField) {
  if ($oField.length > 0 && $oField[0].offsetHeight > 0 && $oField[0].offsetWidth > 0 && !$oField[0].disabled) {
    $oField[0].focus();
    return true;
  }
  return false;
} // scSetFocusOnField

function scEventControl_init(iSeqRow) {
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_avance" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_actividad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["porc_act" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["avance_doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["avance_img" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_avance" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_avance" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_actividad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_actividad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porc_act" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porc_act" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["avance_doc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["avance_doc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["avance_img" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["avance_img" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val()) {
          scEventControl_data[sFieldName]["change"] = false;
        }
  }
} // scEventControl_onBlur

function scEventControl_onChange(sFieldName) {
  scEventControl_data[sFieldName]["change"] = false;
} // scEventControl_onChange

function scEventControl_onAutocomp(sFieldName) {
  scEventControl_data[sFieldName]["autocomp"] = false;
} // scEventControl_onChange

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_id_avance' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_id_avance_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_reunion_actividad_avance_id_avance_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_actividad' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_id_actividad_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_reunion_actividad_avance_id_actividad_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_reunion_actividad_avance_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_porcentaje_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_reunion_actividad_avance_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_avance_doc' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_avance_doc_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_reunion_actividad_avance_avance_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_avance_img' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_avance_img_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_reunion_actividad_avance_avance_img_onfocus(this, iSeqRow) });
  $('#id_sc_field_porc_act' + iSeqRow).bind('blur', function() { sc_form_reunion_actividad_avance_porc_act_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_reunion_actividad_avance_porc_act_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_reunion_actividad_avance_id_avance_onblur(oThis, iSeqRow) {
  do_ajax_form_reunion_actividad_avance_mob_validate_id_avance();
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_id_avance_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_reunion_actividad_avance_id_actividad_onblur(oThis, iSeqRow) {
  do_ajax_form_reunion_actividad_avance_mob_validate_id_actividad();
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_id_actividad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_reunion_actividad_avance_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_reunion_actividad_avance_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_reunion_actividad_avance_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_form_reunion_actividad_avance_mob_validate_porcentaje();
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_reunion_actividad_avance_avance_doc_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_avance_doc_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_reunion_actividad_avance_avance_img_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_avance_img_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_reunion_actividad_avance_porc_act_onblur(oThis, iSeqRow) {
  do_ajax_form_reunion_actividad_avance_mob_validate_porc_act();
  scCssBlur(oThis);
}

function sc_form_reunion_actividad_avance_porc_act_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_reunion_actividad_avance_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(41);
                }
        }
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_avance" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_avance" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_reunion_actividad_avance_mob_validate_fecha_avance(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_avance']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_avance_doc) && '' != $this->ul_info_avance_doc)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_avance_doc);
?>
var scUploadCount_avance_doc = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_avance_doc = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_avance_doc = 0;
var scUploadQueue_avance_doc = new Array();
<?php
}

?>
<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_avance_img) && '' != $this->ul_info_avance_img)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_avance_img);
?>
var scUploadCount_avance_img = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_avance_img = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_avance_img = 0;
var scUploadQueue_avance_img = new Array();
<?php
}

?>
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_avance_doc" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_reunion_actividad_avance_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_avance_doc" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'avance_doc'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_avance_doc" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_avance_doc" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_avance_doc' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("avance_doc");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_avance_doc" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_avance_doc" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $loader = $("#id_img_loader_avance_doc" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_avance_doc" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_avance_doc" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_avance_doc" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_avance_doc" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_avance_doc++;
        scUploadQueue_avance_doc.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_avance_doc);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_avance_doc_" + scUploadCount_avance_doc + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_avance_doc' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_avance_doc(" + scUploadCount_avance_doc + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("avance_doc");
    }
  });

  $("#id_sc_field_avance_img" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_reunion_actividad_avance_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_avance_img" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'avance_img'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_avance_img" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_avance_img" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_avance_img' style='padding: 1px 5px 1px 2px'>" + file.name + "</td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("avance_img");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_avance_img" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_avance_img" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $loader = $("#id_img_loader_avance_img" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_avance_img" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_avance_img" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_avance_img" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_avance_img" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_avance_img++;
        scUploadQueue_avance_img.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_avance_img);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_avance_img_" + scUploadCount_avance_img + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_avance_img' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_avance_img(" + scUploadCount_avance_img + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("avance_img");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_avance_doc() {
  var i, $delItems = $(".id_mu_chkbx_avance_doc:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_avance_doc++;
    scUploadQueue_avance_doc.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_avance_doc);
  }
  return scUploadQueue_avance_doc.join("@scl@");
} // scJQMultiUploadPrepare_avance_doc

function scJQMultiUploadCancel_avance_doc(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_avance_doc.length; i++) {
    ulInfo = scUploadQueue_avance_doc[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_avance_doc.splice(i, 1);
      $("#id_sc_fileok_avance_doc_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_avance_doc

function scJQMultiUploadPrepare_avance_img() {
  var i, $delItems = $(".id_mu_chkbx_avance_img:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_avance_img++;
    scUploadQueue_avance_img.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_avance_img);
  }
  return scUploadQueue_avance_img.join("@scl@");
} // scJQMultiUploadPrepare_avance_img

function scJQMultiUploadCancel_avance_img(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_avance_img.length; i++) {
    ulInfo = scUploadQueue_avance_img[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_avance_img.splice(i, 1);
      $("#id_sc_fileok_avance_img_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_avance_img


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
} // scJQElementsAdd


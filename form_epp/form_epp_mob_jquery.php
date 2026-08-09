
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
      case 'usuario_recibe':
      case 'usuario_entrega':
      case 'detalle_epp':
        sc_exib_ocult_pag('form_epp_mob_form0');
        break;
      case 'evidencia':
        sc_exib_ocult_pag('form_epp_mob_form1');
        break;
      case 'documento':
        sc_exib_ocult_pag('form_epp_mob_form2');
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
  scEventControl_data["usuario_recibe" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["usuario_entrega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalle_epp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["evidencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["documento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["usuario_recibe" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_recibe" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_entrega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_entrega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_epp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_epp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_recibe" + iSeqRow]["autocomp"]) {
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
  $('#id_sc_field_usuario_entrega' + iSeqRow).bind('blur', function() { sc_form_epp_usuario_entrega_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_epp_usuario_entrega_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_recibe' + iSeqRow).bind('blur', function() { sc_form_epp_usuario_recibe_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_epp_usuario_recibe_onfocus(this, iSeqRow) });
  $('#id_sc_field_evidencia' + iSeqRow).bind('blur', function() { sc_form_epp_evidencia_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_epp_evidencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('blur', function() { sc_form_epp_documento_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_epp_documento_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_epp' + iSeqRow).bind('blur', function() { sc_form_epp_detalle_epp_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_epp_detalle_epp_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_epp_usuario_entrega_onblur(oThis, iSeqRow) {
  do_ajax_form_epp_mob_validate_usuario_entrega();
  scCssBlur(oThis);
}

function sc_form_epp_usuario_entrega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_epp_usuario_recibe_onblur(oThis, iSeqRow) {
  do_ajax_form_epp_mob_validate_usuario_recibe();
  scCssBlur(oThis);
}

function sc_form_epp_usuario_recibe_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_epp_evidencia_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_epp_evidencia_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_epp_documento_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_epp_documento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_epp_detalle_epp_onblur(oThis, iSeqRow) {
  do_ajax_form_epp_mob_validate_detalle_epp();
  scCssBlur(oThis);
}

function sc_form_epp_detalle_epp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_epp_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(20);
                }
        }
}
function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_evidencia" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_epp_mob_ul_save.php",
    dropZone: $("#hidden_field_data_evidencia" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'evidencia'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_evidencia" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_evidencia" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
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
        $("#id_img_loader_evidencia" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_evidencia" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_evidencia" + iSeqRow).val("");
      $("#id_sc_field_evidencia_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_evidencia_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_evidencia = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_evidencia) ? "none" : "";
      $("#id_ajax_img_evidencia" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_evidencia" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_evidencia) {
        document.F1.temp_out_evidencia.value = var_ajax_img_thumb;
        document.F1.temp_out1_evidencia.value = var_ajax_img_evidencia;
      }
      else if (document.F1.temp_out_evidencia) {
        document.F1.temp_out_evidencia.value = var_ajax_img_evidencia;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_evidencia" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_evidencia" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_evidencia" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_evidencia" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_documento" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_epp_mob_ul_save.php",
    dropZone: $("#hidden_field_data_documento" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'documento'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_documento" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_documento" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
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
        $("#id_img_loader_documento" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_documento" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_documento" + iSeqRow).val("");
      $("#id_sc_field_documento_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_documento_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_documento" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_documento" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_documento" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_documento" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd


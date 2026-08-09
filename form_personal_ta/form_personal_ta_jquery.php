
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
  scEventControl_data["id_empleado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nombre_completo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sc_field_0_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["certificado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["seg_soc_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_personal_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_empleado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_empleado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_completo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_completo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sc_field_0_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sc_field_0_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["certificado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["certificado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seg_soc_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seg_soc_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_personal_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_personal_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_empleado_" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_active_all() {
  for (var i = 1; i < iAjaxNewLine; i++) {
    if (scEventControl_active(i)) {
      return true;
    }
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_empleado_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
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
  $('#id_sc_field_id_personal_' + iSeqRow).bind('blur', function() { sc_form_personal_ta_id_personal__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_personal_ta_id_personal__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_personal_ta_id_personal__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_empleado_' + iSeqRow).bind('blur', function() { sc_form_personal_ta_id_empleado__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_personal_ta_id_empleado__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_personal_ta_id_empleado__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_completo_' + iSeqRow).bind('blur', function() { sc_form_personal_ta_nombre_completo__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_personal_ta_nombre_completo__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_personal_ta_nombre_completo__onfocus(this, iSeqRow) });
  $('#id_sc_field_certificado_' + iSeqRow).bind('blur', function() { sc_form_personal_ta_certificado__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_personal_ta_certificado__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_personal_ta_certificado__onfocus(this, iSeqRow) });
  $('#id_sc_field_sc_field_0_' + iSeqRow).bind('blur', function() { sc_form_personal_ta_sc_field_0__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_personal_ta_sc_field_0__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_personal_ta_sc_field_0__onfocus(this, iSeqRow) });
  $('#id_sc_field_seg_soc_' + iSeqRow).bind('blur', function() { sc_form_personal_ta_seg_soc__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_personal_ta_seg_soc__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_personal_ta_seg_soc__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_personal_ta_id_personal__onblur(oThis, iSeqRow) {
  do_ajax_form_personal_ta_validate_id_personal_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_personal_ta_id_personal__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_personal_ta_id_personal__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_personal_ta_id_empleado__onblur(oThis, iSeqRow) {
  do_ajax_form_personal_ta_validate_id_empleado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_personal_ta_id_empleado__onchange(oThis, iSeqRow) {
  do_ajax_form_personal_ta_event_id_empleado__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_personal_ta_id_empleado__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_personal_ta_nombre_completo__onblur(oThis, iSeqRow) {
  do_ajax_form_personal_ta_validate_nombre_completo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_personal_ta_nombre_completo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_personal_ta_nombre_completo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_personal_ta_certificado__onblur(oThis, iSeqRow) {
  do_ajax_form_personal_ta_validate_certificado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_personal_ta_certificado__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_personal_ta_certificado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_personal_ta_sc_field_0__onblur(oThis, iSeqRow) {
  do_ajax_form_personal_ta_validate_sc_field_0_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_personal_ta_sc_field_0__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_personal_ta_sc_field_0__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_personal_ta_seg_soc__onblur(oThis, iSeqRow) {
  do_ajax_form_personal_ta_validate_seg_soc_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_personal_ta_seg_soc__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_personal_ta_seg_soc__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_personal_ta_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(24);
                }
        }
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd


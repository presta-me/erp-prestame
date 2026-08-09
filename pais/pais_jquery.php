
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
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["iso_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["name_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["printable_name_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["iso3_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["numcode_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iso_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iso_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["name_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["name_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["printable_name_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["printable_name_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iso3_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iso3_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numcode_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numcode_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_pais_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_pais_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_pais_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_iso_' + iSeqRow).bind('blur', function() { sc_pais_iso__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_pais_iso__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_pais_iso__onfocus(this, iSeqRow) });
  $('#id_sc_field_name_' + iSeqRow).bind('blur', function() { sc_pais_name__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_pais_name__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_pais_name__onfocus(this, iSeqRow) });
  $('#id_sc_field_printable_name_' + iSeqRow).bind('blur', function() { sc_pais_printable_name__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_pais_printable_name__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_pais_printable_name__onfocus(this, iSeqRow) });
  $('#id_sc_field_iso3_' + iSeqRow).bind('blur', function() { sc_pais_iso3__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_pais_iso3__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_pais_iso3__onfocus(this, iSeqRow) });
  $('#id_sc_field_numcode_' + iSeqRow).bind('blur', function() { sc_pais_numcode__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_pais_numcode__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_pais_numcode__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_pais_id__onblur(oThis, iSeqRow) {
  do_ajax_pais_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_pais_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_pais_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_pais_iso__onblur(oThis, iSeqRow) {
  do_ajax_pais_validate_iso_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_pais_iso__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_pais_iso__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_pais_name__onblur(oThis, iSeqRow) {
  do_ajax_pais_validate_name_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_pais_name__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_pais_name__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_pais_printable_name__onblur(oThis, iSeqRow) {
  do_ajax_pais_validate_printable_name_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_pais_printable_name__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_pais_printable_name__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_pais_iso3__onblur(oThis, iSeqRow) {
  do_ajax_pais_validate_iso3_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_pais_iso3__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_pais_iso3__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_pais_numcode__onblur(oThis, iSeqRow) {
  do_ajax_pais_validate_numcode_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_pais_numcode__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_pais_numcode__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_pais_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(12);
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


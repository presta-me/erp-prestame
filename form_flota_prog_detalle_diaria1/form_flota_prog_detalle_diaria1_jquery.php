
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
  scEventControl_data["id_maestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["vehiculo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["turno_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["conductor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_maestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_maestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["turno_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["turno_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conductor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conductor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["conductor_" + iSeqRow]["autocomp"]) {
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
  if ("turno_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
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
  $('#id_sc_field_id_maestro_' + iSeqRow).bind('blur', function() { sc_form_flota_prog_detalle_diaria1_id_maestro__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_flota_prog_detalle_diaria1_id_maestro__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_prog_detalle_diaria1_id_maestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_vehiculo_' + iSeqRow).bind('blur', function() { sc_form_flota_prog_detalle_diaria1_vehiculo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_flota_prog_detalle_diaria1_vehiculo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_prog_detalle_diaria1_vehiculo__onfocus(this, iSeqRow) });
  $('#id_sc_field_turno_' + iSeqRow).bind('blur', function() { sc_form_flota_prog_detalle_diaria1_turno__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_flota_prog_detalle_diaria1_turno__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_prog_detalle_diaria1_turno__onfocus(this, iSeqRow) });
  $('#id_sc_field_conductor_' + iSeqRow).bind('blur', function() { sc_form_flota_prog_detalle_diaria1_conductor__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_flota_prog_detalle_diaria1_conductor__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_flota_prog_detalle_diaria1_conductor__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_' + iSeqRow).bind('blur', function() { sc_form_flota_prog_detalle_diaria1_valor__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_flota_prog_detalle_diaria1_valor__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_prog_detalle_diaria1_valor__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_flota_prog_detalle_diaria1_id_maestro__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_prog_detalle_diaria1_validate_id_maestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_id_maestro__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_id_maestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_vehiculo__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_prog_detalle_diaria1_validate_vehiculo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_vehiculo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_vehiculo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_turno__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_prog_detalle_diaria1_validate_turno_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_turno__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_turno__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_conductor__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_prog_detalle_diaria1_validate_conductor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_conductor__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_conductor__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_valor__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_prog_detalle_diaria1_validate_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_valor__onchange(oThis, iSeqRow) {
  lookup_valor_(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_flota_prog_detalle_diaria1_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_flota_prog_detalle_diaria1_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(39);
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


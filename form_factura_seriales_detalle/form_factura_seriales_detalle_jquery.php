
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
  scEventControl_data["id_pack_detalle_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_pack_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nombre_articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["serial_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["validation_error_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_pack_detalle_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_pack_detalle_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_pack_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_pack_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["serial_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["validation_error_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["validation_error_" + iSeqRow]["change"]) {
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
  if ("serial_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_pack_detalle_' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_id_pack_detalle__onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_factura_seriales_detalle_id_pack_detalle__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_pack_' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_id_pack__onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_factura_seriales_detalle_id_pack__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_articulo_' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_id_articulo__onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_factura_seriales_detalle_id_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_serial_' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_serial__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_factura_seriales_detalle_serial__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_factura_seriales_detalle_serial__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_articulo_' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_nombre_articulo__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_factura_seriales_detalle_nombre_articulo__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_factura_seriales_detalle_nombre_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_validation_error_' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_validation_error__onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_factura_seriales_detalle_validation_error__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_factura_seriales_detalle_id_pack_detalle__onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_validate_id_pack_detalle_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_id_pack_detalle__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_id_pack__onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_validate_id_pack_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_id_pack__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_id_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_validate_id_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_id_articulo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_serial__onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_validate_serial_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_serial__onchange(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_event_serial__onchange(iSeqRow);
}

function sc_form_factura_seriales_detalle_serial__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_nombre_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_validate_nombre_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_nombre_articulo__onchange(oThis, iSeqRow) {
  lookup_nombre_articulo_(iSeqRow);
}

function sc_form_factura_seriales_detalle_nombre_articulo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_validation_error__onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_detalle_validate_validation_error_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_factura_seriales_detalle_validation_error__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_factura_seriales_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(37);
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


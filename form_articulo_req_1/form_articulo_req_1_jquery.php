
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
  scEventControl_data["idrequi_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["refp_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["costopromedio_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["preciototal_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["venta_mes_actual_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["venta_mes_ant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["bodega_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idrequi_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idrequi_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refp_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refp_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["costopromedio_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["costopromedio_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["preciototal_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["preciototal_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_actual_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_actual_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_ant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_ant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bodega_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bodega_" + iSeqRow]["change"]) {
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
  if ("cantidad_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_articulo_req_1_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_articulo_req_1_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_idrequi_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_idrequi__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_req_1_idrequi__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_req_1_idrequi__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articulo_req_1_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articulo_req_1_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_costopromedio_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_costopromedio__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_req_1_costopromedio__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_req_1_costopromedio__onfocus(this, iSeqRow) });
  $('#id_sc_field_preciototal_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_preciototal__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_articulo_req_1_preciototal__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_articulo_req_1_preciototal__onfocus(this, iSeqRow) });
  $('#id_sc_field_venta_mes_actual_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_venta_mes_actual__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_articulo_req_1_venta_mes_actual__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_articulo_req_1_venta_mes_actual__onfocus(this, iSeqRow) });
  $('#id_sc_field_venta_mes_ant_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_venta_mes_ant__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_req_1_venta_mes_ant__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_req_1_venta_mes_ant__onfocus(this, iSeqRow) });
  $('#id_sc_field_bodega_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_bodega__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_req_1_bodega__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_req_1_bodega__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_req_1_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_req_1_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_refp_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_1_refp__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_req_1_refp__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_req_1_refp__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_articulo_req_1_id__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_idrequi__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_idrequi_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_idrequi__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_idrequi__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_cantidad__onchange(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_event_cantidad__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_costopromedio__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_costopromedio_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_costopromedio__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_costopromedio__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_preciototal__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_preciototal_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_preciototal__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_preciototal__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_venta_mes_actual__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_venta_mes_actual_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_venta_mes_actual__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_venta_mes_actual__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_venta_mes_ant__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_venta_mes_ant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_venta_mes_ant__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_venta_mes_ant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_bodega__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_bodega_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_bodega__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_bodega__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_nombre__onchange(oThis, iSeqRow) {
  lookup_nombre_(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_1_refp__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_1_validate_refp_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_1_refp__onchange(oThis, iSeqRow) {
  lookup_refp_(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_1_refp__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_articulo_req_1_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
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


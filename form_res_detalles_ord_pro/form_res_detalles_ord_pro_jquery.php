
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
  scEventControl_data["descripcion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["unidad_medida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cant_inv_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cant_rec_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_orden_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_det_ord_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["descripcion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["unidad_medida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["unidad_medida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_inv_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_inv_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_rec_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_rec_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_orden_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_orden_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_det_ord_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_det_ord_" + iSeqRow]["change"]) {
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
  if ("descripcion_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("unidad_medida_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_det_ord_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_id_det_ord__onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_res_detalles_ord_pro_id_det_ord__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_orden_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_id_orden__onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_detalles_ord_pro_id_orden__onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_descripcion__onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_res_detalles_ord_pro_descripcion__onfocus(this, iSeqRow) });
  $('#id_sc_field_unidad_medida_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_unidad_medida__onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_res_detalles_ord_pro_unidad_medida__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_cantidad__onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_detalles_ord_pro_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_inv_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_cant_inv__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_res_detalles_ord_pro_cant_inv__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_detalles_ord_pro_cant_inv__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_rec_' + iSeqRow).bind('blur', function() { sc_form_res_detalles_ord_pro_cant_rec__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_res_detalles_ord_pro_cant_rec__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_detalles_ord_pro_cant_rec__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_res_detalles_ord_pro_id_det_ord__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_id_det_ord_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_id_det_ord__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_id_orden__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_id_orden_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_id_orden__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_descripcion__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_descripcion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_descripcion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_unidad_medida__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_unidad_medida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_unidad_medida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_cant_inv__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_cant_inv_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_cant_inv__onchange(oThis, iSeqRow) {
  lookup_cant_inv_(iSeqRow);
}

function sc_form_res_detalles_ord_pro_cant_inv__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_cant_rec__onblur(oThis, iSeqRow) {
  do_ajax_form_res_detalles_ord_pro_validate_cant_rec_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_detalles_ord_pro_cant_rec__onchange(oThis, iSeqRow) {
  lookup_cant_rec_(iSeqRow);
}

function sc_form_res_detalles_ord_pro_cant_rec__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_res_detalles_ord_pro_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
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


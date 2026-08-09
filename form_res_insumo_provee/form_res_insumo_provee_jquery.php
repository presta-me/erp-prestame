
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
  scEventControl_data["codigoarti_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cod_provee_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["garantia_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["codarticulo_interno_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["codigoarti_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigoarti_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_provee_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_provee_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["garantia_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["garantia_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codarticulo_interno_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codarticulo_interno_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_provee_" + iSeqRow]["autocomp"]) {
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
  if ("proveedor" + iSeq == fieldName) {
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
  $('#id_sc_field_codarticulo_interno_' + iSeqRow).bind('blur', function() { sc_form_res_insumo_provee_codarticulo_interno__onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_res_insumo_provee_codarticulo_interno__onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_res_insumo_provee_codarticulo_interno__onfocus(this, iSeqRow) });
  $('#id_sc_field_codigoarti_' + iSeqRow).bind('blur', function() { sc_form_res_insumo_provee_codigoarti__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_res_insumo_provee_codigoarti__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_res_insumo_provee_codigoarti__onfocus(this, iSeqRow) });
  $('#id_sc_field_garantia_' + iSeqRow).bind('blur', function() { sc_form_res_insumo_provee_garantia__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_res_insumo_provee_garantia__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_insumo_provee_garantia__onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_provee_' + iSeqRow).bind('blur', function() { sc_form_res_insumo_provee_cod_provee__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_res_insumo_provee_cod_provee__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_res_insumo_provee_cod_provee__onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_' + iSeqRow).bind('blur', function() { sc_form_res_insumo_provee_dscto__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_res_insumo_provee_dscto__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_res_insumo_provee_dscto__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_res_insumo_provee_codarticulo_interno__onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumo_provee_validate_codarticulo_interno_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_codarticulo_interno__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_res_insumo_provee_codarticulo_interno__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_codigoarti__onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumo_provee_validate_codigoarti_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_codigoarti__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_res_insumo_provee_codigoarti__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_garantia__onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumo_provee_validate_garantia_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_garantia__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_res_insumo_provee_garantia__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_cod_provee__onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumo_provee_validate_cod_provee_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_cod_provee__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_res_insumo_provee_cod_provee__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_dscto__onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumo_provee_validate_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_res_insumo_provee_dscto__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_res_insumo_provee_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_res_insumo_provee_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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


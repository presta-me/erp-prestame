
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
  scEventControl_data["idcentro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["periodo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ene_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["feb_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["mar_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["abr_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["may_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["jun_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["jul_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ago_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sep_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["oct_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dic_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_pre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["idcentro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcentro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ene_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ene_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["feb_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["feb_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mar_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mar_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abr_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abr_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["may_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["may_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["jun_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["jun_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["jul_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["jul_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ago_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ago_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sep_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sep_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oct_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oct_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dic_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dic_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_pre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_pre_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_pre_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_id_pre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_presupuesto_inventario_id_pre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_presupuesto_inventario_id_pre__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcentro_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_idcentro__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_presupuesto_inventario_idcentro__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_presupuesto_inventario_idcentro__onfocus(this, iSeqRow) });
  $('#id_sc_field_periodo_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_periodo__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_presupuesto_inventario_periodo__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_presupuesto_inventario_periodo__onfocus(this, iSeqRow) });
  $('#id_sc_field_ene_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_ene__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_ene__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_ene__onfocus(this, iSeqRow) });
  $('#id_sc_field_feb_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_feb__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_feb__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_feb__onfocus(this, iSeqRow) });
  $('#id_sc_field_mar_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_mar__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_mar__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_mar__onfocus(this, iSeqRow) });
  $('#id_sc_field_abr_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_abr__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_abr__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_abr__onfocus(this, iSeqRow) });
  $('#id_sc_field_may_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_may__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_may__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_may__onfocus(this, iSeqRow) });
  $('#id_sc_field_jun_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_jun__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_jun__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_jun__onfocus(this, iSeqRow) });
  $('#id_sc_field_jul_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_jul__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_jul__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_jul__onfocus(this, iSeqRow) });
  $('#id_sc_field_ago_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_ago__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_ago__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_ago__onfocus(this, iSeqRow) });
  $('#id_sc_field_sep_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_sep__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_sep__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_sep__onfocus(this, iSeqRow) });
  $('#id_sc_field_oct_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_oct__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_oct__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_oct__onfocus(this, iSeqRow) });
  $('#id_sc_field_nov_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_nov__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_nov__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_nov__onfocus(this, iSeqRow) });
  $('#id_sc_field_dic_' + iSeqRow).bind('blur', function() { sc_form_presupuesto_inventario_dic__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_presupuesto_inventario_dic__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_presupuesto_inventario_dic__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_presupuesto_inventario_id_pre__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_id_pre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_id_pre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_id_pre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_idcentro__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_idcentro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_idcentro__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_idcentro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_periodo__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_periodo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_periodo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_periodo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_ene__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_ene_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_ene__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_ene__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_feb__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_feb_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_feb__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_feb__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_mar__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_mar_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_mar__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_mar__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_abr__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_abr_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_abr__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_abr__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_may__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_may_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_may__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_may__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_jun__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_jun_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_jun__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_jun__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_jul__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_jul_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_jul__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_jul__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_ago__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_ago_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_ago__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_ago__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_sep__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_sep_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_sep__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_sep__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_oct__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_oct_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_oct__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_oct__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_nov__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_nov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_nov__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_nov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_dic__onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_inventario_validate_dic_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_presupuesto_inventario_dic__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_presupuesto_inventario_dic__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_presupuesto_inventario_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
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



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
  scEventControl_data["tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["numero_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_provee" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_provee" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_provee" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_banco" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tercero" + iSeq == fieldName) {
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
  $('#id_sc_field_id_provee' + iSeqRow).bind('blur', function() { sc_cuentas_banc_prop_add_id_provee_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_cuentas_banc_prop_add_id_provee_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_banco' + iSeqRow).bind('blur', function() { sc_cuentas_banc_prop_add_id_banco_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_cuentas_banc_prop_add_id_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_cuentas_banc_prop_add_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_cuentas_banc_prop_add_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_cuenta' + iSeqRow).bind('blur', function() { sc_cuentas_banc_prop_add_numero_cuenta_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_cuentas_banc_prop_add_numero_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_tercero' + iSeqRow).bind('blur', function() { sc_cuentas_banc_prop_add_tipo_tercero_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_cuentas_banc_prop_add_tipo_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('blur', function() { sc_cuentas_banc_prop_add_tercero_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_cuentas_banc_prop_add_tercero_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_cuentas_banc_prop_add_tercero_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_cuentas_banc_prop_add_id_provee_onblur(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_validate_id_provee();
  scCssBlur(oThis);
}

function sc_cuentas_banc_prop_add_id_provee_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cuentas_banc_prop_add_id_banco_onblur(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_validate_id_banco();
  scCssBlur(oThis);
}

function sc_cuentas_banc_prop_add_id_banco_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_cuentas_banc_prop_add_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_cuentas_banc_prop_add_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cuentas_banc_prop_add_numero_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_validate_numero_cuenta();
  scCssBlur(oThis);
}

function sc_cuentas_banc_prop_add_numero_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cuentas_banc_prop_add_tipo_tercero_onblur(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_validate_tipo_tercero();
  scCssBlur(oThis);
}

function sc_cuentas_banc_prop_add_tipo_tercero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cuentas_banc_prop_add_tercero_onblur(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_validate_tercero();
  scCssBlur(oThis);
}

function sc_cuentas_banc_prop_add_tercero_onchange(oThis, iSeqRow) {
  do_ajax_cuentas_banc_prop_add_mob_event_tercero_onchange();
}

function sc_cuentas_banc_prop_add_tercero_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_cuentas_banc_prop_add_mob_form" + pageNo).hide();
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

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup);
  });
  $('#sc_btgp_div_' + sGroup).css({
    'left': btnPos.left
  })
  .mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  })
  .mouseleave(function() {
    scBtnGrpStatus[sGroup] = 'out';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup) {
  if ('over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
  }
}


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
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["deuda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["deuda_con" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_tar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_con" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_fec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deuda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deuda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deuda_con" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deuda_con" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_tar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_tar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_con" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_con" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_fec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_fec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("nombre" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fecha_tar" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fecha_con" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("fecha_con" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("fecha_tar" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("nombre" + iSeq == fieldName) {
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
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_abonosXafuera_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_abonosXafuera_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_abonosXafuera_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_deuda' + iSeqRow).bind('blur', function() { sc_abonosXafuera_deuda_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_abonosXafuera_deuda_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto' + iSeqRow).bind('blur', function() { sc_abonosXafuera_concepto_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_abonosXafuera_concepto_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_abonosXafuera_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_abonosXafuera_valor_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_abonosXafuera_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_deuda_con' + iSeqRow).bind('blur', function() { sc_abonosXafuera_deuda_con_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_abonosXafuera_deuda_con_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_con' + iSeqRow).bind('blur', function() { sc_abonosXafuera_fecha_con_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_abonosXafuera_fecha_con_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_abonosXafuera_fecha_con_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_tar' + iSeqRow).bind('blur', function() { sc_abonosXafuera_fecha_tar_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_abonosXafuera_fecha_tar_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_abonosXafuera_fecha_tar_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_fec' + iSeqRow).bind('blur', function() { sc_abonosXafuera_valor_fec_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_abonosXafuera_valor_fec_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_abonosXafuera_nombre_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_nombre();
  scCssBlur(oThis);
}

function sc_abonosXafuera_nombre_onchange(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_event_nombre_onchange();
}

function sc_abonosXafuera_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_deuda_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_deuda();
  scCssBlur(oThis);
}

function sc_abonosXafuera_deuda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_concepto_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_concepto();
  scCssBlur(oThis);
}

function sc_abonosXafuera_concepto_onchange(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_event_concepto_onchange();
}

function sc_abonosXafuera_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_valor_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_valor();
  scCssBlur(oThis);
}

function sc_abonosXafuera_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_deuda_con_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_deuda_con();
  scCssBlur(oThis);
}

function sc_abonosXafuera_deuda_con_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_fecha_con_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_fecha_con();
  scCssBlur(oThis);
}

function sc_abonosXafuera_fecha_con_onchange(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_event_fecha_con_onchange();
}

function sc_abonosXafuera_fecha_con_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_fecha_tar_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_fecha_tar();
  scCssBlur(oThis);
}

function sc_abonosXafuera_fecha_tar_onchange(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_event_fecha_tar_onchange();
}

function sc_abonosXafuera_fecha_tar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_abonosXafuera_valor_fec_onblur(oThis, iSeqRow) {
  do_ajax_abonosXafuera_mob_validate_valor_fec();
  scCssBlur(oThis);
}

function sc_abonosXafuera_valor_fec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_abonosXafuera_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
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


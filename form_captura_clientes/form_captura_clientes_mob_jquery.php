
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
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["act_inac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_identi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["primer_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["segundo_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["primer_apell" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["segundo_apell" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["razon_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["mail" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["act_inac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["act_inac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apell" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apell" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_apell" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_apell" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_identi" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("actividad_eco" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_identi" + iSeq == fieldName) {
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
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_tipo_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_captura_clientes_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_identi' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_tipo_identi_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_captura_clientes_tipo_identi_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_captura_clientes_tipo_identi_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_identificacion_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_captura_clientes_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nom' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_primer_nom_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_captura_clientes_primer_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nom' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_segundo_nom_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_captura_clientes_segundo_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apell' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_primer_apell_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_captura_clientes_primer_apell_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apell' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_segundo_apell_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_captura_clientes_segundo_apell_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_razon_social_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_captura_clientes_razon_social_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_telefono_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_captura_clientes_telefono_onfocus(this, iSeqRow) });
  $('#id_sc_field_mail' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_mail_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_captura_clientes_mail_onfocus(this, iSeqRow) });
  $('#id_sc_field_act_inac' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_act_inac_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_captura_clientes_act_inac_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_form_captura_clientes_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_captura_clientes_digito_verifica_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_captura_clientes_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_tipo_identi_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_tipo_identi();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_tipo_identi_onchange(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_event_tipo_identi_onchange();
}

function sc_form_captura_clientes_tipo_identi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_identificacion();
  scCssBlur(oThis);
  do_ajax_form_captura_clientes_mob_event_identificacion_onblur();
}

function sc_form_captura_clientes_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_primer_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_primer_nom();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_primer_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_segundo_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_segundo_nom();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_segundo_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_primer_apell_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_primer_apell();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_primer_apell_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_segundo_apell_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_segundo_apell();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_segundo_apell_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_razon_social_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_razon_social();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_razon_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_telefono_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_telefono();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_telefono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_mail_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_mail();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_mail_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_act_inac_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_act_inac();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_act_inac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_captura_clientes_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_form_captura_clientes_mob_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_form_captura_clientes_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_captura_clientes_mob_form" + pageNo).hide();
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

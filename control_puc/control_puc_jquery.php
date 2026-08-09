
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

  if ($("#id_ac_" + sField).length > 0) {
    if ($oField.hasClass("select2-hidden-accessible")) {
      if (false == scSetFocusOnField($oField)) {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
    else {
      if (false == scSetFocusOnField($oField)) {
        if (false == scSetFocusOnField($("#id_ac_" + sField))) {
          setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
        }
      }
      else {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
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
  scEventControl_data["c_complementaria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_subcuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["auxiliar_actual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_nuevo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_naturaleza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado_result" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["relleno" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_clase" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_clase_existe" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_clase_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_nat_clase" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_grupo_existe" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_grupo_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_nat_grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_cuenta_existe" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_cuenta_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_nat_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_subcuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_subcuenta_existe" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_subcuenta_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["puc_nat_subcuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_auxiliares" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["c_complementaria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["c_complementaria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_subcuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_subcuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["auxiliar_actual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["auxiliar_actual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_nuevo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_nuevo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_naturaleza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_naturaleza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_result" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_result" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["relleno" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["relleno" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_clase" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_clase" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_clase_existe" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_clase_existe" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_clase_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_clase_numero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_clase" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_clase" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_grupo_existe" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_grupo_existe" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_grupo_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_grupo_numero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_cuenta_existe" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_cuenta_existe" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_cuenta_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_cuenta_numero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_subcuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_subcuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_subcuenta_existe" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_subcuenta_existe" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_subcuenta_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_subcuenta_numero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_subcuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["puc_nat_subcuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_auxiliares" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_auxiliares" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("numero_nuevo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("numero_subcuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val() || scEventControl_data[sFieldName]["calculated"] == $("#id_sc_field_" + sFieldName).val()) {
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
  $('#id_sc_field_puc_descripcion' + iSeqRow).bind('blur', function() { sc_control_puc_puc_descripcion_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_control_puc_puc_descripcion_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_control_puc_puc_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_clase' + iSeqRow).bind('blur', function() { sc_control_puc_puc_clase_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_control_puc_puc_clase_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_puc_puc_clase_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_clase_existe' + iSeqRow).bind('blur', function() { sc_control_puc_puc_clase_existe_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_puc_clase_existe_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_puc_clase_existe_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_clase_numero' + iSeqRow).bind('blur', function() { sc_control_puc_puc_clase_numero_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_puc_clase_numero_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_puc_clase_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_grupo' + iSeqRow).bind('blur', function() { sc_control_puc_puc_grupo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_control_puc_puc_grupo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_puc_puc_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_grupo_existe' + iSeqRow).bind('blur', function() { sc_control_puc_puc_grupo_existe_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_puc_grupo_existe_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_puc_grupo_existe_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_grupo_numero' + iSeqRow).bind('blur', function() { sc_control_puc_puc_grupo_numero_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_puc_grupo_numero_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_puc_grupo_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_cuenta' + iSeqRow).bind('blur', function() { sc_control_puc_puc_cuenta_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_control_puc_puc_cuenta_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_control_puc_puc_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_cuenta_existe' + iSeqRow).bind('blur', function() { sc_control_puc_puc_cuenta_existe_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_control_puc_puc_cuenta_existe_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_puc_puc_cuenta_existe_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_cuenta_numero' + iSeqRow).bind('blur', function() { sc_control_puc_puc_cuenta_numero_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_control_puc_puc_cuenta_numero_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_puc_puc_cuenta_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_subcuenta' + iSeqRow).bind('blur', function() { sc_control_puc_puc_subcuenta_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_puc_puc_subcuenta_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_puc_puc_subcuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_subcuenta_existe' + iSeqRow).bind('blur', function() { sc_control_puc_puc_subcuenta_existe_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_control_puc_puc_subcuenta_existe_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_control_puc_puc_subcuenta_existe_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_subcuenta_numero' + iSeqRow).bind('blur', function() { sc_control_puc_puc_subcuenta_numero_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_control_puc_puc_subcuenta_numero_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_control_puc_puc_subcuenta_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_auxiliar_actual' + iSeqRow).bind('blur', function() { sc_control_puc_auxiliar_actual_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_control_puc_auxiliar_actual_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_control_puc_auxiliar_actual_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_subcuenta' + iSeqRow).bind('blur', function() { sc_control_puc_numero_subcuenta_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_numero_subcuenta_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_numero_subcuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_nuevo' + iSeqRow).bind('blur', function() { sc_control_puc_numero_nuevo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_control_puc_numero_nuevo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_control_puc_numero_nuevo_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_auxiliares' + iSeqRow).bind('blur', function() { sc_control_puc_lista_auxiliares_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_lista_auxiliares_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_lista_auxiliares_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_naturaleza' + iSeqRow).bind('blur', function() { sc_control_puc_puc_naturaleza_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_control_puc_puc_naturaleza_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_puc_puc_naturaleza_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_nat_clase' + iSeqRow).bind('blur', function() { sc_control_puc_puc_nat_clase_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_puc_puc_nat_clase_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_control_puc_puc_nat_clase_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_puc_puc_nat_clase_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_nat_grupo' + iSeqRow).bind('blur', function() { sc_control_puc_puc_nat_grupo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_puc_puc_nat_grupo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_puc_puc_nat_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_nat_cuenta' + iSeqRow).bind('blur', function() { sc_control_puc_puc_nat_cuenta_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_control_puc_puc_nat_cuenta_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_puc_puc_nat_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_puc_nat_subcuenta' + iSeqRow).bind('blur', function() { sc_control_puc_puc_nat_subcuenta_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_control_puc_puc_nat_subcuenta_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_puc_puc_nat_subcuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_c_complementaria' + iSeqRow).bind('blur', function() { sc_control_puc_c_complementaria_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_puc_c_complementaria_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_puc_c_complementaria_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_result' + iSeqRow).bind('blur', function() { sc_control_puc_estado_result_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_puc_estado_result_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_puc_estado_result_onfocus(this, iSeqRow) });
  $('#id_sc_field_ica' + iSeqRow).bind('blur', function() { sc_control_puc_ica_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_control_puc_ica_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_control_puc_ica_onfocus(this, iSeqRow) });
  $('#id_sc_field_relleno' + iSeqRow).bind('blur', function() { sc_control_puc_relleno_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_control_puc_relleno_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_puc_relleno_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-puc_naturaleza' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-estado_result' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ica' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-puc_nat_clase' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-puc_nat_grupo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-puc_nat_cuenta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-puc_nat_subcuenta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_control_puc_puc_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_descripcion();
  scCssBlur(oThis);
}

function sc_control_puc_puc_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_clase_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_clase();
  scCssBlur(oThis);
}

function sc_control_puc_puc_clase_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_clase_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_clase_existe_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_clase_existe();
  scCssBlur(oThis);
}

function sc_control_puc_puc_clase_existe_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_clase_existe_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_clase_numero_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_clase_numero();
  scCssBlur(oThis);
}

function sc_control_puc_puc_clase_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_clase_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_grupo_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_grupo();
  scCssBlur(oThis);
}

function sc_control_puc_puc_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_grupo_existe_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_grupo_existe();
  scCssBlur(oThis);
}

function sc_control_puc_puc_grupo_existe_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_grupo_existe_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_grupo_numero_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_grupo_numero();
  scCssBlur(oThis);
}

function sc_control_puc_puc_grupo_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_grupo_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_cuenta();
  scCssBlur(oThis);
}

function sc_control_puc_puc_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_cuenta_existe_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_cuenta_existe();
  scCssBlur(oThis);
}

function sc_control_puc_puc_cuenta_existe_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_cuenta_existe_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_cuenta_numero_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_cuenta_numero();
  scCssBlur(oThis);
}

function sc_control_puc_puc_cuenta_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_cuenta_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_subcuenta_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_subcuenta();
  scCssBlur(oThis);
}

function sc_control_puc_puc_subcuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_subcuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_subcuenta_existe_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_subcuenta_existe();
  scCssBlur(oThis);
}

function sc_control_puc_puc_subcuenta_existe_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_subcuenta_existe_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_subcuenta_numero_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_subcuenta_numero();
  scCssBlur(oThis);
}

function sc_control_puc_puc_subcuenta_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_subcuenta_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_auxiliar_actual_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_auxiliar_actual();
  scCssBlur(oThis);
}

function sc_control_puc_auxiliar_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_auxiliar_actual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_numero_subcuenta_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_numero_subcuenta();
  scCssBlur(oThis);
}

function sc_control_puc_numero_subcuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_puc_event_numero_subcuenta_onchange();
}

function sc_control_puc_numero_subcuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_numero_nuevo_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_numero_nuevo();
  scCssBlur(oThis);
}

function sc_control_puc_numero_nuevo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_puc_event_numero_nuevo_onchange();
}

function sc_control_puc_numero_nuevo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_lista_auxiliares_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_lista_auxiliares();
  scCssBlur(oThis);
}

function sc_control_puc_lista_auxiliares_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_lista_auxiliares_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_naturaleza_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_naturaleza();
  scCssBlur(oThis);
}

function sc_control_puc_puc_naturaleza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_naturaleza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_nat_clase_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_nat_clase();
  scCssBlur(oThis);
}

function sc_control_puc_puc_nat_clase_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_nat_clase_onclick(oThis, iSeqRow) {
  do_ajax_control_puc_event_puc_nat_clase_onclick();
}

function sc_control_puc_puc_nat_clase_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_nat_grupo_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_nat_grupo();
  scCssBlur(oThis);
}

function sc_control_puc_puc_nat_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_nat_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_nat_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_nat_cuenta();
  scCssBlur(oThis);
}

function sc_control_puc_puc_nat_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_nat_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_puc_nat_subcuenta_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_puc_nat_subcuenta();
  scCssBlur(oThis);
}

function sc_control_puc_puc_nat_subcuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_puc_nat_subcuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_c_complementaria_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_c_complementaria();
  scCssBlur(oThis);
}

function sc_control_puc_c_complementaria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_c_complementaria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_estado_result_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_estado_result();
  scCssBlur(oThis);
}

function sc_control_puc_estado_result_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_estado_result_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_ica_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_ica();
  scCssBlur(oThis);
}

function sc_control_puc_ica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_ica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_puc_relleno_onblur(oThis, iSeqRow) {
  do_ajax_control_puc_validate_relleno();
  scCssBlur(oThis);
}

function sc_control_puc_relleno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_puc_relleno_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("c_complementaria", "", status);
	displayChange_field("numero_subcuenta", "", status);
	displayChange_field("auxiliar_actual", "", status);
	displayChange_field("numero_nuevo", "", status);
	displayChange_field("puc_naturaleza", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("puc_descripcion", "", status);
	displayChange_field("relleno", "", status);
	displayChange_field("estado_result", "", status);
	displayChange_field("ica", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("puc_clase", "", status);
	displayChange_field("puc_clase_existe", "", status);
	displayChange_field("puc_clase_numero", "", status);
	displayChange_field("puc_nat_clase", "", status);
	displayChange_field("puc_grupo", "", status);
	displayChange_field("puc_grupo_existe", "", status);
	displayChange_field("puc_grupo_numero", "", status);
	displayChange_field("puc_nat_grupo", "", status);
	displayChange_field("puc_cuenta", "", status);
	displayChange_field("puc_cuenta_existe", "", status);
	displayChange_field("puc_cuenta_numero", "", status);
	displayChange_field("puc_nat_cuenta", "", status);
	displayChange_field("puc_subcuenta", "", status);
	displayChange_field("puc_subcuenta_existe", "", status);
	displayChange_field("puc_subcuenta_numero", "", status);
	displayChange_field("puc_nat_subcuenta", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("lista_auxiliares", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_c_complementaria(row, status);
	displayChange_field_numero_subcuenta(row, status);
	displayChange_field_auxiliar_actual(row, status);
	displayChange_field_numero_nuevo(row, status);
	displayChange_field_puc_naturaleza(row, status);
	displayChange_field_puc_descripcion(row, status);
	displayChange_field_estado_result(row, status);
	displayChange_field_relleno(row, status);
	displayChange_field_ica(row, status);
	displayChange_field_puc_clase(row, status);
	displayChange_field_puc_clase_existe(row, status);
	displayChange_field_puc_clase_numero(row, status);
	displayChange_field_puc_nat_clase(row, status);
	displayChange_field_puc_grupo(row, status);
	displayChange_field_puc_grupo_existe(row, status);
	displayChange_field_puc_grupo_numero(row, status);
	displayChange_field_puc_nat_grupo(row, status);
	displayChange_field_puc_cuenta(row, status);
	displayChange_field_puc_cuenta_existe(row, status);
	displayChange_field_puc_cuenta_numero(row, status);
	displayChange_field_puc_nat_cuenta(row, status);
	displayChange_field_puc_subcuenta(row, status);
	displayChange_field_puc_subcuenta_existe(row, status);
	displayChange_field_puc_subcuenta_numero(row, status);
	displayChange_field_puc_nat_subcuenta(row, status);
	displayChange_field_lista_auxiliares(row, status);
}

function displayChange_field(field, row, status) {
	if ("c_complementaria" == field) {
		displayChange_field_c_complementaria(row, status);
	}
	if ("numero_subcuenta" == field) {
		displayChange_field_numero_subcuenta(row, status);
	}
	if ("auxiliar_actual" == field) {
		displayChange_field_auxiliar_actual(row, status);
	}
	if ("numero_nuevo" == field) {
		displayChange_field_numero_nuevo(row, status);
	}
	if ("puc_naturaleza" == field) {
		displayChange_field_puc_naturaleza(row, status);
	}
	if ("puc_descripcion" == field) {
		displayChange_field_puc_descripcion(row, status);
	}
	if ("estado_result" == field) {
		displayChange_field_estado_result(row, status);
	}
	if ("relleno" == field) {
		displayChange_field_relleno(row, status);
	}
	if ("ica" == field) {
		displayChange_field_ica(row, status);
	}
	if ("puc_clase" == field) {
		displayChange_field_puc_clase(row, status);
	}
	if ("puc_clase_existe" == field) {
		displayChange_field_puc_clase_existe(row, status);
	}
	if ("puc_clase_numero" == field) {
		displayChange_field_puc_clase_numero(row, status);
	}
	if ("puc_nat_clase" == field) {
		displayChange_field_puc_nat_clase(row, status);
	}
	if ("puc_grupo" == field) {
		displayChange_field_puc_grupo(row, status);
	}
	if ("puc_grupo_existe" == field) {
		displayChange_field_puc_grupo_existe(row, status);
	}
	if ("puc_grupo_numero" == field) {
		displayChange_field_puc_grupo_numero(row, status);
	}
	if ("puc_nat_grupo" == field) {
		displayChange_field_puc_nat_grupo(row, status);
	}
	if ("puc_cuenta" == field) {
		displayChange_field_puc_cuenta(row, status);
	}
	if ("puc_cuenta_existe" == field) {
		displayChange_field_puc_cuenta_existe(row, status);
	}
	if ("puc_cuenta_numero" == field) {
		displayChange_field_puc_cuenta_numero(row, status);
	}
	if ("puc_nat_cuenta" == field) {
		displayChange_field_puc_nat_cuenta(row, status);
	}
	if ("puc_subcuenta" == field) {
		displayChange_field_puc_subcuenta(row, status);
	}
	if ("puc_subcuenta_existe" == field) {
		displayChange_field_puc_subcuenta_existe(row, status);
	}
	if ("puc_subcuenta_numero" == field) {
		displayChange_field_puc_subcuenta_numero(row, status);
	}
	if ("puc_nat_subcuenta" == field) {
		displayChange_field_puc_nat_subcuenta(row, status);
	}
	if ("lista_auxiliares" == field) {
		displayChange_field_lista_auxiliares(row, status);
	}
}

function displayChange_field_c_complementaria(row, status) {
}

function displayChange_field_numero_subcuenta(row, status) {
}

function displayChange_field_auxiliar_actual(row, status) {
}

function displayChange_field_numero_nuevo(row, status) {
}

function displayChange_field_puc_naturaleza(row, status) {
}

function displayChange_field_puc_descripcion(row, status) {
}

function displayChange_field_estado_result(row, status) {
}

function displayChange_field_relleno(row, status) {
}

function displayChange_field_ica(row, status) {
}

function displayChange_field_puc_clase(row, status) {
}

function displayChange_field_puc_clase_existe(row, status) {
}

function displayChange_field_puc_clase_numero(row, status) {
}

function displayChange_field_puc_nat_clase(row, status) {
}

function displayChange_field_puc_grupo(row, status) {
}

function displayChange_field_puc_grupo_existe(row, status) {
}

function displayChange_field_puc_grupo_numero(row, status) {
}

function displayChange_field_puc_nat_grupo(row, status) {
}

function displayChange_field_puc_cuenta(row, status) {
}

function displayChange_field_puc_cuenta_existe(row, status) {
}

function displayChange_field_puc_cuenta_numero(row, status) {
}

function displayChange_field_puc_nat_cuenta(row, status) {
}

function displayChange_field_puc_subcuenta(row, status) {
}

function displayChange_field_puc_subcuenta_existe(row, status) {
}

function displayChange_field_puc_subcuenta_numero(row, status) {
}

function displayChange_field_puc_nat_subcuenta(row, status) {
}

function displayChange_field_lista_auxiliares(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_puc_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(19);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'control_puc')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});
function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}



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
  scEventControl_data["ante_hta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_hipoglicemia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_dislipidemia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_sconvulsivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_svertiginoso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_defvision" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_defauditiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_fobialturas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_psiquiatricos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ante_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exa_osteomuscular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exa_vestibular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exa_complementarios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exa_paraclinicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exa_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_aptitud" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["restricciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recomendaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["ante_hta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_hta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_hipoglicemia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_hipoglicemia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_dislipidemia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_dislipidemia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_sconvulsivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_sconvulsivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_svertiginoso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_svertiginoso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_defvision" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_defvision" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_defauditiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_defauditiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_fobialturas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_fobialturas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_psiquiatricos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_psiquiatricos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ante_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ante_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exa_osteomuscular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exa_osteomuscular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exa_vestibular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exa_vestibular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exa_complementarios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exa_complementarios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exa_paraclinicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exa_paraclinicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exa_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exa_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_aptitud" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_aptitud" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["restricciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["restricciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recomendaciones" + iSeqRow]["change"]) {
    return true;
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
  $('#id_sc_field_id_alturas' + iSeqRow).bind('change', function() { sc_gs_form_anexo_alturas_id_alturas_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_anexo_alturas_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_anexo_alturas_control_onchange(this, iSeqRow) });
  $('#id_sc_field_ante_hta' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_hta_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_anexo_alturas_ante_hta_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_anexo_alturas_ante_hta_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_hipoglicemia' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_hipoglicemia_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_anexo_alturas_ante_hipoglicemia_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_anexo_alturas_ante_hipoglicemia_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_dislipidemia' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_dislipidemia_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_anexo_alturas_ante_dislipidemia_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_anexo_alturas_ante_dislipidemia_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_sconvulsivo' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_sconvulsivo_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_anexo_alturas_ante_sconvulsivo_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_anexo_alturas_ante_sconvulsivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_svertiginoso' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_svertiginoso_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_anexo_alturas_ante_svertiginoso_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_anexo_alturas_ante_svertiginoso_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_defvision' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_defvision_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_anexo_alturas_ante_defvision_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_anexo_alturas_ante_defvision_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_defauditiva' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_defauditiva_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_anexo_alturas_ante_defauditiva_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_anexo_alturas_ante_defauditiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_fobialturas' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_fobialturas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_anexo_alturas_ante_fobialturas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_anexo_alturas_ante_fobialturas_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_psiquiatricos' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_psiquiatricos_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_anexo_alturas_ante_psiquiatricos_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_anexo_alturas_ante_psiquiatricos_onfocus(this, iSeqRow) });
  $('#id_sc_field_ante_otros' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_ante_otros_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_anexo_alturas_ante_otros_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_anexo_alturas_ante_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_exa_osteomuscular' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_exa_osteomuscular_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_anexo_alturas_exa_osteomuscular_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_anexo_alturas_exa_osteomuscular_onfocus(this, iSeqRow) });
  $('#id_sc_field_exa_vestibular' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_exa_vestibular_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_anexo_alturas_exa_vestibular_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_anexo_alturas_exa_vestibular_onfocus(this, iSeqRow) });
  $('#id_sc_field_exa_complementarios' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_exa_complementarios_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_anexo_alturas_exa_complementarios_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_anexo_alturas_exa_complementarios_onfocus(this, iSeqRow) });
  $('#id_sc_field_exa_paraclinicos' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_exa_paraclinicos_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_anexo_alturas_exa_paraclinicos_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_anexo_alturas_exa_paraclinicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_exa_otros' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_exa_otros_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_anexo_alturas_exa_otros_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_anexo_alturas_exa_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_aptitud' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_concepto_aptitud_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_anexo_alturas_concepto_aptitud_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_anexo_alturas_concepto_aptitud_onfocus(this, iSeqRow) });
  $('#id_sc_field_restricciones' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_restricciones_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_anexo_alturas_restricciones_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_anexo_alturas_restricciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_recomendaciones' + iSeqRow).bind('blur', function() { sc_gs_form_anexo_alturas_recomendaciones_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_anexo_alturas_recomendaciones_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_anexo_alturas_recomendaciones_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-ante_hta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_hipoglicemia' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_dislipidemia' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_sconvulsivo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_svertiginoso' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_defvision' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_defauditiva' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_fobialturas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ante_psiquiatricos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-exa_osteomuscular' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-exa_vestibular' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-exa_complementarios' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-exa_paraclinicos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-concepto_aptitud' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_anexo_alturas_id_alturas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_hta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_hta();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_hta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_hta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_hipoglicemia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_hipoglicemia();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_hipoglicemia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_hipoglicemia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_dislipidemia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_dislipidemia();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_dislipidemia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_dislipidemia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_sconvulsivo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_sconvulsivo();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_sconvulsivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_sconvulsivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_svertiginoso_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_svertiginoso();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_svertiginoso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_svertiginoso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_defvision_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_defvision();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_defvision_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_defvision_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_defauditiva_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_defauditiva();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_defauditiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_defauditiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_fobialturas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_fobialturas();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_fobialturas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_fobialturas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_psiquiatricos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_psiquiatricos();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_psiquiatricos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_psiquiatricos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_ante_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_ante_otros();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_ante_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_ante_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_exa_osteomuscular_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_exa_osteomuscular();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_exa_osteomuscular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_exa_osteomuscular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_exa_vestibular_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_exa_vestibular();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_exa_vestibular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_exa_vestibular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_exa_complementarios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_exa_complementarios();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_exa_complementarios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_exa_complementarios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_exa_paraclinicos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_exa_paraclinicos();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_exa_paraclinicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_exa_paraclinicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_exa_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_exa_otros();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_exa_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_exa_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_concepto_aptitud_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_concepto_aptitud();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_concepto_aptitud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_concepto_aptitud_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_restricciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_restricciones();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_restricciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_restricciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_anexo_alturas_recomendaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_anexo_alturas_validate_recomendaciones();
  scCssBlur(oThis);
}

function sc_gs_form_anexo_alturas_recomendaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_anexo_alturas_recomendaciones_onfocus(oThis, iSeqRow) {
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
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
	if ("6" == block) {
		displayChange_block_6(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("ante_hta", "", status);
	displayChange_field("ante_hipoglicemia", "", status);
	displayChange_field("ante_dislipidemia", "", status);
	displayChange_field("ante_sconvulsivo", "", status);
	displayChange_field("ante_svertiginoso", "", status);
	displayChange_field("ante_defvision", "", status);
	displayChange_field("ante_defauditiva", "", status);
	displayChange_field("ante_fobialturas", "", status);
	displayChange_field("ante_psiquiatricos", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("ante_otros", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("exa_osteomuscular", "", status);
	displayChange_field("exa_vestibular", "", status);
	displayChange_field("exa_complementarios", "", status);
	displayChange_field("exa_paraclinicos", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("exa_otros", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("concepto_aptitud", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("restricciones", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("recomendaciones", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_ante_hta(row, status);
	displayChange_field_ante_hipoglicemia(row, status);
	displayChange_field_ante_dislipidemia(row, status);
	displayChange_field_ante_sconvulsivo(row, status);
	displayChange_field_ante_svertiginoso(row, status);
	displayChange_field_ante_defvision(row, status);
	displayChange_field_ante_defauditiva(row, status);
	displayChange_field_ante_fobialturas(row, status);
	displayChange_field_ante_psiquiatricos(row, status);
	displayChange_field_ante_otros(row, status);
	displayChange_field_exa_osteomuscular(row, status);
	displayChange_field_exa_vestibular(row, status);
	displayChange_field_exa_complementarios(row, status);
	displayChange_field_exa_paraclinicos(row, status);
	displayChange_field_exa_otros(row, status);
	displayChange_field_concepto_aptitud(row, status);
	displayChange_field_restricciones(row, status);
	displayChange_field_recomendaciones(row, status);
}

function displayChange_field(field, row, status) {
	if ("ante_hta" == field) {
		displayChange_field_ante_hta(row, status);
	}
	if ("ante_hipoglicemia" == field) {
		displayChange_field_ante_hipoglicemia(row, status);
	}
	if ("ante_dislipidemia" == field) {
		displayChange_field_ante_dislipidemia(row, status);
	}
	if ("ante_sconvulsivo" == field) {
		displayChange_field_ante_sconvulsivo(row, status);
	}
	if ("ante_svertiginoso" == field) {
		displayChange_field_ante_svertiginoso(row, status);
	}
	if ("ante_defvision" == field) {
		displayChange_field_ante_defvision(row, status);
	}
	if ("ante_defauditiva" == field) {
		displayChange_field_ante_defauditiva(row, status);
	}
	if ("ante_fobialturas" == field) {
		displayChange_field_ante_fobialturas(row, status);
	}
	if ("ante_psiquiatricos" == field) {
		displayChange_field_ante_psiquiatricos(row, status);
	}
	if ("ante_otros" == field) {
		displayChange_field_ante_otros(row, status);
	}
	if ("exa_osteomuscular" == field) {
		displayChange_field_exa_osteomuscular(row, status);
	}
	if ("exa_vestibular" == field) {
		displayChange_field_exa_vestibular(row, status);
	}
	if ("exa_complementarios" == field) {
		displayChange_field_exa_complementarios(row, status);
	}
	if ("exa_paraclinicos" == field) {
		displayChange_field_exa_paraclinicos(row, status);
	}
	if ("exa_otros" == field) {
		displayChange_field_exa_otros(row, status);
	}
	if ("concepto_aptitud" == field) {
		displayChange_field_concepto_aptitud(row, status);
	}
	if ("restricciones" == field) {
		displayChange_field_restricciones(row, status);
	}
	if ("recomendaciones" == field) {
		displayChange_field_recomendaciones(row, status);
	}
}

function displayChange_field_ante_hta(row, status) {
}

function displayChange_field_ante_hipoglicemia(row, status) {
}

function displayChange_field_ante_dislipidemia(row, status) {
}

function displayChange_field_ante_sconvulsivo(row, status) {
}

function displayChange_field_ante_svertiginoso(row, status) {
}

function displayChange_field_ante_defvision(row, status) {
}

function displayChange_field_ante_defauditiva(row, status) {
}

function displayChange_field_ante_fobialturas(row, status) {
}

function displayChange_field_ante_psiquiatricos(row, status) {
}

function displayChange_field_ante_otros(row, status) {
}

function displayChange_field_exa_osteomuscular(row, status) {
}

function displayChange_field_exa_vestibular(row, status) {
}

function displayChange_field_exa_complementarios(row, status) {
}

function displayChange_field_exa_paraclinicos(row, status) {
}

function displayChange_field_exa_otros(row, status) {
}

function displayChange_field_concepto_aptitud(row, status) {
}

function displayChange_field_restricciones(row, status) {
}

function displayChange_field_recomendaciones(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_anexo_alturas_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_anexo_alturas')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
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


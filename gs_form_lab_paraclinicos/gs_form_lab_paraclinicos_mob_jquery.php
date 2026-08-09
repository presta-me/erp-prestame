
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
  scEventControl_data["oido_derecho" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oido_derecho_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oido_derecho_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oido_izquierdo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oido_izquierdo_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oido_izquierdo_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_derecho" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_derecho_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_derecho_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_izquierdo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_izquierdo_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ojo_izquierdo_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hemoglobina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hemoglobina_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hemoglobina_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hematocrito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hematocrito_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hematocrito_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["colesterol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["colesterol_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["colesterol_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["trigliceridos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["trigliceridos_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["trigliceridos_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hdl" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hdl_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hdl_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["glicemia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["glicemia_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["glicemia_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["oido_derecho" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oido_derecho" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oido_derecho_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oido_derecho_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oido_derecho_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oido_derecho_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oido_izquierdo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oido_izquierdo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oido_izquierdo_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oido_izquierdo_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oido_izquierdo_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oido_izquierdo_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_derecho" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_derecho" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_derecho_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_derecho_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_derecho_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_derecho_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_izquierdo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_izquierdo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_izquierdo_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_izquierdo_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ojo_izquierdo_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ojo_izquierdo_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hemoglobina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hemoglobina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hemoglobina_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hemoglobina_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hemoglobina_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hemoglobina_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hematocrito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hematocrito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hematocrito_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hematocrito_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hematocrito_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hematocrito_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["colesterol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["colesterol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["colesterol_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["colesterol_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["colesterol_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["colesterol_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["trigliceridos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["trigliceridos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["trigliceridos_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["trigliceridos_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["trigliceridos_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["trigliceridos_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hdl" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hdl" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hdl_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hdl_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hdl_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hdl_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["glicemia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["glicemia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["glicemia_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["glicemia_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["glicemia_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["glicemia_obs" + iSeqRow]["change"]) {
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
  $('#id_sc_field_oido_derecho' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_oido_derecho_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_lab_paraclinicos_oido_derecho_onfocus(this, iSeqRow) });
  $('#id_sc_field_oido_derecho_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_oido_derecho_res_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_lab_paraclinicos_oido_derecho_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_oido_derecho_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_oido_derecho_obs_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_lab_paraclinicos_oido_derecho_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_oido_izquierdo' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_oido_izquierdo_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_lab_paraclinicos_oido_izquierdo_onfocus(this, iSeqRow) });
  $('#id_sc_field_oido_izquierdo_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_oido_izquierdo_res_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_lab_paraclinicos_oido_izquierdo_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_oido_izquierdo_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_oido_izquierdo_obs_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_lab_paraclinicos_oido_izquierdo_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_derecho' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_ojo_derecho_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_lab_paraclinicos_ojo_derecho_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_derecho_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_ojo_derecho_res_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_lab_paraclinicos_ojo_derecho_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_derecho_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_ojo_derecho_obs_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_lab_paraclinicos_ojo_derecho_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_izquierdo' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_ojo_izquierdo_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_lab_paraclinicos_ojo_izquierdo_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_izquierdo_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_ojo_izquierdo_res_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_lab_paraclinicos_ojo_izquierdo_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_ojo_izquierdo_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_ojo_izquierdo_obs_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_lab_paraclinicos_ojo_izquierdo_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_hemoglobina' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hemoglobina_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_lab_paraclinicos_hemoglobina_onfocus(this, iSeqRow) });
  $('#id_sc_field_hemoglobina_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hemoglobina_res_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_lab_paraclinicos_hemoglobina_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_hemoglobina_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hemoglobina_obs_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_lab_paraclinicos_hemoglobina_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_hematocrito' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hematocrito_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_lab_paraclinicos_hematocrito_onfocus(this, iSeqRow) });
  $('#id_sc_field_hematocrito_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hematocrito_res_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_lab_paraclinicos_hematocrito_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_hematocrito_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hematocrito_obs_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_lab_paraclinicos_hematocrito_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_colesterol' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_colesterol_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_lab_paraclinicos_colesterol_onfocus(this, iSeqRow) });
  $('#id_sc_field_colesterol_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_colesterol_res_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_lab_paraclinicos_colesterol_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_colesterol_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_colesterol_obs_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_lab_paraclinicos_colesterol_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_trigliceridos' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_trigliceridos_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_lab_paraclinicos_trigliceridos_onfocus(this, iSeqRow) });
  $('#id_sc_field_trigliceridos_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_trigliceridos_res_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_lab_paraclinicos_trigliceridos_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_trigliceridos_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_trigliceridos_obs_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_lab_paraclinicos_trigliceridos_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_hdl' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hdl_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_form_lab_paraclinicos_hdl_onfocus(this, iSeqRow) });
  $('#id_sc_field_hdl_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hdl_res_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_lab_paraclinicos_hdl_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_hdl_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_hdl_obs_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_lab_paraclinicos_hdl_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_glicemia' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_glicemia_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_lab_paraclinicos_glicemia_onfocus(this, iSeqRow) });
  $('#id_sc_field_glicemia_res' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_glicemia_res_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_lab_paraclinicos_glicemia_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_glicemia_obs' + iSeqRow).bind('blur', function() { sc_gs_form_lab_paraclinicos_glicemia_obs_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_lab_paraclinicos_glicemia_obs_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_form_lab_paraclinicos_oido_derecho_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_oido_derecho();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_derecho_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_derecho_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_oido_derecho_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_derecho_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_derecho_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_oido_derecho_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_derecho_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_izquierdo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_oido_izquierdo();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_izquierdo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_izquierdo_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_oido_izquierdo_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_izquierdo_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_izquierdo_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_oido_izquierdo_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_oido_izquierdo_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_derecho_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_ojo_derecho();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_derecho_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_derecho_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_ojo_derecho_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_derecho_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_derecho_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_ojo_derecho_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_derecho_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_izquierdo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_ojo_izquierdo();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_izquierdo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_izquierdo_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_ojo_izquierdo_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_izquierdo_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_izquierdo_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_ojo_izquierdo_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_ojo_izquierdo_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hemoglobina_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hemoglobina();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hemoglobina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hemoglobina_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hemoglobina_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hemoglobina_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hemoglobina_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hemoglobina_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hemoglobina_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hematocrito_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hematocrito();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hematocrito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hematocrito_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hematocrito_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hematocrito_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hematocrito_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hematocrito_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hematocrito_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_colesterol_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_colesterol();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_colesterol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_colesterol_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_colesterol_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_colesterol_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_colesterol_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_colesterol_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_colesterol_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_trigliceridos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_trigliceridos();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_trigliceridos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_trigliceridos_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_trigliceridos_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_trigliceridos_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_trigliceridos_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_trigliceridos_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_trigliceridos_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hdl_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hdl();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hdl_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hdl_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hdl_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hdl_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_hdl_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_hdl_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_hdl_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_glicemia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_glicemia();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_glicemia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_glicemia_res_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_glicemia_res();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_glicemia_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_lab_paraclinicos_glicemia_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_lab_paraclinicos_mob_validate_glicemia_obs();
  scCssBlur(oThis);
}

function sc_gs_form_lab_paraclinicos_glicemia_obs_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("oido_derecho", "", status);
	displayChange_field("oido_derecho_res", "", status);
	displayChange_field("oido_derecho_obs", "", status);
	displayChange_field("oido_izquierdo", "", status);
	displayChange_field("oido_izquierdo_res", "", status);
	displayChange_field("oido_izquierdo_obs", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("ojo_derecho", "", status);
	displayChange_field("ojo_derecho_res", "", status);
	displayChange_field("ojo_derecho_obs", "", status);
	displayChange_field("ojo_izquierdo", "", status);
	displayChange_field("ojo_izquierdo_res", "", status);
	displayChange_field("ojo_izquierdo_obs", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("hemoglobina", "", status);
	displayChange_field("hemoglobina_res", "", status);
	displayChange_field("hemoglobina_obs", "", status);
	displayChange_field("hematocrito", "", status);
	displayChange_field("hematocrito_res", "", status);
	displayChange_field("hematocrito_obs", "", status);
	displayChange_field("colesterol", "", status);
	displayChange_field("colesterol_res", "", status);
	displayChange_field("colesterol_obs", "", status);
	displayChange_field("trigliceridos", "", status);
	displayChange_field("trigliceridos_res", "", status);
	displayChange_field("trigliceridos_obs", "", status);
	displayChange_field("hdl", "", status);
	displayChange_field("hdl_res", "", status);
	displayChange_field("hdl_obs", "", status);
	displayChange_field("glicemia", "", status);
	displayChange_field("glicemia_res", "", status);
	displayChange_field("glicemia_obs", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_oido_derecho(row, status);
	displayChange_field_oido_derecho_res(row, status);
	displayChange_field_oido_derecho_obs(row, status);
	displayChange_field_oido_izquierdo(row, status);
	displayChange_field_oido_izquierdo_res(row, status);
	displayChange_field_oido_izquierdo_obs(row, status);
	displayChange_field_ojo_derecho(row, status);
	displayChange_field_ojo_derecho_res(row, status);
	displayChange_field_ojo_derecho_obs(row, status);
	displayChange_field_ojo_izquierdo(row, status);
	displayChange_field_ojo_izquierdo_res(row, status);
	displayChange_field_ojo_izquierdo_obs(row, status);
	displayChange_field_hemoglobina(row, status);
	displayChange_field_hemoglobina_res(row, status);
	displayChange_field_hemoglobina_obs(row, status);
	displayChange_field_hematocrito(row, status);
	displayChange_field_hematocrito_res(row, status);
	displayChange_field_hematocrito_obs(row, status);
	displayChange_field_colesterol(row, status);
	displayChange_field_colesterol_res(row, status);
	displayChange_field_colesterol_obs(row, status);
	displayChange_field_trigliceridos(row, status);
	displayChange_field_trigliceridos_res(row, status);
	displayChange_field_trigliceridos_obs(row, status);
	displayChange_field_hdl(row, status);
	displayChange_field_hdl_res(row, status);
	displayChange_field_hdl_obs(row, status);
	displayChange_field_glicemia(row, status);
	displayChange_field_glicemia_res(row, status);
	displayChange_field_glicemia_obs(row, status);
}

function displayChange_field(field, row, status) {
	if ("oido_derecho" == field) {
		displayChange_field_oido_derecho(row, status);
	}
	if ("oido_derecho_res" == field) {
		displayChange_field_oido_derecho_res(row, status);
	}
	if ("oido_derecho_obs" == field) {
		displayChange_field_oido_derecho_obs(row, status);
	}
	if ("oido_izquierdo" == field) {
		displayChange_field_oido_izquierdo(row, status);
	}
	if ("oido_izquierdo_res" == field) {
		displayChange_field_oido_izquierdo_res(row, status);
	}
	if ("oido_izquierdo_obs" == field) {
		displayChange_field_oido_izquierdo_obs(row, status);
	}
	if ("ojo_derecho" == field) {
		displayChange_field_ojo_derecho(row, status);
	}
	if ("ojo_derecho_res" == field) {
		displayChange_field_ojo_derecho_res(row, status);
	}
	if ("ojo_derecho_obs" == field) {
		displayChange_field_ojo_derecho_obs(row, status);
	}
	if ("ojo_izquierdo" == field) {
		displayChange_field_ojo_izquierdo(row, status);
	}
	if ("ojo_izquierdo_res" == field) {
		displayChange_field_ojo_izquierdo_res(row, status);
	}
	if ("ojo_izquierdo_obs" == field) {
		displayChange_field_ojo_izquierdo_obs(row, status);
	}
	if ("hemoglobina" == field) {
		displayChange_field_hemoglobina(row, status);
	}
	if ("hemoglobina_res" == field) {
		displayChange_field_hemoglobina_res(row, status);
	}
	if ("hemoglobina_obs" == field) {
		displayChange_field_hemoglobina_obs(row, status);
	}
	if ("hematocrito" == field) {
		displayChange_field_hematocrito(row, status);
	}
	if ("hematocrito_res" == field) {
		displayChange_field_hematocrito_res(row, status);
	}
	if ("hematocrito_obs" == field) {
		displayChange_field_hematocrito_obs(row, status);
	}
	if ("colesterol" == field) {
		displayChange_field_colesterol(row, status);
	}
	if ("colesterol_res" == field) {
		displayChange_field_colesterol_res(row, status);
	}
	if ("colesterol_obs" == field) {
		displayChange_field_colesterol_obs(row, status);
	}
	if ("trigliceridos" == field) {
		displayChange_field_trigliceridos(row, status);
	}
	if ("trigliceridos_res" == field) {
		displayChange_field_trigliceridos_res(row, status);
	}
	if ("trigliceridos_obs" == field) {
		displayChange_field_trigliceridos_obs(row, status);
	}
	if ("hdl" == field) {
		displayChange_field_hdl(row, status);
	}
	if ("hdl_res" == field) {
		displayChange_field_hdl_res(row, status);
	}
	if ("hdl_obs" == field) {
		displayChange_field_hdl_obs(row, status);
	}
	if ("glicemia" == field) {
		displayChange_field_glicemia(row, status);
	}
	if ("glicemia_res" == field) {
		displayChange_field_glicemia_res(row, status);
	}
	if ("glicemia_obs" == field) {
		displayChange_field_glicemia_obs(row, status);
	}
}

function displayChange_field_oido_derecho(row, status) {
}

function displayChange_field_oido_derecho_res(row, status) {
}

function displayChange_field_oido_derecho_obs(row, status) {
}

function displayChange_field_oido_izquierdo(row, status) {
}

function displayChange_field_oido_izquierdo_res(row, status) {
}

function displayChange_field_oido_izquierdo_obs(row, status) {
}

function displayChange_field_ojo_derecho(row, status) {
}

function displayChange_field_ojo_derecho_res(row, status) {
}

function displayChange_field_ojo_derecho_obs(row, status) {
}

function displayChange_field_ojo_izquierdo(row, status) {
}

function displayChange_field_ojo_izquierdo_res(row, status) {
}

function displayChange_field_ojo_izquierdo_obs(row, status) {
}

function displayChange_field_hemoglobina(row, status) {
}

function displayChange_field_hemoglobina_res(row, status) {
}

function displayChange_field_hemoglobina_obs(row, status) {
}

function displayChange_field_hematocrito(row, status) {
}

function displayChange_field_hematocrito_res(row, status) {
}

function displayChange_field_hematocrito_obs(row, status) {
}

function displayChange_field_colesterol(row, status) {
}

function displayChange_field_colesterol_res(row, status) {
}

function displayChange_field_colesterol_obs(row, status) {
}

function displayChange_field_trigliceridos(row, status) {
}

function displayChange_field_trigliceridos_res(row, status) {
}

function displayChange_field_trigliceridos_obs(row, status) {
}

function displayChange_field_hdl(row, status) {
}

function displayChange_field_hdl_res(row, status) {
}

function displayChange_field_hdl_obs(row, status) {
}

function displayChange_field_glicemia(row, status) {
}

function displayChange_field_glicemia_res(row, status) {
}

function displayChange_field_glicemia_obs(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_lab_paraclinicos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(36);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };
  $('#sc_btgp_btn_' + sGroup).addClass('selected');
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup, false);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup, false);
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
      scBtnGrpHide(sGroup, false);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup, bForce) {
  if (bForce || 'over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
    $('#sc_btgp_btn_' + sGroup).addClass('selected');
  }
}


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
  scEventControl_data["proceso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["area" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idcargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idfuncion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["rutina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["clase" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["efectos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["control_fuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["control_medio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["control_persona" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nivel_deficiencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nivel_exposicion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nivel_probabilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["probabilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nivel_consecuencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nivel_riesgo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valoracion_riesgo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["clasificacion_tarea" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["num_expuestos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["peor_consec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["existencia_legal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["controles" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalle_control" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["proceso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proceso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["area" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["area" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idfuncion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idfuncion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rutina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rutina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["clase" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["clase" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["efectos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["efectos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control_fuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_fuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control_medio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_medio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control_persona" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_persona" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nivel_deficiencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nivel_deficiencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nivel_exposicion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nivel_exposicion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nivel_probabilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nivel_probabilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["probabilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["probabilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nivel_consecuencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nivel_consecuencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nivel_riesgo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nivel_riesgo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valoracion_riesgo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valoracion_riesgo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["clasificacion_tarea" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["clasificacion_tarea" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_expuestos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_expuestos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["peor_consec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["peor_consec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["existencia_legal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["existencia_legal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["controles" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["controles" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_control" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_control" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("proceso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("area" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("idcargo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("idfuncion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("descripcion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("clase" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nivel_deficiencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nivel_exposicion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nivel_consecuencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("existencia_legal" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("controles" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("clase" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("consecuencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("idcargo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("nivel_consecuencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("nivel_deficiencia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("nivel_exposicion" + iSeq == fieldName) {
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
  $('#id_sc_field_idcargo' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_idcargo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_identifica_analiza_peligro_idcargo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_identifica_analiza_peligro_idcargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_idfuncion' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_idfuncion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_identifica_analiza_peligro_idfuncion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_identifica_analiza_peligro_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_identifica_analiza_peligro_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_clase' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_clase_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_identifica_analiza_peligro_clase_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_identifica_analiza_peligro_clase_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_descripcion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_identifica_analiza_peligro_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_rutina' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_rutina_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_identifica_analiza_peligro_rutina_onfocus(this, iSeqRow) });
  $('#id_sc_field_controles' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_controles_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_identifica_analiza_peligro_controles_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_identifica_analiza_peligro_controles_onfocus(this, iSeqRow) });
  $('#id_sc_field_probabilidad' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_probabilidad_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_identifica_analiza_peligro_probabilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_valoracion_riesgo' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_valoracion_riesgo_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_identifica_analiza_peligro_valoracion_riesgo_onfocus(this, iSeqRow) });
  $('#id_sc_field_clasificacion_tarea' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_clasificacion_tarea_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_identifica_analiza_peligro_clasificacion_tarea_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_control' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_detalle_control_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_identifica_analiza_peligro_detalle_control_onfocus(this, iSeqRow) });
  $('#id_sc_field_proceso' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_proceso_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_identifica_analiza_peligro_proceso_onfocus(this, iSeqRow) });
  $('#id_sc_field_area' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_area_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_identifica_analiza_peligro_area_onfocus(this, iSeqRow) });
  $('#id_sc_field_control_fuente' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_control_fuente_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_identifica_analiza_peligro_control_fuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_control_medio' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_control_medio_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_identifica_analiza_peligro_control_medio_onfocus(this, iSeqRow) });
  $('#id_sc_field_control_persona' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_control_persona_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_identifica_analiza_peligro_control_persona_onfocus(this, iSeqRow) });
  $('#id_sc_field_nivel_deficiencia' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_nivel_deficiencia_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_identifica_analiza_peligro_nivel_deficiencia_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_identifica_analiza_peligro_nivel_deficiencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_nivel_exposicion' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_nivel_exposicion_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_identifica_analiza_peligro_nivel_exposicion_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_identifica_analiza_peligro_nivel_exposicion_onfocus(this, iSeqRow) });
  $('#id_sc_field_nivel_probabilidad' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_nivel_probabilidad_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_identifica_analiza_peligro_nivel_probabilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_nivel_consecuencia' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_nivel_consecuencia_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_identifica_analiza_peligro_nivel_consecuencia_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_identifica_analiza_peligro_nivel_consecuencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_nivel_riesgo' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_nivel_riesgo_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_identifica_analiza_peligro_nivel_riesgo_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_expuestos' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_num_expuestos_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_identifica_analiza_peligro_num_expuestos_onfocus(this, iSeqRow) });
  $('#id_sc_field_peor_consec' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_peor_consec_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_identifica_analiza_peligro_peor_consec_onfocus(this, iSeqRow) });
  $('#id_sc_field_existencia_legal' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_existencia_legal_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_identifica_analiza_peligro_existencia_legal_onfocus(this, iSeqRow) });
  $('#id_sc_field_efectos' + iSeqRow).bind('blur', function() { sc_form_identifica_analiza_peligro_efectos_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_identifica_analiza_peligro_efectos_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_identifica_analiza_peligro_idcargo_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_idcargo();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_idcargo_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_event_idcargo_onchange();
}

function sc_form_identifica_analiza_peligro_idcargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_idfuncion_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_idfuncion();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_idfuncion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_tipo_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_refresh_tipo();
}

function sc_form_identifica_analiza_peligro_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_clase_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_clase();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_clase_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_event_clase_onchange();
}

function sc_form_identifica_analiza_peligro_clase_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_rutina_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_rutina();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_rutina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_controles_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_controles();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_controles_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_refresh_controles();
}

function sc_form_identifica_analiza_peligro_controles_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_probabilidad_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_probabilidad();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_probabilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_valoracion_riesgo_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_valoracion_riesgo();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_valoracion_riesgo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_clasificacion_tarea_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_clasificacion_tarea();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_clasificacion_tarea_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_detalle_control_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_detalle_control();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_detalle_control_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_proceso_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_proceso();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_proceso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_area_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_area();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_area_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_control_fuente_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_control_fuente();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_control_fuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_control_medio_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_control_medio();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_control_medio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_control_persona_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_control_persona();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_control_persona_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_deficiencia_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_nivel_deficiencia();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_deficiencia_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_event_nivel_deficiencia_onchange();
}

function sc_form_identifica_analiza_peligro_nivel_deficiencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_exposicion_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_nivel_exposicion();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_exposicion_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_event_nivel_exposicion_onchange();
}

function sc_form_identifica_analiza_peligro_nivel_exposicion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_probabilidad_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_nivel_probabilidad();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_probabilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_consecuencia_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_nivel_consecuencia();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_consecuencia_onchange(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_event_nivel_consecuencia_onchange();
}

function sc_form_identifica_analiza_peligro_nivel_consecuencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_riesgo_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_nivel_riesgo();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_nivel_riesgo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_num_expuestos_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_num_expuestos();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_num_expuestos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_peor_consec_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_peor_consec();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_peor_consec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_existencia_legal_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_existencia_legal();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_existencia_legal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_identifica_analiza_peligro_efectos_onblur(oThis, iSeqRow) {
  do_ajax_form_identifica_analiza_peligro_mob_validate_efectos();
  scCssBlur(oThis);
}

function sc_form_identifica_analiza_peligro_efectos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_identifica_analiza_peligro_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(43);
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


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
  scEventControl_data["antecedentes_osteo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["antecedentes_carga" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["antecedentes_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sintomas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sintomas_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fuerza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fuerza_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sensibilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sensibilidad_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["motilidad_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marcha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marcha_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["columna_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reflejos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reflejos_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tinel_manos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tinelmanos_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["phanel_manos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["phanelmanos_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["filkestein" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["filkestein_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hombros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hombros_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rodillas_cajon" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rodillascajon_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rodillas_bostezo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rodillasostezo_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lasegue" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lasegue_obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resultado_examen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["antecedentes_osteo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_osteo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_carga" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_carga" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["antecedentes_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sintomas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sintomas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sintomas_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sintomas_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fuerza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fuerza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fuerza_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fuerza_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sensibilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sensibilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sensibilidad_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sensibilidad_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["motilidad_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["motilidad_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marcha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marcha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marcha_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marcha_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["columna_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["columna_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reflejos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reflejos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reflejos_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reflejos_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tinel_manos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tinel_manos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tinelmanos_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tinelmanos_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["phanel_manos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["phanel_manos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["phanelmanos_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["phanelmanos_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["filkestein" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["filkestein" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["filkestein_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["filkestein_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hombros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hombros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hombros_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hombros_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rodillas_cajon" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rodillas_cajon" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rodillascajon_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rodillascajon_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rodillas_bostezo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rodillas_bostezo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rodillasostezo_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rodillasostezo_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lasegue" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lasegue" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lasegue_obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lasegue_obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resultado_examen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resultado_examen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observaciones" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_osteomuscular' + iSeqRow).bind('change', function() { sc_gs_form_osteomuscular_id_osteomuscular_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_osteomuscular_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_osteomuscular_control_onchange(this, iSeqRow) });
  $('#id_sc_field_antecedentes_osteo' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_antecedentes_osteo_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_osteomuscular_antecedentes_osteo_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_osteomuscular_antecedentes_osteo_onfocus(this, iSeqRow) });
  $('#id_sc_field_antecedentes_carga' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_antecedentes_carga_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_osteomuscular_antecedentes_carga_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_osteomuscular_antecedentes_carga_onfocus(this, iSeqRow) });
  $('#id_sc_field_antecedentes_otros' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_antecedentes_otros_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_osteomuscular_antecedentes_otros_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_osteomuscular_antecedentes_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_sintomas' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_sintomas_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_osteomuscular_sintomas_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_osteomuscular_sintomas_onfocus(this, iSeqRow) });
  $('#id_sc_field_sintomas_otros' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_sintomas_otros_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_osteomuscular_sintomas_otros_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_osteomuscular_sintomas_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_fuerza' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_fuerza_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_osteomuscular_fuerza_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_osteomuscular_fuerza_onfocus(this, iSeqRow) });
  $('#id_sc_field_fuerza_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_fuerza_obs_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_osteomuscular_fuerza_obs_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_osteomuscular_fuerza_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_sensibilidad' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_sensibilidad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_osteomuscular_sensibilidad_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_osteomuscular_sensibilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_sensibilidad_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_sensibilidad_obs_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_osteomuscular_sensibilidad_obs_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_osteomuscular_sensibilidad_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_motilidad' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_motilidad_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_osteomuscular_motilidad_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_osteomuscular_motilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_motilidad_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_motilidad_obs_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_osteomuscular_motilidad_obs_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_osteomuscular_motilidad_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_marcha' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_marcha_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_osteomuscular_marcha_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_osteomuscular_marcha_onfocus(this, iSeqRow) });
  $('#id_sc_field_marcha_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_marcha_obs_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_osteomuscular_marcha_obs_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_osteomuscular_marcha_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_columna_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_osteomuscular_columna_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_osteomuscular_columna_onfocus(this, iSeqRow) });
  $('#id_sc_field_columna_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_columna_obs_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_osteomuscular_columna_obs_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_osteomuscular_columna_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_reflejos' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_reflejos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_osteomuscular_reflejos_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_osteomuscular_reflejos_onfocus(this, iSeqRow) });
  $('#id_sc_field_reflejos_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_reflejos_obs_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_osteomuscular_reflejos_obs_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_osteomuscular_reflejos_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_tinel_manos' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_tinel_manos_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_osteomuscular_tinel_manos_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_osteomuscular_tinel_manos_onfocus(this, iSeqRow) });
  $('#id_sc_field_tinelmanos_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_tinelmanos_obs_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_osteomuscular_tinelmanos_obs_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_osteomuscular_tinelmanos_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_phanel_manos' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_phanel_manos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_osteomuscular_phanel_manos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_osteomuscular_phanel_manos_onfocus(this, iSeqRow) });
  $('#id_sc_field_phanelmanos_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_phanelmanos_obs_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_osteomuscular_phanelmanos_obs_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_osteomuscular_phanelmanos_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_filkestein' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_filkestein_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_osteomuscular_filkestein_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_osteomuscular_filkestein_onfocus(this, iSeqRow) });
  $('#id_sc_field_filkestein_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_filkestein_obs_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_osteomuscular_filkestein_obs_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_osteomuscular_filkestein_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_hombros' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_hombros_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_osteomuscular_hombros_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_osteomuscular_hombros_onfocus(this, iSeqRow) });
  $('#id_sc_field_hombros_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_hombros_obs_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_osteomuscular_hombros_obs_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_osteomuscular_hombros_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_rodillas_cajon' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_rodillas_cajon_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_osteomuscular_rodillas_cajon_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_osteomuscular_rodillas_cajon_onfocus(this, iSeqRow) });
  $('#id_sc_field_rodillascajon_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_rodillascajon_obs_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_osteomuscular_rodillascajon_obs_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_osteomuscular_rodillascajon_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_rodillas_bostezo' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_rodillas_bostezo_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_osteomuscular_rodillas_bostezo_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_osteomuscular_rodillas_bostezo_onfocus(this, iSeqRow) });
  $('#id_sc_field_rodillasostezo_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_rodillasostezo_obs_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_osteomuscular_rodillasostezo_obs_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_osteomuscular_rodillasostezo_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_lasegue' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_lasegue_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_osteomuscular_lasegue_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_osteomuscular_lasegue_onfocus(this, iSeqRow) });
  $('#id_sc_field_lasegue_obs' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_lasegue_obs_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_osteomuscular_lasegue_obs_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_osteomuscular_lasegue_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_resultado_examen' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_resultado_examen_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_osteomuscular_resultado_examen_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_osteomuscular_resultado_examen_onfocus(this, iSeqRow) });
  $('#id_sc_field_observaciones' + iSeqRow).bind('blur', function() { sc_gs_form_osteomuscular_observaciones_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_osteomuscular_observaciones_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_osteomuscular_observaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_label_cargas' + iSeqRow).bind('change', function() { sc_gs_form_osteomuscular_label_cargas_onchange(this, iSeqRow) });
  $('.sc-ui-checkbox-antecedentes_osteo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-antecedentes_carga' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-sintomas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-fuerza' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sensibilidad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-motilidad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-marcha' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-columna' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-reflejos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tinel_manos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-phanel_manos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-filkestein' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-hombros' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rodillas_cajon' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rodillas_bostezo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-lasegue' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-resultado_examen' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_osteomuscular_id_osteomuscular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_antecedentes_osteo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_antecedentes_osteo();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_antecedentes_osteo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_antecedentes_osteo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_antecedentes_carga_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_antecedentes_carga();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_antecedentes_carga_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_antecedentes_carga_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_antecedentes_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_antecedentes_otros();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_antecedentes_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_antecedentes_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_sintomas_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_sintomas();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_sintomas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_sintomas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_sintomas_otros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_sintomas_otros();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_sintomas_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_sintomas_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_fuerza_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_fuerza();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_fuerza_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_fuerza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_fuerza_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_fuerza_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_fuerza_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_fuerza_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_sensibilidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_sensibilidad();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_sensibilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_sensibilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_sensibilidad_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_sensibilidad_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_sensibilidad_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_sensibilidad_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_motilidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_motilidad();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_motilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_motilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_motilidad_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_motilidad_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_motilidad_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_motilidad_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_marcha_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_marcha();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_marcha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_marcha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_marcha_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_marcha_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_marcha_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_marcha_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_columna_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_columna();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_columna_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_columna_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_columna_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_columna_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_columna_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_columna_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_reflejos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_reflejos();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_reflejos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_reflejos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_reflejos_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_reflejos_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_reflejos_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_reflejos_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_tinel_manos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_tinel_manos();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_tinel_manos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_tinel_manos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_tinelmanos_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_tinelmanos_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_tinelmanos_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_tinelmanos_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_phanel_manos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_phanel_manos();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_phanel_manos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_phanel_manos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_phanelmanos_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_phanelmanos_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_phanelmanos_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_phanelmanos_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_filkestein_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_filkestein();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_filkestein_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_filkestein_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_filkestein_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_filkestein_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_filkestein_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_filkestein_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_hombros_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_hombros();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_hombros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_hombros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_hombros_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_hombros_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_hombros_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_hombros_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_rodillas_cajon_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_rodillas_cajon();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_rodillas_cajon_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_rodillas_cajon_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_rodillascajon_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_rodillascajon_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_rodillascajon_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_rodillascajon_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_rodillas_bostezo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_rodillas_bostezo();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_rodillas_bostezo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_rodillas_bostezo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_rodillasostezo_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_rodillasostezo_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_rodillasostezo_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_rodillasostezo_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_lasegue_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_lasegue();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_lasegue_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_lasegue_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_lasegue_obs_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_lasegue_obs();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_lasegue_obs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_lasegue_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_resultado_examen_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_resultado_examen();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_resultado_examen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_resultado_examen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_observaciones_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_osteomuscular_validate_observaciones();
  scCssBlur(oThis);
}

function sc_gs_form_osteomuscular_observaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_osteomuscular_observaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_osteomuscular_label_cargas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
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
}

function displayChange_block_0(status) {
	displayChange_field("antecedentes_osteo", "", status);
	displayChange_field("antecedentes_carga", "", status);
	displayChange_field("antecedentes_otros", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("sintomas", "", status);
	displayChange_field("sintomas_otros", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("fuerza", "", status);
	displayChange_field("fuerza_obs", "", status);
	displayChange_field("sensibilidad", "", status);
	displayChange_field("sensibilidad_obs", "", status);
	displayChange_field("motilidad", "", status);
	displayChange_field("motilidad_obs", "", status);
	displayChange_field("marcha", "", status);
	displayChange_field("marcha_obs", "", status);
	displayChange_field("columna", "", status);
	displayChange_field("columna_obs", "", status);
	displayChange_field("reflejos", "", status);
	displayChange_field("reflejos_obs", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("tinel_manos", "", status);
	displayChange_field("tinelmanos_obs", "", status);
	displayChange_field("phanel_manos", "", status);
	displayChange_field("phanelmanos_obs", "", status);
	displayChange_field("filkestein", "", status);
	displayChange_field("filkestein_obs", "", status);
	displayChange_field("hombros", "", status);
	displayChange_field("hombros_obs", "", status);
	displayChange_field("rodillas_cajon", "", status);
	displayChange_field("rodillascajon_obs", "", status);
	displayChange_field("rodillas_bostezo", "", status);
	displayChange_field("rodillasostezo_obs", "", status);
	displayChange_field("lasegue", "", status);
	displayChange_field("lasegue_obs", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("resultado_examen", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("observaciones", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_antecedentes_osteo(row, status);
	displayChange_field_antecedentes_carga(row, status);
	displayChange_field_antecedentes_otros(row, status);
	displayChange_field_sintomas(row, status);
	displayChange_field_sintomas_otros(row, status);
	displayChange_field_fuerza(row, status);
	displayChange_field_fuerza_obs(row, status);
	displayChange_field_sensibilidad(row, status);
	displayChange_field_sensibilidad_obs(row, status);
	displayChange_field_motilidad(row, status);
	displayChange_field_motilidad_obs(row, status);
	displayChange_field_marcha(row, status);
	displayChange_field_marcha_obs(row, status);
	displayChange_field_columna(row, status);
	displayChange_field_columna_obs(row, status);
	displayChange_field_reflejos(row, status);
	displayChange_field_reflejos_obs(row, status);
	displayChange_field_tinel_manos(row, status);
	displayChange_field_tinelmanos_obs(row, status);
	displayChange_field_phanel_manos(row, status);
	displayChange_field_phanelmanos_obs(row, status);
	displayChange_field_filkestein(row, status);
	displayChange_field_filkestein_obs(row, status);
	displayChange_field_hombros(row, status);
	displayChange_field_hombros_obs(row, status);
	displayChange_field_rodillas_cajon(row, status);
	displayChange_field_rodillascajon_obs(row, status);
	displayChange_field_rodillas_bostezo(row, status);
	displayChange_field_rodillasostezo_obs(row, status);
	displayChange_field_lasegue(row, status);
	displayChange_field_lasegue_obs(row, status);
	displayChange_field_resultado_examen(row, status);
	displayChange_field_observaciones(row, status);
}

function displayChange_field(field, row, status) {
	if ("antecedentes_osteo" == field) {
		displayChange_field_antecedentes_osteo(row, status);
	}
	if ("antecedentes_carga" == field) {
		displayChange_field_antecedentes_carga(row, status);
	}
	if ("antecedentes_otros" == field) {
		displayChange_field_antecedentes_otros(row, status);
	}
	if ("sintomas" == field) {
		displayChange_field_sintomas(row, status);
	}
	if ("sintomas_otros" == field) {
		displayChange_field_sintomas_otros(row, status);
	}
	if ("fuerza" == field) {
		displayChange_field_fuerza(row, status);
	}
	if ("fuerza_obs" == field) {
		displayChange_field_fuerza_obs(row, status);
	}
	if ("sensibilidad" == field) {
		displayChange_field_sensibilidad(row, status);
	}
	if ("sensibilidad_obs" == field) {
		displayChange_field_sensibilidad_obs(row, status);
	}
	if ("motilidad" == field) {
		displayChange_field_motilidad(row, status);
	}
	if ("motilidad_obs" == field) {
		displayChange_field_motilidad_obs(row, status);
	}
	if ("marcha" == field) {
		displayChange_field_marcha(row, status);
	}
	if ("marcha_obs" == field) {
		displayChange_field_marcha_obs(row, status);
	}
	if ("columna" == field) {
		displayChange_field_columna(row, status);
	}
	if ("columna_obs" == field) {
		displayChange_field_columna_obs(row, status);
	}
	if ("reflejos" == field) {
		displayChange_field_reflejos(row, status);
	}
	if ("reflejos_obs" == field) {
		displayChange_field_reflejos_obs(row, status);
	}
	if ("tinel_manos" == field) {
		displayChange_field_tinel_manos(row, status);
	}
	if ("tinelmanos_obs" == field) {
		displayChange_field_tinelmanos_obs(row, status);
	}
	if ("phanel_manos" == field) {
		displayChange_field_phanel_manos(row, status);
	}
	if ("phanelmanos_obs" == field) {
		displayChange_field_phanelmanos_obs(row, status);
	}
	if ("filkestein" == field) {
		displayChange_field_filkestein(row, status);
	}
	if ("filkestein_obs" == field) {
		displayChange_field_filkestein_obs(row, status);
	}
	if ("hombros" == field) {
		displayChange_field_hombros(row, status);
	}
	if ("hombros_obs" == field) {
		displayChange_field_hombros_obs(row, status);
	}
	if ("rodillas_cajon" == field) {
		displayChange_field_rodillas_cajon(row, status);
	}
	if ("rodillascajon_obs" == field) {
		displayChange_field_rodillascajon_obs(row, status);
	}
	if ("rodillas_bostezo" == field) {
		displayChange_field_rodillas_bostezo(row, status);
	}
	if ("rodillasostezo_obs" == field) {
		displayChange_field_rodillasostezo_obs(row, status);
	}
	if ("lasegue" == field) {
		displayChange_field_lasegue(row, status);
	}
	if ("lasegue_obs" == field) {
		displayChange_field_lasegue_obs(row, status);
	}
	if ("resultado_examen" == field) {
		displayChange_field_resultado_examen(row, status);
	}
	if ("observaciones" == field) {
		displayChange_field_observaciones(row, status);
	}
}

function displayChange_field_antecedentes_osteo(row, status) {
}

function displayChange_field_antecedentes_carga(row, status) {
}

function displayChange_field_antecedentes_otros(row, status) {
}

function displayChange_field_sintomas(row, status) {
}

function displayChange_field_sintomas_otros(row, status) {
}

function displayChange_field_fuerza(row, status) {
}

function displayChange_field_fuerza_obs(row, status) {
}

function displayChange_field_sensibilidad(row, status) {
}

function displayChange_field_sensibilidad_obs(row, status) {
}

function displayChange_field_motilidad(row, status) {
}

function displayChange_field_motilidad_obs(row, status) {
}

function displayChange_field_marcha(row, status) {
}

function displayChange_field_marcha_obs(row, status) {
}

function displayChange_field_columna(row, status) {
}

function displayChange_field_columna_obs(row, status) {
}

function displayChange_field_reflejos(row, status) {
}

function displayChange_field_reflejos_obs(row, status) {
}

function displayChange_field_tinel_manos(row, status) {
}

function displayChange_field_tinelmanos_obs(row, status) {
}

function displayChange_field_phanel_manos(row, status) {
}

function displayChange_field_phanelmanos_obs(row, status) {
}

function displayChange_field_filkestein(row, status) {
}

function displayChange_field_filkestein_obs(row, status) {
}

function displayChange_field_hombros(row, status) {
}

function displayChange_field_hombros_obs(row, status) {
}

function displayChange_field_rodillas_cajon(row, status) {
}

function displayChange_field_rodillascajon_obs(row, status) {
}

function displayChange_field_rodillas_bostezo(row, status) {
}

function displayChange_field_rodillasostezo_obs(row, status) {
}

function displayChange_field_lasegue(row, status) {
}

function displayChange_field_lasegue_obs(row, status) {
}

function displayChange_field_resultado_examen(row, status) {
}

function displayChange_field_observaciones(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_osteomuscular_form" + pageNo).hide();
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_osteomuscular')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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


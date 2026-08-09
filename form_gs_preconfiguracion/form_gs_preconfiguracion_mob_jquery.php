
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
  scEventControl_data["id_preconfig" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["final_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa_ext" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["depto_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["muni_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["depto_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["muni_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dura_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["finalidad_cx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ambito_cx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["forma_cx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_enfpropias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_enffami" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_enfpsiquiatricas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_medicamentos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_alergias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_quirurgicos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_traumaticos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_ginemenarca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_gineciclos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_fur" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ant_gineplanifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_gestaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_partos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_cesareas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_upn" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs_hijosvivos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_fuma" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_psicoactivas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["url_telemedicina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_preconfig" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_preconfig" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["final_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["final_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa_ext" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa_ext" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["depto_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["depto_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["muni_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["muni_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["depto_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["depto_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["muni_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["muni_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dura_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dura_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["finalidad_cx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["finalidad_cx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ambito_cx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ambito_cx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["forma_cx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["forma_cx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_enfpropias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_enfpropias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_enffami" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_enffami" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_enfpsiquiatricas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_enfpsiquiatricas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_medicamentos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_medicamentos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_alergias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_alergias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_quirurgicos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_quirurgicos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_traumaticos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_traumaticos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_ginemenarca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_ginemenarca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_gineciclos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_gineciclos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_fur" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_fur" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ant_gineplanifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ant_gineplanifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_gestaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_gestaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_partos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_partos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_cesareas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_cesareas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_upn" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_upn" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs_hijosvivos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs_hijosvivos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_fuma" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_fuma" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_psicoactivas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_psicoactivas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["url_telemedicina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["url_telemedicina" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("depto_consulta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("muni_consulta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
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
  $('#id_sc_field_id_preconfig' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_id_preconfig_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gs_preconfiguracion_id_preconfig_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gs_preconfiguracion_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_consulta' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_cod_consulta_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gs_preconfiguracion_cod_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_final_consulta' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_final_consulta_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gs_preconfiguracion_final_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa_ext' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_causa_ext_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_gs_preconfiguracion_causa_ext_onfocus(this, iSeqRow) });
  $('#id_sc_field_depto_consulta' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_depto_consulta_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_gs_preconfiguracion_depto_consulta_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gs_preconfiguracion_depto_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_muni_consulta' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_muni_consulta_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_gs_preconfiguracion_muni_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_depto_contacto' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_depto_contacto_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gs_preconfiguracion_depto_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_muni_contacto' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_muni_contacto_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_gs_preconfiguracion_muni_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_dura_consulta' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_dura_consulta_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_gs_preconfiguracion_dura_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_finalidad_cx' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_finalidad_cx_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gs_preconfiguracion_finalidad_cx_onfocus(this, iSeqRow) });
  $('#id_sc_field_ambito_cx' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ambito_cx_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_gs_preconfiguracion_ambito_cx_onfocus(this, iSeqRow) });
  $('#id_sc_field_forma_cx' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_forma_cx_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_gs_preconfiguracion_forma_cx_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_enfpropias' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_enfpropias_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gs_preconfiguracion_ant_enfpropias_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_enffami' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_enffami_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_gs_preconfiguracion_ant_enffami_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_enfpsiquiatricas' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_enfpsiquiatricas_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_gs_preconfiguracion_ant_enfpsiquiatricas_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_medicamentos' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_medicamentos_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_gs_preconfiguracion_ant_medicamentos_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_alergias' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_alergias_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gs_preconfiguracion_ant_alergias_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_quirurgicos' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_quirurgicos_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gs_preconfiguracion_ant_quirurgicos_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_traumaticos' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_traumaticos_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gs_preconfiguracion_ant_traumaticos_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_ginemenarca' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_ginemenarca_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gs_preconfiguracion_ant_ginemenarca_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_gineciclos' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_gineciclos_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gs_preconfiguracion_ant_gineciclos_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_fur' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_fur_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gs_preconfiguracion_ant_fur_onfocus(this, iSeqRow) });
  $('#id_sc_field_ant_gineplanifica' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_ant_gineplanifica_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_gs_preconfiguracion_ant_gineplanifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_gestaciones' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_obs_gestaciones_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_gs_preconfiguracion_obs_gestaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_partos' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_obs_partos_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_gs_preconfiguracion_obs_partos_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_cesareas' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_obs_cesareas_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_gs_preconfiguracion_obs_cesareas_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_upn' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_obs_upn_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_gs_preconfiguracion_obs_upn_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs_hijosvivos' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_obs_hijosvivos_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_gs_preconfiguracion_obs_hijosvivos_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_fuma' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_otros_fuma_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_gs_preconfiguracion_otros_fuma_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_psicoactivas' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_otros_psicoactivas_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_gs_preconfiguracion_otros_psicoactivas_onfocus(this, iSeqRow) });
  $('#id_sc_field_url_telemedicina' + iSeqRow).bind('blur', function() { sc_form_gs_preconfiguracion_url_telemedicina_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_gs_preconfiguracion_url_telemedicina_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_gs_preconfiguracion_id_preconfig_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_id_preconfig();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_id_preconfig_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_cod_consulta_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_cod_consulta();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_cod_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_final_consulta_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_final_consulta();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_final_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_causa_ext_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_causa_ext();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_causa_ext_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_depto_consulta_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_depto_consulta();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_depto_consulta_onchange(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_refresh_depto_consulta();
}

function sc_form_gs_preconfiguracion_depto_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_muni_consulta_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_muni_consulta();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_muni_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_depto_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_depto_contacto();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_depto_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_muni_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_muni_contacto();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_muni_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_dura_consulta_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_dura_consulta();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_dura_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_finalidad_cx_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_finalidad_cx();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_finalidad_cx_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ambito_cx_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ambito_cx();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ambito_cx_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_forma_cx_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_forma_cx();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_forma_cx_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_enfpropias_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_enfpropias();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_enfpropias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_enffami_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_enffami();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_enffami_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_enfpsiquiatricas_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_enfpsiquiatricas();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_enfpsiquiatricas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_medicamentos_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_medicamentos();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_medicamentos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_alergias_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_alergias();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_alergias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_quirurgicos_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_quirurgicos();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_quirurgicos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_traumaticos_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_traumaticos();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_traumaticos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_ginemenarca_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_ginemenarca();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_ginemenarca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_gineciclos_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_gineciclos();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_gineciclos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_fur_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_fur();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_fur_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_ant_gineplanifica_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_ant_gineplanifica();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_ant_gineplanifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_obs_gestaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_obs_gestaciones();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_obs_gestaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_obs_partos_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_obs_partos();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_obs_partos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_obs_cesareas_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_obs_cesareas();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_obs_cesareas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_obs_upn_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_obs_upn();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_obs_upn_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_obs_hijosvivos_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_obs_hijosvivos();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_obs_hijosvivos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_otros_fuma_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_otros_fuma();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_otros_fuma_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_otros_psicoactivas_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_otros_psicoactivas();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_otros_psicoactivas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_gs_preconfiguracion_url_telemedicina_onblur(oThis, iSeqRow) {
  do_ajax_form_gs_preconfiguracion_mob_validate_url_telemedicina();
  scCssBlur(oThis);
}

function sc_form_gs_preconfiguracion_url_telemedicina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_preconfig", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("cod_consulta", "", status);
	displayChange_field("final_consulta", "", status);
	displayChange_field("causa_ext", "", status);
	displayChange_field("depto_consulta", "", status);
	displayChange_field("muni_consulta", "", status);
	displayChange_field("depto_contacto", "", status);
	displayChange_field("muni_contacto", "", status);
	displayChange_field("dura_consulta", "", status);
	displayChange_field("finalidad_cx", "", status);
	displayChange_field("ambito_cx", "", status);
	displayChange_field("forma_cx", "", status);
	displayChange_field("ant_enfpropias", "", status);
	displayChange_field("ant_enffami", "", status);
	displayChange_field("ant_enfpsiquiatricas", "", status);
	displayChange_field("ant_medicamentos", "", status);
	displayChange_field("ant_alergias", "", status);
	displayChange_field("ant_quirurgicos", "", status);
	displayChange_field("ant_traumaticos", "", status);
	displayChange_field("ant_ginemenarca", "", status);
	displayChange_field("ant_gineciclos", "", status);
	displayChange_field("ant_fur", "", status);
	displayChange_field("ant_gineplanifica", "", status);
	displayChange_field("obs_gestaciones", "", status);
	displayChange_field("obs_partos", "", status);
	displayChange_field("obs_cesareas", "", status);
	displayChange_field("obs_upn", "", status);
	displayChange_field("obs_hijosvivos", "", status);
	displayChange_field("otros_fuma", "", status);
	displayChange_field("otros_psicoactivas", "", status);
	displayChange_field("url_telemedicina", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_preconfig(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_cod_consulta(row, status);
	displayChange_field_final_consulta(row, status);
	displayChange_field_causa_ext(row, status);
	displayChange_field_depto_consulta(row, status);
	displayChange_field_muni_consulta(row, status);
	displayChange_field_depto_contacto(row, status);
	displayChange_field_muni_contacto(row, status);
	displayChange_field_dura_consulta(row, status);
	displayChange_field_finalidad_cx(row, status);
	displayChange_field_ambito_cx(row, status);
	displayChange_field_forma_cx(row, status);
	displayChange_field_ant_enfpropias(row, status);
	displayChange_field_ant_enffami(row, status);
	displayChange_field_ant_enfpsiquiatricas(row, status);
	displayChange_field_ant_medicamentos(row, status);
	displayChange_field_ant_alergias(row, status);
	displayChange_field_ant_quirurgicos(row, status);
	displayChange_field_ant_traumaticos(row, status);
	displayChange_field_ant_ginemenarca(row, status);
	displayChange_field_ant_gineciclos(row, status);
	displayChange_field_ant_fur(row, status);
	displayChange_field_ant_gineplanifica(row, status);
	displayChange_field_obs_gestaciones(row, status);
	displayChange_field_obs_partos(row, status);
	displayChange_field_obs_cesareas(row, status);
	displayChange_field_obs_upn(row, status);
	displayChange_field_obs_hijosvivos(row, status);
	displayChange_field_otros_fuma(row, status);
	displayChange_field_otros_psicoactivas(row, status);
	displayChange_field_url_telemedicina(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_preconfig" == field) {
		displayChange_field_id_preconfig(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("cod_consulta" == field) {
		displayChange_field_cod_consulta(row, status);
	}
	if ("final_consulta" == field) {
		displayChange_field_final_consulta(row, status);
	}
	if ("causa_ext" == field) {
		displayChange_field_causa_ext(row, status);
	}
	if ("depto_consulta" == field) {
		displayChange_field_depto_consulta(row, status);
	}
	if ("muni_consulta" == field) {
		displayChange_field_muni_consulta(row, status);
	}
	if ("depto_contacto" == field) {
		displayChange_field_depto_contacto(row, status);
	}
	if ("muni_contacto" == field) {
		displayChange_field_muni_contacto(row, status);
	}
	if ("dura_consulta" == field) {
		displayChange_field_dura_consulta(row, status);
	}
	if ("finalidad_cx" == field) {
		displayChange_field_finalidad_cx(row, status);
	}
	if ("ambito_cx" == field) {
		displayChange_field_ambito_cx(row, status);
	}
	if ("forma_cx" == field) {
		displayChange_field_forma_cx(row, status);
	}
	if ("ant_enfpropias" == field) {
		displayChange_field_ant_enfpropias(row, status);
	}
	if ("ant_enffami" == field) {
		displayChange_field_ant_enffami(row, status);
	}
	if ("ant_enfpsiquiatricas" == field) {
		displayChange_field_ant_enfpsiquiatricas(row, status);
	}
	if ("ant_medicamentos" == field) {
		displayChange_field_ant_medicamentos(row, status);
	}
	if ("ant_alergias" == field) {
		displayChange_field_ant_alergias(row, status);
	}
	if ("ant_quirurgicos" == field) {
		displayChange_field_ant_quirurgicos(row, status);
	}
	if ("ant_traumaticos" == field) {
		displayChange_field_ant_traumaticos(row, status);
	}
	if ("ant_ginemenarca" == field) {
		displayChange_field_ant_ginemenarca(row, status);
	}
	if ("ant_gineciclos" == field) {
		displayChange_field_ant_gineciclos(row, status);
	}
	if ("ant_fur" == field) {
		displayChange_field_ant_fur(row, status);
	}
	if ("ant_gineplanifica" == field) {
		displayChange_field_ant_gineplanifica(row, status);
	}
	if ("obs_gestaciones" == field) {
		displayChange_field_obs_gestaciones(row, status);
	}
	if ("obs_partos" == field) {
		displayChange_field_obs_partos(row, status);
	}
	if ("obs_cesareas" == field) {
		displayChange_field_obs_cesareas(row, status);
	}
	if ("obs_upn" == field) {
		displayChange_field_obs_upn(row, status);
	}
	if ("obs_hijosvivos" == field) {
		displayChange_field_obs_hijosvivos(row, status);
	}
	if ("otros_fuma" == field) {
		displayChange_field_otros_fuma(row, status);
	}
	if ("otros_psicoactivas" == field) {
		displayChange_field_otros_psicoactivas(row, status);
	}
	if ("url_telemedicina" == field) {
		displayChange_field_url_telemedicina(row, status);
	}
}

function displayChange_field_id_preconfig(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_cod_consulta(row, status) {
}

function displayChange_field_final_consulta(row, status) {
}

function displayChange_field_causa_ext(row, status) {
}

function displayChange_field_depto_consulta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_depto_consulta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_depto_consulta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "depto_consulta");
	}
}

function displayChange_field_muni_consulta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_muni_consulta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_muni_consulta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "muni_consulta");
	}
}

function displayChange_field_depto_contacto(row, status) {
}

function displayChange_field_muni_contacto(row, status) {
}

function displayChange_field_dura_consulta(row, status) {
}

function displayChange_field_finalidad_cx(row, status) {
}

function displayChange_field_ambito_cx(row, status) {
}

function displayChange_field_forma_cx(row, status) {
}

function displayChange_field_ant_enfpropias(row, status) {
}

function displayChange_field_ant_enffami(row, status) {
}

function displayChange_field_ant_enfpsiquiatricas(row, status) {
}

function displayChange_field_ant_medicamentos(row, status) {
}

function displayChange_field_ant_alergias(row, status) {
}

function displayChange_field_ant_quirurgicos(row, status) {
}

function displayChange_field_ant_traumaticos(row, status) {
}

function displayChange_field_ant_ginemenarca(row, status) {
}

function displayChange_field_ant_gineciclos(row, status) {
}

function displayChange_field_ant_fur(row, status) {
}

function displayChange_field_ant_gineplanifica(row, status) {
}

function displayChange_field_obs_gestaciones(row, status) {
}

function displayChange_field_obs_partos(row, status) {
}

function displayChange_field_obs_cesareas(row, status) {
}

function displayChange_field_obs_upn(row, status) {
}

function displayChange_field_obs_hijosvivos(row, status) {
}

function displayChange_field_otros_fuma(row, status) {
}

function displayChange_field_otros_psicoactivas(row, status) {
}

function displayChange_field_url_telemedicina(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_depto_consulta("all", "on");
	displayChange_field_muni_consulta("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_gs_preconfiguracion_mob_form" + pageNo).hide();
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
  if (null == specificField || "depto_consulta" == specificField) {
    scJQSelect2Add_depto_consulta(seqRow);
  }
  if (null == specificField || "muni_consulta" == specificField) {
    scJQSelect2Add_muni_consulta(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_depto_consulta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_depto_consulta_obj" : "#id_sc_field_depto_consulta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_depto_consulta_obj',
      dropdownCssClass: 'css_depto_consulta_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_muni_consulta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_muni_consulta_obj" : "#id_sc_field_muni_consulta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_muni_consulta_obj',
      dropdownCssClass: 'css_muni_consulta_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_depto_consulta) { displayChange_field_depto_consulta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_muni_consulta) { displayChange_field_muni_consulta(iLine, "on"); } }, 150);
} // scJQElementsAdd


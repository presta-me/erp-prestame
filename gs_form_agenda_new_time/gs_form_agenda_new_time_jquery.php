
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
  scEventControl_data["id_paciente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_sala" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["start_time" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["end_time" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_solicitud" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_asign_req" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["remitido_por" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tele_medicina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medico_asistente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medico_audiometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medico_optometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medico_espirtometria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enlace_meets" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_paciente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_paciente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_sala" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_sala" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["start_time" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["start_time" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["end_time" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["end_time" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_solicitud" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_solicitud" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_asign_req" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_asign_req" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["remitido_por" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["remitido_por" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tele_medicina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tele_medicina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medico_asistente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medico_asistente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medico_audiometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medico_audiometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medico_optometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medico_optometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medico_espirtometria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medico_espirtometria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enlace_meets" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enlace_meets" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_paciente" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_sala" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medico_asistente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medico_audiometria" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medico_optometria" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medico_espirtometria" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("start_time" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_id_onchange(this, iSeqRow) });
  $('#id_sc_field_title' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_title_onchange(this, iSeqRow) });
  $('#id_sc_field_description' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_description_onchange(this, iSeqRow) });
  $('#id_sc_field_start_date' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_start_date_onchange(this, iSeqRow) });
  $('#id_sc_field_start_time' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_start_time_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_agenda_new_time_start_time_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_agenda_new_time_start_time_onfocus(this, iSeqRow) });
  $('#id_sc_field_end_date' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_end_date_onchange(this, iSeqRow) });
  $('#id_sc_field_end_time' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_end_time_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_form_agenda_new_time_end_time_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_form_agenda_new_time_end_time_onfocus(this, iSeqRow) });
  $('#id_sc_field_recurrence' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_recurrence_onchange(this, iSeqRow) });
  $('#id_sc_field_period' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_period_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_cita' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_tipo_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_id_medico' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_id_medico_onchange(this, iSeqRow) });
  $('#id_sc_field_medico_asistente' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_medico_asistente_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_agenda_new_time_medico_asistente_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_agenda_new_time_medico_asistente_onfocus(this, iSeqRow) });
  $('#id_sc_field_medico_audiometria' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_medico_audiometria_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_agenda_new_time_medico_audiometria_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_agenda_new_time_medico_audiometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_medico_optometria' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_medico_optometria_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_agenda_new_time_medico_optometria_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_agenda_new_time_medico_optometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_medico_espirtometria' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_medico_espirtometria_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_agenda_new_time_medico_espirtometria_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_agenda_new_time_medico_espirtometria_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_paciente' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_id_paciente_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_agenda_new_time_id_paciente_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_agenda_new_time_id_paciente_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_cita' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_estado_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_solicitud' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_fecha_solicitud_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_agenda_new_time_fecha_solicitud_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_agenda_new_time_fecha_solicitud_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_asign_req' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_fecha_asign_req_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_agenda_new_time_fecha_asign_req_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_agenda_new_time_fecha_asign_req_onfocus(this, iSeqRow) });
  $('#id_sc_field_diff_req_asign' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_diff_req_asign_onchange(this, iSeqRow) });
  $('#id_sc_field_dif_sol_asign' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_dif_sol_asign_onchange(this, iSeqRow) });
  $('#id_sc_field_reminder' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_reminder_onchange(this, iSeqRow) });
  $('#id_sc_field_category' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_category_onchange(this, iSeqRow) });
  $('#id_sc_field_id_api' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_id_api_onchange(this, iSeqRow) });
  $('#id_sc_field_id_event_google' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_id_event_google_onchange(this, iSeqRow) });
  $('#id_sc_field_recur_info' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_recur_info_onchange(this, iSeqRow) });
  $('#id_sc_field_event_color' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_event_color_onchange(this, iSeqRow) });
  $('#id_sc_field_creator' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_creator_onchange(this, iSeqRow) });
  $('#id_sc_field_remitido_por' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_remitido_por_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_agenda_new_time_remitido_por_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_agenda_new_time_remitido_por_onfocus(this, iSeqRow) });
  $('#id_sc_field_tele_medicina' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_tele_medicina_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_agenda_new_time_tele_medicina_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_agenda_new_time_tele_medicina_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_consulta' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_tipo_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_agenda' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_tipo_agenda_onchange(this, iSeqRow) });
  $('#id_sc_field_id_sala' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_id_sala_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_agenda_new_time_id_sala_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_agenda_new_time_id_sala_onfocus(this, iSeqRow) });
  $('#id_sc_field_primera_consulta' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_primera_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_enlace_meets' + iSeqRow).bind('blur', function() { sc_gs_form_agenda_new_time_enlace_meets_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_agenda_new_time_enlace_meets_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_agenda_new_time_enlace_meets_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_consulta' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_valor_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_hora_llegada' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_hora_llegada_onchange(this, iSeqRow) });
  $('#id_sc_field_firma_paciente' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_firma_paciente_onchange(this, iSeqRow) });
  $('#id_sc_field_info_consulta' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_info_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_mail_reminder' + iSeqRow).bind('change', function() { sc_gs_form_agenda_new_time_mail_reminder_onchange(this, iSeqRow) });
  $('.sc-ui-radio-tele_medicina' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_agenda_new_time_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_title_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_description_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_start_date_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_start_time_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_start_time();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_start_time_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_agenda_new_time_event_start_time_onchange();
}

function sc_gs_form_agenda_new_time_start_time_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_end_date_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_end_time_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_end_time();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_end_time_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_end_time_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_recurrence_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_period_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_tipo_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_id_medico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_medico_asistente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_medico_asistente();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_medico_asistente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_medico_asistente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_medico_audiometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_medico_audiometria();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_medico_audiometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_medico_audiometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_medico_optometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_medico_optometria();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_medico_optometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_medico_optometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_medico_espirtometria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_medico_espirtometria();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_medico_espirtometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_medico_espirtometria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_id_paciente_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_id_paciente();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_id_paciente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_id_paciente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_estado_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_fecha_solicitud_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_fecha_solicitud();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_fecha_solicitud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_fecha_solicitud_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_fecha_asign_req_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_fecha_asign_req();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_fecha_asign_req_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_fecha_asign_req_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_diff_req_asign_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_dif_sol_asign_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_reminder_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_category_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_id_api_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_id_event_google_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_recur_info_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_event_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_creator_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_remitido_por_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_remitido_por();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_remitido_por_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_remitido_por_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_tele_medicina_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_tele_medicina();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_tele_medicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_tele_medicina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_tipo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_tipo_agenda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_id_sala_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_id_sala();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_id_sala_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_id_sala_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_primera_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_enlace_meets_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_agenda_new_time_validate_enlace_meets();
  scCssBlur(oThis);
}

function sc_gs_form_agenda_new_time_enlace_meets_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_enlace_meets_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_agenda_new_time_valor_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_hora_llegada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_firma_paciente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_info_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_agenda_new_time_mail_reminder_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_paciente", "", status);
	displayChange_field("id_sala", "", status);
	displayChange_field("start_time", "", status);
	displayChange_field("end_time", "", status);
	displayChange_field("fecha_solicitud", "", status);
	displayChange_field("fecha_asign_req", "", status);
	displayChange_field("remitido_por", "", status);
	displayChange_field("tele_medicina", "", status);
	displayChange_field("medico_asistente", "", status);
	displayChange_field("medico_audiometria", "", status);
	displayChange_field("medico_optometria", "", status);
	displayChange_field("medico_espirtometria", "", status);
	displayChange_field("enlace_meets", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_paciente(row, status);
	displayChange_field_id_sala(row, status);
	displayChange_field_start_time(row, status);
	displayChange_field_end_time(row, status);
	displayChange_field_fecha_solicitud(row, status);
	displayChange_field_fecha_asign_req(row, status);
	displayChange_field_remitido_por(row, status);
	displayChange_field_tele_medicina(row, status);
	displayChange_field_medico_asistente(row, status);
	displayChange_field_medico_audiometria(row, status);
	displayChange_field_medico_optometria(row, status);
	displayChange_field_medico_espirtometria(row, status);
	displayChange_field_enlace_meets(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_paciente" == field) {
		displayChange_field_id_paciente(row, status);
	}
	if ("id_sala" == field) {
		displayChange_field_id_sala(row, status);
	}
	if ("start_time" == field) {
		displayChange_field_start_time(row, status);
	}
	if ("end_time" == field) {
		displayChange_field_end_time(row, status);
	}
	if ("fecha_solicitud" == field) {
		displayChange_field_fecha_solicitud(row, status);
	}
	if ("fecha_asign_req" == field) {
		displayChange_field_fecha_asign_req(row, status);
	}
	if ("remitido_por" == field) {
		displayChange_field_remitido_por(row, status);
	}
	if ("tele_medicina" == field) {
		displayChange_field_tele_medicina(row, status);
	}
	if ("medico_asistente" == field) {
		displayChange_field_medico_asistente(row, status);
	}
	if ("medico_audiometria" == field) {
		displayChange_field_medico_audiometria(row, status);
	}
	if ("medico_optometria" == field) {
		displayChange_field_medico_optometria(row, status);
	}
	if ("medico_espirtometria" == field) {
		displayChange_field_medico_espirtometria(row, status);
	}
	if ("enlace_meets" == field) {
		displayChange_field_enlace_meets(row, status);
	}
}

function displayChange_field_id_paciente(row, status) {
}

function displayChange_field_id_sala(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_id_sala__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_id_sala" + row).select2("destroy");
		}
		scJQSelect2Add(row, "id_sala");
	}
}

function displayChange_field_start_time(row, status) {
}

function displayChange_field_end_time(row, status) {
}

function displayChange_field_fecha_solicitud(row, status) {
}

function displayChange_field_fecha_asign_req(row, status) {
}

function displayChange_field_remitido_por(row, status) {
}

function displayChange_field_tele_medicina(row, status) {
}

function displayChange_field_medico_asistente(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medico_asistente__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medico_asistente" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medico_asistente");
	}
}

function displayChange_field_medico_audiometria(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medico_audiometria__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medico_audiometria" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medico_audiometria");
	}
}

function displayChange_field_medico_optometria(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medico_optometria__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medico_optometria" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medico_optometria");
	}
}

function displayChange_field_medico_espirtometria(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_medico_espirtometria__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_medico_espirtometria" + row).select2("destroy");
		}
		scJQSelect2Add(row, "medico_espirtometria");
	}
}

function displayChange_field_enlace_meets(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_id_sala("all", "on");
	displayChange_field_medico_asistente("all", "on");
	displayChange_field_medico_audiometria("all", "on");
	displayChange_field_medico_optometria("all", "on");
	displayChange_field_medico_espirtometria("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_agenda_new_time_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_solicitud" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_solicitud" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_gs_form_agenda_new_time_validate_fecha_solicitud(iSeqRow); }, 200);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_solicitud']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_fecha_asign_req" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_asign_req" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_gs_form_agenda_new_time_validate_fecha_asign_req(iSeqRow); }, 200);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_asign_req']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_start_date" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_start_date" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_agenda_new_time_validate_start_date(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['start_date']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_end_date" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_end_date" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_form_agenda_new_time_validate_end_date(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['end_date']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

var sc_jq_timepicker_value = {};

function scJQTimePickerAdd(iSeqRow) {
  $("#id_sc_field_start_time" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_start_time" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_start_time" + iSeqRow] != dateText) {
        $("#id_sc_field_start_time" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

  $("#id_sc_field_end_time" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_end_time" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_end_time" + iSeqRow] != dateText) {
        $("#id_sc_field_end_time" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

} // scJQTimePickerAdd

function scJQColorPickerAdd(iSeqRow) {
  $("#event_color" + iSeqRow + "_cor").ColorPicker({
    onShow: function(colpkr) {
      $(colpkr).fadeIn(500);
      return false;
    },
    onHide: function(colpkr) {
      $(colpkr).fadeOut(500);
      return false;
    },
    onChange: function(hsb, hex, rgb) {
      $("#id_sc_field_event_color" + iSeqRow).val("#" + hex);
    },
    onSubmit: function(hsb, hex, rgb, el) {
      $("#id_sc_field_event_color" + iSeqRow).val("#" + hex);
      $(el).ColorPickerHide();
    },
    onBeforeShow: function() {
      var origVal = $("#id_sc_field_event_color" + iSeqRow).val();
      if ("#" == origVal.substr(0, 1)) {
        origVal = origVal.substr(1);
      }
      $(this).ColorPickerSetColor(origVal);
    }
  });
} // scJQColorPickerAdd

function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_firma_paciente" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_form_agenda_new_time_ul_save.php",
    dropZone: $("#hidden_field_data_firma_paciente" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'firma_paciente'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_firma_paciente" + iSeqRow);
        loaderContent = $("#id_img_loader_firma_paciente" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_firma_paciente" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_firma_paciente" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_firma_paciente" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_firma_paciente" + iSeqRow).val("");
      $("#id_sc_field_firma_paciente_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_firma_paciente_ul_type" + iSeqRow).val(fileData[0].type);
      var_ajax_img_firma_paciente = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_image_source;
      var_ajax_img_thumb = '<?php echo $this->Ini->path_imag_temp; ?>/' + fileData[0].sc_thumb_prot;
      thumbDisplay = ("" == var_ajax_img_firma_paciente) ? "none" : "";
      $("#id_ajax_img_firma_paciente" + iSeqRow).attr("src", var_ajax_img_thumb);
      $("#id_ajax_img_firma_paciente" + iSeqRow).css("display", thumbDisplay);
      if (document.F1.temp_out1_firma_paciente) {
        document.F1.temp_out_firma_paciente.value = var_ajax_img_thumb;
        document.F1.temp_out1_firma_paciente.value = var_ajax_img_firma_paciente;
      }
      else if (document.F1.temp_out_firma_paciente) {
        document.F1.temp_out_firma_paciente.value = var_ajax_img_firma_paciente;
      }
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_firma_paciente" + iSeqRow).css("display", checkDisplay);
      $("#txt_ajax_img_firma_paciente" + iSeqRow).html(fileData[0].name);
      $("#txt_ajax_img_firma_paciente" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_firma_paciente" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_agenda_new_time')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "id_sala" == specificField) {
    scJQSelect2Add_id_sala(seqRow);
  }
  if (null == specificField || "medico_asistente" == specificField) {
    scJQSelect2Add_medico_asistente(seqRow);
  }
  if (null == specificField || "medico_audiometria" == specificField) {
    scJQSelect2Add_medico_audiometria(seqRow);
  }
  if (null == specificField || "medico_optometria" == specificField) {
    scJQSelect2Add_medico_optometria(seqRow);
  }
  if (null == specificField || "medico_espirtometria" == specificField) {
    scJQSelect2Add_medico_espirtometria(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_id_sala(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_id_sala_obj" : "#id_sc_field_id_sala" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_id_sala_obj',
      dropdownCssClass: 'css_id_sala_obj',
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

function scJQSelect2Add_medico_asistente(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medico_asistente_obj" : "#id_sc_field_medico_asistente" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medico_asistente_obj',
      dropdownCssClass: 'css_medico_asistente_obj',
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

function scJQSelect2Add_medico_audiometria(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medico_audiometria_obj" : "#id_sc_field_medico_audiometria" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medico_audiometria_obj',
      dropdownCssClass: 'css_medico_audiometria_obj',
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

function scJQSelect2Add_medico_optometria(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medico_optometria_obj" : "#id_sc_field_medico_optometria" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medico_optometria_obj',
      dropdownCssClass: 'css_medico_optometria_obj',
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

function scJQSelect2Add_medico_espirtometria(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_medico_espirtometria_obj" : "#id_sc_field_medico_espirtometria" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_medico_espirtometria_obj',
      dropdownCssClass: 'css_medico_espirtometria_obj',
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
  scJQCalendarAdd(iLine);
  scJQTimePickerAdd(iLine);
  scJQColorPickerAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_id_sala) { displayChange_field_id_sala(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medico_asistente) { displayChange_field_medico_asistente(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medico_audiometria) { displayChange_field_medico_audiometria(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medico_optometria) { displayChange_field_medico_optometria(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medico_espirtometria) { displayChange_field_medico_espirtometria(iLine, "on"); } }, 150);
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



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
  scEventControl_data["title" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cita" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_medico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["medico_asistente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tele_medicina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_asign_req" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["start_date" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["start_time" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["end_time" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["category" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["remitido_por" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primera_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enlace_meets" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_agenda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["notificar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_paciente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_paciente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["title" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["title" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cita" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cita" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_medico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_medico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["medico_asistente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["medico_asistente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tele_medicina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tele_medicina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_asign_req" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_asign_req" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["start_date" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["start_date" + iSeqRow]["change"]) {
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
  if (scEventControl_data["category" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["category" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["remitido_por" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["remitido_por" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primera_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primera_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enlace_meets" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enlace_meets" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_agenda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_agenda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["notificar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["notificar" + iSeqRow]["change"]) {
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
  if ("tipo_cita" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_medico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("medico_asistente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("category" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("recurrence" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("period" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_id_onchange(this, iSeqRow) });
  $('#id_sc_field_title' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_title_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_agenda_especialista_title_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_agenda_especialista_title_onfocus(this, iSeqRow) });
  $('#id_sc_field_description' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_description_onchange(this, iSeqRow) });
  $('#id_sc_field_start_date' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_start_date_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_agenda_especialista_start_date_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_agenda_especialista_start_date_onfocus(this, iSeqRow) });
  $('#id_sc_field_start_time' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_start_time_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_agenda_especialista_start_time_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_agenda_especialista_start_time_onfocus(this, iSeqRow) });
  $('#id_sc_field_end_date' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_end_date_onchange(this, iSeqRow) });
  $('#id_sc_field_end_time' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_end_time_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_agenda_especialista_end_time_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_agenda_especialista_end_time_onfocus(this, iSeqRow) });
  $('#id_sc_field_recurrence' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_recurrence_onchange(this, iSeqRow) });
  $('#id_sc_field_period' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_period_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_cita' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_tipo_cita_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_agenda_especialista_tipo_cita_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_agenda_especialista_tipo_cita_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_medico' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_id_medico_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_agenda_especialista_id_medico_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_agenda_especialista_id_medico_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_paciente' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_id_paciente_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_agenda_especialista_id_paciente_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_agenda_especialista_id_paciente_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_cita' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_estado_cita_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_solicitud' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_fecha_solicitud_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_asign_req' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_fecha_asign_req_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_agenda_especialista_fecha_asign_req_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_agenda_especialista_fecha_asign_req_onfocus(this, iSeqRow) });
  $('#id_sc_field_diff_req_asign' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_diff_req_asign_onchange(this, iSeqRow) });
  $('#id_sc_field_dif_sol_asign' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_dif_sol_asign_onchange(this, iSeqRow) });
  $('#id_sc_field_reminder' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_reminder_onchange(this, iSeqRow) });
  $('#id_sc_field_category' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_category_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_agenda_especialista_category_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_agenda_especialista_category_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_api' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_id_api_onchange(this, iSeqRow) });
  $('#id_sc_field_id_event_google' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_id_event_google_onchange(this, iSeqRow) });
  $('#id_sc_field_recur_info' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_recur_info_onchange(this, iSeqRow) });
  $('#id_sc_field_event_color' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_event_color_onchange(this, iSeqRow) });
  $('#id_sc_field_creator' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_creator_onchange(this, iSeqRow) });
  $('#id_sc_field_remitido_por' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_remitido_por_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_agenda_especialista_remitido_por_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_agenda_especialista_remitido_por_onfocus(this, iSeqRow) });
  $('#id_sc_field_tele_medicina' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_tele_medicina_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_agenda_especialista_tele_medicina_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_gs_agenda_especialista_tele_medicina_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_agenda_especialista_tele_medicina_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_consulta' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_tipo_consulta_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_agenda_especialista_tipo_consulta_onchange(this, iSeqRow) })
                                           .bind('click', function() { sc_gs_agenda_especialista_tipo_consulta_onclick(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_agenda_especialista_tipo_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_agenda' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_tipo_agenda_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_agenda_especialista_tipo_agenda_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_agenda_especialista_tipo_agenda_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_sala' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_id_sala_onchange(this, iSeqRow) });
  $('#id_sc_field_primera_consulta' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_primera_consulta_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_agenda_especialista_primera_consulta_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_agenda_especialista_primera_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_enlace_meets' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_enlace_meets_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_agenda_especialista_enlace_meets_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_agenda_especialista_enlace_meets_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_consulta' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_valor_consulta_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_agenda_especialista_valor_consulta_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_agenda_especialista_valor_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_hora_llegada' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_hora_llegada_onchange(this, iSeqRow) });
  $('#id_sc_field_firma_paciente' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_firma_paciente_onchange(this, iSeqRow) });
  $('#id_sc_field_info_consulta' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_info_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_mail_reminder' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista_mail_reminder_onchange(this, iSeqRow) });
  $('#id_sc_field_medico_asistente' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_medico_asistente_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_agenda_especialista_medico_asistente_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_agenda_especialista_medico_asistente_onfocus(this, iSeqRow) });
  $('#id_sc_field___calend_all_day__' + iSeqRow).bind('change', function() { sc_gs_agenda_especialista___calend_all_day___onchange(this, iSeqRow) });
  $('#id_sc_field_notificar' + iSeqRow).bind('blur', function() { sc_gs_agenda_especialista_notificar_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_agenda_especialista_notificar_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_agenda_especialista_notificar_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tele_medicina' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_consulta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-primera_consulta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-notificar' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-__calend_all_day__' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_agenda_especialista_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_title_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_title();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_title_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_title_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_description_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_start_date_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_start_date();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_start_date_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_start_date_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_start_time_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_start_time();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_start_time_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_agenda_especialista_event_start_time_onchange();
}

function sc_gs_agenda_especialista_start_time_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_end_date_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_end_time_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_end_time();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_end_time_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_end_time_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_recurrence_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_period_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_tipo_cita_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_tipo_cita();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_tipo_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_agenda_especialista_refresh_tipo_cita();
}

function sc_gs_agenda_especialista_tipo_cita_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_id_medico_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_id_medico();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_id_medico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_id_medico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_id_paciente_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_id_paciente();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_id_paciente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_id_paciente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_estado_cita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_fecha_solicitud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_fecha_asign_req_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_fecha_asign_req();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_fecha_asign_req_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_fecha_asign_req_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_diff_req_asign_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_dif_sol_asign_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_reminder_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_category_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_category();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_category_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_category_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_id_api_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_id_event_google_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_recur_info_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_event_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_creator_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_remitido_por_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_remitido_por();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_remitido_por_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_remitido_por_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_tele_medicina_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_tele_medicina();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_tele_medicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_tele_medicina_onclick(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_event_tele_medicina_onclick();
}

function sc_gs_agenda_especialista_tele_medicina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_tipo_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_tipo_consulta();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_tipo_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_tipo_consulta_onclick(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_event_tipo_consulta_onclick();
}

function sc_gs_agenda_especialista_tipo_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_tipo_agenda_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_tipo_agenda();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_tipo_agenda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_tipo_agenda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_id_sala_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_primera_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_primera_consulta();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_primera_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_primera_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_enlace_meets_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_enlace_meets();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_enlace_meets_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_enlace_meets_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_valor_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_valor_consulta();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_valor_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_valor_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista_hora_llegada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_firma_paciente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_info_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_mail_reminder_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_medico_asistente_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_medico_asistente();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_medico_asistente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_medico_asistente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_agenda_especialista___calend_all_day___onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_notificar_onblur(oThis, iSeqRow) {
  do_ajax_gs_agenda_especialista_validate_notificar();
  scCssBlur(oThis);
}

function sc_gs_agenda_especialista_notificar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_agenda_especialista_notificar_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("id_paciente", "", status);
	displayChange_field("title", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tipo_cita", "", status);
	displayChange_field("id_medico", "", status);
	displayChange_field("medico_asistente", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tele_medicina", "", status);
	displayChange_field("tipo_consulta", "", status);
	displayChange_field("fecha_asign_req", "", status);
	displayChange_field("start_date", "", status);
	displayChange_field("start_time", "", status);
	displayChange_field("end_time", "", status);
	displayChange_field("category", "", status);
	displayChange_field("remitido_por", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("primera_consulta", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("enlace_meets", "", status);
	displayChange_field("valor_consulta", "", status);
	displayChange_field("tipo_agenda", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("notificar", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_paciente(row, status);
	displayChange_field_title(row, status);
	displayChange_field_tipo_cita(row, status);
	displayChange_field_id_medico(row, status);
	displayChange_field_medico_asistente(row, status);
	displayChange_field_tele_medicina(row, status);
	displayChange_field_tipo_consulta(row, status);
	displayChange_field_fecha_asign_req(row, status);
	displayChange_field_start_date(row, status);
	displayChange_field_start_time(row, status);
	displayChange_field_end_time(row, status);
	displayChange_field_category(row, status);
	displayChange_field_remitido_por(row, status);
	displayChange_field_primera_consulta(row, status);
	displayChange_field_enlace_meets(row, status);
	displayChange_field_valor_consulta(row, status);
	displayChange_field_tipo_agenda(row, status);
	displayChange_field_notificar(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_paciente" == field) {
		displayChange_field_id_paciente(row, status);
	}
	if ("title" == field) {
		displayChange_field_title(row, status);
	}
	if ("tipo_cita" == field) {
		displayChange_field_tipo_cita(row, status);
	}
	if ("id_medico" == field) {
		displayChange_field_id_medico(row, status);
	}
	if ("medico_asistente" == field) {
		displayChange_field_medico_asistente(row, status);
	}
	if ("tele_medicina" == field) {
		displayChange_field_tele_medicina(row, status);
	}
	if ("tipo_consulta" == field) {
		displayChange_field_tipo_consulta(row, status);
	}
	if ("fecha_asign_req" == field) {
		displayChange_field_fecha_asign_req(row, status);
	}
	if ("start_date" == field) {
		displayChange_field_start_date(row, status);
	}
	if ("start_time" == field) {
		displayChange_field_start_time(row, status);
	}
	if ("end_time" == field) {
		displayChange_field_end_time(row, status);
	}
	if ("category" == field) {
		displayChange_field_category(row, status);
	}
	if ("remitido_por" == field) {
		displayChange_field_remitido_por(row, status);
	}
	if ("primera_consulta" == field) {
		displayChange_field_primera_consulta(row, status);
	}
	if ("enlace_meets" == field) {
		displayChange_field_enlace_meets(row, status);
	}
	if ("valor_consulta" == field) {
		displayChange_field_valor_consulta(row, status);
	}
	if ("tipo_agenda" == field) {
		displayChange_field_tipo_agenda(row, status);
	}
	if ("notificar" == field) {
		displayChange_field_notificar(row, status);
	}
}

function displayChange_field_id_paciente(row, status) {
}

function displayChange_field_title(row, status) {
}

function displayChange_field_tipo_cita(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cita__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cita" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cita");
	}
}

function displayChange_field_id_medico(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_id_medico__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_id_medico" + row).select2("destroy");
		}
		scJQSelect2Add(row, "id_medico");
	}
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

function displayChange_field_tele_medicina(row, status) {
}

function displayChange_field_tipo_consulta(row, status) {
}

function displayChange_field_fecha_asign_req(row, status) {
}

function displayChange_field_start_date(row, status) {
}

function displayChange_field_start_time(row, status) {
}

function displayChange_field_end_time(row, status) {
}

function displayChange_field_category(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_category__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_category" + row).select2("destroy");
		}
		scJQSelect2Add(row, "category");
	}
}

function displayChange_field_remitido_por(row, status) {
}

function displayChange_field_primera_consulta(row, status) {
}

function displayChange_field_enlace_meets(row, status) {
}

function displayChange_field_valor_consulta(row, status) {
}

function displayChange_field_tipo_agenda(row, status) {
}

function displayChange_field_notificar(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tipo_cita("all", "on");
	displayChange_field_id_medico("all", "on");
	displayChange_field_medico_asistente("all", "on");
	displayChange_field_category("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_agenda_especialista_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
		}
	}
}
$(function() {
    $("#id_sc_field_period").on("change", function() {
		scCalendarPeriodChange();
    });
        scCalendarPeriodChange();
});

function scCalendarPeriodChange() {
	var selectedPeriod = $("#id_sc_field_period").val();
	if ("D" == selectedPeriod) {
		$("#id_rinf_repeatin_recur_info").hide();
		$("#id_rinf_repeat_label_recur_info").html("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_recur_repeat_days']) ?>");
	}
	else if ("W" == selectedPeriod) {
		$("#id_rinf_repeatin_recur_info").show();
		$("#id_rinf_repeat_label_recur_info").html("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_recur_repeat_weeks']) ?>");
	}
	else if ("M" == selectedPeriod) {
		$("#id_rinf_repeatin_recur_info").hide();
		$("#id_rinf_repeat_label_recur_info").html("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_recur_repeat_months']) ?>");
	}
	else if ("A" == selectedPeriod) {
		$("#id_rinf_repeatin_recur_info").hide();
		$("#id_rinf_repeat_label_recur_info").html("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_recur_repeat_years']) ?>");
	}
}
function scEventControl_onCalculator_recur_info() {
  if (!_scCalculatorControl["id_sc_field_recur_info"]) {
    _scCalculatorBlurOk["id_sc_field_recur_info"] = true;
    do_ajax_gs_agenda_especialista_event_recur_info_onblur();
  }
} // scEventControl_onCalculator_recur_info

var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_asign_req" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_asign_req" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_gs_agenda_especialista_validate_fecha_asign_req(iSeqRow); }, 200);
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
      setTimeout(function() { do_ajax_gs_agenda_especialista_validate_start_date(iSeqRow); }, 200);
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
      do_ajax_gs_agenda_especialista_validate_end_date(iSeqRow);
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
  $("#id_rinf_endin_recur_info" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_rinf_endin_recur_info" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
    },
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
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

function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_firma_paciente" + iSeqRow).fileupload({
    datatype: "json",
    url: "gs_agenda_especialista_ul_save.php",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_agenda_especialista')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tipo_cita" == specificField) {
    scJQSelect2Add_tipo_cita(seqRow);
  }
  if (null == specificField || "id_medico" == specificField) {
    scJQSelect2Add_id_medico(seqRow);
  }
  if (null == specificField || "medico_asistente" == specificField) {
    scJQSelect2Add_medico_asistente(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_cita(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cita_obj" : "#id_sc_field_tipo_cita" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cita_obj',
      dropdownCssClass: 'css_tipo_cita_obj',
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

function scJQSelect2Add_id_medico(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_id_medico_obj" : "#id_sc_field_id_medico" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_id_medico_obj',
      dropdownCssClass: 'css_id_medico_obj',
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQTimePickerAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cita) { displayChange_field_tipo_cita(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_id_medico) { displayChange_field_id_medico(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_medico_asistente) { displayChange_field_medico_asistente(iLine, "on"); } }, 150);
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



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
  scEventControl_data["signos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["patologias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["trastornos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["afectacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_diag" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["diagnosticos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aproximacion_dx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conclusion_dx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sintesis_encontrado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bateria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resultado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_bate" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["baterias_detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sintesis_baterias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tratamiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["signos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["signos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["patologias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["patologias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["trastornos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["trastornos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["afectacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["afectacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_diag" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_diag" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["diagnosticos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["diagnosticos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aproximacion_dx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aproximacion_dx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conclusion_dx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conclusion_dx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sintesis_encontrado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sintesis_encontrado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bateria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bateria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resultado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resultado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_bate" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_bate" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["baterias_detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["baterias_detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sintesis_baterias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sintesis_baterias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tratamiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tratamiento" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_sumario' + iSeqRow).bind('change', function() { sc_gs_form_np_sumario_id_sumario_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_np_sumario_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_np_sumario_control_onchange(this, iSeqRow) });
  $('#id_sc_field_aproximacion_dx' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_aproximacion_dx_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_np_sumario_aproximacion_dx_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_np_sumario_aproximacion_dx_onfocus(this, iSeqRow) });
  $('#id_sc_field_conclusion_dx' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_conclusion_dx_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_np_sumario_conclusion_dx_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_np_sumario_conclusion_dx_onfocus(this, iSeqRow) });
  $('#id_sc_field_sintesis_encontrado' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_sintesis_encontrado_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_np_sumario_sintesis_encontrado_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_np_sumario_sintesis_encontrado_onfocus(this, iSeqRow) });
  $('#id_sc_field_sintesis_baterias' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_sintesis_baterias_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_np_sumario_sintesis_baterias_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_np_sumario_sintesis_baterias_onfocus(this, iSeqRow) });
  $('#id_sc_field_tratamiento' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_tratamiento_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_np_sumario_tratamiento_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_np_sumario_tratamiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_signos' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_signos_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_np_sumario_signos_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_np_sumario_signos_onfocus(this, iSeqRow) });
  $('#id_sc_field_patologias' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_patologias_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_np_sumario_patologias_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_np_sumario_patologias_onfocus(this, iSeqRow) });
  $('#id_sc_field_trastornos' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_trastornos_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_np_sumario_trastornos_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_np_sumario_trastornos_onfocus(this, iSeqRow) });
  $('#id_sc_field_afectacion' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_afectacion_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_np_sumario_afectacion_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_np_sumario_afectacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_diag' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_boton_diag_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_np_sumario_boton_diag_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_np_sumario_boton_diag_onfocus(this, iSeqRow) });
  $('#id_sc_field_bateria' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_bateria_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_np_sumario_bateria_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_np_sumario_bateria_onfocus(this, iSeqRow) });
  $('#id_sc_field_resultado' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_resultado_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_form_np_sumario_resultado_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_form_np_sumario_resultado_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_bate' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_boton_bate_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_np_sumario_boton_bate_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_np_sumario_boton_bate_onfocus(this, iSeqRow) });
  $('#id_sc_field_diagnosticos' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_diagnosticos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_np_sumario_diagnosticos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_np_sumario_diagnosticos_onfocus(this, iSeqRow) });
  $('#id_sc_field_baterias_detalle' + iSeqRow).bind('blur', function() { sc_gs_form_np_sumario_baterias_detalle_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_np_sumario_baterias_detalle_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_np_sumario_baterias_detalle_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_form_np_sumario_id_sumario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_aproximacion_dx_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_aproximacion_dx();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_aproximacion_dx_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_aproximacion_dx_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_conclusion_dx_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_conclusion_dx();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_conclusion_dx_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_conclusion_dx_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_sintesis_encontrado_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_sintesis_encontrado();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_sintesis_encontrado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_sintesis_encontrado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_sintesis_baterias_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_sintesis_baterias();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_sintesis_baterias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_sintesis_baterias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_tratamiento_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_tratamiento();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_tratamiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_tratamiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_signos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_signos();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_signos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_signos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_patologias_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_patologias();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_patologias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_patologias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_trastornos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_trastornos();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_trastornos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_trastornos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_afectacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_afectacion();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_afectacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_afectacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_boton_diag_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_boton_diag();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_boton_diag_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_boton_diag_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_bateria_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_bateria();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_bateria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_bateria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_resultado_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_resultado();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_resultado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_resultado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_boton_bate_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_boton_bate();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_boton_bate_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_boton_bate_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_diagnosticos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_diagnosticos();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_diagnosticos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_diagnosticos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_sumario_baterias_detalle_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_sumario_validate_baterias_detalle();
  scCssBlur(oThis);
}

function sc_gs_form_np_sumario_baterias_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_sumario_baterias_detalle_onfocus(oThis, iSeqRow) {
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
	if ("7" == block) {
		displayChange_block_7(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("signos", "", status);
	displayChange_field("patologias", "", status);
	displayChange_field("trastornos", "", status);
	displayChange_field("afectacion", "", status);
	displayChange_field("boton_diag", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("diagnosticos", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("aproximacion_dx", "", status);
	displayChange_field("conclusion_dx", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("sintesis_encontrado", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("bateria", "", status);
	displayChange_field("resultado", "", status);
	displayChange_field("boton_bate", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("baterias_detalle", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("sintesis_baterias", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("tratamiento", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_signos(row, status);
	displayChange_field_patologias(row, status);
	displayChange_field_trastornos(row, status);
	displayChange_field_afectacion(row, status);
	displayChange_field_boton_diag(row, status);
	displayChange_field_diagnosticos(row, status);
	displayChange_field_aproximacion_dx(row, status);
	displayChange_field_conclusion_dx(row, status);
	displayChange_field_sintesis_encontrado(row, status);
	displayChange_field_bateria(row, status);
	displayChange_field_resultado(row, status);
	displayChange_field_boton_bate(row, status);
	displayChange_field_baterias_detalle(row, status);
	displayChange_field_sintesis_baterias(row, status);
	displayChange_field_tratamiento(row, status);
}

function displayChange_field(field, row, status) {
	if ("signos" == field) {
		displayChange_field_signos(row, status);
	}
	if ("patologias" == field) {
		displayChange_field_patologias(row, status);
	}
	if ("trastornos" == field) {
		displayChange_field_trastornos(row, status);
	}
	if ("afectacion" == field) {
		displayChange_field_afectacion(row, status);
	}
	if ("boton_diag" == field) {
		displayChange_field_boton_diag(row, status);
	}
	if ("diagnosticos" == field) {
		displayChange_field_diagnosticos(row, status);
	}
	if ("aproximacion_dx" == field) {
		displayChange_field_aproximacion_dx(row, status);
	}
	if ("conclusion_dx" == field) {
		displayChange_field_conclusion_dx(row, status);
	}
	if ("sintesis_encontrado" == field) {
		displayChange_field_sintesis_encontrado(row, status);
	}
	if ("bateria" == field) {
		displayChange_field_bateria(row, status);
	}
	if ("resultado" == field) {
		displayChange_field_resultado(row, status);
	}
	if ("boton_bate" == field) {
		displayChange_field_boton_bate(row, status);
	}
	if ("baterias_detalle" == field) {
		displayChange_field_baterias_detalle(row, status);
	}
	if ("sintesis_baterias" == field) {
		displayChange_field_sintesis_baterias(row, status);
	}
	if ("tratamiento" == field) {
		displayChange_field_tratamiento(row, status);
	}
}

function displayChange_field_signos(row, status) {
}

function displayChange_field_patologias(row, status) {
}

function displayChange_field_trastornos(row, status) {
}

function displayChange_field_afectacion(row, status) {
}

function displayChange_field_boton_diag(row, status) {
}

function displayChange_field_diagnosticos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_np_diagnostico")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_np_diagnostico")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_aproximacion_dx(row, status) {
}

function displayChange_field_conclusion_dx(row, status) {
}

function displayChange_field_sintesis_encontrado(row, status) {
}

function displayChange_field_bateria(row, status) {
}

function displayChange_field_resultado(row, status) {
}

function displayChange_field_boton_bate(row, status) {
}

function displayChange_field_baterias_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_np_baterias")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_np_baterias")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_sintesis_baterias(row, status) {
}

function displayChange_field_tratamiento(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_np_sumario_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_np_sumario')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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


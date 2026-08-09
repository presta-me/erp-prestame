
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
  scEventControl_data["modalidad_servicios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_servicios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_servicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["finalidad_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa_externa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["depto_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["muni_consulta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_acompa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parentesco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["responsable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_acompa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_responsable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parentesco_resp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_responsable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["modalidad_servicios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modalidad_servicios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_servicios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_servicios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_servicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_servicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["finalidad_consulta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["finalidad_consulta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa_externa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa_externa" + iSeqRow]["change"]) {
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
  if (scEventControl_data["nombre_acompa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_acompa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parentesco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parentesco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["responsable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["responsable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_acompa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_acompa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_responsable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_responsable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parentesco_resp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parentesco_resp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_responsable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_responsable" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("modalidad_servicios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo_servicios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("codigo_servicio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("finalidad_consulta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("causa_externa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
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
  $('#id_sc_field_id_preconfig' + iSeqRow).bind('change', function() { sc_gs_form_preconfiguracion_id_preconfig_onchange(this, iSeqRow) });
  $('#id_sc_field_modalidad_servicios' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_modalidad_servicios_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_preconfiguracion_modalidad_servicios_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_preconfiguracion_modalidad_servicios_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_servicios' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_grupo_servicios_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_preconfiguracion_grupo_servicios_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_preconfiguracion_grupo_servicios_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_servicio' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_codigo_servicio_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_preconfiguracion_codigo_servicio_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_preconfiguracion_codigo_servicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_acompa' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_nombre_acompa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_preconfiguracion_nombre_acompa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_preconfiguracion_nombre_acompa_onfocus(this, iSeqRow) });
  $('#id_sc_field_parentesco' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_parentesco_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_form_preconfiguracion_parentesco_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_form_preconfiguracion_parentesco_onfocus(this, iSeqRow) });
  $('#id_sc_field_responsable' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_responsable_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_preconfiguracion_responsable_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_preconfiguracion_responsable_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_acompa' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_telefono_acompa_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_preconfiguracion_telefono_acompa_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_preconfiguracion_telefono_acompa_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_responsable' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_nombre_responsable_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_preconfiguracion_nombre_responsable_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_preconfiguracion_nombre_responsable_onfocus(this, iSeqRow) });
  $('#id_sc_field_parentesco_resp' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_parentesco_resp_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_preconfiguracion_parentesco_resp_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_preconfiguracion_parentesco_resp_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_responsable' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_telefono_responsable_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_gs_form_preconfiguracion_telefono_responsable_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_gs_form_preconfiguracion_telefono_responsable_onfocus(this, iSeqRow) });
  $('#id_sc_field_finalidad_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_finalidad_consulta_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_preconfiguracion_finalidad_consulta_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_preconfiguracion_finalidad_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa_externa' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_causa_externa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_preconfiguracion_causa_externa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_preconfiguracion_causa_externa_onfocus(this, iSeqRow) });
  $('#id_sc_field_depto_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_depto_consulta_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_preconfiguracion_depto_consulta_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_preconfiguracion_depto_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_muni_consulta' + iSeqRow).bind('blur', function() { sc_gs_form_preconfiguracion_muni_consulta_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_preconfiguracion_muni_consulta_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_preconfiguracion_muni_consulta_onfocus(this, iSeqRow) });
  $('#id_sc_field_depto_contacto' + iSeqRow).bind('change', function() { sc_gs_form_preconfiguracion_depto_contacto_onchange(this, iSeqRow) });
  $('#id_sc_field_muni_contacto' + iSeqRow).bind('change', function() { sc_gs_form_preconfiguracion_muni_contacto_onchange(this, iSeqRow) });
  $('.sc-ui-radio-responsable' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_preconfiguracion_id_preconfig_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_modalidad_servicios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_modalidad_servicios();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_modalidad_servicios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_modalidad_servicios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_grupo_servicios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_grupo_servicios();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_grupo_servicios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_preconfiguracion_refresh_grupo_servicios();
}

function sc_gs_form_preconfiguracion_grupo_servicios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_codigo_servicio_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_codigo_servicio();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_codigo_servicio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_codigo_servicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_nombre_acompa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_nombre_acompa();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_nombre_acompa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_nombre_acompa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_parentesco_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_parentesco();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_parentesco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_parentesco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_responsable_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_responsable();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_responsable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_responsable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_telefono_acompa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_telefono_acompa();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_telefono_acompa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_telefono_acompa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_nombre_responsable_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_nombre_responsable();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_nombre_responsable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_nombre_responsable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_parentesco_resp_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_parentesco_resp();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_parentesco_resp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_parentesco_resp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_telefono_responsable_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_telefono_responsable();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_telefono_responsable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_telefono_responsable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_finalidad_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_finalidad_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_finalidad_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_finalidad_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_causa_externa_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_causa_externa();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_causa_externa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_causa_externa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_depto_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_depto_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_depto_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_preconfiguracion_refresh_depto_consulta();
}

function sc_gs_form_preconfiguracion_depto_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_muni_consulta_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_preconfiguracion_validate_muni_consulta();
  scCssBlur(oThis);
}

function sc_gs_form_preconfiguracion_muni_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_muni_consulta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_preconfiguracion_depto_contacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_preconfiguracion_muni_contacto_onchange(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("modalidad_servicios", "", status);
	displayChange_field("grupo_servicios", "", status);
	displayChange_field("codigo_servicio", "", status);
	displayChange_field("finalidad_consulta", "", status);
	displayChange_field("causa_externa", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("depto_consulta", "", status);
	displayChange_field("muni_consulta", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("nombre_acompa", "", status);
	displayChange_field("parentesco", "", status);
	displayChange_field("responsable", "", status);
	displayChange_field("telefono_acompa", "", status);
	displayChange_field("nombre_responsable", "", status);
	displayChange_field("parentesco_resp", "", status);
	displayChange_field("telefono_responsable", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_modalidad_servicios(row, status);
	displayChange_field_grupo_servicios(row, status);
	displayChange_field_codigo_servicio(row, status);
	displayChange_field_finalidad_consulta(row, status);
	displayChange_field_causa_externa(row, status);
	displayChange_field_depto_consulta(row, status);
	displayChange_field_muni_consulta(row, status);
	displayChange_field_nombre_acompa(row, status);
	displayChange_field_parentesco(row, status);
	displayChange_field_responsable(row, status);
	displayChange_field_telefono_acompa(row, status);
	displayChange_field_nombre_responsable(row, status);
	displayChange_field_parentesco_resp(row, status);
	displayChange_field_telefono_responsable(row, status);
}

function displayChange_field(field, row, status) {
	if ("modalidad_servicios" == field) {
		displayChange_field_modalidad_servicios(row, status);
	}
	if ("grupo_servicios" == field) {
		displayChange_field_grupo_servicios(row, status);
	}
	if ("codigo_servicio" == field) {
		displayChange_field_codigo_servicio(row, status);
	}
	if ("finalidad_consulta" == field) {
		displayChange_field_finalidad_consulta(row, status);
	}
	if ("causa_externa" == field) {
		displayChange_field_causa_externa(row, status);
	}
	if ("depto_consulta" == field) {
		displayChange_field_depto_consulta(row, status);
	}
	if ("muni_consulta" == field) {
		displayChange_field_muni_consulta(row, status);
	}
	if ("nombre_acompa" == field) {
		displayChange_field_nombre_acompa(row, status);
	}
	if ("parentesco" == field) {
		displayChange_field_parentesco(row, status);
	}
	if ("responsable" == field) {
		displayChange_field_responsable(row, status);
	}
	if ("telefono_acompa" == field) {
		displayChange_field_telefono_acompa(row, status);
	}
	if ("nombre_responsable" == field) {
		displayChange_field_nombre_responsable(row, status);
	}
	if ("parentesco_resp" == field) {
		displayChange_field_parentesco_resp(row, status);
	}
	if ("telefono_responsable" == field) {
		displayChange_field_telefono_responsable(row, status);
	}
}

function displayChange_field_modalidad_servicios(row, status) {
}

function displayChange_field_grupo_servicios(row, status) {
}

function displayChange_field_codigo_servicio(row, status) {
}

function displayChange_field_finalidad_consulta(row, status) {
}

function displayChange_field_causa_externa(row, status) {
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

function displayChange_field_nombre_acompa(row, status) {
}

function displayChange_field_parentesco(row, status) {
}

function displayChange_field_responsable(row, status) {
}

function displayChange_field_telefono_acompa(row, status) {
}

function displayChange_field_nombre_responsable(row, status) {
}

function displayChange_field_parentesco_resp(row, status) {
}

function displayChange_field_telefono_responsable(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_depto_consulta("all", "on");
	displayChange_field_muni_consulta("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_preconfiguracion_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(32);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_preconfiguracion')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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


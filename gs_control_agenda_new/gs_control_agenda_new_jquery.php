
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
  scEventControl_data["especialista" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["atras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hoy" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["adelante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_actual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["buscar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_lupa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_equis" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["void_fill" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_cargar_xls" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_configuracion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_recargar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["agenda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["especialista" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["especialista" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["atras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["atras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hoy" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hoy" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["adelante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["adelante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_actual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_actual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["buscar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["buscar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_lupa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_lupa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_equis" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_equis" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["void_fill" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["void_fill" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_cargar_xls" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_cargar_xls" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_configuracion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_configuracion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_recargar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_recargar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["agenda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["agenda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["buscar" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("especialista" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mes" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("anno" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("especialista" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fecha" + iSeq == fieldName) {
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
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_control_agenda_new_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_agenda_new_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_atras' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_atras_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_gs_control_agenda_new_atras_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_agenda_new_atras_onfocus(this, iSeqRow) });
  $('#id_sc_field_hoy' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_hoy_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_gs_control_agenda_new_hoy_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_control_agenda_new_hoy_onfocus(this, iSeqRow) });
  $('#id_sc_field_adelante' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_adelante_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_control_agenda_new_adelante_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_control_agenda_new_adelante_onfocus(this, iSeqRow) });
  $('#id_sc_field_agenda' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_agenda_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_control_agenda_new_agenda_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_control_agenda_new_agenda_onfocus(this, iSeqRow) });
  $('#id_sc_field_especialista' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_especialista_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_control_agenda_new_especialista_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_control_agenda_new_especialista_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_actual' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_fecha_actual_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_control_agenda_new_fecha_actual_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_control_agenda_new_fecha_actual_onfocus(this, iSeqRow) });
  $('#id_sc_field_calendario' + iSeqRow).bind('change', function() { sc_gs_control_agenda_new_calendario_onchange(this, iSeqRow) });
  $('#id_sc_field_mes' + iSeqRow).bind('change', function() { sc_gs_control_agenda_new_mes_onchange(this, iSeqRow) });
  $('#id_sc_field_anno' + iSeqRow).bind('change', function() { sc_gs_control_agenda_new_anno_onchange(this, iSeqRow) });
  $('#id_sc_field_if_calendario' + iSeqRow).bind('change', function() { sc_gs_control_agenda_new_if_calendario_onchange(this, iSeqRow) });
  $('#id_sc_field_buscar' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_buscar_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_control_agenda_new_buscar_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_control_agenda_new_buscar_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_lupa' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_btn_lupa_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_control_agenda_new_btn_lupa_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_control_agenda_new_btn_lupa_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_equis' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_btn_equis_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_control_agenda_new_btn_equis_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_control_agenda_new_btn_equis_onfocus(this, iSeqRow) });
  $('#id_sc_field_void_fill' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_void_fill_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_control_agenda_new_void_fill_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_control_agenda_new_void_fill_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_cargar_xls' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_btn_cargar_xls_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_control_agenda_new_btn_cargar_xls_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_control_agenda_new_btn_cargar_xls_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_configuracion' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_btn_configuracion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_control_agenda_new_btn_configuracion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_control_agenda_new_btn_configuracion_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_recargar' + iSeqRow).bind('blur', function() { sc_gs_control_agenda_new_btn_recargar_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_control_agenda_new_btn_recargar_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_control_agenda_new_btn_recargar_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_control_agenda_new_fecha_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_fecha();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_control_agenda_new_event_fecha_onchange();
}

function sc_gs_control_agenda_new_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_atras_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_atras();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_atras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_atras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_hoy_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_hoy();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_hoy_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_hoy_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_adelante_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_adelante();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_adelante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_adelante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_agenda_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_agenda();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_agenda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_agenda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_especialista_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_especialista();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_especialista_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_control_agenda_new_event_especialista_onchange();
}

function sc_gs_control_agenda_new_especialista_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_fecha_actual_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_fecha_actual();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_fecha_actual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_fecha_actual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_calendario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_mes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_anno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_if_calendario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_buscar_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_buscar();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_buscar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_buscar_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_btn_lupa_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_btn_lupa();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_btn_lupa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_btn_lupa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_btn_equis_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_btn_equis();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_btn_equis_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_btn_equis_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_void_fill_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_void_fill();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_void_fill_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_void_fill_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_btn_cargar_xls_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_btn_cargar_xls();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_btn_cargar_xls_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_btn_cargar_xls_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_btn_configuracion_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_btn_configuracion();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_btn_configuracion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_btn_configuracion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_agenda_new_btn_recargar_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_agenda_new_validate_btn_recargar();
  scCssBlur(oThis);
}

function sc_gs_control_agenda_new_btn_recargar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_agenda_new_btn_recargar_onfocus(oThis, iSeqRow) {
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
	if ("8" == block) {
		displayChange_block_8(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("especialista", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("fecha", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("atras", "", status);
	displayChange_field("hoy", "", status);
	displayChange_field("adelante", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("fecha_actual", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("buscar", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("btn_lupa", "", status);
	displayChange_field("btn_equis", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("void_fill", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("btn_cargar_xls", "", status);
	displayChange_field("btn_configuracion", "", status);
	displayChange_field("btn_recargar", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("agenda", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_especialista(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_atras(row, status);
	displayChange_field_hoy(row, status);
	displayChange_field_adelante(row, status);
	displayChange_field_fecha_actual(row, status);
	displayChange_field_buscar(row, status);
	displayChange_field_btn_lupa(row, status);
	displayChange_field_btn_equis(row, status);
	displayChange_field_void_fill(row, status);
	displayChange_field_btn_cargar_xls(row, status);
	displayChange_field_btn_configuracion(row, status);
	displayChange_field_btn_recargar(row, status);
	displayChange_field_agenda(row, status);
}

function displayChange_field(field, row, status) {
	if ("especialista" == field) {
		displayChange_field_especialista(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("atras" == field) {
		displayChange_field_atras(row, status);
	}
	if ("hoy" == field) {
		displayChange_field_hoy(row, status);
	}
	if ("adelante" == field) {
		displayChange_field_adelante(row, status);
	}
	if ("fecha_actual" == field) {
		displayChange_field_fecha_actual(row, status);
	}
	if ("buscar" == field) {
		displayChange_field_buscar(row, status);
	}
	if ("btn_lupa" == field) {
		displayChange_field_btn_lupa(row, status);
	}
	if ("btn_equis" == field) {
		displayChange_field_btn_equis(row, status);
	}
	if ("void_fill" == field) {
		displayChange_field_void_fill(row, status);
	}
	if ("btn_cargar_xls" == field) {
		displayChange_field_btn_cargar_xls(row, status);
	}
	if ("btn_configuracion" == field) {
		displayChange_field_btn_configuracion(row, status);
	}
	if ("btn_recargar" == field) {
		displayChange_field_btn_recargar(row, status);
	}
	if ("agenda" == field) {
		displayChange_field_agenda(row, status);
	}
}

function displayChange_field_especialista(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_especialista__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_especialista" + row).select2("destroy");
		}
		scJQSelect2Add(row, "especialista");
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_atras(row, status) {
}

function displayChange_field_hoy(row, status) {
}

function displayChange_field_adelante(row, status) {
}

function displayChange_field_fecha_actual(row, status) {
}

function displayChange_field_buscar(row, status) {
}

function displayChange_field_btn_lupa(row, status) {
}

function displayChange_field_btn_equis(row, status) {
}

function displayChange_field_void_fill(row, status) {
}

function displayChange_field_btn_cargar_xls(row, status) {
}

function displayChange_field_btn_configuracion(row, status) {
}

function displayChange_field_btn_recargar(row, status) {
}

function displayChange_field_agenda(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_especialista("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_control_agenda_new_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_gs_control_agenda_new_validate_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_control_agenda_new')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "especialista" == specificField) {
    scJQSelect2Add_especialista(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_especialista(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_especialista_obj" : "#id_sc_field_especialista" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_especialista_obj',
      dropdownCssClass: 'css_especialista_obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_especialista) { displayChange_field_especialista(iLine, "on"); } }, 150);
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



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
  scEventControl_data["fecha_vigencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario_minimo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["smlv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["act_novedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["linea_neg" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cargos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["por_increment" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rango_ini_sueldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rango_fin_sueldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_creacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_vigencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_vigencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario_minimo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario_minimo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["smlv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["smlv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["act_novedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["act_novedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["linea_neg" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["linea_neg" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["por_increment" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["por_increment" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rango_ini_sueldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rango_ini_sueldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rango_fin_sueldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rango_fin_sueldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_creacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_creacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("linea_neg" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargos" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("empleado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cargos" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_sueldo_empleados_id_onchange(this, iSeqRow) });
  $('#id_sc_field_salario_minimo' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_salario_minimo_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_sueldo_empleados_salario_minimo_onchange(this, iSeqRow) })
                                            .bind('click', function() { sc_form_sueldo_empleados_salario_minimo_onclick(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_sueldo_empleados_salario_minimo_onfocus(this, iSeqRow) });
  $('#id_sc_field_act_novedad' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_act_novedad_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_sueldo_empleados_act_novedad_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_sueldo_empleados_act_novedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_linea_neg' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_linea_neg_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_sueldo_empleados_linea_neg_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_sueldo_empleados_linea_neg_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleado' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_empleado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_sueldo_empleados_empleado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_sueldo_empleados_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargos' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_cargos_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_sueldo_empleados_cargos_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_sueldo_empleados_cargos_onfocus(this, iSeqRow) });
  $('#id_sc_field_por_increment' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_por_increment_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_sueldo_empleados_por_increment_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_sueldo_empleados_por_increment_onfocus(this, iSeqRow) });
  $('#id_sc_field_rango_ini_sueldo' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_rango_ini_sueldo_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_sueldo_empleados_rango_ini_sueldo_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_sueldo_empleados_rango_ini_sueldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_rango_fin_sueldo' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_rango_fin_sueldo_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_sueldo_empleados_rango_fin_sueldo_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_sueldo_empleados_rango_fin_sueldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_id' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_usuario_id_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_sueldo_empleados_usuario_id_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_sueldo_empleados_usuario_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_fecha_creacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_sueldo_empleados_fecha_creacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_sueldo_empleados_fecha_creacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion_hora' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_fecha_creacion_hora_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_sueldo_empleados_fecha_creacion_hora_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_sueldo_empleados_fecha_creacion_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vigencia' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_fecha_vigencia_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_sueldo_empleados_fecha_vigencia_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_sueldo_empleados_fecha_vigencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_smlv' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_smlv_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_sueldo_empleados_smlv_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_sueldo_empleados_smlv_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_sueldo_empleados_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_sueldo_empleados_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_sueldo_empleados_estado_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-salario_minimo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-act_novedad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_sueldo_empleados_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_salario_minimo_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_salario_minimo();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_salario_minimo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_salario_minimo_onclick(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_event_salario_minimo_onclick();
}

function sc_form_sueldo_empleados_salario_minimo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_act_novedad_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_act_novedad();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_act_novedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_act_novedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_linea_neg_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_linea_neg();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_linea_neg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_sueldo_empleados_refresh_linea_neg();
}

function sc_form_sueldo_empleados_linea_neg_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_empleado();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_empleado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_cargos_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_cargos();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_cargos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_sueldo_empleados_event_cargos_onchange();
}

function sc_form_sueldo_empleados_cargos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_por_increment_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_por_increment();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_por_increment_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_por_increment_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_rango_ini_sueldo_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_rango_ini_sueldo();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_rango_ini_sueldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_rango_ini_sueldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_rango_fin_sueldo_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_rango_fin_sueldo();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_rango_fin_sueldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_rango_fin_sueldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_usuario_id_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_usuario_id();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_usuario_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_usuario_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_fecha_creacion_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_fecha_creacion();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_fecha_creacion_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_fecha_creacion();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_fecha_creacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_fecha_creacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_fecha_creacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_fecha_creacion_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_fecha_vigencia_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_fecha_vigencia();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_fecha_vigencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_fecha_vigencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_smlv_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_smlv();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_smlv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_smlv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_sueldo_empleados_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_sueldo_empleados_validate_estado();
  scCssBlur(oThis);
}

function sc_form_sueldo_empleados_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_sueldo_empleados_estado_onfocus(oThis, iSeqRow) {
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
	displayChange_field("fecha_vigencia", "", status);
	displayChange_field("salario_minimo", "", status);
	displayChange_field("smlv", "", status);
	displayChange_field("act_novedad", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("linea_neg", "", status);
	displayChange_field("cargos", "", status);
	displayChange_field("empleado", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("por_increment", "", status);
	displayChange_field("rango_ini_sueldo", "", status);
	displayChange_field("rango_fin_sueldo", "", status);
	displayChange_field("fecha_creacion", "", status);
	displayChange_field("usuario_id", "", status);
	displayChange_field("estado", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_vigencia(row, status);
	displayChange_field_salario_minimo(row, status);
	displayChange_field_smlv(row, status);
	displayChange_field_act_novedad(row, status);
	displayChange_field_linea_neg(row, status);
	displayChange_field_cargos(row, status);
	displayChange_field_empleado(row, status);
	displayChange_field_por_increment(row, status);
	displayChange_field_rango_ini_sueldo(row, status);
	displayChange_field_rango_fin_sueldo(row, status);
	displayChange_field_fecha_creacion(row, status);
	displayChange_field_usuario_id(row, status);
	displayChange_field_estado(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_vigencia" == field) {
		displayChange_field_fecha_vigencia(row, status);
	}
	if ("salario_minimo" == field) {
		displayChange_field_salario_minimo(row, status);
	}
	if ("smlv" == field) {
		displayChange_field_smlv(row, status);
	}
	if ("act_novedad" == field) {
		displayChange_field_act_novedad(row, status);
	}
	if ("linea_neg" == field) {
		displayChange_field_linea_neg(row, status);
	}
	if ("cargos" == field) {
		displayChange_field_cargos(row, status);
	}
	if ("empleado" == field) {
		displayChange_field_empleado(row, status);
	}
	if ("por_increment" == field) {
		displayChange_field_por_increment(row, status);
	}
	if ("rango_ini_sueldo" == field) {
		displayChange_field_rango_ini_sueldo(row, status);
	}
	if ("rango_fin_sueldo" == field) {
		displayChange_field_rango_fin_sueldo(row, status);
	}
	if ("fecha_creacion" == field) {
		displayChange_field_fecha_creacion(row, status);
	}
	if ("usuario_id" == field) {
		displayChange_field_usuario_id(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
}

function displayChange_field_fecha_vigencia(row, status) {
}

function displayChange_field_salario_minimo(row, status) {
}

function displayChange_field_smlv(row, status) {
}

function displayChange_field_act_novedad(row, status) {
}

function displayChange_field_linea_neg(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_linea_neg__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_linea_neg" + row).select2("destroy");
		}
		scJQSelect2Add(row, "linea_neg");
	}
}

function displayChange_field_cargos(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cargos__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cargos" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cargos");
	}
}

function displayChange_field_empleado(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_empleado__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_empleado" + row).select2("destroy");
		}
		scJQSelect2Add(row, "empleado");
	}
}

function displayChange_field_por_increment(row, status) {
}

function displayChange_field_rango_ini_sueldo(row, status) {
}

function displayChange_field_rango_fin_sueldo(row, status) {
}

function displayChange_field_fecha_creacion(row, status) {
}

function displayChange_field_usuario_id(row, status) {
}

function displayChange_field_estado(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_linea_neg("all", "on");
	displayChange_field_cargos("all", "on");
	displayChange_field_empleado("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_sueldo_empleados_form" + pageNo).hide();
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
  $("#id_sc_field_fecha_vigencia" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_vigencia" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_sueldo_empleados_validate_fecha_vigencia(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_vigencia']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_creacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_creacion" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha_creacion']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_sueldo_empleados_validate_fecha_creacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha_creacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_sueldo_empleados')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "linea_neg" == specificField) {
    scJQSelect2Add_linea_neg(seqRow);
  }
  if (null == specificField || "cargos" == specificField) {
    scJQSelect2Add_cargos(seqRow);
  }
  if (null == specificField || "empleado" == specificField) {
    scJQSelect2Add_empleado(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_linea_neg(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_linea_neg_obj" : "#id_sc_field_linea_neg" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_linea_neg_obj',
      dropdownCssClass: 'css_linea_neg_obj',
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

function scJQSelect2Add_cargos(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cargos_obj" : "#id_sc_field_cargos" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_cargos_obj',
      dropdownCssClass: 'css_cargos_obj',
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

function scJQSelect2Add_empleado(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_empleado_obj" : "#id_sc_field_empleado" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_empleado_obj',
      dropdownCssClass: 'css_empleado_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_linea_neg) { displayChange_field_linea_neg(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cargos) { displayChange_field_cargos(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_empleado) { displayChange_field_empleado(iLine, "on"); } }, 150);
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


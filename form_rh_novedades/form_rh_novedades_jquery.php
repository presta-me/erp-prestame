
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
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nconcepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factor__multiplicador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_novedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["con_dian" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["const_salario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor_nov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["renta_excenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tope_rentaexcenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["novpermanente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodicidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["colilla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nconcepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nconcepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factor__multiplicador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factor__multiplicador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_novedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_novedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["con_dian" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["con_dian" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["const_salario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["const_salario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_descuento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_descuento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor_nov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor_nov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["renta_excenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["renta_excenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tope_rentaexcenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tope_rentaexcenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["novpermanente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["novpermanente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodicidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodicidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["colilla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["colilla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor_nov" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("factor__multiplicador" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("con_dian" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("const_salario" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_pago" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("renta_excenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tope_rentaexcenta" + iSeq == fieldName) {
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
  $('#id_sc_field_idnovedades' + iSeqRow).bind('change', function() { sc_form_rh_novedades_idnovedades_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_novedades_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_novedades_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_nconcepto' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_nconcepto_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_novedades_nconcepto_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_novedades_nconcepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_factor__multiplicador' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_factor__multiplicador_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_rh_novedades_factor__multiplicador_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_rh_novedades_factor__multiplicador_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_novedad' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_tipo_novedad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_novedades_tipo_novedad_onchange(this, iSeqRow) })
                                          .bind('click', function() { sc_form_rh_novedades_tipo_novedad_onclick(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_novedades_tipo_novedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodicidad' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_periodicidad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_novedades_periodicidad_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_novedades_periodicidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_pago' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_tipo_pago_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_novedades_tipo_pago_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_novedades_tipo_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_descuento' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_tipo_descuento_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_novedades_tipo_descuento_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_novedades_tipo_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_renta_excenta' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_renta_excenta_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_novedades_renta_excenta_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_novedades_renta_excenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tope_rentaexcenta' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_tope_rentaexcenta_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_rh_novedades_tope_rentaexcenta_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_rh_novedades_tope_rentaexcenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor_nov' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_proveedor_nov_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_novedades_proveedor_nov_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_novedades_proveedor_nov_onfocus(this, iSeqRow) });
  $('#id_sc_field_novpermanente' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_novpermanente_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_novedades_novpermanente_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_novedades_novpermanente_onfocus(this, iSeqRow) });
  $('#id_sc_field_colilla' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_colilla_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_novedades_colilla_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_novedades_colilla_onfocus(this, iSeqRow) });
  $('#id_sc_field_const_salario' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_const_salario_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_novedades_const_salario_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_novedades_const_salario_onfocus(this, iSeqRow) });
  $('#id_sc_field_con_dian' + iSeqRow).bind('blur', function() { sc_form_rh_novedades_con_dian_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_novedades_con_dian_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_novedades_con_dian_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-nconcepto' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_novedad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_descuento' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-colilla' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_novedades_idnovedades_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_nconcepto_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_nconcepto();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_nconcepto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_nconcepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_factor__multiplicador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_factor__multiplicador();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_factor__multiplicador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_factor__multiplicador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_tipo_novedad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_tipo_novedad();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_tipo_novedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_novedades_refresh_tipo_novedad();
}

function sc_form_rh_novedades_tipo_novedad_onclick(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_event_tipo_novedad_onclick();
}

function sc_form_rh_novedades_tipo_novedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_periodicidad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_periodicidad();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_periodicidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_periodicidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_tipo_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_tipo_pago();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_tipo_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_tipo_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_tipo_descuento_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_tipo_descuento();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_tipo_descuento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_tipo_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_renta_excenta_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_renta_excenta();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_renta_excenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_renta_excenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_tope_rentaexcenta_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_tope_rentaexcenta();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_tope_rentaexcenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_tope_rentaexcenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_proveedor_nov_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_proveedor_nov();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_proveedor_nov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_proveedor_nov_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_rh_novedades_novpermanente_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_novpermanente();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_novpermanente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_novpermanente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_colilla_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_colilla();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_colilla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_colilla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_const_salario_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_const_salario();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_const_salario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_const_salario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_novedades_con_dian_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_novedades_validate_con_dian();
  scCssBlur(oThis);
}

function sc_form_rh_novedades_con_dian_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_novedades_con_dian_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("nombre", "", status);
	displayChange_field("nconcepto", "", status);
	displayChange_field("factor__multiplicador", "", status);
	displayChange_field("tipo_novedad", "", status);
	displayChange_field("con_dian", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("const_salario", "", status);
	displayChange_field("tipo_pago", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tipo_descuento", "", status);
	displayChange_field("proveedor_nov", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("renta_excenta", "", status);
	displayChange_field("tope_rentaexcenta", "", status);
	displayChange_field("novpermanente", "", status);
	displayChange_field("periodicidad", "", status);
	displayChange_field("colilla", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_nombre(row, status);
	displayChange_field_nconcepto(row, status);
	displayChange_field_factor__multiplicador(row, status);
	displayChange_field_tipo_novedad(row, status);
	displayChange_field_con_dian(row, status);
	displayChange_field_const_salario(row, status);
	displayChange_field_tipo_pago(row, status);
	displayChange_field_tipo_descuento(row, status);
	displayChange_field_proveedor_nov(row, status);
	displayChange_field_renta_excenta(row, status);
	displayChange_field_tope_rentaexcenta(row, status);
	displayChange_field_novpermanente(row, status);
	displayChange_field_periodicidad(row, status);
	displayChange_field_colilla(row, status);
}

function displayChange_field(field, row, status) {
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("nconcepto" == field) {
		displayChange_field_nconcepto(row, status);
	}
	if ("factor__multiplicador" == field) {
		displayChange_field_factor__multiplicador(row, status);
	}
	if ("tipo_novedad" == field) {
		displayChange_field_tipo_novedad(row, status);
	}
	if ("con_dian" == field) {
		displayChange_field_con_dian(row, status);
	}
	if ("const_salario" == field) {
		displayChange_field_const_salario(row, status);
	}
	if ("tipo_pago" == field) {
		displayChange_field_tipo_pago(row, status);
	}
	if ("tipo_descuento" == field) {
		displayChange_field_tipo_descuento(row, status);
	}
	if ("proveedor_nov" == field) {
		displayChange_field_proveedor_nov(row, status);
	}
	if ("renta_excenta" == field) {
		displayChange_field_renta_excenta(row, status);
	}
	if ("tope_rentaexcenta" == field) {
		displayChange_field_tope_rentaexcenta(row, status);
	}
	if ("novpermanente" == field) {
		displayChange_field_novpermanente(row, status);
	}
	if ("periodicidad" == field) {
		displayChange_field_periodicidad(row, status);
	}
	if ("colilla" == field) {
		displayChange_field_colilla(row, status);
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_nconcepto(row, status) {
}

function displayChange_field_factor__multiplicador(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_factor__multiplicador__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_factor__multiplicador" + row).select2("destroy");
		}
		scJQSelect2Add(row, "factor__multiplicador");
	}
}

function displayChange_field_tipo_novedad(row, status) {
}

function displayChange_field_con_dian(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_con_dian__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_con_dian" + row).select2("destroy");
		}
		scJQSelect2Add(row, "con_dian");
	}
}

function displayChange_field_const_salario(row, status) {
}

function displayChange_field_tipo_pago(row, status) {
}

function displayChange_field_tipo_descuento(row, status) {
}

function displayChange_field_proveedor_nov(row, status) {
}

function displayChange_field_renta_excenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_renta_excenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_renta_excenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "renta_excenta");
	}
}

function displayChange_field_tope_rentaexcenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tope_rentaexcenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tope_rentaexcenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tope_rentaexcenta");
	}
}

function displayChange_field_novpermanente(row, status) {
}

function displayChange_field_periodicidad(row, status) {
}

function displayChange_field_colilla(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_factor__multiplicador("all", "on");
	displayChange_field_con_dian("all", "on");
	displayChange_field_renta_excenta("all", "on");
	displayChange_field_tope_rentaexcenta("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_novedades_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_novedades')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "factor__multiplicador" == specificField) {
    scJQSelect2Add_factor__multiplicador(seqRow);
  }
  if (null == specificField || "con_dian" == specificField) {
    scJQSelect2Add_con_dian(seqRow);
  }
  if (null == specificField || "renta_excenta" == specificField) {
    scJQSelect2Add_renta_excenta(seqRow);
  }
  if (null == specificField || "tope_rentaexcenta" == specificField) {
    scJQSelect2Add_tope_rentaexcenta(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_factor__multiplicador(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_factor__multiplicador_obj" : "#id_sc_field_factor__multiplicador" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_factor__multiplicador_obj',
      dropdownCssClass: 'css_factor__multiplicador_obj',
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

function scJQSelect2Add_con_dian(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_con_dian_obj" : "#id_sc_field_con_dian" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_con_dian_obj',
      dropdownCssClass: 'css_con_dian_obj',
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

function scJQSelect2Add_renta_excenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_renta_excenta_obj" : "#id_sc_field_renta_excenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_renta_excenta_obj',
      dropdownCssClass: 'css_renta_excenta_obj',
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

function scJQSelect2Add_tope_rentaexcenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tope_rentaexcenta_obj" : "#id_sc_field_tope_rentaexcenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tope_rentaexcenta_obj',
      dropdownCssClass: 'css_tope_rentaexcenta_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_factor__multiplicador) { displayChange_field_factor__multiplicador(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_con_dian) { displayChange_field_con_dian(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_renta_excenta) { displayChange_field_renta_excenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tope_rentaexcenta) { displayChange_field_tope_rentaexcenta(iLine, "on"); } }, 150);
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


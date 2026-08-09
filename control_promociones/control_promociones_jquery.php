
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
  scEventControl_data["promocion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tip_prom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["busqueda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dato_aux" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dato1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dato2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dato3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["archivo_plano" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valdes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["archivo_plano_21" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["archivo_plano_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vc_busquedas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vc_articulos_1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vc_articulos_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vc_articulos_2_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vc_archivo_planos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["promocion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["promocion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tip_prom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tip_prom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["busqueda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["busqueda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dato_aux" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dato_aux" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dato1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dato1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dato2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dato2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dato3" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dato3" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valdes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valdes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vc_busquedas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vc_busquedas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_2_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_2_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dato3" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_2" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["vc_articulos_1" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("promocion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tip_prom" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("busqueda" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("busqueda" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("dato3" + iSeq == fieldName) {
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
  $('#id_sc_field_promocion' + iSeqRow).bind('blur', function() { sc_control_promociones_promocion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_control_promociones_promocion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_promociones_promocion_onfocus(this, iSeqRow) });
  $('#id_sc_field_busqueda' + iSeqRow).bind('blur', function() { sc_control_promociones_busqueda_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_control_promociones_busqueda_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_promociones_busqueda_onfocus(this, iSeqRow) });
  $('#id_sc_field_dato3' + iSeqRow).bind('blur', function() { sc_control_promociones_dato3_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_promociones_dato3_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_promociones_dato3_onfocus(this, iSeqRow) });
  $('#id_sc_field_valdes' + iSeqRow).bind('blur', function() { sc_control_promociones_valdes_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_control_promociones_valdes_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_control_promociones_valdes_onfocus(this, iSeqRow) });
  $('#id_sc_field_tip_prom' + iSeqRow).bind('blur', function() { sc_control_promociones_tip_prom_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_control_promociones_tip_prom_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_promociones_tip_prom_onfocus(this, iSeqRow) });
  $('#id_sc_field_archivo_plano' + iSeqRow).bind('blur', function() { sc_control_promociones_archivo_plano_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_promociones_archivo_plano_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_promociones_archivo_plano_onfocus(this, iSeqRow) });
  $('#id_sc_field_vc_busquedas' + iSeqRow).bind('blur', function() { sc_control_promociones_vc_busquedas_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_control_promociones_vc_busquedas_onchange(this, iSeqRow) })
                                          .bind('click', function() { sc_control_promociones_vc_busquedas_onclick(this, iSeqRow) })
                                          .bind('focus', function() { sc_control_promociones_vc_busquedas_onfocus(this, iSeqRow) });
  $('#id_sc_field_vc_articulos_2' + iSeqRow).bind('blur', function() { sc_control_promociones_vc_articulos_2_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_control_promociones_vc_articulos_2_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_promociones_vc_articulos_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_vc_archivo_planos' + iSeqRow).bind('blur', function() { sc_control_promociones_vc_archivo_planos_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_control_promociones_vc_archivo_planos_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_promociones_vc_archivo_planos_onfocus(this, iSeqRow) });
  $('#id_sc_field_vc_articulos_2_valor' + iSeqRow).bind('blur', function() { sc_control_promociones_vc_articulos_2_valor_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_control_promociones_vc_articulos_2_valor_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_control_promociones_vc_articulos_2_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_vc_articulos_1' + iSeqRow).bind('blur', function() { sc_control_promociones_vc_articulos_1_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_control_promociones_vc_articulos_1_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_promociones_vc_articulos_1_onfocus(this, iSeqRow) });
  $('#id_sc_field_archivo_plano_21' + iSeqRow).bind('blur', function() { sc_control_promociones_archivo_plano_21_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_control_promociones_archivo_plano_21_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_control_promociones_archivo_plano_21_onfocus(this, iSeqRow) });
  $('#id_sc_field_archivo_plano_costo' + iSeqRow).bind('blur', function() { sc_control_promociones_archivo_plano_costo_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_control_promociones_archivo_plano_costo_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_control_promociones_archivo_plano_costo_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-vc_busquedas' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_control_promociones_promocion_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_promocion();
  scCssBlur(oThis);
}

function sc_control_promociones_promocion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_promocion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_busqueda_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_busqueda();
  scCssBlur(oThis);
}

function sc_control_promociones_busqueda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_promociones_event_busqueda_onchange();
}

function sc_control_promociones_busqueda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_dato1_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_dato1();
  scCssBlur(oThis);
}

function sc_control_promociones_dato1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_dato1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_dato2_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_dato2();
  scCssBlur(oThis);
}

function sc_control_promociones_dato2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_dato2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_dato3_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_dato3();
  scCssBlur(oThis);
}

function sc_control_promociones_dato3_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_promociones_event_dato3_onchange();
}

function sc_control_promociones_dato3_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_promociones_valdes_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_valdes();
  scCssBlur(oThis);
}

function sc_control_promociones_valdes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_valdes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_tip_prom_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_tip_prom();
  scCssBlur(oThis);
}

function sc_control_promociones_tip_prom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_tip_prom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_dato_aux_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_dato_aux();
  scCssBlur(oThis);
}

function sc_control_promociones_dato_aux_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_dato_aux_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_archivo_plano_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_control_promociones_archivo_plano_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_archivo_plano_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_promociones_vc_busquedas_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_vc_busquedas();
  scCssBlur(oThis);
}

function sc_control_promociones_vc_busquedas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_vc_busquedas_onclick(oThis, iSeqRow) {
  do_ajax_control_promociones_event_vc_busquedas_onclick();
}

function sc_control_promociones_vc_busquedas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_vc_articulos_2_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_vc_articulos_2();
  scCssBlur(oThis);
}

function sc_control_promociones_vc_articulos_2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_vc_articulos_2_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_promociones_vc_archivo_planos_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_control_promociones_vc_archivo_planos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_vc_archivo_planos_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_promociones_vc_articulos_2_valor_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_vc_articulos_2_valor();
  scCssBlur(oThis);
}

function sc_control_promociones_vc_articulos_2_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_vc_articulos_2_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_promociones_vc_articulos_1_onblur(oThis, iSeqRow) {
  do_ajax_control_promociones_validate_vc_articulos_1();
  scCssBlur(oThis);
}

function sc_control_promociones_vc_articulos_1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_vc_articulos_1_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_promociones_archivo_plano_21_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_control_promociones_archivo_plano_21_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_archivo_plano_21_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_promociones_archivo_plano_costo_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_control_promociones_archivo_plano_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_promociones_archivo_plano_costo_onfocus(oThis, iSeqRow) {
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
	displayChange_field("promocion", "", status);
	displayChange_field("tip_prom", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("busqueda", "", status);
	displayChange_field("dato_aux", "", status);
	displayChange_field("dato1", "", status);
	displayChange_field("dato2", "", status);
	displayChange_field("dato3", "", status);
	displayChange_field("archivo_plano", "", status);
	displayChange_field("valdes", "", status);
	displayChange_field("archivo_plano_21", "", status);
	displayChange_field("archivo_plano_costo", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("vc_busquedas", "", status);
	displayChange_field("vc_articulos_1", "", status);
	displayChange_field("vc_articulos_2", "", status);
	displayChange_field("vc_articulos_2_valor", "", status);
	displayChange_field("vc_archivo_planos", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_promocion(row, status);
	displayChange_field_tip_prom(row, status);
	displayChange_field_busqueda(row, status);
	displayChange_field_dato_aux(row, status);
	displayChange_field_dato1(row, status);
	displayChange_field_dato2(row, status);
	displayChange_field_dato3(row, status);
	displayChange_field_archivo_plano(row, status);
	displayChange_field_valdes(row, status);
	displayChange_field_archivo_plano_21(row, status);
	displayChange_field_archivo_plano_costo(row, status);
	displayChange_field_vc_busquedas(row, status);
	displayChange_field_vc_articulos_1(row, status);
	displayChange_field_vc_articulos_2(row, status);
	displayChange_field_vc_articulos_2_valor(row, status);
	displayChange_field_vc_archivo_planos(row, status);
}

function displayChange_field(field, row, status) {
	if ("promocion" == field) {
		displayChange_field_promocion(row, status);
	}
	if ("tip_prom" == field) {
		displayChange_field_tip_prom(row, status);
	}
	if ("busqueda" == field) {
		displayChange_field_busqueda(row, status);
	}
	if ("dato_aux" == field) {
		displayChange_field_dato_aux(row, status);
	}
	if ("dato1" == field) {
		displayChange_field_dato1(row, status);
	}
	if ("dato2" == field) {
		displayChange_field_dato2(row, status);
	}
	if ("dato3" == field) {
		displayChange_field_dato3(row, status);
	}
	if ("archivo_plano" == field) {
		displayChange_field_archivo_plano(row, status);
	}
	if ("valdes" == field) {
		displayChange_field_valdes(row, status);
	}
	if ("archivo_plano_21" == field) {
		displayChange_field_archivo_plano_21(row, status);
	}
	if ("archivo_plano_costo" == field) {
		displayChange_field_archivo_plano_costo(row, status);
	}
	if ("vc_busquedas" == field) {
		displayChange_field_vc_busquedas(row, status);
	}
	if ("vc_articulos_1" == field) {
		displayChange_field_vc_articulos_1(row, status);
	}
	if ("vc_articulos_2" == field) {
		displayChange_field_vc_articulos_2(row, status);
	}
	if ("vc_articulos_2_valor" == field) {
		displayChange_field_vc_articulos_2_valor(row, status);
	}
	if ("vc_archivo_planos" == field) {
		displayChange_field_vc_archivo_planos(row, status);
	}
}

function displayChange_field_promocion(row, status) {
}

function displayChange_field_tip_prom(row, status) {
}

function displayChange_field_busqueda(row, status) {
}

function displayChange_field_dato_aux(row, status) {
}

function displayChange_field_dato1(row, status) {
}

function displayChange_field_dato2(row, status) {
}

function displayChange_field_dato3(row, status) {
}

function displayChange_field_archivo_plano(row, status) {
}

function displayChange_field_valdes(row, status) {
}

function displayChange_field_archivo_plano_21(row, status) {
}

function displayChange_field_archivo_plano_costo(row, status) {
}

function displayChange_field_vc_busquedas(row, status) {
}

function displayChange_field_vc_articulos_1(row, status) {
}

function displayChange_field_vc_articulos_2(row, status) {
}

function displayChange_field_vc_articulos_2_valor(row, status) {
}

function displayChange_field_vc_archivo_planos(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_promociones_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
function scJQPopupAdd(iSeqRow) {
  $('.scFormPopupBubble' + iSeqRow).each(function() {
    var distance = 10;
    var time = 250;
    var hideDelay = 500;
    var hideDelayTimer = null;
    var beingShown = false;
    var shown = false;
    var trigger = $('.scFormPopupTrigger', this);
    var info = $('.scFormPopup', this).css('opacity', 0);
    $([trigger.get(0), info.get(0)]).mouseover(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      if (beingShown || shown) {
        // don't trigger the animation again
        return;
      } else {
        // reset position of info box
        beingShown = true;
        info.css({
          top: trigger.offset().top - (info.height() - trigger.height()),
          left: trigger.offset().left - ((info.width() - trigger.width()) / 2),
          display: 'block'
        }).animate({
          top: '-=' + distance + 'px',
          opacity: 1
        }, time, 'swing', function() {
          beingShown = false;
          shown = true;
        });
      }
      return false;
      }).mouseout(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      hideDelayTimer = setTimeout(function() {
        hideDelayTimer = null;
        info.animate({
          top: '-=' + distance + 'px',
          opacity: 0
        }, time, 'swing', function() {
          shown = false;
          info.css('display', 'none');
        });
      }, hideDelay);
      return false;
    });
  });
} // scJQPopupAdd

function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_archivo_plano" + iSeqRow).fileupload({
    datatype: "json",
    url: "control_promociones_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'archivo_plano'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_archivo_plano" + iSeqRow);
        loaderContent = $("#id_img_loader_archivo_plano" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_archivo_plano" + iSeqRow);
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
        $("#id_img_loader_archivo_plano" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_archivo_plano" + iSeqRow).hide();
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
      $("#id_sc_field_archivo_plano" + iSeqRow).val("");
      $("#id_sc_field_archivo_plano_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_archivo_plano_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_archivo_plano" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_archivo_plano" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_archivo_plano" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_archivo_plano" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_archivo_plano_21" + iSeqRow).fileupload({
    datatype: "json",
    url: "control_promociones_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'archivo_plano_21'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_archivo_plano_21" + iSeqRow);
        loaderContent = $("#id_img_loader_archivo_plano_21" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_archivo_plano_21" + iSeqRow);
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
        $("#id_img_loader_archivo_plano_21" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_archivo_plano_21" + iSeqRow).hide();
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
      $("#id_sc_field_archivo_plano_21" + iSeqRow).val("");
      $("#id_sc_field_archivo_plano_21_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_archivo_plano_21_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_archivo_plano_21" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_archivo_plano_21" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_archivo_plano_21" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_archivo_plano_21" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_archivo_plano_costo" + iSeqRow).fileupload({
    datatype: "json",
    url: "control_promociones_ul_save.php",
    dropZone: "",
    formData: function() {
      return [
        {name: 'param_field', value: 'archivo_plano_costo'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_archivo_plano_costo" + iSeqRow);
        loaderContent = $("#id_img_loader_archivo_plano_costo" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_archivo_plano_costo" + iSeqRow);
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
        $("#id_img_loader_archivo_plano_costo" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_archivo_plano_costo" + iSeqRow).hide();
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
      $("#id_sc_field_archivo_plano_costo" + iSeqRow).val("");
      $("#id_sc_field_archivo_plano_costo_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_archivo_plano_costo_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_archivo_plano_costo" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_archivo_plano_costo" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_archivo_plano_costo" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_archivo_plano_costo" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_vc_archivo_planos" + iSeqRow).fileupload({
    datatype: "json",
    url: "control_promociones_ul_save.php",
    dropZone: $("#hidden_field_data_vc_archivo_planos" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'vc_archivo_planos'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_vc_archivo_planos" + iSeqRow);
        loaderContent = $("#id_img_loader_vc_archivo_planos" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_vc_archivo_planos" + iSeqRow);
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
        $("#id_img_loader_vc_archivo_planos" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_vc_archivo_planos" + iSeqRow).hide();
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
      $("#id_sc_field_vc_archivo_planos" + iSeqRow).val("");
      $("#id_sc_field_vc_archivo_planos_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_vc_archivo_planos_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_vc_archivo_planos" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_vc_archivo_planos" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_vc_archivo_planos" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_vc_archivo_planos" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'control_promociones')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  scJQPopupAdd(iLine);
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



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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'factor_inca':
      case 'horas_sub_tra':
      case 'calc_cesantia':
      case 'licencia_pension':
      case 'h_ord_diarias':
      case 'prima_serv':
      case 'cesantias':
      case 'int_cesantias':
      case 'vaca':
      case 'caja_comp':
      case 'icbf':
      case 'sena':
        sc_exib_ocult_pag('form_rh_config_form0');
        break;
      case 'texto_liquidacion':
      case 'categoria_costos':
      case 'lic_noremuneradapdf':
        sc_exib_ocult_pag('form_rh_config_form1');
        break;
    }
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
  scEventControl_data["factor_inca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["horas_sub_tra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["calc_cesantia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["licencia_pension" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["h_ord_diarias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prima_serv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cesantias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["int_cesantias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["caja_comp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["icbf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sena" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["texto_liquidacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["categoria_costos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lic_noremuneradapdf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["factor_inca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factor_inca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["horas_sub_tra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["horas_sub_tra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["calc_cesantia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["calc_cesantia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["licencia_pension" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["licencia_pension" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["h_ord_diarias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["h_ord_diarias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prima_serv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prima_serv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cesantias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cesantias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["int_cesantias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["int_cesantias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja_comp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja_comp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["icbf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["icbf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sena" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sena" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["texto_liquidacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["texto_liquidacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["categoria_costos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["categoria_costos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lic_noremuneradapdf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lic_noremuneradapdf" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("factor_inca" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("horas_sub_tra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("calc_cesantia" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("licencia_pension" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("categoria_costos" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_rh_config_id_onchange(this, iSeqRow) });
  $('#id_sc_field_factor_inca' + iSeqRow).bind('blur', function() { sc_form_rh_config_factor_inca_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_config_factor_inca_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_config_factor_inca_onfocus(this, iSeqRow) });
  $('#id_sc_field_horas_sub_tra' + iSeqRow).bind('blur', function() { sc_form_rh_config_horas_sub_tra_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_config_horas_sub_tra_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_config_horas_sub_tra_onfocus(this, iSeqRow) });
  $('#id_sc_field_calc_cesantia' + iSeqRow).bind('blur', function() { sc_form_rh_config_calc_cesantia_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_config_calc_cesantia_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_config_calc_cesantia_onfocus(this, iSeqRow) });
  $('#id_sc_field_prima_serv' + iSeqRow).bind('blur', function() { sc_form_rh_config_prima_serv_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_config_prima_serv_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_config_prima_serv_onfocus(this, iSeqRow) });
  $('#id_sc_field_cesantias' + iSeqRow).bind('blur', function() { sc_form_rh_config_cesantias_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_config_cesantias_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_config_cesantias_onfocus(this, iSeqRow) });
  $('#id_sc_field_int_cesantias' + iSeqRow).bind('blur', function() { sc_form_rh_config_int_cesantias_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_config_int_cesantias_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_config_int_cesantias_onfocus(this, iSeqRow) });
  $('#id_sc_field_vaca' + iSeqRow).bind('blur', function() { sc_form_rh_config_vaca_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_config_vaca_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_config_vaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_caja_comp' + iSeqRow).bind('blur', function() { sc_form_rh_config_caja_comp_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_config_caja_comp_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_config_caja_comp_onfocus(this, iSeqRow) });
  $('#id_sc_field_icbf' + iSeqRow).bind('blur', function() { sc_form_rh_config_icbf_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_config_icbf_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_config_icbf_onfocus(this, iSeqRow) });
  $('#id_sc_field_sena' + iSeqRow).bind('blur', function() { sc_form_rh_config_sena_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_config_sena_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_config_sena_onfocus(this, iSeqRow) });
  $('#id_sc_field_int_mora_creditos' + iSeqRow).bind('change', function() { sc_form_rh_config_int_mora_creditos_onchange(this, iSeqRow) });
  $('#id_sc_field_licencia_pension' + iSeqRow).bind('blur', function() { sc_form_rh_config_licencia_pension_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_rh_config_licencia_pension_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_rh_config_licencia_pension_onfocus(this, iSeqRow) });
  $('#id_sc_field_texto_liquidacion' + iSeqRow).bind('blur', function() { sc_form_rh_config_texto_liquidacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_rh_config_texto_liquidacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_rh_config_texto_liquidacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_h_ord_diarias' + iSeqRow).bind('blur', function() { sc_form_rh_config_h_ord_diarias_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_config_h_ord_diarias_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_config_h_ord_diarias_onfocus(this, iSeqRow) });
  $('#id_sc_field_categoria_costos' + iSeqRow).bind('blur', function() { sc_form_rh_config_categoria_costos_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_rh_config_categoria_costos_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_rh_config_categoria_costos_onfocus(this, iSeqRow) });
  $('#id_sc_field_lic_noremuneradapdf' + iSeqRow).bind('blur', function() { sc_form_rh_config_lic_noremuneradapdf_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_rh_config_lic_noremuneradapdf_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_rh_config_lic_noremuneradapdf_onfocus(this, iSeqRow) });
  $('#id_sc_field_solidaridad_pensional1' + iSeqRow).bind('change', function() { sc_form_rh_config_solidaridad_pensional1_onchange(this, iSeqRow) });
  $('#id_sc_field_solidaridad_pensional2' + iSeqRow).bind('change', function() { sc_form_rh_config_solidaridad_pensional2_onchange(this, iSeqRow) });
  $('.sc-ui-checkbox-lic_noremuneradapdf' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_config_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_factor_inca_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_factor_inca();
  scCssBlur(oThis);
}

function sc_form_rh_config_factor_inca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_factor_inca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_horas_sub_tra_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_horas_sub_tra();
  scCssBlur(oThis);
}

function sc_form_rh_config_horas_sub_tra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_horas_sub_tra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_calc_cesantia_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_calc_cesantia();
  scCssBlur(oThis);
}

function sc_form_rh_config_calc_cesantia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_calc_cesantia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_prima_serv_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_prima_serv();
  scCssBlur(oThis);
}

function sc_form_rh_config_prima_serv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_prima_serv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_cesantias_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_cesantias();
  scCssBlur(oThis);
}

function sc_form_rh_config_cesantias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_cesantias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_int_cesantias_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_int_cesantias();
  scCssBlur(oThis);
}

function sc_form_rh_config_int_cesantias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_int_cesantias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_vaca_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_vaca();
  scCssBlur(oThis);
}

function sc_form_rh_config_vaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_vaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_caja_comp_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_caja_comp();
  scCssBlur(oThis);
}

function sc_form_rh_config_caja_comp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_caja_comp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_icbf_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_icbf();
  scCssBlur(oThis);
}

function sc_form_rh_config_icbf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_icbf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_sena_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_sena();
  scCssBlur(oThis);
}

function sc_form_rh_config_sena_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_sena_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_int_mora_creditos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_licencia_pension_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_licencia_pension();
  scCssBlur(oThis);
}

function sc_form_rh_config_licencia_pension_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_licencia_pension_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_texto_liquidacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_texto_liquidacion();
  scCssBlur(oThis);
}

function sc_form_rh_config_texto_liquidacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_texto_liquidacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_h_ord_diarias_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_h_ord_diarias();
  scCssBlur(oThis);
}

function sc_form_rh_config_h_ord_diarias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_h_ord_diarias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_categoria_costos_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_categoria_costos();
  scCssBlur(oThis);
}

function sc_form_rh_config_categoria_costos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_categoria_costos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_lic_noremuneradapdf_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_config_validate_lic_noremuneradapdf();
  scCssBlur(oThis);
}

function sc_form_rh_config_lic_noremuneradapdf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_lic_noremuneradapdf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_config_solidaridad_pensional1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_config_solidaridad_pensional2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
}

function displayChange_page_1(status) {
	displayChange_block("3", status);
	displayChange_block("4", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("factor_inca", "", status);
	displayChange_field("horas_sub_tra", "", status);
	displayChange_field("calc_cesantia", "", status);
	displayChange_field("licencia_pension", "", status);
	displayChange_field("h_ord_diarias", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("prima_serv", "", status);
	displayChange_field("cesantias", "", status);
	displayChange_field("int_cesantias", "", status);
	displayChange_field("vaca", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("caja_comp", "", status);
	displayChange_field("icbf", "", status);
	displayChange_field("sena", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("texto_liquidacion", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("categoria_costos", "", status);
	displayChange_field("lic_noremuneradapdf", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_factor_inca(row, status);
	displayChange_field_horas_sub_tra(row, status);
	displayChange_field_calc_cesantia(row, status);
	displayChange_field_licencia_pension(row, status);
	displayChange_field_h_ord_diarias(row, status);
	displayChange_field_prima_serv(row, status);
	displayChange_field_cesantias(row, status);
	displayChange_field_int_cesantias(row, status);
	displayChange_field_vaca(row, status);
	displayChange_field_caja_comp(row, status);
	displayChange_field_icbf(row, status);
	displayChange_field_sena(row, status);
	displayChange_field_texto_liquidacion(row, status);
	displayChange_field_categoria_costos(row, status);
	displayChange_field_lic_noremuneradapdf(row, status);
}

function displayChange_field(field, row, status) {
	if ("factor_inca" == field) {
		displayChange_field_factor_inca(row, status);
	}
	if ("horas_sub_tra" == field) {
		displayChange_field_horas_sub_tra(row, status);
	}
	if ("calc_cesantia" == field) {
		displayChange_field_calc_cesantia(row, status);
	}
	if ("licencia_pension" == field) {
		displayChange_field_licencia_pension(row, status);
	}
	if ("h_ord_diarias" == field) {
		displayChange_field_h_ord_diarias(row, status);
	}
	if ("prima_serv" == field) {
		displayChange_field_prima_serv(row, status);
	}
	if ("cesantias" == field) {
		displayChange_field_cesantias(row, status);
	}
	if ("int_cesantias" == field) {
		displayChange_field_int_cesantias(row, status);
	}
	if ("vaca" == field) {
		displayChange_field_vaca(row, status);
	}
	if ("caja_comp" == field) {
		displayChange_field_caja_comp(row, status);
	}
	if ("icbf" == field) {
		displayChange_field_icbf(row, status);
	}
	if ("sena" == field) {
		displayChange_field_sena(row, status);
	}
	if ("texto_liquidacion" == field) {
		displayChange_field_texto_liquidacion(row, status);
	}
	if ("categoria_costos" == field) {
		displayChange_field_categoria_costos(row, status);
	}
	if ("lic_noremuneradapdf" == field) {
		displayChange_field_lic_noremuneradapdf(row, status);
	}
}

function displayChange_field_factor_inca(row, status) {
}

function displayChange_field_horas_sub_tra(row, status) {
}

function displayChange_field_calc_cesantia(row, status) {
}

function displayChange_field_licencia_pension(row, status) {
}

function displayChange_field_h_ord_diarias(row, status) {
}

function displayChange_field_prima_serv(row, status) {
}

function displayChange_field_cesantias(row, status) {
}

function displayChange_field_int_cesantias(row, status) {
}

function displayChange_field_vaca(row, status) {
}

function displayChange_field_caja_comp(row, status) {
}

function displayChange_field_icbf(row, status) {
}

function displayChange_field_sena(row, status) {
}

function displayChange_field_texto_liquidacion(row, status) {
}

function displayChange_field_categoria_costos(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_categoria_costos__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_categoria_costos" + row).select2("destroy");
		}
		scJQSelect2Add(row, "categoria_costos");
	}
}

function displayChange_field_lic_noremuneradapdf(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_categoria_costos("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_config_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(22);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_config')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "categoria_costos" == specificField) {
    scJQSelect2Add_categoria_costos(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_categoria_costos(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_categoria_costos_obj" : "#id_sc_field_categoria_costos" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_categoria_costos_obj',
      dropdownCssClass: 'css_categoria_costos_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_categoria_costos) { displayChange_field_categoria_costos(iLine, "on"); } }, 150);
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


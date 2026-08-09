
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
  scEventControl_data["aplica_nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_base" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nat_base" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nat_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nat_reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_ret" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nat_ret" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_imp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nat_otros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["not_cre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nat_not" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplica_nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplica_nota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_base" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_base" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nat_base" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nat_base" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nat_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nat_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nat_reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nat_reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_ret" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_ret" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nat_ret" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nat_ret" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_imp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_imp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nat_otros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nat_otros" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["not_cre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["not_cre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nat_not" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nat_not" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_base" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["not_cre" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("nat_base" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto_iva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nat_iva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("reteiva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nat_reteiva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto_ret" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nat_ret" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("otros_imp" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nat_otros" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nat_not" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_tabla_notas_deb_cre_id_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_tabla_notas_deb_cre_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_tabla_notas_deb_cre_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_base' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_cta_base_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_tabla_notas_deb_cre_cta_base_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_tabla_notas_deb_cre_cta_base_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_iva' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_concepto_iva_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_tabla_notas_deb_cre_concepto_iva_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_tabla_notas_deb_cre_concepto_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_ret' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_concepto_ret_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_tabla_notas_deb_cre_concepto_ret_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_tabla_notas_deb_cre_concepto_ret_onfocus(this, iSeqRow) });
  $('#id_sc_field_nat_base' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nat_base_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_tabla_notas_deb_cre_nat_base_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_tabla_notas_deb_cre_nat_base_onfocus(this, iSeqRow) });
  $('#id_sc_field_nat_iva' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nat_iva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tabla_notas_deb_cre_nat_iva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tabla_notas_deb_cre_nat_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_nat_ret' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nat_ret_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tabla_notas_deb_cre_nat_ret_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tabla_notas_deb_cre_nat_ret_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_imp' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_otros_imp_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_tabla_notas_deb_cre_otros_imp_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_tabla_notas_deb_cre_otros_imp_onfocus(this, iSeqRow) });
  $('#id_sc_field_nat_otros' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nat_otros_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_tabla_notas_deb_cre_nat_otros_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_tabla_notas_deb_cre_nat_otros_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_nota' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_aplica_nota_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_tabla_notas_deb_cre_aplica_nota_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tabla_notas_deb_cre_aplica_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tabla_notas_deb_cre_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tabla_notas_deb_cre_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_nat_reteiva' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nat_reteiva_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_tabla_notas_deb_cre_nat_reteiva_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tabla_notas_deb_cre_nat_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_not_cre' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_not_cre_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tabla_notas_deb_cre_not_cre_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tabla_notas_deb_cre_not_cre_onfocus(this, iSeqRow) });
  $('#id_sc_field_nat_not' + iSeqRow).bind('blur', function() { sc_form_tabla_notas_deb_cre_nat_not_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tabla_notas_deb_cre_nat_not_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tabla_notas_deb_cre_nat_not_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-aplica_nota' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_tabla_notas_deb_cre_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_cta_base_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_cta_base();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_cta_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_cta_base_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_concepto_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_concepto_iva();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_concepto_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_concepto_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_concepto_ret_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_concepto_ret();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_concepto_ret_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_concepto_ret_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_base_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nat_base();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nat_base_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nat_iva();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nat_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_ret_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nat_ret();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_ret_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nat_ret_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_otros_imp_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_otros_imp();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_otros_imp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_otros_imp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_otros_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nat_otros();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_otros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nat_otros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_aplica_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_aplica_nota();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_aplica_nota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_aplica_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nat_reteiva();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nat_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_not_cre_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_not_cre();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_not_cre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_not_cre_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_not_onblur(oThis, iSeqRow) {
  do_ajax_form_tabla_notas_deb_cre_validate_nat_not();
  scCssBlur(oThis);
}

function sc_form_tabla_notas_deb_cre_nat_not_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tabla_notas_deb_cre_nat_not_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("nombre", "", status);
	displayChange_field("aplica_nota", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cta_base", "", status);
	displayChange_field("nat_base", "", status);
	displayChange_field("concepto_iva", "", status);
	displayChange_field("nat_iva", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("nat_reteiva", "", status);
	displayChange_field("concepto_ret", "", status);
	displayChange_field("nat_ret", "", status);
	displayChange_field("otros_imp", "", status);
	displayChange_field("nat_otros", "", status);
	displayChange_field("not_cre", "", status);
	displayChange_field("nat_not", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_nombre(row, status);
	displayChange_field_aplica_nota(row, status);
	displayChange_field_cta_base(row, status);
	displayChange_field_nat_base(row, status);
	displayChange_field_concepto_iva(row, status);
	displayChange_field_nat_iva(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_nat_reteiva(row, status);
	displayChange_field_concepto_ret(row, status);
	displayChange_field_nat_ret(row, status);
	displayChange_field_otros_imp(row, status);
	displayChange_field_nat_otros(row, status);
	displayChange_field_not_cre(row, status);
	displayChange_field_nat_not(row, status);
}

function displayChange_field(field, row, status) {
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("aplica_nota" == field) {
		displayChange_field_aplica_nota(row, status);
	}
	if ("cta_base" == field) {
		displayChange_field_cta_base(row, status);
	}
	if ("nat_base" == field) {
		displayChange_field_nat_base(row, status);
	}
	if ("concepto_iva" == field) {
		displayChange_field_concepto_iva(row, status);
	}
	if ("nat_iva" == field) {
		displayChange_field_nat_iva(row, status);
	}
	if ("reteiva" == field) {
		displayChange_field_reteiva(row, status);
	}
	if ("nat_reteiva" == field) {
		displayChange_field_nat_reteiva(row, status);
	}
	if ("concepto_ret" == field) {
		displayChange_field_concepto_ret(row, status);
	}
	if ("nat_ret" == field) {
		displayChange_field_nat_ret(row, status);
	}
	if ("otros_imp" == field) {
		displayChange_field_otros_imp(row, status);
	}
	if ("nat_otros" == field) {
		displayChange_field_nat_otros(row, status);
	}
	if ("not_cre" == field) {
		displayChange_field_not_cre(row, status);
	}
	if ("nat_not" == field) {
		displayChange_field_nat_not(row, status);
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_aplica_nota(row, status) {
}

function displayChange_field_cta_base(row, status) {
}

function displayChange_field_nat_base(row, status) {
}

function displayChange_field_concepto_iva(row, status) {
}

function displayChange_field_nat_iva(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_nat_reteiva(row, status) {
}

function displayChange_field_concepto_ret(row, status) {
}

function displayChange_field_nat_ret(row, status) {
}

function displayChange_field_otros_imp(row, status) {
}

function displayChange_field_nat_otros(row, status) {
}

function displayChange_field_not_cre(row, status) {
}

function displayChange_field_nat_not(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_tabla_notas_deb_cre_form" + pageNo).hide();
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_tabla_notas_deb_cre')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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


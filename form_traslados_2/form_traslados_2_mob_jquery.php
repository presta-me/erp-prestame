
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
      case 'cod':
      case 'fecha':
      case 'tipo':
      case 'subcentro_destinosol':
      case 'subcentro':
      case 'estado':
      case 'consecutivo_inter':
      case 'usuario':
      case 'fechaenvio':
      case 'centro_origen':
      case 'centro_destino':
      case 'observ':
        sc_exib_ocult_pag('form_traslados_2_mob_form0');
        break;
      case 'prod':
      case 'cantidades':
      case 'boton_insertar':
      case 'det':
      case 'user_autorizo':
        sc_exib_ocult_pag('form_traslados_2_mob_form1');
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
  scEventControl_data["cod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro_destinosol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consecutivo_inter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechaenvio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_origen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observ" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidades" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["user_autorizo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro_destinosol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro_destinosol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_inter" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_inter" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechaenvio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechaenvio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_origen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_origen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidades" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidades" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["user_autorizo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["user_autorizo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prod" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro_destinosol" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro_destinosol" + iSeq == fieldName) {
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
  $('#id_sc_field_cod' + iSeqRow).bind('blur', function() { sc_form_traslados_2_cod_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_traslados_2_cod_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_traslados_2_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_traslados_2_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_traslados_2_fecha_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_traslados_2_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_origen' + iSeqRow).bind('blur', function() { sc_form_traslados_2_centro_origen_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_traslados_2_centro_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_destino' + iSeqRow).bind('blur', function() { sc_form_traslados_2_centro_destino_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_traslados_2_centro_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_traslados_2_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_traslados_2_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_traslados_2_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_traslados_2_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_traslados_2_tipo_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_traslados_2_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaenvio' + iSeqRow).bind('blur', function() { sc_form_traslados_2_fechaenvio_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_traslados_2_fechaenvio_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaenvio_hora' + iSeqRow).bind('blur', function() { sc_form_traslados_2_fechaenvio_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_traslados_2_fechaenvio_onfocus(this, iSeqRow) });
  $('#id_sc_field_user_autorizo' + iSeqRow).bind('blur', function() { sc_form_traslados_2_user_autorizo_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_traslados_2_user_autorizo_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_traslados_2_subcentro_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_traslados_2_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro_destinosol' + iSeqRow).bind('blur', function() { sc_form_traslados_2_subcentro_destinosol_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_traslados_2_subcentro_destinosol_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_traslados_2_subcentro_destinosol_onfocus(this, iSeqRow) });
  $('#id_sc_field_observ' + iSeqRow).bind('blur', function() { sc_form_traslados_2_observ_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_traslados_2_observ_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo_inter' + iSeqRow).bind('blur', function() { sc_form_traslados_2_consecutivo_inter_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_traslados_2_consecutivo_inter_onfocus(this, iSeqRow) });
  $('#id_sc_field_det' + iSeqRow).bind('blur', function() { sc_form_traslados_2_det_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_traslados_2_det_onfocus(this, iSeqRow) });
  $('#id_sc_field_prod' + iSeqRow).bind('blur', function() { sc_form_traslados_2_prod_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_traslados_2_prod_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidades' + iSeqRow).bind('blur', function() { sc_form_traslados_2_cantidades_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_traslados_2_cantidades_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insertar' + iSeqRow).bind('blur', function() { sc_form_traslados_2_boton_insertar_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_traslados_2_boton_insertar_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_traslados_2_cod_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_cod();
  scCssBlur(oThis);
}

function sc_form_traslados_2_cod_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_traslados_2_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_traslados_2_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_centro_origen_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_centro_origen();
  scCssBlur(oThis);
}

function sc_form_traslados_2_centro_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_centro_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_centro_destino();
  scCssBlur(oThis);
}

function sc_form_traslados_2_centro_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_traslados_2_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_traslados_2_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_traslados_2_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_fechaenvio_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_fechaenvio();
  scCssBlur(oThis);
}

function sc_form_traslados_2_fechaenvio_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_fechaenvio();
  scCssBlur(oThis);
}

function sc_form_traslados_2_fechaenvio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_fechaenvio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_user_autorizo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_user_autorizo();
  scCssBlur(oThis);
}

function sc_form_traslados_2_user_autorizo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_traslados_2_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_subcentro_destinosol_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_subcentro_destinosol();
  scCssBlur(oThis);
}

function sc_form_traslados_2_subcentro_destinosol_onchange(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_event_subcentro_destinosol_onchange();
}

function sc_form_traslados_2_subcentro_destinosol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_observ_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_observ();
  scCssBlur(oThis);
}

function sc_form_traslados_2_observ_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_consecutivo_inter_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_consecutivo_inter();
  scCssBlur(oThis);
}

function sc_form_traslados_2_consecutivo_inter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_det_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_det();
  scCssBlur(oThis);
}

function sc_form_traslados_2_det_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_prod_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_prod();
  scCssBlur(oThis);
}

function sc_form_traslados_2_prod_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_traslados_2_cantidades_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_cantidades();
  scCssBlur(oThis);
}

function sc_form_traslados_2_cantidades_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_2_boton_insertar_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_2_mob_validate_boton_insertar();
  scCssBlur(oThis);
}

function sc_form_traslados_2_boton_insertar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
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
}

function displayChange_page_1(status) {
	displayChange_block("2", status);
	displayChange_block("3", status);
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
	displayChange_field("cod", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("subcentro_destinosol", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("consecutivo_inter", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("fechaenvio", "", status);
	displayChange_field("centro_origen", "", status);
	displayChange_field("centro_destino", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("observ", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("prod", "", status);
	displayChange_field("cantidades", "", status);
	displayChange_field("boton_insertar", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("det", "", status);
	displayChange_field("user_autorizo", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cod(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_subcentro_destinosol(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_consecutivo_inter(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_fechaenvio(row, status);
	displayChange_field_centro_origen(row, status);
	displayChange_field_centro_destino(row, status);
	displayChange_field_observ(row, status);
	displayChange_field_prod(row, status);
	displayChange_field_cantidades(row, status);
	displayChange_field_boton_insertar(row, status);
	displayChange_field_det(row, status);
	displayChange_field_user_autorizo(row, status);
}

function displayChange_field(field, row, status) {
	if ("cod" == field) {
		displayChange_field_cod(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("subcentro_destinosol" == field) {
		displayChange_field_subcentro_destinosol(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("consecutivo_inter" == field) {
		displayChange_field_consecutivo_inter(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("fechaenvio" == field) {
		displayChange_field_fechaenvio(row, status);
	}
	if ("centro_origen" == field) {
		displayChange_field_centro_origen(row, status);
	}
	if ("centro_destino" == field) {
		displayChange_field_centro_destino(row, status);
	}
	if ("observ" == field) {
		displayChange_field_observ(row, status);
	}
	if ("prod" == field) {
		displayChange_field_prod(row, status);
	}
	if ("cantidades" == field) {
		displayChange_field_cantidades(row, status);
	}
	if ("boton_insertar" == field) {
		displayChange_field_boton_insertar(row, status);
	}
	if ("det" == field) {
		displayChange_field_det(row, status);
	}
	if ("user_autorizo" == field) {
		displayChange_field_user_autorizo(row, status);
	}
}

function displayChange_field_cod(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_subcentro_destinosol(row, status) {
}

function displayChange_field_subcentro(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_consecutivo_inter(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_fechaenvio(row, status) {
}

function displayChange_field_centro_origen(row, status) {
}

function displayChange_field_centro_destino(row, status) {
}

function displayChange_field_observ(row, status) {
}

function displayChange_field_prod(row, status) {
}

function displayChange_field_cantidades(row, status) {
}

function displayChange_field_boton_insertar(row, status) {
}

function displayChange_field_det(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_trasladosdetalle_2_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_trasladosdetalle_2_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_user_autorizo(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_traslados_2_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(28);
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
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fecha']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_traslados_2_mob_validate_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechaenvio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechaenvio" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fechaenvio']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechaenvio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_traslados_2_mob_validate_fechaenvio(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechaenvio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
          top: trigger.position().top - (info.height() - trigger.height()),
          left: trigger.position().left - ((info.width() - trigger.width()) / 2),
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
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd


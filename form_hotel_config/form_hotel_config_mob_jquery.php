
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
      case 'seguro_hotelero':
      case 'tarifa_persona_adicional':
      case 'tarifas_habitaciones':
        sc_exib_ocult_pag('form_hotel_config_mob_form0');
        break;
      case 'propina':
      case 'format_pdf':
      case 'validar_fecha_ingreso':
      case 'ocultar_anticipos':
        sc_exib_ocult_pag('form_hotel_config_mob_form1');
        break;
      case 'contrato':
        sc_exib_ocult_pag('form_hotel_config_mob_form2');
        break;
      case 'rnt_codigo':
      case 'rnt_fecha_expiracion':
      case 'token_pms':
      case 'activar_tra_en_checkin_activos':
      case 'otras_configuraciones':
        sc_exib_ocult_pag('form_hotel_config_mob_form3');
        break;
      case 'reserva_pie_pag':
        sc_exib_ocult_pag('form_hotel_config_mob_form4');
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
  scEventControl_data["seguro_hotelero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tarifa_persona_adicional" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tarifas_habitaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["propina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["format_pdf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["validar_fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ocultar_anticipos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rnt_codigo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rnt_fecha_expiracion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["token_pms" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["activar_tra_en_checkin_activos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otras_configuraciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reserva_pie_pag" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["seguro_hotelero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguro_hotelero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tarifa_persona_adicional" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarifa_persona_adicional" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tarifas_habitaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarifas_habitaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["propina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["propina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["format_pdf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["format_pdf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["validar_fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["validar_fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ocultar_anticipos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ocultar_anticipos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rnt_codigo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rnt_codigo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rnt_fecha_expiracion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rnt_fecha_expiracion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["token_pms" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["token_pms" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["activar_tra_en_checkin_activos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["activar_tra_en_checkin_activos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otras_configuraciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otras_configuraciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reserva_pie_pag" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reserva_pie_pag" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguro_hotelero" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["propina" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tarifa_persona_adicional" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tarifas_habitaciones" + iSeq == fieldName) {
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
  $('#id_sc_field_seguro_hotelero' + iSeqRow).bind('blur', function() { sc_form_hotel_config_seguro_hotelero_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_config_seguro_hotelero_onfocus(this, iSeqRow) });
  $('#id_sc_field_tarifas_habitaciones' + iSeqRow).bind('blur', function() { sc_form_hotel_config_tarifas_habitaciones_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_config_tarifas_habitaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_tarifa_persona_adicional' + iSeqRow).bind('blur', function() { sc_form_hotel_config_tarifa_persona_adicional_onblur(this, iSeqRow) })
                                                      .bind('focus', function() { sc_form_hotel_config_tarifa_persona_adicional_onfocus(this, iSeqRow) });
  $('#id_sc_field_contrato' + iSeqRow).bind('blur', function() { sc_form_hotel_config_contrato_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_hotel_config_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_reserva_pie_pag' + iSeqRow).bind('blur', function() { sc_form_hotel_config_reserva_pie_pag_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_config_reserva_pie_pag_onfocus(this, iSeqRow) });
  $('#id_sc_field_propina' + iSeqRow).bind('blur', function() { sc_form_hotel_config_propina_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_hotel_config_propina_onfocus(this, iSeqRow) });
  $('#id_sc_field_ocultar_anticipos' + iSeqRow).bind('blur', function() { sc_form_hotel_config_ocultar_anticipos_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_config_ocultar_anticipos_onfocus(this, iSeqRow) });
  $('#id_sc_field_otras_configuraciones' + iSeqRow).bind('blur', function() { sc_form_hotel_config_otras_configuraciones_onblur(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_hotel_config_otras_configuraciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_format_pdf' + iSeqRow).bind('blur', function() { sc_form_hotel_config_format_pdf_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_config_format_pdf_onfocus(this, iSeqRow) });
  $('#id_sc_field_validar_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_form_hotel_config_validar_fecha_ingreso_onblur(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_hotel_config_validar_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_activar_tra_en_checkin_activos' + iSeqRow).bind('blur', function() { sc_form_hotel_config_activar_tra_en_checkin_activos_onblur(this, iSeqRow) })
                                                            .bind('focus', function() { sc_form_hotel_config_activar_tra_en_checkin_activos_onfocus(this, iSeqRow) });
  $('#id_sc_field_rnt_codigo' + iSeqRow).bind('blur', function() { sc_form_hotel_config_rnt_codigo_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_hotel_config_rnt_codigo_onfocus(this, iSeqRow) });
  $('#id_sc_field_rnt_fecha_expiracion' + iSeqRow).bind('blur', function() { sc_form_hotel_config_rnt_fecha_expiracion_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_hotel_config_rnt_fecha_expiracion_onfocus(this, iSeqRow) });
  $('#id_sc_field_token_pms' + iSeqRow).bind('blur', function() { sc_form_hotel_config_token_pms_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_hotel_config_token_pms_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-format_pdf' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-validar_fecha_ingreso' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ocultar_anticipos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-activar_tra_en_checkin_activos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_hotel_config_seguro_hotelero_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_seguro_hotelero();
  scCssBlur(oThis);
}

function sc_form_hotel_config_seguro_hotelero_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_config_tarifas_habitaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_tarifas_habitaciones();
  scCssBlur(oThis);
}

function sc_form_hotel_config_tarifas_habitaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_tarifa_persona_adicional_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_tarifa_persona_adicional();
  scCssBlur(oThis);
}

function sc_form_hotel_config_tarifa_persona_adicional_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_contrato();
  scCssBlur(oThis);
}

function sc_form_hotel_config_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_reserva_pie_pag_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_reserva_pie_pag();
  scCssBlur(oThis);
}

function sc_form_hotel_config_reserva_pie_pag_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_propina_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_propina();
  scCssBlur(oThis);
}

function sc_form_hotel_config_propina_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_hotel_config_ocultar_anticipos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_ocultar_anticipos();
  scCssBlur(oThis);
}

function sc_form_hotel_config_ocultar_anticipos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_otras_configuraciones_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_otras_configuraciones();
  scCssBlur(oThis);
}

function sc_form_hotel_config_otras_configuraciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_format_pdf_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_format_pdf();
  scCssBlur(oThis);
}

function sc_form_hotel_config_format_pdf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_validar_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_validar_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_hotel_config_validar_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_activar_tra_en_checkin_activos_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_activar_tra_en_checkin_activos();
  scCssBlur(oThis);
}

function sc_form_hotel_config_activar_tra_en_checkin_activos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_rnt_codigo_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_rnt_codigo();
  scCssBlur(oThis);
}

function sc_form_hotel_config_rnt_codigo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_rnt_fecha_expiracion_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_rnt_fecha_expiracion();
  scCssBlur(oThis);
}

function sc_form_hotel_config_rnt_fecha_expiracion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_hotel_config_token_pms_onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_config_mob_validate_token_pms();
  scCssBlur(oThis);
}

function sc_form_hotel_config_token_pms_onfocus(oThis, iSeqRow) {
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
	if ("2" == page) {
		displayChange_page_2(status);
	}
	if ("3" == page) {
		displayChange_page_3(status);
	}
	if ("4" == page) {
		displayChange_page_4(status);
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

function displayChange_page_2(status) {
	displayChange_block("5", status);
}

function displayChange_page_3(status) {
	displayChange_block("6", status);
}

function displayChange_page_4(status) {
	displayChange_block("7", status);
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
	displayChange_field("seguro_hotelero", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tarifa_persona_adicional", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("tarifas_habitaciones", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("propina", "", status);
	displayChange_field("format_pdf", "", status);
	displayChange_field("validar_fecha_ingreso", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("ocultar_anticipos", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("contrato", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("rnt_codigo", "", status);
	displayChange_field("rnt_fecha_expiracion", "", status);
	displayChange_field("token_pms", "", status);
	displayChange_field("activar_tra_en_checkin_activos", "", status);
	displayChange_field("otras_configuraciones", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("reserva_pie_pag", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_seguro_hotelero(row, status);
	displayChange_field_tarifa_persona_adicional(row, status);
	displayChange_field_tarifas_habitaciones(row, status);
	displayChange_field_propina(row, status);
	displayChange_field_format_pdf(row, status);
	displayChange_field_validar_fecha_ingreso(row, status);
	displayChange_field_ocultar_anticipos(row, status);
	displayChange_field_contrato(row, status);
	displayChange_field_rnt_codigo(row, status);
	displayChange_field_rnt_fecha_expiracion(row, status);
	displayChange_field_token_pms(row, status);
	displayChange_field_activar_tra_en_checkin_activos(row, status);
	displayChange_field_otras_configuraciones(row, status);
	displayChange_field_reserva_pie_pag(row, status);
}

function displayChange_field(field, row, status) {
	if ("seguro_hotelero" == field) {
		displayChange_field_seguro_hotelero(row, status);
	}
	if ("tarifa_persona_adicional" == field) {
		displayChange_field_tarifa_persona_adicional(row, status);
	}
	if ("tarifas_habitaciones" == field) {
		displayChange_field_tarifas_habitaciones(row, status);
	}
	if ("propina" == field) {
		displayChange_field_propina(row, status);
	}
	if ("format_pdf" == field) {
		displayChange_field_format_pdf(row, status);
	}
	if ("validar_fecha_ingreso" == field) {
		displayChange_field_validar_fecha_ingreso(row, status);
	}
	if ("ocultar_anticipos" == field) {
		displayChange_field_ocultar_anticipos(row, status);
	}
	if ("contrato" == field) {
		displayChange_field_contrato(row, status);
	}
	if ("rnt_codigo" == field) {
		displayChange_field_rnt_codigo(row, status);
	}
	if ("rnt_fecha_expiracion" == field) {
		displayChange_field_rnt_fecha_expiracion(row, status);
	}
	if ("token_pms" == field) {
		displayChange_field_token_pms(row, status);
	}
	if ("activar_tra_en_checkin_activos" == field) {
		displayChange_field_activar_tra_en_checkin_activos(row, status);
	}
	if ("otras_configuraciones" == field) {
		displayChange_field_otras_configuraciones(row, status);
	}
	if ("reserva_pie_pag" == field) {
		displayChange_field_reserva_pie_pag(row, status);
	}
}

function displayChange_field_seguro_hotelero(row, status) {
}

function displayChange_field_tarifa_persona_adicional(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tarifa_persona_adicional__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tarifa_persona_adicional" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tarifa_persona_adicional");
	}
}

function displayChange_field_tarifas_habitaciones(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tarifas_habitaciones__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tarifas_habitaciones" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tarifas_habitaciones");
	}
}

function displayChange_field_propina(row, status) {
}

function displayChange_field_format_pdf(row, status) {
}

function displayChange_field_validar_fecha_ingreso(row, status) {
}

function displayChange_field_ocultar_anticipos(row, status) {
}

function displayChange_field_contrato(row, status) {
}

function displayChange_field_rnt_codigo(row, status) {
}

function displayChange_field_rnt_fecha_expiracion(row, status) {
}

function displayChange_field_token_pms(row, status) {
}

function displayChange_field_activar_tra_en_checkin_activos(row, status) {
}

function displayChange_field_otras_configuraciones(row, status) {
}

function displayChange_field_reserva_pie_pag(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tarifa_persona_adicional("all", "on");
	displayChange_field_tarifas_habitaciones("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_hotel_config_mob_form" + pageNo).hide();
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
  $("#id_sc_field_rnt_fecha_expiracion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_rnt_fecha_expiracion" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_config_mob_validate_rnt_fecha_expiracion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['rnt_fecha_expiracion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

                var scJQHtmlEditorData = (function() {
                    var data = {};
                    function scJQHtmlEditorData(a, b) {
                        if (a) {
                            if (typeof(a) === typeof({})) {
                                for (var d in a) {
                                    if (a.hasOwnProperty(d)) {
                                        data[d] = a[d];
                                    }
                                }
                            } else if ((typeof(a) === typeof('')) || (typeof(a) === typeof(1))) {
                                if (b) {
                                    data[a] = b;
                                } else {
                                    if (typeof(a) === typeof('')) {
                                        var v = data;
                                        a = a.split('.');
                                        a.forEach(function (r) {
                                            v = v[r];
                                        });
                                        return v;
                                    }
                                    return data[a];
                                }
                            }
                        }
                        return data;
                    }
                    return scJQHtmlEditorData;
                }());
 function scJQHtmlEditorAdd(iSeqRow) {
<?php
$sLangTest = '';
if(is_file('../_lib/lang/arr_langs_tinymce.php'))
{
    include('../_lib/lang/arr_langs_tinymce.php');
    if(isset($Nm_arr_lang_tinymce[ $this->Ini->str_lang ]))
    {
        $sLangTest = $Nm_arr_lang_tinymce[ $this->Ini->str_lang ];
    }
}
if(empty($sLangTest))
{
    $sLangTest = 'en_GB';
}
?>
 var baseData = {
  mode: "textareas",
  theme: "modern",
  browser_spellcheck : true,
  paste_data_images : true,
<?php
if ('novo' != $this->nmgp_opcao && isset($this->nmgp_cmp_readonly['contrato']) && $this->nmgp_cmp_readonly['contrato'] == 'on')
{
    unset($this->nmgp_cmp_readonly['contrato']);
?>
   readonly: "true",
<?php
}
else 
{
?>
   readonly: "",
<?php
}
?>
<?php
if ('yyyymmdd' == $_SESSION['scriptcase']['reg_conf']['date_format']) {
    $tinymceDateFormat = "%Y{$_SESSION['scriptcase']['reg_conf']['date_sep']}%m{$_SESSION['scriptcase']['reg_conf']['date_sep']}%d";
}
elseif ('mmddyyyy' == $_SESSION['scriptcase']['reg_conf']['date_format']) {
    $tinymceDateFormat = "%m{$_SESSION['scriptcase']['reg_conf']['date_sep']}%d{$_SESSION['scriptcase']['reg_conf']['date_sep']}%Y";
}
elseif ('ddmmyyyy' == $_SESSION['scriptcase']['reg_conf']['date_format']) {
    $tinymceDateFormat = "%d{$_SESSION['scriptcase']['reg_conf']['date_sep']}%m{$_SESSION['scriptcase']['reg_conf']['date_sep']}%Y";
}
else {
    $tinymceDateFormat = "%D";
}
?>
  insertdatetime_formats: ["%H:%M:%S", "%Y-%m-%d", "%I:%M:%S %p", "<?php echo $tinymceDateFormat ?>"],
  relative_urls : false,
  remove_script_host : false,
  convert_urls  : true,
  language : '<?php echo $sLangTest; ?>',
  plugins : 'advlist,autolink,link,image,lists,charmap,print,preview,hr,anchor,pagebreak,searchreplace,wordcount,visualblocks,visualchars,code,fullscreen,insertdatetime,media,nonbreaking,table,directionality,emoticons,template,textcolor,paste,textcolor,colorpicker,textpattern,contextmenu',
  toolbar1: "newdocument,fullpage,separator,bold,italic,underline,strikethrough,separator,alignleft,aligncenter,alignright,alignjustify,separator,styleselect,formatselect,fontselect,fontsizeselect",
  toolbar2: "cut,copy,paste,separator,searchreplace,separator,bullist,numlist,separator,outdent,indent,blockquote,separator,undo,redo,separator,link,unlink,anchor,image,media,code,separator,insertdatetime,preview,separator,forecolor,backcolor",
  toolbar3: "table,separator,hr,removeformat,separator,subscript,superscript,separator,charmap,emoticons,separator,print,fullscreen,separator,ltr,rtl,separator,separator,visualchars,visualblocks,nonbreaking,template,pagebreak,restoredraft",
  statusbar : false,
  menubar : 'file edit insert view format table tools',
  toolbar_items_size: 'small',
  content_style: ".mce-container-body {text-align: center !important}",
  editor_selector: "mceEditor_contrato" + iSeqRow,
  setup: function(ed) {
    ed.on("init", function (e) {
      if ($('textarea[name="contrato' + iSeqRow + '"]').prop('disabled') == true) {
        ed.setMode("readonly");
      }
    });
  }
 };
 var data = 'function' === typeof Object.assign ? Object.assign({}, scJQHtmlEditorData(baseData)) : baseData;
 tinyMCE.init(data);
 var baseData = {
  mode: "textareas",
  theme: "modern",
  browser_spellcheck : true,
  paste_data_images : true,
<?php
if ('novo' != $this->nmgp_opcao && isset($this->nmgp_cmp_readonly['reserva_pie_pag']) && $this->nmgp_cmp_readonly['reserva_pie_pag'] == 'on')
{
    unset($this->nmgp_cmp_readonly['reserva_pie_pag']);
?>
   readonly: "true",
<?php
}
else 
{
?>
   readonly: "",
<?php
}
?>
<?php
if ('yyyymmdd' == $_SESSION['scriptcase']['reg_conf']['date_format']) {
    $tinymceDateFormat = "%Y{$_SESSION['scriptcase']['reg_conf']['date_sep']}%m{$_SESSION['scriptcase']['reg_conf']['date_sep']}%d";
}
elseif ('mmddyyyy' == $_SESSION['scriptcase']['reg_conf']['date_format']) {
    $tinymceDateFormat = "%m{$_SESSION['scriptcase']['reg_conf']['date_sep']}%d{$_SESSION['scriptcase']['reg_conf']['date_sep']}%Y";
}
elseif ('ddmmyyyy' == $_SESSION['scriptcase']['reg_conf']['date_format']) {
    $tinymceDateFormat = "%d{$_SESSION['scriptcase']['reg_conf']['date_sep']}%m{$_SESSION['scriptcase']['reg_conf']['date_sep']}%Y";
}
else {
    $tinymceDateFormat = "%D";
}
?>
  insertdatetime_formats: ["%H:%M:%S", "%Y-%m-%d", "%I:%M:%S %p", "<?php echo $tinymceDateFormat ?>"],
  relative_urls : false,
  remove_script_host : false,
  convert_urls  : true,
  language : '<?php echo $sLangTest; ?>',
  plugins : 'advlist,autolink,link,image,lists,charmap,print,preview,hr,anchor,pagebreak,searchreplace,wordcount,visualblocks,visualchars,code,fullscreen,insertdatetime,media,nonbreaking,table,directionality,emoticons,template,textcolor,paste,textcolor,colorpicker,textpattern,contextmenu',
  toolbar1: "newdocument,fullpage,separator,bold,italic,underline,strikethrough,separator,alignleft,aligncenter,alignright,alignjustify,separator,styleselect,formatselect,fontselect,fontsizeselect",
  toolbar2: "cut,copy,paste,separator,searchreplace,separator,bullist,numlist,separator,outdent,indent,blockquote,separator,undo,redo,separator,link,unlink,anchor,image,media,code,separator,insertdatetime,preview,separator,forecolor,backcolor",
  toolbar3: "table,separator,hr,removeformat,separator,subscript,superscript,separator,charmap,emoticons,separator,print,fullscreen,separator,ltr,rtl,separator,separator,visualchars,visualblocks,nonbreaking,template,pagebreak,restoredraft",
  statusbar : false,
  menubar : 'file edit insert view format table tools',
  toolbar_items_size: 'small',
  content_style: ".mce-container-body {text-align: center !important}",
  editor_selector: "mceEditor_reserva_pie_pag" + iSeqRow,
  setup: function(ed) {
    ed.on("init", function (e) {
      if ($('textarea[name="reserva_pie_pag' + iSeqRow + '"]').prop('disabled') == true) {
        ed.setMode("readonly");
      }
    });
  }
 };
 var data = 'function' === typeof Object.assign ? Object.assign({}, scJQHtmlEditorData(baseData)) : baseData;
 tinyMCE.init(data);
} // scJQHtmlEditorAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_hotel_config_mob')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tarifa_persona_adicional" == specificField) {
    scJQSelect2Add_tarifa_persona_adicional(seqRow);
  }
  if (null == specificField || "tarifas_habitaciones" == specificField) {
    scJQSelect2Add_tarifas_habitaciones(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tarifa_persona_adicional(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tarifa_persona_adicional_obj" : "#id_sc_field_tarifa_persona_adicional" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tarifa_persona_adicional_obj',
      dropdownCssClass: 'css_tarifa_persona_adicional_obj',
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

function scJQSelect2Add_tarifas_habitaciones(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tarifas_habitaciones_obj" : "#id_sc_field_tarifas_habitaciones" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tarifas_habitaciones_obj',
      dropdownCssClass: 'css_tarifas_habitaciones_obj',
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
  scJQPopupAdd(iLine);
  scJQHtmlEditorAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tarifa_persona_adicional) { displayChange_field_tarifa_persona_adicional(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tarifas_habitaciones) { displayChange_field_tarifas_habitaciones(iLine, "on"); } }, 150);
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


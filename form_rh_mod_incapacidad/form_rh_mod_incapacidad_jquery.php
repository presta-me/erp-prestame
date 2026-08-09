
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
      case 'fradicado':
      case 'tipoenferm':
      case 'empleado':
      case 'fechaini':
      case 'prorroga':
      case 'numdias':
      case 'vempleador':
      case 'veps':
      case 'obseervacion':
      case 'estado':
        sc_exib_ocult_pag('form_rh_mod_incapacidad_form0');
        break;
      case 'adj':
      case 'diasempleador':
        sc_exib_ocult_pag('form_rh_mod_incapacidad_form1');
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
  scEventControl_data["fradicado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipoenferm" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechaini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prorroga" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numdias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vempleador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["veps" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obseervacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["adj" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["diasempleador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fradicado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fradicado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipoenferm" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipoenferm" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechaini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechaini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prorroga" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prorroga" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numdias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numdias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vempleador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vempleador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["veps" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["veps" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obseervacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obseervacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["adj" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["adj" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["diasempleador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["diasempleador" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("numdias" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_rh_mod_incapacidad_id_onchange(this, iSeqRow) });
  $('#id_sc_field_fradicado' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_fradicado_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_mod_incapacidad_fradicado_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_mod_incapacidad_fradicado_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleado' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_empleado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_mod_incapacidad_empleado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_mod_incapacidad_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipoenferm' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_tipoenferm_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_mod_incapacidad_tipoenferm_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_mod_incapacidad_tipoenferm_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaini' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_fechaini_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_mod_incapacidad_fechaini_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_mod_incapacidad_fechaini_onfocus(this, iSeqRow) });
  $('#id_sc_field_numdias' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_numdias_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_mod_incapacidad_numdias_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_mod_incapacidad_numdias_onfocus(this, iSeqRow) });
  $('#id_sc_field_vempleador' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_vempleador_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_mod_incapacidad_vempleador_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_mod_incapacidad_vempleador_onfocus(this, iSeqRow) });
  $('#id_sc_field_veps' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_veps_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_rh_mod_incapacidad_veps_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_rh_mod_incapacidad_veps_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_dia' + iSeqRow).bind('change', function() { sc_form_rh_mod_incapacidad_valor_dia_onchange(this, iSeqRow) });
  $('#id_sc_field_obseervacion' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_obseervacion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_mod_incapacidad_obseervacion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_mod_incapacidad_obseervacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_diasempleador' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_diasempleador_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_mod_incapacidad_diasempleador_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_mod_incapacidad_diasempleador_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_mod_incapacidad_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_mod_incapacidad_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_prorroga' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_prorroga_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_mod_incapacidad_prorroga_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_mod_incapacidad_prorroga_onfocus(this, iSeqRow) });
  $('#id_sc_field_adj' + iSeqRow).bind('blur', function() { sc_form_rh_mod_incapacidad_adj_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_rh_mod_incapacidad_adj_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_rh_mod_incapacidad_adj_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tipoenferm' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-prorroga' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_mod_incapacidad_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_fradicado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_fradicado();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_fradicado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_fradicado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_empleado();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_empleado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_tipoenferm_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_tipoenferm();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_tipoenferm_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_tipoenferm_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_fechaini_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_fechaini();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_fechaini_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_fechaini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_numdias_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_numdias();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_numdias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_mod_incapacidad_event_numdias_onchange();
}

function sc_form_rh_mod_incapacidad_numdias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_vempleador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_vempleador();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_vempleador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_vempleador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_veps_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_veps();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_veps_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_veps_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_valor_dia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_obseervacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_obseervacion();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_obseervacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_obseervacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_diasempleador_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_diasempleador();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_diasempleador_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_diasempleador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_estado();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_prorroga_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_mod_incapacidad_validate_prorroga();
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_prorroga_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_prorroga_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_mod_incapacidad_adj_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_rh_mod_incapacidad_adj_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_mod_incapacidad_adj_onfocus(oThis, iSeqRow) {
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
	displayChange_block("2", status);
}

function displayChange_page_1(status) {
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
	displayChange_field("fradicado", "", status);
	displayChange_field("tipoenferm", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("empleado", "", status);
	displayChange_field("fechaini", "", status);
	displayChange_field("prorroga", "", status);
	displayChange_field("numdias", "", status);
	displayChange_field("vempleador", "", status);
	displayChange_field("veps", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("obseervacion", "", status);
	displayChange_field("estado", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("adj", "", status);
	displayChange_field("diasempleador", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fradicado(row, status);
	displayChange_field_tipoenferm(row, status);
	displayChange_field_empleado(row, status);
	displayChange_field_fechaini(row, status);
	displayChange_field_prorroga(row, status);
	displayChange_field_numdias(row, status);
	displayChange_field_vempleador(row, status);
	displayChange_field_veps(row, status);
	displayChange_field_obseervacion(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_adj(row, status);
	displayChange_field_diasempleador(row, status);
}

function displayChange_field(field, row, status) {
	if ("fradicado" == field) {
		displayChange_field_fradicado(row, status);
	}
	if ("tipoenferm" == field) {
		displayChange_field_tipoenferm(row, status);
	}
	if ("empleado" == field) {
		displayChange_field_empleado(row, status);
	}
	if ("fechaini" == field) {
		displayChange_field_fechaini(row, status);
	}
	if ("prorroga" == field) {
		displayChange_field_prorroga(row, status);
	}
	if ("numdias" == field) {
		displayChange_field_numdias(row, status);
	}
	if ("vempleador" == field) {
		displayChange_field_vempleador(row, status);
	}
	if ("veps" == field) {
		displayChange_field_veps(row, status);
	}
	if ("obseervacion" == field) {
		displayChange_field_obseervacion(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("adj" == field) {
		displayChange_field_adj(row, status);
	}
	if ("diasempleador" == field) {
		displayChange_field_diasempleador(row, status);
	}
}

function displayChange_field_fradicado(row, status) {
}

function displayChange_field_tipoenferm(row, status) {
}

function displayChange_field_empleado(row, status) {
}

function displayChange_field_fechaini(row, status) {
}

function displayChange_field_prorroga(row, status) {
}

function displayChange_field_numdias(row, status) {
}

function displayChange_field_vempleador(row, status) {
}

function displayChange_field_veps(row, status) {
}

function displayChange_field_obseervacion(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_adj(row, status) {
}

function displayChange_field_diasempleador(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_mod_incapacidad_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fradicado" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fradicado" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_rh_mod_incapacidad_validate_fradicado(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fradicado']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fechaini" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechaini" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_rh_mod_incapacidad_validate_fechaini(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechaini']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_mod_incapacidad')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_adj) && '' != $this->ul_info_adj)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_adj);
?>
var scUploadCount_adj = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_adj = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_adj = 0;
var scUploadQueue_adj = new Array();
<?php
}

?>
var scUploadFiles_adj = 0;
var scFileQ_adj = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_adj" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_rh_mod_incapacidad_ul_save.php",
    dropZone: $("#id_sc_dragdrop_adj" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'adj'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_adj" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_adj" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_adj_' + scUploadFiles_adj;
        scFileQ_adj.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_adj' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_adj(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_adj++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("adj");
    },
    send: function (e, data) {
      if (scFileQ_adj.includes(data.files[0].name)) {
        scFileQ_adj.splice(scFileQ_adj.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_adj" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_adj" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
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
        $loader = $("#id_img_loader_adj" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_adj" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_adj" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_adj" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_adj" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_adj++;
        scUploadQueue_adj.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_adj);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_adj_" + scUploadCount_adj + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_adj' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_adj(" + scUploadCount_adj + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("adj");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_adj() {
  var i, $delItems = $(".id_mu_chkbx_adj:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_adj++;
    scUploadQueue_adj.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_adj);
  }
  return scUploadQueue_adj.join("@scl@");
} // scJQMultiUploadPrepare_adj

function scJQMultiUploadCancel_adj(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_adj.length; i++) {
    ulInfo = scUploadQueue_adj[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_adj.splice(i, 1);
      $("#id_sc_fileok_adj_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_adj

function scJQMultiUploadRemove_adj(tableRow, fileName) {
  if (scFileQ_adj.includes(fileName)) {
    scFileQ_adj.splice(scFileQ_adj.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_adj

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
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


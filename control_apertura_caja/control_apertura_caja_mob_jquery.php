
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

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["monto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["clave" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["clave" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["clave" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("centro" + iSeq == fieldName) {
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
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_control_apertura_caja_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_apertura_caja_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro' + iSeqRow).bind('blur', function() { sc_control_apertura_caja_centro_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_control_apertura_caja_centro_onfocus(this, iSeqRow) });
  $('#id_sc_field_monto' + iSeqRow).bind('blur', function() { sc_control_apertura_caja_monto_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_apertura_caja_monto_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_control_apertura_caja_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_apertura_caja_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_control_apertura_caja_fecha_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_control_apertura_caja_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_clave' + iSeqRow).bind('blur', function() { sc_control_apertura_caja_clave_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_apertura_caja_clave_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_apertura_caja_usuario_onblur(oThis, iSeqRow) {
  do_ajax_control_apertura_caja_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_control_apertura_caja_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_apertura_caja_centro_onblur(oThis, iSeqRow) {
  do_ajax_control_apertura_caja_mob_validate_centro();
  scCssBlur(oThis);
}

function sc_control_apertura_caja_centro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_apertura_caja_monto_onblur(oThis, iSeqRow) {
  do_ajax_control_apertura_caja_mob_validate_monto();
  scCssBlur(oThis);
}

function sc_control_apertura_caja_monto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_apertura_caja_fecha_onblur(oThis, iSeqRow) {
  do_ajax_control_apertura_caja_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_control_apertura_caja_fecha_onblur(oThis, iSeqRow) {
  do_ajax_control_apertura_caja_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_control_apertura_caja_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_apertura_caja_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_apertura_caja_clave_onblur(oThis, iSeqRow) {
  do_ajax_control_apertura_caja_mob_validate_clave();
  scCssBlur(oThis);
}

function sc_control_apertura_caja_clave_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha", "", status);
	displayChange_field("centro", "", status);
	displayChange_field("monto", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("clave", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_centro(row, status);
	displayChange_field_monto(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_clave(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("centro" == field) {
		displayChange_field_centro(row, status);
	}
	if ("monto" == field) {
		displayChange_field_monto(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("clave" == field) {
		displayChange_field_clave(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_centro(row, status) {
}

function displayChange_field_monto(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_clave(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_apertura_caja_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd


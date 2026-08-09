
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
  scEventControl_data["causacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retornojavascript" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["causacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retornojavascript" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retornojavascript" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor1" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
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
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_anulacion_causacion_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_retornojavascript' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_retornojavascript_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_anulacion_causacion_retornojavascript_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_anulacion_causacion_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_proveedor_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_anulacion_causacion_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_factura_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_anulacion_causacion_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_causacion' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_causacion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_anulacion_causacion_causacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_obs_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_control_anulacion_causacion_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor1' + iSeqRow).bind('blur', function() { sc_control_anulacion_causacion_proveedor1_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_control_anulacion_causacion_proveedor1_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_anulacion_causacion_fecha_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_retornojavascript_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_retornojavascript();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_retornojavascript_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_usuario_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_proveedor();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_proveedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_factura_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_factura();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_causacion_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_causacion();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_causacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_obs_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_obs();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_anulacion_causacion_proveedor1_onblur(oThis, iSeqRow) {
  do_ajax_control_anulacion_causacion_mob_validate_proveedor1();
  scCssBlur(oThis);
}

function sc_control_anulacion_causacion_proveedor1_onfocus(oThis, iSeqRow) {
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
	displayChange_field("causacion", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("factura", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("obs", "", status);
	displayChange_field("retornojavascript", "", status);
	displayChange_field("proveedor1", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_causacion(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_factura(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_obs(row, status);
	displayChange_field_retornojavascript(row, status);
	displayChange_field_proveedor1(row, status);
}

function displayChange_field(field, row, status) {
	if ("causacion" == field) {
		displayChange_field_causacion(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("factura" == field) {
		displayChange_field_factura(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("obs" == field) {
		displayChange_field_obs(row, status);
	}
	if ("retornojavascript" == field) {
		displayChange_field_retornojavascript(row, status);
	}
	if ("proveedor1" == field) {
		displayChange_field_proveedor1(row, status);
	}
}

function displayChange_field_causacion(row, status) {
}

function displayChange_field_proveedor(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_factura(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_obs(row, status) {
}

function displayChange_field_retornojavascript(row, status) {
}

function displayChange_field_proveedor1(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_anulacion_causacion_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(39);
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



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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["movimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["change"]) {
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
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_mov_notas_creditos_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_mov_notas_creditos_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_nota' + iSeqRow).bind('blur', function() { sc_mov_notas_creditos_nota_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_mov_notas_creditos_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_mov_notas_creditos_valor_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_mov_notas_creditos_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo' + iSeqRow).bind('blur', function() { sc_mov_notas_creditos_saldo_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_mov_notas_creditos_saldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_movimiento' + iSeqRow).bind('blur', function() { sc_mov_notas_creditos_movimiento_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_mov_notas_creditos_movimiento_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_mov_notas_creditos_fecha_onblur(oThis, iSeqRow) {
  do_ajax_mov_notas_creditos_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_mov_notas_creditos_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_mov_notas_creditos_nota_onblur(oThis, iSeqRow) {
  do_ajax_mov_notas_creditos_mob_validate_nota();
  scCssBlur(oThis);
}

function sc_mov_notas_creditos_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_mov_notas_creditos_valor_onblur(oThis, iSeqRow) {
  do_ajax_mov_notas_creditos_mob_validate_valor();
  scCssBlur(oThis);
}

function sc_mov_notas_creditos_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_mov_notas_creditos_saldo_onblur(oThis, iSeqRow) {
  do_ajax_mov_notas_creditos_mob_validate_saldo();
  scCssBlur(oThis);
}

function sc_mov_notas_creditos_saldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_mov_notas_creditos_movimiento_onblur(oThis, iSeqRow) {
  do_ajax_mov_notas_creditos_mob_validate_movimiento();
  scCssBlur(oThis);
}

function sc_mov_notas_creditos_movimiento_onfocus(oThis, iSeqRow) {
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
	displayChange_field("fecha", "", status);
	displayChange_field("nota", "", status);
	displayChange_field("valor", "", status);
	displayChange_field("saldo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("movimiento", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_nota(row, status);
	displayChange_field_valor(row, status);
	displayChange_field_saldo(row, status);
	displayChange_field_movimiento(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("nota" == field) {
		displayChange_field_nota(row, status);
	}
	if ("valor" == field) {
		displayChange_field_valor(row, status);
	}
	if ("saldo" == field) {
		displayChange_field_saldo(row, status);
	}
	if ("movimiento" == field) {
		displayChange_field_movimiento(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_nota(row, status) {
}

function displayChange_field_valor(row, status) {
}

function displayChange_field_saldo(row, status) {
}

function displayChange_field_movimiento(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_mov_notas_creditos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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


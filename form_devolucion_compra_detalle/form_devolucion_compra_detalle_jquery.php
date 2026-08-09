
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
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["precio_venta_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["preciofinal_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_devolucion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_vendida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ser_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["refe_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["precio_venta_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["precio_venta_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["preciofinal_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["preciofinal_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_devolucion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_devolucion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_vendida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_vendida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ser_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ser_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["refe_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refe_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_active_all() {
  for (var i = 1; i < iAjaxNewLine; i++) {
    if (scEventControl_active(i)) {
      return true;
    }
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  if ("dscto_apli_" + iSeq == fieldName) {
    _scCalculatorBlurOk[fieldId] = false;
  }
  scEventControl_data[fieldName]["blur"] = true;
  if ("cant_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("dscto_apli_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("precio_venta_" + iSeq == fieldName) {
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

function scEventControl_onCalculator_dscto_apli_() {
  if (!_scCalculatorControl["id_sc_field_dscto_apli_"]) {
    _scCalculatorBlurOk["id_sc_field_dscto_apli_"] = true;
    do_ajax_form_devolucion_compra_detalle_event_dscto_apli__onblur();
  }
} // scEventControl_onCalculator_dscto_apli_

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_id_devolucion_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_id_devolucion__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_devolucion_compra_detalle_id_devolucion__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_devolucion_compra_detalle_id_devolucion__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_devolucion_compra_detalle_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_devolucion_compra_detalle_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_cant__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_devolucion_compra_detalle_cant__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_compra_detalle_cant__onfocus(this, iSeqRow) });
  $('#id_sc_field_precio_venta_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_precio_venta__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_compra_detalle_precio_venta__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_compra_detalle_precio_venta__onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_valor_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_iva_valor__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_compra_detalle_iva_valor__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_compra_detalle_iva_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_preciofinal_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_preciofinal__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_devolucion_compra_detalle_preciofinal__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_devolucion_compra_detalle_preciofinal__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_devolucion_compra_detalle_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_devolucion_compra_detalle_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_refe_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_refe__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_devolucion_compra_detalle_refe__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_devolucion_compra_detalle_refe__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_vendida_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_cant_vendida__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_devolucion_compra_detalle_cant_vendida__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_devolucion_compra_detalle_cant_vendida__onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_art_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_grupo_art__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_devolucion_compra_detalle_grupo_art__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_devolucion_compra_detalle_grupo_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_ser_' + iSeqRow).bind('blur', function() { sc_form_devolucion_compra_detalle_ser__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_devolucion_compra_detalle_ser__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_devolucion_compra_detalle_ser__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_devolucion_compra_detalle_id_devolucion__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_id_devolucion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_id_devolucion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_id_devolucion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_articulo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_articulo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_cant__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_cant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_cant__onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_event_cant__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_cant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_precio_venta__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_precio_venta_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_precio_venta__onchange(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_event_precio_venta__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_precio_venta__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_iva_valor__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_iva_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_iva_valor__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_iva_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_preciofinal__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_preciofinal_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_preciofinal__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_preciofinal__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_nombre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_refe__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_refe_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_refe__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_refe__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_cant_vendida__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_cant_vendida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_cant_vendida__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_cant_vendida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_grupo_art__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_grupo_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_grupo_art__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_grupo_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_ser__onblur(oThis, iSeqRow) {
  do_ajax_form_devolucion_compra_detalle_validate_ser_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_devolucion_compra_detalle_ser__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_devolucion_compra_detalle_ser__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("articulo_", "", status);
	displayChange_field("cant_", "", status);
	displayChange_field("precio_venta_", "", status);
	displayChange_field("iva_valor_", "", status);
	displayChange_field("preciofinal_", "", status);
	displayChange_field("id_devolucion_", "", status);
	displayChange_field("cant_vendida_", "", status);
	displayChange_field("ser_", "", status);
	displayChange_field("grupo_art_", "", status);
	displayChange_field("nombre_", "", status);
	displayChange_field("refe_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_articulo_(row, status);
	displayChange_field_cant_(row, status);
	displayChange_field_precio_venta_(row, status);
	displayChange_field_iva_valor_(row, status);
	displayChange_field_preciofinal_(row, status);
	displayChange_field_id_devolucion_(row, status);
	displayChange_field_cant_vendida_(row, status);
	displayChange_field_ser_(row, status);
	displayChange_field_grupo_art_(row, status);
	displayChange_field_nombre_(row, status);
	displayChange_field_refe_(row, status);
}

function displayChange_field(field, row, status) {
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("cant_" == field) {
		displayChange_field_cant_(row, status);
	}
	if ("precio_venta_" == field) {
		displayChange_field_precio_venta_(row, status);
	}
	if ("iva_valor_" == field) {
		displayChange_field_iva_valor_(row, status);
	}
	if ("preciofinal_" == field) {
		displayChange_field_preciofinal_(row, status);
	}
	if ("id_devolucion_" == field) {
		displayChange_field_id_devolucion_(row, status);
	}
	if ("cant_vendida_" == field) {
		displayChange_field_cant_vendida_(row, status);
	}
	if ("ser_" == field) {
		displayChange_field_ser_(row, status);
	}
	if ("grupo_art_" == field) {
		displayChange_field_grupo_art_(row, status);
	}
	if ("nombre_" == field) {
		displayChange_field_nombre_(row, status);
	}
	if ("refe_" == field) {
		displayChange_field_refe_(row, status);
	}
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_cant_(row, status) {
}

function displayChange_field_precio_venta_(row, status) {
}

function displayChange_field_iva_valor_(row, status) {
}

function displayChange_field_preciofinal_(row, status) {
}

function displayChange_field_id_devolucion_(row, status) {
}

function displayChange_field_cant_vendida_(row, status) {
}

function displayChange_field_ser_(row, status) {
}

function displayChange_field_grupo_art_(row, status) {
}

function displayChange_field_nombre_(row, status) {
}

function displayChange_field_refe_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_devolucion_compra_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(38);
		}
	}
}
var jqCalcMonetPos = {};
var _scCalculatorBlurOk = {};

function scJQCalculatorAdd(iSeqRow) {
  _scCalculatorBlurOk["id_sc_field_ser_" + iSeqRow] = true;
  $("#id_sc_field_dscto_apli_" + iSeqRow).calculator({
    onOpen: function(value, inst) {
      if (typeof _scCalculatorControl !== "undefined") {
        if (!_scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow]) {
          _scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow] = true;
        }
      }
      value = scJQCalculatorUnformat(value, "#id_sc_field_dscto_apli_" + iSeqRow, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_grp']); ?>', <?php echo $this->field_config['dscto_apli_']['symbol_fmt']; ?>, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_dec']); ?>', '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_mon']); ?>');
      $(this).val(value);
    },
    onClose: function(value, inst) {
      var oldValue = $(this.val);
      if (typeof _scCalculatorControl !== "undefined") {
        if (_scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow]) {
          _scCalculatorControl["id_sc_field_dscto_apli_" + iSeqRow] = null;
        }
      }
      value = scJQCalculatorFormat(value, "#id_sc_field_dscto_apli_" + iSeqRow, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_grp']); ?>', <?php echo $this->field_config['dscto_apli_']['symbol_fmt']; ?>, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_dec']); ?>', 2, '<?php echo str_replace("'", "\'", $this->field_config['dscto_apli_']['symbol_mon']); ?>');
      $(this).val(value);
      if (oldValue != value) {
        $(this).trigger('change');
      }
    },
    precision: 2,
    showOn: "button",
<?php
$miniCalculatorIcon = $this->jqueryIconFile('calculator');
$miniCalculatorFA   = $this->jqueryFAFile('calculator');
if ('' != $miniCalculatorIcon) {
?>
    buttonImage: "<?php echo $miniCalculatorIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalculatorFA) {
?>
    buttonText: "<?php echo $miniCalculatorFA; ?>",
<?php
}
?>
  });

} // scJQCalculatorAdd

function scJQCalculatorUnformat(fValue, sField, sThousands, sFormat, sDecimals, sMonetary) {
  fValue = scJQCalculatorCurrency(fValue, sField, sMonetary);
  if ("" != sThousands) {
    if ("." == sThousands) {
      sThousands = "\\.";
    }
    sRegEx = eval("/" + sThousands + "/g");
    fValue = fValue.replace(sRegEx, "");
  }
  if ("." != sDecimals) {
    sRegEx = eval("/" + sDecimals + "/g");
    fValue = fValue.replace(sRegEx, ".");
  }
  if ("." == fValue.substr(0, 1) || "," == fValue.substr(0, 1)) {
    fValue = "0" + fValue;
  }
  return fValue;
} // scJQCalculatorUnformat

function scJQCalculatorFormat(fValue, sField, sThousands, sFormat, sDecimals, iPrecision, sMonetary) {
  fValue = scJQCalculatorCurrency(fValue.toString(), sField, sMonetary);
  if (-1 < fValue.indexOf('.')) {
    var parts = fValue.split('.'),
        pref = parts[0],
        suf = parts[1];
  }
  else {
    var pref = fValue,
        suf = '';
  }
  if ('' != sThousands) {
    if (3 == sFormat) {
      if (4 <= pref.length) {
        pref_rest = pref.substr(0, pref.length - 3);
        pref = sThousands + pref.substr(pref.length - 3);
        while (2 < pref_rest.length) {
          pref = sThousands + pref_rest.substr(pref_rest.length - 2) + pref;
          pref_rest = pref_rest.substr(0, pref_rest.length - 2);
        }
        if ('' != pref_rest) {
          pref = pref_rest + pref;
        }
      }
    }
    else if (2 == sFormat) {
      if (4 <= pref.length) {
        pref = pref.substr(0, pref.length - 3) + sThousands + pref.substr(pref.length - 3);
      }
    }
    else {
      pref_rest = pref;
      pref = '';
      while (3 < pref_rest.length) {
        pref = sThousands + pref_rest.substr(pref_rest.length - 3) + pref;
        pref_rest = pref_rest.substr(0, pref_rest.length - 3);
      }
      if ('' != pref_rest) {
        pref = pref_rest + pref;
      }
    }
  }
  if ('' != iPrecision) {
    if (suf.length > iPrecision) {
      suf = '1' + suf.substr(0, iPrecision) + '.' + suf.substr(iPrecision);
      suf = Math.round(parseFloat(suf)).toString().substr(1);
    }
    else {
      while (suf.length < iPrecision) {
        suf += '0';
      }
    }
  }
  if ('' != sDecimals && '' != suf) {
    fValue = pref + sDecimals + suf;
  }
  else {
    fValue = pref;
  }
  if ('' != sMonetary) {
    fValue = 'left' == jqCalcMonetPos[sField] ? sMonetary + ' ' + fValue : fValue + ' ' + sMonetary;
  }
  return fValue;
} // scJQCalculatorFormat

function scJQCalculatorCurrency(fValue, sField, sMonetary) {
  if ("" != sMonetary) {
    if (sMonetary + ' ' == fValue.substr(0, sMonetary.length + 1)) {
        fValue = fValue.substr(sMonetary.length + 1);
        jqCalcMonetPos[sField] = 'left';
    }
    else if (sMonetary == fValue.substr(0, sMonetary.length)) {
        fValue = fValue.substr(sMonetary.length + 1);
        jqCalcMonetPos[sField] = 'left';
    }
    else if (' ' + sMonetary == fValue.substr(fValue.length - sMonetary.length - 1)) {
        fValue = fValue.substr(0, fValue.length - sMonetary.length - 1);
        jqCalcMonetPos[sField] = 'right';
    }
    else if (sMonetary == fValue.substr(fValue.length - sMonetary.length)) {
        fValue = fValue.substr(0, fValue.length - sMonetary.length);
        jqCalcMonetPos[sField] = 'right';
    }
  }
  if ("" == fValue) {
    fValue = "0";
  }
  return fValue;
} // scJQCalculatorCurrency

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalculatorAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd


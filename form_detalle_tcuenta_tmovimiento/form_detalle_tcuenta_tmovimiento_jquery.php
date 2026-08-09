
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
  scEventControl_data["id_master_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cambio_centro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["interfaz_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_contable_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["new_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta_asiento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_nif_deb_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["new1_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_nif_cre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["new2_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_trib_deb_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_trib_cre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porcentaje_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_master_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_master_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cambio_centro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cambio_centro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["interfaz_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["interfaz_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_contable_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_contable_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["new_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["new_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta_asiento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta_asiento_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_nif_deb_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_nif_deb_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["new1_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["new1_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_nif_cre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_nif_cre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["new2_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["new2_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_trib_deb_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_trib_deb_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_trib_cre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_trib_cre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_contable_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cuenta_nif_deb_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cuenta_nif_cre_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cuenta_trib_deb_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cuenta_trib_cre_" + iSeqRow]["autocomp"]) {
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
  scEventControl_data[fieldName]["blur"] = true;
  if ("interfaz_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_retencion_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_master_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_id_master__onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_id_master__onfocus(this, iSeqRow) });
  $('#id_sc_field_interfaz_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_interfaz__onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_interfaz__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_contable_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_contable__onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_contable__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta_asiento_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_tipo_cuenta_asiento__onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_tipo_cuenta_asiento__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_nif_deb_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_deb__onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_deb__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_nif_cre_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_cre__onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_cre__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_trib_deb_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_deb__onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_deb__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_trib_cre_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_cre__onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_cre__onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_porcentaje__onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_porcentaje__onfocus(this, iSeqRow) });
  $('#id_sc_field_cambio_centro_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_cambio_centro__onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_cambio_centro__onfocus(this, iSeqRow) });
  $('#id_sc_field_new_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_new__onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_new__onfocus(this, iSeqRow) });
  $('#id_sc_field_new1_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_new1__onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_new1__onfocus(this, iSeqRow) });
  $('#id_sc_field_new2_' + iSeqRow).bind('blur', function() { sc_form_detalle_tcuenta_tmovimiento_new2__onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_detalle_tcuenta_tmovimiento_new2__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_detalle_tcuenta_tmovimiento_id_master__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_id_master_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_id_master__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_interfaz__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_interfaz_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_interfaz__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_contable__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_cuenta_contable_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_contable__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_tipo_cuenta_asiento__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_tipo_cuenta_asiento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_tipo_cuenta_asiento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_deb__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_cuenta_nif_deb_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_deb__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_cre__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_cuenta_nif_cre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_nif_cre__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_deb__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_cuenta_trib_deb_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_deb__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_cre__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_cuenta_trib_cre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cuenta_trib_cre__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_porcentaje__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_porcentaje_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_porcentaje__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cambio_centro__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_cambio_centro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_cambio_centro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_new__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_new_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_new__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_new1__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_new1_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_new1__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_new2__onblur(oThis, iSeqRow) {
  do_ajax_form_detalle_tcuenta_tmovimiento_validate_new2_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_detalle_tcuenta_tmovimiento_new2__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_master_", "", status);
	displayChange_field("cambio_centro_", "", status);
	displayChange_field("interfaz_", "", status);
	displayChange_field("cuenta_contable_", "", status);
	displayChange_field("new_", "", status);
	displayChange_field("tipo_cuenta_asiento_", "", status);
	displayChange_field("cuenta_nif_deb_", "", status);
	displayChange_field("new1_", "", status);
	displayChange_field("cuenta_nif_cre_", "", status);
	displayChange_field("new2_", "", status);
	displayChange_field("cuenta_trib_deb_", "", status);
	displayChange_field("cuenta_trib_cre_", "", status);
	displayChange_field("porcentaje_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_master_(row, status);
	displayChange_field_cambio_centro_(row, status);
	displayChange_field_interfaz_(row, status);
	displayChange_field_cuenta_contable_(row, status);
	displayChange_field_new_(row, status);
	displayChange_field_tipo_cuenta_asiento_(row, status);
	displayChange_field_cuenta_nif_deb_(row, status);
	displayChange_field_new1_(row, status);
	displayChange_field_cuenta_nif_cre_(row, status);
	displayChange_field_new2_(row, status);
	displayChange_field_cuenta_trib_deb_(row, status);
	displayChange_field_cuenta_trib_cre_(row, status);
	displayChange_field_porcentaje_(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_master_" == field) {
		displayChange_field_id_master_(row, status);
	}
	if ("cambio_centro_" == field) {
		displayChange_field_cambio_centro_(row, status);
	}
	if ("interfaz_" == field) {
		displayChange_field_interfaz_(row, status);
	}
	if ("cuenta_contable_" == field) {
		displayChange_field_cuenta_contable_(row, status);
	}
	if ("new_" == field) {
		displayChange_field_new_(row, status);
	}
	if ("tipo_cuenta_asiento_" == field) {
		displayChange_field_tipo_cuenta_asiento_(row, status);
	}
	if ("cuenta_nif_deb_" == field) {
		displayChange_field_cuenta_nif_deb_(row, status);
	}
	if ("new1_" == field) {
		displayChange_field_new1_(row, status);
	}
	if ("cuenta_nif_cre_" == field) {
		displayChange_field_cuenta_nif_cre_(row, status);
	}
	if ("new2_" == field) {
		displayChange_field_new2_(row, status);
	}
	if ("cuenta_trib_deb_" == field) {
		displayChange_field_cuenta_trib_deb_(row, status);
	}
	if ("cuenta_trib_cre_" == field) {
		displayChange_field_cuenta_trib_cre_(row, status);
	}
	if ("porcentaje_" == field) {
		displayChange_field_porcentaje_(row, status);
	}
}

function displayChange_field_id_master_(row, status) {
}

function displayChange_field_cambio_centro_(row, status) {
}

function displayChange_field_interfaz_(row, status) {
}

function displayChange_field_cuenta_contable_(row, status) {
}

function displayChange_field_new_(row, status) {
}

function displayChange_field_tipo_cuenta_asiento_(row, status) {
}

function displayChange_field_cuenta_nif_deb_(row, status) {
}

function displayChange_field_new1_(row, status) {
}

function displayChange_field_cuenta_nif_cre_(row, status) {
}

function displayChange_field_new2_(row, status) {
}

function displayChange_field_cuenta_trib_deb_(row, status) {
}

function displayChange_field_cuenta_trib_cre_(row, status) {
}

function displayChange_field_porcentaje_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_detalle_tcuenta_tmovimiento_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(40);
		}
	}
}
<?php

$formWidthCorrection = '';
if (false !== strpos($this->Ini->form_table_width, 'calc')) {
	$formWidthCalc = substr($this->Ini->form_table_width, strpos($this->Ini->form_table_width, '(') + 1);
	$formWidthCalc = substr($formWidthCalc, 0, strpos($formWidthCalc, ')'));
	$formWidthParts = explode(' ', $formWidthCalc);
	if (3 == count($formWidthParts) && 'px' == substr($formWidthParts[2], -2)) {
		$formWidthParts[2] = substr($formWidthParts[2], 0, -2) / 2;
		$formWidthCorrection = $formWidthParts[1] . ' ' . $formWidthParts[2];
	}
}

?>

$(window).scroll(function() {
	scSetFixedHeaders();
});

var rerunHeaderDisplay = 1;

function scSetFixedHeaders(forceDisplay) {
	if (null == forceDisplay) {
		forceDisplay = false;
	}
	var divScroll, formHeaders, headerPlaceholder;
	formHeaders = scGetHeaderRow();
	headerPlaceholder = $("#sc-id-fixedheaders-placeholder");
	if (!formHeaders) {
		headerPlaceholder.hide();
	}
	else {
		if (scIsHeaderVisible(formHeaders)) {
			headerPlaceholder.hide();
		}
		else {
			if (!headerPlaceholder.filter(":visible").length || forceDisplay) {
				scSetFixedHeadersContents(formHeaders, headerPlaceholder);
				scSetFixedHeadersSize(formHeaders);
				headerPlaceholder.show();
			}
			scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
			if (0 < rerunHeaderDisplay) {
				rerunHeaderDisplay--;
				setTimeout(function() {
					scSetFixedHeadersContents(formHeaders, headerPlaceholder);
					scSetFixedHeadersSize(formHeaders);
					headerPlaceholder.show();
					scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
				}, 5);
			}
		}
	}
}

function scSetFixedHeadersPosition(formHeaders, headerPlaceholder) {
	if (formHeaders) {
		headerPlaceholder.css({"top": 0<?php echo $formWidthCorrection ?>, "left": (Math.floor(formHeaders.position().left) - $(document).scrollLeft()<?php echo $formWidthCorrection ?>) + "px"});
	}
}

function scIsHeaderVisible(formHeaders) {
	if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(gridHeaders); }
	return formHeaders.offset().top > $(document).scrollTop();
}

function scGetHeaderRow() {
	var formHeaders = $(".sc-ui-header-row").filter(":visible");
	if (!formHeaders.length) {
		formHeaders = false;
	}
	return formHeaders;
}

function scSetFixedHeadersContents(formHeaders, headerPlaceholder) {
	var i, htmlContent;
	htmlContent = "<table id=\"sc-id-fixed-headers\" class=\"scFormTable\">";
	for (i = 0; i < formHeaders.length; i++) {
		htmlContent += "<tr class=\"scFormLabelOddMult\" id=\"sc-id-headers-row-" + i + "\">" + $(formHeaders[i]).html() + "</tr>";
	}
	htmlContent += "</table>";
	headerPlaceholder.html(htmlContent);
}

function scSetFixedHeadersSize(formHeaders) {
	var i, j, headerColumns, formColumns, cellHeight, cellWidth, tableOriginal, tableHeaders;
	tableOriginal = $("#hidden_bloco_0");
	tableHeaders = document.getElementById("sc-id-fixed-headers");
	$(tableHeaders).css("width", $(tableOriginal).outerWidth());
	for (i = 0; i < formHeaders.length; i++) {
		headerColumns = $("#sc-id-fixed-headers-row-" + i).find("td");
		formColumns = $(formHeaders[i]).find("td");
		for (j = 0; j < formColumns.length; j++) {
			if (window.getComputedStyle(formColumns[j])) {
				cellWidth = window.getComputedStyle(formColumns[j]).width;
				cellHeight = window.getComputedStyle(formColumns[j]).height;
			}
			else {
				cellWidth = $(formColumns[j]).width() + "px";
				cellHeight = $(formColumns[j]).height() + "px";
			}
			$(headerColumns[j]).css({
				"width": cellWidth,
				"height": cellHeight
			});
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd


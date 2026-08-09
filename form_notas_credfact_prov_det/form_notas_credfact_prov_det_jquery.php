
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
  scEventControl_data["idt_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_maestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["debito_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["credito_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concep_iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concep_rete_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_concep_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["idt_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_maestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_maestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["debito_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["debito_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["credito_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["credito_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concep_iva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concep_iva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concep_rete_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concep_rete_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_concep_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_concep_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_" + iSeqRow]["autocomp"]) {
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
  $('#id_sc_field_idt_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_idt__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_notas_credfact_prov_det_idt__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_notas_credfact_prov_det_idt__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_maestro_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_id_maestro__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notas_credfact_prov_det_id_maestro__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notas_credfact_prov_det_id_maestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_cuenta__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notas_credfact_prov_det_cuenta__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notas_credfact_prov_det_cuenta__onfocus(this, iSeqRow) });
  $('#id_sc_field_debito_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_debito__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notas_credfact_prov_det_debito__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notas_credfact_prov_det_debito__onfocus(this, iSeqRow) });
  $('#id_sc_field_credito_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_credito__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_notas_credfact_prov_det_credito__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notas_credfact_prov_det_credito__onfocus(this, iSeqRow) });
  $('#id_sc_field_concep_iva_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_concep_iva__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notas_credfact_prov_det_concep_iva__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notas_credfact_prov_det_concep_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_concep_rete_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_concep_rete__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notas_credfact_prov_det_concep_rete__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notas_credfact_prov_det_concep_rete__onfocus(this, iSeqRow) });
  $('#id_sc_field_base_concep_' + iSeqRow).bind('blur', function() { sc_form_notas_credfact_prov_det_base_concep__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notas_credfact_prov_det_base_concep__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notas_credfact_prov_det_base_concep__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_notas_credfact_prov_det_idt__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_idt_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_idt__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_idt__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_id_maestro__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_id_maestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_id_maestro__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_id_maestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_cuenta__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_cuenta_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_cuenta__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_cuenta__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_debito__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_debito_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_debito__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_debito__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_credito__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_credito_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_credito__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_credito__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_concep_iva__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_concep_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_concep_iva__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_concep_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_concep_rete__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_concep_rete_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_concep_rete__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_concep_rete__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_base_concep__onblur(oThis, iSeqRow) {
  do_ajax_form_notas_credfact_prov_det_validate_base_concep_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notas_credfact_prov_det_base_concep__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_notas_credfact_prov_det_base_concep__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("idt_", "", status);
	displayChange_field("id_maestro_", "", status);
	displayChange_field("cuenta_", "", status);
	displayChange_field("debito_", "", status);
	displayChange_field("credito_", "", status);
	displayChange_field("concep_iva_", "", status);
	displayChange_field("concep_rete_", "", status);
	displayChange_field("base_concep_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_idt_(row, status);
	displayChange_field_id_maestro_(row, status);
	displayChange_field_cuenta_(row, status);
	displayChange_field_debito_(row, status);
	displayChange_field_credito_(row, status);
	displayChange_field_concep_iva_(row, status);
	displayChange_field_concep_rete_(row, status);
	displayChange_field_base_concep_(row, status);
}

function displayChange_field(field, row, status) {
	if ("idt_" == field) {
		displayChange_field_idt_(row, status);
	}
	if ("id_maestro_" == field) {
		displayChange_field_id_maestro_(row, status);
	}
	if ("cuenta_" == field) {
		displayChange_field_cuenta_(row, status);
	}
	if ("debito_" == field) {
		displayChange_field_debito_(row, status);
	}
	if ("credito_" == field) {
		displayChange_field_credito_(row, status);
	}
	if ("concep_iva_" == field) {
		displayChange_field_concep_iva_(row, status);
	}
	if ("concep_rete_" == field) {
		displayChange_field_concep_rete_(row, status);
	}
	if ("base_concep_" == field) {
		displayChange_field_base_concep_(row, status);
	}
}

function displayChange_field_idt_(row, status) {
}

function displayChange_field_id_maestro_(row, status) {
}

function displayChange_field_cuenta_(row, status) {
}

function displayChange_field_debito_(row, status) {
}

function displayChange_field_credito_(row, status) {
}

function displayChange_field_concep_iva_(row, status) {
}

function displayChange_field_concep_rete_(row, status) {
}

function displayChange_field_base_concep_(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_notas_credfact_prov_det_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(36);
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
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd


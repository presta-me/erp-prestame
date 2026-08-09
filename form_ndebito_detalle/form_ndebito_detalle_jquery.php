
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
  scEventControl_data["tipo_item_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vl_unitario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vr_iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vr_reteiva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vr_ret_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vr_otro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idmaestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_item_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_item_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vl_unitario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vl_unitario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_iva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_iva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_reteiva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_reteiva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_ret_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_ret_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vr_otro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vr_otro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmaestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmaestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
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
  if ("tipo_item_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_ret_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cant_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vl_unitario_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vr_otro_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vr_ret_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vr_reteiva_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_ndebito_detalle_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_ndebito_detalle_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_idmaestro_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_idmaestro__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ndebito_detalle_idmaestro__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ndebito_detalle_idmaestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_cant__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_ndebito_detalle_cant__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_ndebito_detalle_cant__onfocus(this, iSeqRow) });
  $('#id_sc_field_vl_unitario_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_vl_unitario__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_ndebito_detalle_vl_unitario__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_ndebito_detalle_vl_unitario__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_ndebito_detalle_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_ndebito_detalle_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_item_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_tipo_item__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ndebito_detalle_tipo_item__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ndebito_detalle_tipo_item__onfocus(this, iSeqRow) });
  $('#id_sc_field_vr_iva_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_vr_iva__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_ndebito_detalle_vr_iva__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_ndebito_detalle_vr_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_vr_ret_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_vr_ret__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_ndebito_detalle_vr_ret__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_ndebito_detalle_vr_ret__onfocus(this, iSeqRow) });
  $('#id_sc_field_vr_otro_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_vr_otro__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_ndebito_detalle_vr_otro__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_ndebito_detalle_vr_otro__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_ret_' + iSeqRow).bind('change', function() { sc_form_ndebito_detalle_tipo_ret__onchange(this, iSeqRow) });
  $('#id_sc_field_vr_reteiva_' + iSeqRow).bind('blur', function() { sc_form_ndebito_detalle_vr_reteiva__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_ndebito_detalle_vr_reteiva__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_ndebito_detalle_vr_reteiva__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_ndebito_detalle_id__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_idmaestro__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_idmaestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_idmaestro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_idmaestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_cant__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_cant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_cant__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_ndebito_detalle_event_cant__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_cant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vl_unitario__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_vl_unitario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vl_unitario__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_ndebito_detalle_event_vl_unitario__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_vl_unitario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_total__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_total__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_tipo_item__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_tipo_item_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_tipo_item__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_tipo_item__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_iva__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_vr_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_vr_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_ret__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_vr_ret_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_ret__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_ndebito_detalle_event_vr_ret__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_vr_ret__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_otro__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_vr_otro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_otro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_ndebito_detalle_event_vr_otro__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_vr_otro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_tipo_ret__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_ndebito_detalle_vr_reteiva__onblur(oThis, iSeqRow) {
  do_ajax_form_ndebito_detalle_validate_vr_reteiva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ndebito_detalle_vr_reteiva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_ndebito_detalle_event_vr_reteiva__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_ndebito_detalle_vr_reteiva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("tipo_item_", "", status);
	displayChange_field("cant_", "", status);
	displayChange_field("vl_unitario_", "", status);
	displayChange_field("vr_iva_", "", status);
	displayChange_field("vr_reteiva_", "", status);
	displayChange_field("vr_ret_", "", status);
	displayChange_field("vr_otro_", "", status);
	displayChange_field("total_", "", status);
	displayChange_field("idmaestro_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_item_(row, status);
	displayChange_field_cant_(row, status);
	displayChange_field_vl_unitario_(row, status);
	displayChange_field_vr_iva_(row, status);
	displayChange_field_vr_reteiva_(row, status);
	displayChange_field_vr_ret_(row, status);
	displayChange_field_vr_otro_(row, status);
	displayChange_field_total_(row, status);
	displayChange_field_idmaestro_(row, status);
	displayChange_field_id_(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_item_" == field) {
		displayChange_field_tipo_item_(row, status);
	}
	if ("cant_" == field) {
		displayChange_field_cant_(row, status);
	}
	if ("vl_unitario_" == field) {
		displayChange_field_vl_unitario_(row, status);
	}
	if ("vr_iva_" == field) {
		displayChange_field_vr_iva_(row, status);
	}
	if ("vr_reteiva_" == field) {
		displayChange_field_vr_reteiva_(row, status);
	}
	if ("vr_ret_" == field) {
		displayChange_field_vr_ret_(row, status);
	}
	if ("vr_otro_" == field) {
		displayChange_field_vr_otro_(row, status);
	}
	if ("total_" == field) {
		displayChange_field_total_(row, status);
	}
	if ("idmaestro_" == field) {
		displayChange_field_idmaestro_(row, status);
	}
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
}

function displayChange_field_tipo_item_(row, status) {
}

function displayChange_field_cant_(row, status) {
}

function displayChange_field_vl_unitario_(row, status) {
}

function displayChange_field_vr_iva_(row, status) {
}

function displayChange_field_vr_reteiva_(row, status) {
}

function displayChange_field_vr_ret_(row, status) {
}

function displayChange_field_vr_otro_(row, status) {
}

function displayChange_field_total_(row, status) {
}

function displayChange_field_idmaestro_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_ndebito_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(28);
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
		headerPlaceholder.css({"top": 0<?php echo $formWidthCorrection ?>, "left": (Math.floor(formHeaders.offset().left) - $(document).scrollLeft()<?php echo $formWidthCorrection ?>) + "px"});
	}
}

function scIsHeaderVisible(formHeaders) {
	if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(formHeaders); }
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_ndebito_detalle')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});

function scJQSelect2Add(seqRow, specificField) {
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


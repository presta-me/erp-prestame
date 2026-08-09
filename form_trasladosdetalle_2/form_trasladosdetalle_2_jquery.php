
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
  scEventControl_data["atributo_id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["un_medida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exi_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cpa_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codibarra_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cpa_actual_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_traslado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["autorizada_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idt_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["atributo_id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["atributo_id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exi_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exi_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cpa_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cpa_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codibarra_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codibarra_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cpa_actual_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cpa_actual_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_traslado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_traslado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autorizada_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autorizada_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["atributo_id_" + iSeqRow]["autocomp"]) {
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
  if ("un_medida_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cantidad_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("codibarra_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cpa_actual_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("cpa_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("un_medida_" + iSeq == fieldName) {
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
  $('#id_sc_field_idt_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_idt__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_trasladosdetalle_2_idt__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_trasladosdetalle_2_idt__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_traslado_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_id_traslado__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_trasladosdetalle_2_id_traslado__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_trasladosdetalle_2_id_traslado__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_trasladosdetalle_2_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_trasladosdetalle_2_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_trasladosdetalle_2_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_trasladosdetalle_2_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_autorizado_' + iSeqRow).bind('change', function() { sc_form_trasladosdetalle_2_autorizado__onchange(this, iSeqRow) });
  $('#id_sc_field_autorizada_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_autorizada__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_trasladosdetalle_2_autorizada__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_trasladosdetalle_2_autorizada__onfocus(this, iSeqRow) });
  $('#id_sc_field_exi_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_exi__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_trasladosdetalle_2_exi__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_trasladosdetalle_2_exi__onfocus(this, iSeqRow) });
  $('#id_sc_field_cpa_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_cpa__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_trasladosdetalle_2_cpa__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_trasladosdetalle_2_cpa__onfocus(this, iSeqRow) });
  $('#id_sc_field_codibarra_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_codibarra__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_trasladosdetalle_2_codibarra__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_trasladosdetalle_2_codibarra__onfocus(this, iSeqRow) });
  $('#id_sc_field_un_medida_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_un_medida__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_trasladosdetalle_2_un_medida__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_trasladosdetalle_2_un_medida__onfocus(this, iSeqRow) });
  $('#id_sc_field_cpa_actual_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_cpa_actual__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_trasladosdetalle_2_cpa_actual__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_trasladosdetalle_2_cpa_actual__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_presenta_' + iSeqRow).bind('change', function() { sc_form_trasladosdetalle_2_cant_presenta__onchange(this, iSeqRow) });
  $('#id_sc_field_costo_sin_iva_' + iSeqRow).bind('change', function() { sc_form_trasladosdetalle_2_costo_sin_iva__onchange(this, iSeqRow) });
  $('#id_sc_field_atributo_id_' + iSeqRow).bind('blur', function() { sc_form_trasladosdetalle_2_atributo_id__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_trasladosdetalle_2_atributo_id__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_trasladosdetalle_2_atributo_id__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_trasladosdetalle_2_idt__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_idt_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_idt__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_idt__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_id_traslado__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_id_traslado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_id_traslado__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_id_traslado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_articulo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_articulo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cantidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_trasladosdetalle_2_event_cantidad__onchange(iSeqRow);
}

function sc_form_trasladosdetalle_2_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_autorizado__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_autorizada__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_autorizada_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_autorizada__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_autorizada__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_exi__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_exi_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_exi__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_exi__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cpa__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_cpa_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cpa__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_trasladosdetalle_2_event_cpa__onchange(iSeqRow);
}

function sc_form_trasladosdetalle_2_cpa__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_codibarra__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_codibarra_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_codibarra__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_trasladosdetalle_2_event_codibarra__onchange(iSeqRow);
}

function sc_form_trasladosdetalle_2_codibarra__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_un_medida__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_un_medida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_un_medida__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_trasladosdetalle_2_event_un_medida__onchange(iSeqRow);
}

function sc_form_trasladosdetalle_2_un_medida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cpa_actual__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_cpa_actual_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cpa_actual__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_trasladosdetalle_2_event_cpa_actual__onchange(iSeqRow);
}

function sc_form_trasladosdetalle_2_cpa_actual__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_cant_presenta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_costo_sin_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_atributo_id__onblur(oThis, iSeqRow) {
  do_ajax_form_trasladosdetalle_2_validate_atributo_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_trasladosdetalle_2_atributo_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_trasladosdetalle_2_atributo_id__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("articulo_", "", status);
	displayChange_field("atributo_id_", "", status);
	displayChange_field("un_medida_", "", status);
	displayChange_field("cantidad_", "", status);
	displayChange_field("exi_", "", status);
	displayChange_field("cpa_", "", status);
	displayChange_field("codibarra_", "", status);
	displayChange_field("cpa_actual_", "", status);
	displayChange_field("id_traslado_", "", status);
	displayChange_field("autorizada_", "", status);
	displayChange_field("idt_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_articulo_(row, status);
	displayChange_field_atributo_id_(row, status);
	displayChange_field_un_medida_(row, status);
	displayChange_field_cantidad_(row, status);
	displayChange_field_exi_(row, status);
	displayChange_field_cpa_(row, status);
	displayChange_field_codibarra_(row, status);
	displayChange_field_cpa_actual_(row, status);
	displayChange_field_id_traslado_(row, status);
	displayChange_field_autorizada_(row, status);
	displayChange_field_idt_(row, status);
}

function displayChange_field(field, row, status) {
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("atributo_id_" == field) {
		displayChange_field_atributo_id_(row, status);
	}
	if ("un_medida_" == field) {
		displayChange_field_un_medida_(row, status);
	}
	if ("cantidad_" == field) {
		displayChange_field_cantidad_(row, status);
	}
	if ("exi_" == field) {
		displayChange_field_exi_(row, status);
	}
	if ("cpa_" == field) {
		displayChange_field_cpa_(row, status);
	}
	if ("codibarra_" == field) {
		displayChange_field_codibarra_(row, status);
	}
	if ("cpa_actual_" == field) {
		displayChange_field_cpa_actual_(row, status);
	}
	if ("id_traslado_" == field) {
		displayChange_field_id_traslado_(row, status);
	}
	if ("autorizada_" == field) {
		displayChange_field_autorizada_(row, status);
	}
	if ("idt_" == field) {
		displayChange_field_idt_(row, status);
	}
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_atributo_id_(row, status) {
}

function displayChange_field_un_medida_(row, status) {
}

function displayChange_field_cantidad_(row, status) {
}

function displayChange_field_exi_(row, status) {
}

function displayChange_field_cpa_(row, status) {
}

function displayChange_field_codibarra_(row, status) {
}

function displayChange_field_cpa_actual_(row, status) {
}

function displayChange_field_id_traslado_(row, status) {
}

function displayChange_field_autorizada_(row, status) {
}

function displayChange_field_idt_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_trasladosdetalle_2_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_trasladosdetalle_2')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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


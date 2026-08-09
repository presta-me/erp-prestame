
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
  scEventControl_data["vehiculo_id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conductor_id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["kilometraje_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["kilometraje_actual_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recorrido_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["maestro_id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["vehiculo_id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vehiculo_id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conductor_id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conductor_id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["kilometraje_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["kilometraje_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["kilometraje_actual_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["kilometraje_actual_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recorrido_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recorrido_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["maestro_id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["maestro_id_" + iSeqRow]["change"]) {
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
  if ("vehiculo_id_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("conductor_id_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("exento_tarifa_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("conductor_id_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("kilometraje_actual_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("recorrido_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vehiculo_id_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_id__onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_flota_planilla_detalle_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_vehiculo_id_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_vehiculo_id__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_flota_planilla_detalle_vehiculo_id__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_planilla_detalle_vehiculo_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_conductor_id_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_conductor_id__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_flota_planilla_detalle_conductor_id__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_flota_planilla_detalle_conductor_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_kilometraje_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_kilometraje__onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_planilla_detalle_kilometraje__onfocus(this, iSeqRow) });
  $('#id_sc_field_maestro_id_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_maestro_id__onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_planilla_detalle_maestro_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_estado__onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_planilla_detalle_estado__onfocus(this, iSeqRow) });
  $('#id_sc_field_kilometraje_actual_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_kilometraje_actual__onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_flota_planilla_detalle_kilometraje_actual__onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_flota_planilla_detalle_kilometraje_actual__onfocus(this, iSeqRow) });
  $('#id_sc_field_recorrido_' + iSeqRow).bind('blur', function() { sc_form_flota_planilla_detalle_recorrido__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_flota_planilla_detalle_recorrido__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_flota_planilla_detalle_recorrido__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_flota_planilla_detalle_id__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_vehiculo_id__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_vehiculo_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_vehiculo_id__onchange(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_event_vehiculo_id__onchange(iSeqRow);
}

function sc_form_flota_planilla_detalle_vehiculo_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_conductor_id__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_conductor_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_conductor_id__onchange(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_event_conductor_id__onchange(iSeqRow);
}

function sc_form_flota_planilla_detalle_conductor_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_kilometraje__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_kilometraje_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_kilometraje__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_maestro_id__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_maestro_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_maestro_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_estado__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_estado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_estado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_kilometraje_actual__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_kilometraje_actual_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_kilometraje_actual__onchange(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_event_kilometraje_actual__onchange(iSeqRow);
}

function sc_form_flota_planilla_detalle_kilometraje_actual__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_recorrido__onblur(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_validate_recorrido_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_flota_planilla_detalle_recorrido__onchange(oThis, iSeqRow) {
  do_ajax_form_flota_planilla_detalle_event_recorrido__onchange(iSeqRow);
}

function sc_form_flota_planilla_detalle_recorrido__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("vehiculo_id_", "", status);
	displayChange_field("conductor_id_", "", status);
	displayChange_field("estado_", "", status);
	displayChange_field("kilometraje_", "", status);
	displayChange_field("kilometraje_actual_", "", status);
	displayChange_field("recorrido_", "", status);
	displayChange_field("maestro_id_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_vehiculo_id_(row, status);
	displayChange_field_conductor_id_(row, status);
	displayChange_field_estado_(row, status);
	displayChange_field_kilometraje_(row, status);
	displayChange_field_kilometraje_actual_(row, status);
	displayChange_field_recorrido_(row, status);
	displayChange_field_maestro_id_(row, status);
	displayChange_field_id_(row, status);
}

function displayChange_field(field, row, status) {
	if ("vehiculo_id_" == field) {
		displayChange_field_vehiculo_id_(row, status);
	}
	if ("conductor_id_" == field) {
		displayChange_field_conductor_id_(row, status);
	}
	if ("estado_" == field) {
		displayChange_field_estado_(row, status);
	}
	if ("kilometraje_" == field) {
		displayChange_field_kilometraje_(row, status);
	}
	if ("kilometraje_actual_" == field) {
		displayChange_field_kilometraje_actual_(row, status);
	}
	if ("recorrido_" == field) {
		displayChange_field_recorrido_(row, status);
	}
	if ("maestro_id_" == field) {
		displayChange_field_maestro_id_(row, status);
	}
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
}

function displayChange_field_vehiculo_id_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_vehiculo_id___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_vehiculo_id_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "vehiculo_id_");
	}
}

function displayChange_field_conductor_id_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_conductor_id___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_conductor_id_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "conductor_id_");
	}
}

function displayChange_field_estado_(row, status) {
}

function displayChange_field_kilometraje_(row, status) {
}

function displayChange_field_kilometraje_actual_(row, status) {
}

function displayChange_field_recorrido_(row, status) {
}

function displayChange_field_maestro_id_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_vehiculo_id_("all", "on");
	displayChange_field_conductor_id_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_flota_planilla_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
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
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "vehiculo_id_" == specificField) {
    scJQSelect2Add_vehiculo_id_(seqRow);
  }
  if (null == specificField || "conductor_id_" == specificField) {
    scJQSelect2Add_conductor_id_(seqRow);
  }
  if (null == specificField || "exento_tarifa_" == specificField) {
    scJQSelect2Add_exento_tarifa_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_vehiculo_id_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_vehiculo_id__obj" : "#id_sc_field_vehiculo_id_" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_vehiculo_id__obj',
      dropdownCssClass: 'css_vehiculo_id__obj',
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

function scJQSelect2Add_conductor_id_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_conductor_id__obj" : "#id_sc_field_conductor_id_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_conductor_id__obj',
      dropdownCssClass: 'css_conductor_id__obj',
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

function scJQSelect2Add_exento_tarifa_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_exento_tarifa__obj" : "#id_sc_field_exento_tarifa_" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_exento_tarifa__obj',
      dropdownCssClass: 'css_exento_tarifa__obj',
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
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_vehiculo_id_) { displayChange_field_vehiculo_id_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_conductor_id_) { displayChange_field_conductor_id_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_exento_tarifa_) { displayChange_field_exento_tarifa_(iLine, "on"); } }, 150);
} // scJQElementsAdd


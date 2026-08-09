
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
  scEventControl_data["tipo_identi_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apellido_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parentesco_id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_nacimiento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_identi_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parentesco_id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parentesco_id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_nacimiento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_nacimiento_" + iSeqRow]["change"]) {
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
  if ("tipo_identi_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("parentesco_id_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nacionalidad_pais_id_" + iSeq == fieldName) {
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
  $('#id_sc_field_tipo_identi_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_tipo_identi__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_hotel_reserva_acampannantes_tipo_identi__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_hotel_reserva_acampannantes_tipo_identi__onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_identificacion__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_hotel_reserva_acampannantes_identificacion__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_hotel_reserva_acampannantes_identificacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nombre_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_primer_nombre__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_hotel_reserva_acampannantes_primer_nombre__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_hotel_reserva_acampannantes_primer_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apellido_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_primer_apellido__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_hotel_reserva_acampannantes_primer_apellido__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_hotel_reserva_acampannantes_primer_apellido__onfocus(this, iSeqRow) });
  $('#id_sc_field_celular_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_celular__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_hotel_reserva_acampannantes_celular__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_hotel_reserva_acampannantes_celular__onfocus(this, iSeqRow) });
  $('#id_sc_field_parentesco_id_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_parentesco_id__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_hotel_reserva_acampannantes_parentesco_id__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_hotel_reserva_acampannantes_parentesco_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_nacimiento_' + iSeqRow).bind('blur', function() { sc_form_hotel_reserva_acampannantes_fecha_nacimiento__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_hotel_reserva_acampannantes_fecha_nacimiento__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_hotel_reserva_acampannantes_fecha_nacimiento__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_hotel_reserva_acampannantes_tipo_identi__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_tipo_identi_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_tipo_identi__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_tipo_identi__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_identificacion__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_identificacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_identificacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_identificacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_primer_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_primer_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_primer_nombre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_primer_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_primer_apellido__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_primer_apellido_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_primer_apellido__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_primer_apellido__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_celular__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_celular_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_celular__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_celular__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_parentesco_id__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_parentesco_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_parentesco_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_parentesco_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_fecha_nacimiento__onblur(oThis, iSeqRow) {
  do_ajax_form_hotel_reserva_acampannantes_validate_fecha_nacimiento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_fecha_nacimiento__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_hotel_reserva_acampannantes_fecha_nacimiento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("tipo_identi_", "", status);
	displayChange_field("identificacion_", "", status);
	displayChange_field("primer_nombre_", "", status);
	displayChange_field("primer_apellido_", "", status);
	displayChange_field("celular_", "", status);
	displayChange_field("parentesco_id_", "", status);
	displayChange_field("fecha_nacimiento_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_identi_(row, status);
	displayChange_field_identificacion_(row, status);
	displayChange_field_primer_nombre_(row, status);
	displayChange_field_primer_apellido_(row, status);
	displayChange_field_celular_(row, status);
	displayChange_field_parentesco_id_(row, status);
	displayChange_field_fecha_nacimiento_(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_identi_" == field) {
		displayChange_field_tipo_identi_(row, status);
	}
	if ("identificacion_" == field) {
		displayChange_field_identificacion_(row, status);
	}
	if ("primer_nombre_" == field) {
		displayChange_field_primer_nombre_(row, status);
	}
	if ("primer_apellido_" == field) {
		displayChange_field_primer_apellido_(row, status);
	}
	if ("celular_" == field) {
		displayChange_field_celular_(row, status);
	}
	if ("parentesco_id_" == field) {
		displayChange_field_parentesco_id_(row, status);
	}
	if ("fecha_nacimiento_" == field) {
		displayChange_field_fecha_nacimiento_(row, status);
	}
}

function displayChange_field_tipo_identi_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_identi___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_identi_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_identi_");
	}
}

function displayChange_field_identificacion_(row, status) {
}

function displayChange_field_primer_nombre_(row, status) {
}

function displayChange_field_primer_apellido_(row, status) {
}

function displayChange_field_celular_(row, status) {
}

function displayChange_field_parentesco_id_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_parentesco_id___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_parentesco_id_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "parentesco_id_");
	}
}

function displayChange_field_fecha_nacimiento_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tipo_identi_("all", "on");
	displayChange_field_parentesco_id_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_hotel_reserva_acampannantes_form" + pageNo).hide();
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
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_nacimiento_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_nacimiento_" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_hotel_reserva_acampannantes_validate_fecha_nacimiento_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_nacimiento_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon = $this->jqueryIconFile('calendar');
$miniCalendarFA   = $this->jqueryFAFile('calendar');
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
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "tipo_identi_" == specificField) {
    scJQSelect2Add_tipo_identi_(seqRow);
  }
  if (null == specificField || "parentesco_id_" == specificField) {
    scJQSelect2Add_parentesco_id_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_identi_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_identi__obj" : "#id_sc_field_tipo_identi_" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_identi__obj',
      dropdownCssClass: 'css_tipo_identi__obj',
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

function scJQSelect2Add_parentesco_id_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_parentesco_id__obj" : "#id_sc_field_parentesco_id_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_parentesco_id__obj',
      dropdownCssClass: 'css_parentesco_id__obj',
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
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_identi_) { displayChange_field_tipo_identi_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_parentesco_id_) { displayChange_field_parentesco_id_(iLine, "on"); } }, 150);
} // scJQElementsAdd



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
  scEventControl_data["articulo_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ancho_desde" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ancho_hasta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alto_desde" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["alto_hasta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cortina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bottom_bar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["montaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["contrabalanceo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cilindro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["platos_superiores" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["herrajes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["articulo_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ancho_desde" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ancho_desde" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ancho_hasta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ancho_hasta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alto_desde" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alto_desde" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["alto_hasta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["alto_hasta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cortina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cortina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bottom_bar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bottom_bar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["montaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["montaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contrabalanceo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contrabalanceo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cilindro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cilindro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["platos_superiores" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["platos_superiores" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["herrajes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["herrajes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_id" + iSeqRow]["autocomp"]) {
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
  $('#id_sc_field_articulo_id' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_articulo_id_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_abr_prod_modelo_maestro_articulo_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_ancho_desde' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_ancho_desde_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_abr_prod_modelo_maestro_ancho_desde_onfocus(this, iSeqRow) });
  $('#id_sc_field_ancho_hasta' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_ancho_hasta_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_abr_prod_modelo_maestro_ancho_hasta_onfocus(this, iSeqRow) });
  $('#id_sc_field_alto_desde' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_alto_desde_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_abr_prod_modelo_maestro_alto_desde_onfocus(this, iSeqRow) });
  $('#id_sc_field_alto_hasta' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_alto_hasta_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_abr_prod_modelo_maestro_alto_hasta_onfocus(this, iSeqRow) });
  $('#id_sc_field_bottom_bar' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_bottom_bar_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_abr_prod_modelo_maestro_bottom_bar_onfocus(this, iSeqRow) });
  $('#id_sc_field_cilindro' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_cilindro_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_abr_prod_modelo_maestro_cilindro_onfocus(this, iSeqRow) });
  $('#id_sc_field_contrabalanceo' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_contrabalanceo_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_abr_prod_modelo_maestro_contrabalanceo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cortina' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_cortina_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_abr_prod_modelo_maestro_cortina_onfocus(this, iSeqRow) });
  $('#id_sc_field_herrajes' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_herrajes_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_abr_prod_modelo_maestro_herrajes_onfocus(this, iSeqRow) });
  $('#id_sc_field_montaje' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_montaje_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_abr_prod_modelo_maestro_montaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_platos_superiores' + iSeqRow).bind('blur', function() { sc_form_abr_prod_modelo_maestro_platos_superiores_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_abr_prod_modelo_maestro_platos_superiores_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_abr_prod_modelo_maestro_articulo_id_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_articulo_id();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_articulo_id_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_ancho_desde_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_ancho_desde();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_ancho_desde_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_ancho_hasta_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_ancho_hasta();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_ancho_hasta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_alto_desde_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_alto_desde();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_alto_desde_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_alto_hasta_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_alto_hasta();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_alto_hasta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_bottom_bar_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_bottom_bar();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_bottom_bar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_cilindro_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_cilindro();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_cilindro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_contrabalanceo_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_contrabalanceo();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_contrabalanceo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_cortina_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_cortina();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_cortina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_herrajes_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_herrajes();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_herrajes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_montaje_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_montaje();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_montaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_abr_prod_modelo_maestro_platos_superiores_onblur(oThis, iSeqRow) {
  do_ajax_form_abr_prod_modelo_maestro_mob_validate_platos_superiores();
  scCssBlur(oThis);
}

function sc_form_abr_prod_modelo_maestro_platos_superiores_onfocus(oThis, iSeqRow) {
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
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
	if ("6" == block) {
		displayChange_block_6(status);
	}
	if ("7" == block) {
		displayChange_block_7(status);
	}
	if ("8" == block) {
		displayChange_block_8(status);
	}
	if ("9" == block) {
		displayChange_block_9(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("articulo_id", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("ancho_desde", "", status);
	displayChange_field("ancho_hasta", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("alto_desde", "", status);
	displayChange_field("alto_hasta", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("cortina", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("bottom_bar", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("montaje", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("contrabalanceo", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("cilindro", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("platos_superiores", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("herrajes", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_articulo_id(row, status);
	displayChange_field_ancho_desde(row, status);
	displayChange_field_ancho_hasta(row, status);
	displayChange_field_alto_desde(row, status);
	displayChange_field_alto_hasta(row, status);
	displayChange_field_cortina(row, status);
	displayChange_field_bottom_bar(row, status);
	displayChange_field_montaje(row, status);
	displayChange_field_contrabalanceo(row, status);
	displayChange_field_cilindro(row, status);
	displayChange_field_platos_superiores(row, status);
	displayChange_field_herrajes(row, status);
}

function displayChange_field(field, row, status) {
	if ("articulo_id" == field) {
		displayChange_field_articulo_id(row, status);
	}
	if ("ancho_desde" == field) {
		displayChange_field_ancho_desde(row, status);
	}
	if ("ancho_hasta" == field) {
		displayChange_field_ancho_hasta(row, status);
	}
	if ("alto_desde" == field) {
		displayChange_field_alto_desde(row, status);
	}
	if ("alto_hasta" == field) {
		displayChange_field_alto_hasta(row, status);
	}
	if ("cortina" == field) {
		displayChange_field_cortina(row, status);
	}
	if ("bottom_bar" == field) {
		displayChange_field_bottom_bar(row, status);
	}
	if ("montaje" == field) {
		displayChange_field_montaje(row, status);
	}
	if ("contrabalanceo" == field) {
		displayChange_field_contrabalanceo(row, status);
	}
	if ("cilindro" == field) {
		displayChange_field_cilindro(row, status);
	}
	if ("platos_superiores" == field) {
		displayChange_field_platos_superiores(row, status);
	}
	if ("herrajes" == field) {
		displayChange_field_herrajes(row, status);
	}
}

function displayChange_field_articulo_id(row, status) {
}

function displayChange_field_ancho_desde(row, status) {
}

function displayChange_field_ancho_hasta(row, status) {
}

function displayChange_field_alto_desde(row, status) {
}

function displayChange_field_alto_hasta(row, status) {
}

function displayChange_field_cortina(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_cortina_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_cortina_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_bottom_bar(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_bottom_bar_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_bottom_bar_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_montaje(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_montajes_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_montajes_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_contrabalanceo(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_contrabalanceo_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_cilindro(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_cilindro_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_cilindro_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_platos_superiores(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_platos_superiores_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_platos_superiores_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_herrajes(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_abr_prod_listado_herrajes_mob")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_abr_prod_listado_herrajes_mob")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_abr_prod_modelo_maestro_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(40);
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


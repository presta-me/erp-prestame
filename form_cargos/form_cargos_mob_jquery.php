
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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'nombre':
      case 'nivel':
      case 'salario':
      case 'experiencia':
        sc_exib_ocult_pag('form_cargos_mob_form0');
        break;
      case 'detalle_comp':
        sc_exib_ocult_pag('form_cargos_mob_form1');
        break;
      case 'detalle_funciones':
        sc_exib_ocult_pag('form_cargos_mob_form2');
        break;
      case 'detalle_conoc':
        sc_exib_ocult_pag('form_cargos_mob_form3');
        break;
      case 'detalle_curso':
        sc_exib_ocult_pag('form_cargos_mob_form4');
        break;
    }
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
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nivel" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["experiencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_comp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_funciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_conoc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_curso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nivel" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nivel" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["experiencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["experiencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_comp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_comp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_funciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_funciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_conoc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_conoc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_curso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_curso" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("nivel" + iSeq == fieldName) {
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
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_cargos_nombre_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_cargos_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_salario' + iSeqRow).bind('blur', function() { sc_form_cargos_salario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_cargos_salario_onfocus(this, iSeqRow) });
  $('#id_sc_field_nivel' + iSeqRow).bind('blur', function() { sc_form_cargos_nivel_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_cargos_nivel_onfocus(this, iSeqRow) });
  $('#id_sc_field_experiencia' + iSeqRow).bind('blur', function() { sc_form_cargos_experiencia_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_cargos_experiencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_comp' + iSeqRow).bind('blur', function() { sc_form_cargos_detalle_comp_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_cargos_detalle_comp_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_conoc' + iSeqRow).bind('blur', function() { sc_form_cargos_detalle_conoc_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_cargos_detalle_conoc_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_curso' + iSeqRow).bind('blur', function() { sc_form_cargos_detalle_curso_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_cargos_detalle_curso_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_funciones' + iSeqRow).bind('blur', function() { sc_form_cargos_detalle_funciones_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_cargos_detalle_funciones_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_cargos_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_cargos_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_salario_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_salario();
  scCssBlur(oThis);
}

function sc_form_cargos_salario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_nivel_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_nivel();
  scCssBlur(oThis);
}

function sc_form_cargos_nivel_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_experiencia_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_experiencia();
  scCssBlur(oThis);
}

function sc_form_cargos_experiencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_detalle_comp_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_detalle_comp();
  scCssBlur(oThis);
}

function sc_form_cargos_detalle_comp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_detalle_conoc_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_detalle_conoc();
  scCssBlur(oThis);
}

function sc_form_cargos_detalle_conoc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_detalle_curso_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_detalle_curso();
  scCssBlur(oThis);
}

function sc_form_cargos_detalle_curso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_cargos_detalle_funciones_onblur(oThis, iSeqRow) {
  do_ajax_form_cargos_mob_validate_detalle_funciones();
  scCssBlur(oThis);
}

function sc_form_cargos_detalle_funciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
	if ("2" == page) {
		displayChange_page_2(status);
	}
	if ("3" == page) {
		displayChange_page_3(status);
	}
	if ("4" == page) {
		displayChange_page_4(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
}

function displayChange_page_1(status) {
	displayChange_block("1", status);
}

function displayChange_page_2(status) {
	displayChange_block("2", status);
}

function displayChange_page_3(status) {
	displayChange_block("3", status);
}

function displayChange_page_4(status) {
	displayChange_block("4", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("Nombre", "", status);
	displayChange_field("nivel", "", status);
	displayChange_field("Salario", "", status);
	displayChange_field("experiencia", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("detalle_comp", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("detalle_funciones", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("detalle_conoc", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("detalle_curso", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_nombre(row, status);
	displayChange_field_nivel(row, status);
	displayChange_field_salario(row, status);
	displayChange_field_experiencia(row, status);
	displayChange_field_detalle_comp(row, status);
	displayChange_field_detalle_funciones(row, status);
	displayChange_field_detalle_conoc(row, status);
	displayChange_field_detalle_curso(row, status);
}

function displayChange_field(field, row, status) {
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("nivel" == field) {
		displayChange_field_nivel(row, status);
	}
	if ("salario" == field) {
		displayChange_field_salario(row, status);
	}
	if ("experiencia" == field) {
		displayChange_field_experiencia(row, status);
	}
	if ("detalle_comp" == field) {
		displayChange_field_detalle_comp(row, status);
	}
	if ("detalle_funciones" == field) {
		displayChange_field_detalle_funciones(row, status);
	}
	if ("detalle_conoc" == field) {
		displayChange_field_detalle_conoc(row, status);
	}
	if ("detalle_curso" == field) {
		displayChange_field_detalle_curso(row, status);
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_nivel(row, status) {
}

function displayChange_field_salario(row, status) {
}

function displayChange_field_experiencia(row, status) {
}

function displayChange_field_detalle_comp(row, status) {
}

function displayChange_field_detalle_funciones(row, status) {
}

function displayChange_field_detalle_conoc(row, status) {
}

function displayChange_field_detalle_curso(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_cargos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(23);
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

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup);
  });
  $('#sc_btgp_div_' + sGroup).css({
    'left': btnPos.left
  })
  .mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  })
  .mouseleave(function() {
    scBtnGrpStatus[sGroup] = 'out';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup) {
  if ('over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
  }
}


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
  scEventControl_data["idtipo_identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reporta_exogena" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segun_apellido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razonsocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["idtipo_identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idtipo_identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reporta_exogena" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reporta_exogena" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apellido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segun_apellido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segun_apellido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razonsocial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razonsocial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("idtipo_identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("idtipo_identificacion" + iSeq == fieldName) {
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
  $('#id_sc_field_idtipo_identificacion' + iSeqRow).bind('blur', function() { sc_form_terceros_idtipo_identificacion_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_terceros_idtipo_identificacion_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_terceros_idtipo_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_terceros_identificacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_terceros_identificacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_terceros_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_razonsocial' + iSeqRow).bind('blur', function() { sc_form_terceros_razonsocial_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_terceros_razonsocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nombre' + iSeqRow).bind('blur', function() { sc_form_terceros_primer_nombre_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_terceros_primer_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nombre' + iSeqRow).bind('blur', function() { sc_form_terceros_segundo_nombre_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_terceros_segundo_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apellido' + iSeqRow).bind('blur', function() { sc_form_terceros_primer_apellido_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_terceros_primer_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_segun_apellido' + iSeqRow).bind('blur', function() { sc_form_terceros_segun_apellido_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_terceros_segun_apellido_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_terceros_direccion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_terceros_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_celular' + iSeqRow).bind('blur', function() { sc_form_terceros_celular_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_terceros_celular_onfocus(this, iSeqRow) });
  $('#id_sc_field_email' + iSeqRow).bind('blur', function() { sc_form_terceros_email_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_terceros_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_form_terceros_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_terceros_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_form_terceros_pais_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_terceros_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_terceros_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_terceros_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_terceros_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_terceros_municipio_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_terceros_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_reporta_exogena' + iSeqRow).bind('blur', function() { sc_form_terceros_reporta_exogena_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_terceros_reporta_exogena_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_terceros_idtipo_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_idtipo_identificacion();
  scCssBlur(oThis);
}

function sc_form_terceros_idtipo_identificacion_onchange(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_event_idtipo_identificacion_onchange();
}

function sc_form_terceros_idtipo_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_identificacion();
  scCssBlur(oThis);
}

function sc_form_terceros_identificacion_onchange(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_event_identificacion_onchange();
}

function sc_form_terceros_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_razonsocial_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_razonsocial();
  scCssBlur(oThis);
}

function sc_form_terceros_razonsocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_primer_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_primer_nombre();
  scCssBlur(oThis);
}

function sc_form_terceros_primer_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_segundo_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_segundo_nombre();
  scCssBlur(oThis);
}

function sc_form_terceros_segundo_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_primer_apellido_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_primer_apellido();
  scCssBlur(oThis);
}

function sc_form_terceros_primer_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_segun_apellido_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_segun_apellido();
  scCssBlur(oThis);
}

function sc_form_terceros_segun_apellido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_terceros_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_celular_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_celular();
  scCssBlur(oThis);
}

function sc_form_terceros_celular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_email_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_email();
  scCssBlur(oThis);
}

function sc_form_terceros_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_form_terceros_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_pais_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_pais();
  scCssBlur(oThis);
}

function sc_form_terceros_pais_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_terceros_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_terceros_departamento_onchange(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_refresh_departamento();
}

function sc_form_terceros_departamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_terceros_municipio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_terceros_reporta_exogena_onblur(oThis, iSeqRow) {
  do_ajax_form_terceros_mob_validate_reporta_exogena();
  scCssBlur(oThis);
}

function sc_form_terceros_reporta_exogena_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("idtipo_identificacion", "", status);
	displayChange_field("identificacion", "", status);
	displayChange_field("digito_verifica", "", status);
	displayChange_field("reporta_exogena", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("primer_nombre", "", status);
	displayChange_field("segundo_nombre", "", status);
	displayChange_field("primer_apellido", "", status);
	displayChange_field("segun_apellido", "", status);
	displayChange_field("razonsocial", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("pais", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("celular", "", status);
	displayChange_field("email", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_idtipo_identificacion(row, status);
	displayChange_field_identificacion(row, status);
	displayChange_field_digito_verifica(row, status);
	displayChange_field_reporta_exogena(row, status);
	displayChange_field_primer_nombre(row, status);
	displayChange_field_segundo_nombre(row, status);
	displayChange_field_primer_apellido(row, status);
	displayChange_field_segun_apellido(row, status);
	displayChange_field_razonsocial(row, status);
	displayChange_field_pais(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_celular(row, status);
	displayChange_field_email(row, status);
}

function displayChange_field(field, row, status) {
	if ("idtipo_identificacion" == field) {
		displayChange_field_idtipo_identificacion(row, status);
	}
	if ("identificacion" == field) {
		displayChange_field_identificacion(row, status);
	}
	if ("digito_verifica" == field) {
		displayChange_field_digito_verifica(row, status);
	}
	if ("reporta_exogena" == field) {
		displayChange_field_reporta_exogena(row, status);
	}
	if ("primer_nombre" == field) {
		displayChange_field_primer_nombre(row, status);
	}
	if ("segundo_nombre" == field) {
		displayChange_field_segundo_nombre(row, status);
	}
	if ("primer_apellido" == field) {
		displayChange_field_primer_apellido(row, status);
	}
	if ("segun_apellido" == field) {
		displayChange_field_segun_apellido(row, status);
	}
	if ("razonsocial" == field) {
		displayChange_field_razonsocial(row, status);
	}
	if ("pais" == field) {
		displayChange_field_pais(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("celular" == field) {
		displayChange_field_celular(row, status);
	}
	if ("email" == field) {
		displayChange_field_email(row, status);
	}
}

function displayChange_field_idtipo_identificacion(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_idtipo_identificacion__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_idtipo_identificacion" + row).select2("destroy");
		}
		scJQSelect2Add(row, "idtipo_identificacion");
	}
}

function displayChange_field_identificacion(row, status) {
}

function displayChange_field_digito_verifica(row, status) {
}

function displayChange_field_reporta_exogena(row, status) {
}

function displayChange_field_primer_nombre(row, status) {
}

function displayChange_field_segundo_nombre(row, status) {
}

function displayChange_field_primer_apellido(row, status) {
}

function displayChange_field_segun_apellido(row, status) {
}

function displayChange_field_razonsocial(row, status) {
}

function displayChange_field_pais(row, status) {
}

function displayChange_field_departamento(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_departamento__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_departamento" + row).select2("destroy");
		}
		scJQSelect2Add(row, "departamento");
	}
}

function displayChange_field_municipio(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_municipio__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_municipio" + row).select2("destroy");
		}
		scJQSelect2Add(row, "municipio");
	}
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_celular(row, status) {
}

function displayChange_field_email(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_idtipo_identificacion("all", "on");
	displayChange_field_departamento("all", "on");
	displayChange_field_municipio("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_terceros_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "idtipo_identificacion" == specificField) {
    scJQSelect2Add_idtipo_identificacion(seqRow);
  }
  if (null == specificField || "departamento" == specificField) {
    scJQSelect2Add_departamento(seqRow);
  }
  if (null == specificField || "municipio" == specificField) {
    scJQSelect2Add_municipio(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_idtipo_identificacion(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_idtipo_identificacion_obj" : "#id_sc_field_idtipo_identificacion" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_idtipo_identificacion_obj',
      dropdownCssClass: 'css_idtipo_identificacion_obj',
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

function scJQSelect2Add_departamento(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_departamento_obj" : "#id_sc_field_departamento" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_departamento_obj',
      dropdownCssClass: 'css_departamento_obj',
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

function scJQSelect2Add_municipio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_municipio_obj" : "#id_sc_field_municipio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_municipio_obj',
      dropdownCssClass: 'css_municipio_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_idtipo_identificacion) { displayChange_field_idtipo_identificacion(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_departamento) { displayChange_field_departamento(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_municipio) { displayChange_field_municipio(iLine, "on"); } }, 150);
} // scJQElementsAdd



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
      case 'codigo_entrega':
      case 'solicitud_id':
      case 'subcentro':
      case 'sub_origen':
      case 'param_contable':
      case 'detalle':
        sc_exib_ocult_pag('form_envio_materiales_form0');
        break;
      case 'empleado':
      case 'firma':
        sc_exib_ocult_pag('form_envio_materiales_form1');
        break;
    }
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
  scEventControl_data["codigo_entrega" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["solicitud_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sub_origen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["param_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["firma" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["codigo_entrega" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_entrega" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["solicitud_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["solicitud_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sub_origen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sub_origen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["param_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["param_contable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["firma" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["firma" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("solicitud_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sub_origen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("param_contable" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sede_destino" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_envio_materiales_id_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_creacion' + iSeqRow).bind('change', function() { sc_form_envio_materiales_fecha_creacion_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_envio' + iSeqRow).bind('change', function() { sc_form_envio_materiales_fecha_envio_onchange(this, iSeqRow) });
  $('#id_sc_field_codigo_entrega' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_codigo_entrega_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_envio_materiales_codigo_entrega_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_envio_materiales_codigo_entrega_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede_destino' + iSeqRow).bind('change', function() { sc_form_envio_materiales_sede_destino_onchange(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_envio_materiales_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_envio_materiales_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_oc_id' + iSeqRow).bind('change', function() { sc_form_envio_materiales_oc_id_onchange(this, iSeqRow) });
  $('#id_sc_field_solicitud_id' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_solicitud_id_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_envio_materiales_solicitud_id_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_envio_materiales_solicitud_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_envio_materiales_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_envio_materiales_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_param_contable' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_param_contable_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_envio_materiales_param_contable_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_envio_materiales_param_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_entrega' + iSeqRow).bind('change', function() { sc_form_envio_materiales_usuario_entrega_onchange(this, iSeqRow) });
  $('#id_sc_field_entrada_dev' + iSeqRow).bind('change', function() { sc_form_envio_materiales_entrada_dev_onchange(this, iSeqRow) });
  $('#id_sc_field_sub_origen' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_sub_origen_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_envio_materiales_sub_origen_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_envio_materiales_sub_origen_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_cajas' + iSeqRow).bind('change', function() { sc_form_envio_materiales_num_cajas_onchange(this, iSeqRow) });
  $('#id_sc_field_guia' + iSeqRow).bind('change', function() { sc_form_envio_materiales_guia_onchange(this, iSeqRow) });
  $('#id_sc_field_transportadora' + iSeqRow).bind('change', function() { sc_form_envio_materiales_transportadora_onchange(this, iSeqRow) });
  $('#id_sc_field_idsoltraslado' + iSeqRow).bind('change', function() { sc_form_envio_materiales_idsoltraslado_onchange(this, iSeqRow) });
  $('#id_sc_field_firma' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_firma_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_envio_materiales_firma_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_envio_materiales_firma_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleado' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_empleado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_envio_materiales_empleado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_envio_materiales_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_envio_materiales_detalle_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_envio_materiales_detalle_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_envio_materiales_detalle_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_envio_materiales_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_fecha_creacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_fecha_envio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_codigo_entrega_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_codigo_entrega();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_codigo_entrega_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_codigo_entrega_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_materiales_sede_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_envio_materiales_refresh_subcentro();
}

function sc_form_envio_materiales_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_materiales_oc_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_solicitud_id_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_solicitud_id();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_solicitud_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_envio_materiales_refresh_solicitud_id();
}

function sc_form_envio_materiales_solicitud_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_materiales_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_param_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_param_contable();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_param_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_param_contable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_materiales_usuario_entrega_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_entrada_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_sub_origen_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_sub_origen();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_sub_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_sub_origen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_materiales_num_cajas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_guia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_transportadora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_idsoltraslado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_firma_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_firma();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_firma_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_firma_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_materiales_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_empleado();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_empleado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_envio_materiales_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_materiales_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_envio_materiales_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_envio_materiales_detalle_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
}

function displayChange_page_1(status) {
	displayChange_block("2", status);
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
	displayChange_field("codigo_entrega", "", status);
	displayChange_field("solicitud_id", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("sub_origen", "", status);
	displayChange_field("param_contable", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("detalle", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("empleado", "", status);
	displayChange_field("firma", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_codigo_entrega(row, status);
	displayChange_field_solicitud_id(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_sub_origen(row, status);
	displayChange_field_param_contable(row, status);
	displayChange_field_detalle(row, status);
	displayChange_field_empleado(row, status);
	displayChange_field_firma(row, status);
}

function displayChange_field(field, row, status) {
	if ("codigo_entrega" == field) {
		displayChange_field_codigo_entrega(row, status);
	}
	if ("solicitud_id" == field) {
		displayChange_field_solicitud_id(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("sub_origen" == field) {
		displayChange_field_sub_origen(row, status);
	}
	if ("param_contable" == field) {
		displayChange_field_param_contable(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
	if ("empleado" == field) {
		displayChange_field_empleado(row, status);
	}
	if ("firma" == field) {
		displayChange_field_firma(row, status);
	}
}

function displayChange_field_codigo_entrega(row, status) {
}

function displayChange_field_solicitud_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_solicitud_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_solicitud_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "solicitud_id");
	}
}

function displayChange_field_subcentro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro");
	}
}

function displayChange_field_sub_origen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_sub_origen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_sub_origen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "sub_origen");
	}
}

function displayChange_field_param_contable(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_param_contable__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_param_contable" + row).select2("destroy");
		}
		scJQSelect2Add(row, "param_contable");
	}
}

function displayChange_field_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_envio_materiales_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_envio_materiales_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_empleado(row, status) {
}

function displayChange_field_firma(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_solicitud_id("all", "on");
	displayChange_field_subcentro("all", "on");
	displayChange_field_sub_origen("all", "on");
	displayChange_field_param_contable("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_envio_materiales_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_envio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_envio" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_envio_materiales_validate_fecha_envio(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_envio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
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
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_envio_materiales')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});function scJQSignatureAdd(seqRow) {
  $("#sc-id-sign-firma" + seqRow).jSignature({
    width: "500px",
    height: "200px",
    color: "#000000"
  }).bind("change", function(e) {
    $("#id_sc_field_firma" + seqRow).trigger("change");
    scJQSignatureRedrawReadonly("#id_sc_field_firma" + seqRow);
    var changedRow = $("input[name='sc_check_vert[" + seqRow + "]']");
    if (changedRow.length) {
      $(changedRow[0]).prop("checked", true);
    }
  });
  scJQSignatureRedraw("firma" + seqRow);
  var changedRow = $("input[name='sc_check_vert[" + seqRow + "]']");
  if (changedRow.length) {
    $(changedRow[0]).prop("checked", false);
  }
} // scJQSignatureAdd

function scJQSignatureRedraw(fieldName) {
  var thisFieldValue = $("#id_sc_field_" + fieldName).val();
  if ("" != thisFieldValue && "data:image/jsignature;base30," != thisFieldValue && "data:image/jsignature;base30," == thisFieldValue.substr(0, 29)) {
    $("#sc-id-sign-" + fieldName).jSignature("reset").jSignature("setData", thisFieldValue);
    var pngDataUrl = $("#sc-id-sign-" + fieldName).jSignature("getData", "image");
    $("#sc-id-disabled-" + fieldName).find("img").attr("src", "data:" + pngDataUrl);
    scJQSignatureRedrawReadonly(fieldName);
  }
  else {
    scJQSignatureClear(fieldName);
  }
} // scJQSignatureRedraw

function scJQSignatureRedrawReadonly(fieldName) {
  var thisFieldValue = $("#id_sc_field_" + fieldName).val();
  if ("" != thisFieldValue) {
    var pngDataUrl = $("#sc-id-sign-" + fieldName).jSignature("getData", "image");
    $("#sc-id-ronly-" + fieldName).find("img").attr("src", "data:" + pngDataUrl);
    $("#sc-id-ronly-" + fieldName).show();
  }
} // scJQSignatureRedraw

function scJQSignatureClear(fieldName) {
  $("#sc-id-sign-" + fieldName).jSignature("reset");
  $("#sc-id-disabled-" + fieldName).find("img").attr("src", "");
  scJQSignatureClearReadOnly(fieldName);
} // scJQSignatureRedraw

function scJQSignatureClearReadOnly(fieldName) {
    $("#sc-id-ronly-" + fieldName).find("img").attr("src", "");
} // scJQSignatureRedraw

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "solicitud_id" == specificField) {
    scJQSelect2Add_solicitud_id(seqRow);
  }
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "sub_origen" == specificField) {
    scJQSelect2Add_sub_origen(seqRow);
  }
  if (null == specificField || "param_contable" == specificField) {
    scJQSelect2Add_param_contable(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_solicitud_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_solicitud_id_obj" : "#id_sc_field_solicitud_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_solicitud_id_obj',
      dropdownCssClass: 'css_solicitud_id_obj',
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

function scJQSelect2Add_subcentro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro_obj" : "#id_sc_field_subcentro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro_obj',
      dropdownCssClass: 'css_subcentro_obj',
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

function scJQSelect2Add_sub_origen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sub_origen_obj" : "#id_sc_field_sub_origen" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sub_origen_obj',
      dropdownCssClass: 'css_sub_origen_obj',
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

function scJQSelect2Add_param_contable(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_param_contable_obj" : "#id_sc_field_param_contable" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_param_contable_obj',
      dropdownCssClass: 'css_param_contable_obj',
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
  scJQSignatureAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_solicitud_id) { displayChange_field_solicitud_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_sub_origen) { displayChange_field_sub_origen(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_param_contable) { displayChange_field_param_contable(iLine, "on"); } }, 150);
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


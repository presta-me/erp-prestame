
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["contratoid" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idpresupuesto_ot" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_adicional" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_presupuesto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["utilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porcentaje_utilidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["entrega_mat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["items_adicionales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contratoid" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contratoid" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idpresupuesto_ot" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idpresupuesto_ot" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_adicional" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_adicional" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_presupuesto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_presupuesto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["utilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["utilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_utilidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_utilidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["entrega_mat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["entrega_mat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["items_adicionales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["items_adicionales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ingreso" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("contratoid" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("idpresupuesto_ot" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("contratoid" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_presupuesto_id_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_presupuesto_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_presupuesto_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_presupuesto_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_presupuesto_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor' + iSeqRow).bind('blur', function() { sc_form_presupuesto_valor_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_presupuesto_valor_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_presupuesto_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_presupuesto' + iSeqRow).bind('blur', function() { sc_form_presupuesto_valor_presupuesto_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_presupuesto_valor_presupuesto_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_presupuesto_valor_presupuesto_onfocus(this, iSeqRow) });
  $('#id_sc_field_utilidad' + iSeqRow).bind('blur', function() { sc_form_presupuesto_utilidad_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_presupuesto_utilidad_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_presupuesto_utilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_presupuesto_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_idpresupuesto_ot' + iSeqRow).bind('blur', function() { sc_form_presupuesto_idpresupuesto_ot_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_presupuesto_idpresupuesto_ot_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_presupuesto_idpresupuesto_ot_onfocus(this, iSeqRow) });
  $('#id_sc_field_contratoid' + iSeqRow).bind('blur', function() { sc_form_presupuesto_contratoid_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_presupuesto_contratoid_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_presupuesto_contratoid_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_bandera' + iSeqRow).bind('change', function() { sc_form_presupuesto_estado_bandera_onchange(this, iSeqRow) });
  $('#id_sc_field_entrega_mat' + iSeqRow).bind('blur', function() { sc_form_presupuesto_entrega_mat_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_presupuesto_entrega_mat_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_presupuesto_entrega_mat_onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje_utilidad' + iSeqRow).bind('blur', function() { sc_form_presupuesto_porcentaje_utilidad_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_presupuesto_porcentaje_utilidad_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_presupuesto_porcentaje_utilidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_adicional' + iSeqRow).bind('blur', function() { sc_form_presupuesto_valor_adicional_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_presupuesto_valor_adicional_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_presupuesto_valor_adicional_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_presupuesto_detalle_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_presupuesto_detalle_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_presupuesto_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_ingreso' + iSeqRow).bind('blur', function() { sc_form_presupuesto_ingreso_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_presupuesto_ingreso_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_presupuesto_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_items_adicionales' + iSeqRow).bind('blur', function() { sc_form_presupuesto_items_adicionales_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_presupuesto_items_adicionales_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_presupuesto_items_adicionales_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_presupuesto_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_presupuesto_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_valor();
  scCssBlur(oThis);
}

function sc_form_presupuesto_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_valor_presupuesto_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_valor_presupuesto();
  scCssBlur(oThis);
}

function sc_form_presupuesto_valor_presupuesto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_valor_presupuesto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_utilidad_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_utilidad();
  scCssBlur(oThis);
}

function sc_form_presupuesto_utilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_utilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_idpresupuesto_ot_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_idpresupuesto_ot();
  scCssBlur(oThis);
}

function sc_form_presupuesto_idpresupuesto_ot_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_idpresupuesto_ot_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_contratoid_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_contratoid();
  scCssBlur(oThis);
}

function sc_form_presupuesto_contratoid_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_presupuesto_event_contratoid_onchange();
}

function sc_form_presupuesto_contratoid_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_estado_bandera_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_entrega_mat_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_entrega_mat();
  scCssBlur(oThis);
}

function sc_form_presupuesto_entrega_mat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_entrega_mat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_porcentaje_utilidad_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_porcentaje_utilidad();
  scCssBlur(oThis);
}

function sc_form_presupuesto_porcentaje_utilidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_porcentaje_utilidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_valor_adicional_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_valor_adicional();
  scCssBlur(oThis);
}

function sc_form_presupuesto_valor_adicional_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_valor_adicional_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_presupuesto_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_ingreso();
  scCssBlur(oThis);
}

function sc_form_presupuesto_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_presupuesto_items_adicionales_onblur(oThis, iSeqRow) {
  do_ajax_form_presupuesto_validate_items_adicionales();
  scCssBlur(oThis);
}

function sc_form_presupuesto_items_adicionales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_presupuesto_items_adicionales_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("fecha", "", status);
	displayChange_field("contratoid", "", status);
	displayChange_field("idpresupuesto_ot", "", status);
	displayChange_field("valor", "", status);
	displayChange_field("valor_adicional", "", status);
	displayChange_field("valor_presupuesto", "", status);
	displayChange_field("utilidad", "", status);
	displayChange_field("porcentaje_utilidad", "", status);
	displayChange_field("entrega_mat", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("detalle", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("items_adicionales", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("ingreso", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_contratoid(row, status);
	displayChange_field_idpresupuesto_ot(row, status);
	displayChange_field_valor(row, status);
	displayChange_field_valor_adicional(row, status);
	displayChange_field_valor_presupuesto(row, status);
	displayChange_field_utilidad(row, status);
	displayChange_field_porcentaje_utilidad(row, status);
	displayChange_field_entrega_mat(row, status);
	displayChange_field_detalle(row, status);
	displayChange_field_items_adicionales(row, status);
	displayChange_field_ingreso(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("contratoid" == field) {
		displayChange_field_contratoid(row, status);
	}
	if ("idpresupuesto_ot" == field) {
		displayChange_field_idpresupuesto_ot(row, status);
	}
	if ("valor" == field) {
		displayChange_field_valor(row, status);
	}
	if ("valor_adicional" == field) {
		displayChange_field_valor_adicional(row, status);
	}
	if ("valor_presupuesto" == field) {
		displayChange_field_valor_presupuesto(row, status);
	}
	if ("utilidad" == field) {
		displayChange_field_utilidad(row, status);
	}
	if ("porcentaje_utilidad" == field) {
		displayChange_field_porcentaje_utilidad(row, status);
	}
	if ("entrega_mat" == field) {
		displayChange_field_entrega_mat(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
	if ("items_adicionales" == field) {
		displayChange_field_items_adicionales(row, status);
	}
	if ("ingreso" == field) {
		displayChange_field_ingreso(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_contratoid(row, status) {
}

function displayChange_field_idpresupuesto_ot(row, status) {
}

function displayChange_field_valor(row, status) {
}

function displayChange_field_valor_adicional(row, status) {
}

function displayChange_field_valor_presupuesto(row, status) {
}

function displayChange_field_utilidad(row, status) {
}

function displayChange_field_porcentaje_utilidad(row, status) {
}

function displayChange_field_entrega_mat(row, status) {
}

function displayChange_field_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_presupuesto_detalle_ot")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_presupuesto_detalle_ot")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_items_adicionales(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_presupuesto_adicionales")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_presupuesto_adicionales")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_ingreso(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_presupuesto_ingreso_adicional")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_presupuesto_ingreso_adicional")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_presupuesto_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(24);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_presupuesto')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});function scJQSelect2Add(seqRow, specificField) {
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


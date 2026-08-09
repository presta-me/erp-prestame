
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
  scEventControl_data["nombre_afiliacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodicidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plan" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_beneficiarion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_anual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_mensual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["periodo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_guardar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["planes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["texto_advertencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre_afiliacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_afiliacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodicidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodicidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plan" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plan" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_beneficiarion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_beneficiarion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_anual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_anual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_mensual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_mensual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["periodo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["periodo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_guardar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_guardar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["planes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["planes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["texto_advertencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["texto_advertencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plan" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("plan" + iSeq == fieldName) {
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
  $('#id_sc_field_id_tipo_afiliacion' + iSeqRow).bind('change', function() { sc_gs_form_planes_maestro_id_tipo_afiliacion_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_afiliacion' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_nombre_afiliacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_planes_maestro_nombre_afiliacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_planes_maestro_nombre_afiliacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodicidad' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_periodicidad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_form_planes_maestro_periodicidad_onchange(this, iSeqRow) })
                                          .bind('click', function() { sc_gs_form_planes_maestro_periodicidad_onclick(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_form_planes_maestro_periodicidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_planes' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_planes_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_gs_form_planes_maestro_planes_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_form_planes_maestro_planes_onfocus(this, iSeqRow) });
  $('#id_sc_field_plan' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_plan_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_planes_maestro_plan_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_planes_maestro_plan_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_beneficiarion' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_num_beneficiarion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_planes_maestro_num_beneficiarion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_planes_maestro_num_beneficiarion_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_anual' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_valor_anual_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_planes_maestro_valor_anual_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_planes_maestro_valor_anual_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_mensual' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_valor_mensual_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_gs_form_planes_maestro_valor_mensual_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_form_planes_maestro_valor_mensual_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_planes_maestro_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_planes_maestro_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_periodo' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_periodo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_planes_maestro_periodo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_planes_maestro_periodo_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_guardar' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_btn_guardar_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_form_planes_maestro_btn_guardar_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_form_planes_maestro_btn_guardar_onfocus(this, iSeqRow) });
  $('#id_sc_field_texto_advertencia' + iSeqRow).bind('blur', function() { sc_gs_form_planes_maestro_texto_advertencia_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_planes_maestro_texto_advertencia_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_planes_maestro_texto_advertencia_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-periodicidad' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-periodo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_planes_maestro_id_tipo_afiliacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_nombre_afiliacion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_nombre_afiliacion();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_nombre_afiliacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_nombre_afiliacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_periodicidad_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_periodicidad();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_periodicidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_periodicidad_onclick(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_event_periodicidad_onclick();
}

function sc_gs_form_planes_maestro_periodicidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_planes_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_planes();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_planes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_planes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_plan_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_plan();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_plan_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_gs_form_planes_maestro_event_plan_onchange();
}

function sc_gs_form_planes_maestro_plan_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_num_beneficiarion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_num_beneficiarion();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_num_beneficiarion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_num_beneficiarion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_valor_anual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_valor_anual();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_valor_anual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_valor_anual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_valor_mensual_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_valor_mensual();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_valor_mensual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_valor_mensual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_descripcion();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_periodo_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_periodo();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_periodo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_periodo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_btn_guardar_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_btn_guardar();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_btn_guardar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_btn_guardar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_planes_maestro_texto_advertencia_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_planes_maestro_validate_texto_advertencia();
  scCssBlur(oThis);
}

function sc_gs_form_planes_maestro_texto_advertencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_planes_maestro_texto_advertencia_onfocus(oThis, iSeqRow) {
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
	displayChange_field("nombre_afiliacion", "", status);
	displayChange_field("periodicidad", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("plan", "", status);
	displayChange_field("num_beneficiarion", "", status);
	displayChange_field("valor_anual", "", status);
	displayChange_field("valor_mensual", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("periodo", "", status);
	displayChange_field("btn_guardar", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("planes", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("texto_advertencia", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_nombre_afiliacion(row, status);
	displayChange_field_periodicidad(row, status);
	displayChange_field_plan(row, status);
	displayChange_field_num_beneficiarion(row, status);
	displayChange_field_valor_anual(row, status);
	displayChange_field_valor_mensual(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_periodo(row, status);
	displayChange_field_btn_guardar(row, status);
	displayChange_field_planes(row, status);
	displayChange_field_texto_advertencia(row, status);
}

function displayChange_field(field, row, status) {
	if ("nombre_afiliacion" == field) {
		displayChange_field_nombre_afiliacion(row, status);
	}
	if ("periodicidad" == field) {
		displayChange_field_periodicidad(row, status);
	}
	if ("plan" == field) {
		displayChange_field_plan(row, status);
	}
	if ("num_beneficiarion" == field) {
		displayChange_field_num_beneficiarion(row, status);
	}
	if ("valor_anual" == field) {
		displayChange_field_valor_anual(row, status);
	}
	if ("valor_mensual" == field) {
		displayChange_field_valor_mensual(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("periodo" == field) {
		displayChange_field_periodo(row, status);
	}
	if ("btn_guardar" == field) {
		displayChange_field_btn_guardar(row, status);
	}
	if ("planes" == field) {
		displayChange_field_planes(row, status);
	}
	if ("texto_advertencia" == field) {
		displayChange_field_texto_advertencia(row, status);
	}
}

function displayChange_field_nombre_afiliacion(row, status) {
}

function displayChange_field_periodicidad(row, status) {
}

function displayChange_field_plan(row, status) {
}

function displayChange_field_num_beneficiarion(row, status) {
}

function displayChange_field_valor_anual(row, status) {
}

function displayChange_field_valor_mensual(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_periodo(row, status) {
}

function displayChange_field_btn_guardar(row, status) {
}

function displayChange_field_planes(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_gs_form_planes")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_gs_form_planes")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_texto_advertencia(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_planes_maestro_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
		}
	}
}
function scJQSpinAdd(iSeqRow) {
  $("#id_sc_field_num_beneficiarion" + iSeqRow).spinner({
    max: 12,
    min: 1,
    step: 1,
    page: 5,
    change: function(event, ui) {
      $(this).trigger("change");
    },
    stop: function(event, ui) {
      $(this).trigger("change");
    }
  });
} // scJQSpinAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_planes_maestro')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  scJQSpinAdd(iLine);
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


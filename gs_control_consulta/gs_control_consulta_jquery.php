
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
  scEventControl_data["tabla_info" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_paciente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_ver_historia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_resumen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_examenes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_telemedicina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["filling" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_audio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_opto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["btn_espiro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iframe_general" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tabla_info" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tabla_info" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_paciente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_paciente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_ver_historia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_ver_historia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_resumen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_resumen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_examenes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_examenes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_telemedicina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_telemedicina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["filling" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["filling" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_audio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_audio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_opto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_opto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["btn_espiro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["btn_espiro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iframe_general" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iframe_general" + iSeqRow]["change"]) {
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
  $('#id_sc_field_iframe_historia' + iSeqRow).bind('change', function() { sc_gs_control_consulta_iframe_historia_onchange(this, iSeqRow) });
  $('#id_sc_field_iframe_general' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_iframe_general_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_control_consulta_iframe_general_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_control_consulta_iframe_general_onfocus(this, iSeqRow) });
  $('#id_sc_field_paraclinicos' + iSeqRow).bind('change', function() { sc_gs_control_consulta_paraclinicos_onchange(this, iSeqRow) });
  $('#id_sc_field_relleno' + iSeqRow).bind('change', function() { sc_gs_control_consulta_relleno_onchange(this, iSeqRow) });
  $('#id_sc_field_btn_paciente' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_paciente_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_control_consulta_btn_paciente_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_control_consulta_btn_paciente_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_ver_historia' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_ver_historia_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_control_consulta_btn_ver_historia_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_control_consulta_btn_ver_historia_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_resumen' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_resumen_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_gs_control_consulta_btn_resumen_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_gs_control_consulta_btn_resumen_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_examenes' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_examenes_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_gs_control_consulta_btn_examenes_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_gs_control_consulta_btn_examenes_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_telemedicina' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_telemedicina_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_control_consulta_btn_telemedicina_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_control_consulta_btn_telemedicina_onfocus(this, iSeqRow) });
  $('#id_sc_field_tabla_info' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_tabla_info_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_control_consulta_tabla_info_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_control_consulta_tabla_info_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_audio' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_audio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_gs_control_consulta_btn_audio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_gs_control_consulta_btn_audio_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_opto' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_opto_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_gs_control_consulta_btn_opto_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_gs_control_consulta_btn_opto_onfocus(this, iSeqRow) });
  $('#id_sc_field_btn_espiro' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_btn_espiro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_gs_control_consulta_btn_espiro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_gs_control_consulta_btn_espiro_onfocus(this, iSeqRow) });
  $('#id_sc_field_filling' + iSeqRow).bind('blur', function() { sc_gs_control_consulta_filling_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_control_consulta_filling_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_control_consulta_filling_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_control_consulta_iframe_historia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_iframe_general_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_iframe_general();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_iframe_general_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_iframe_general_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_paraclinicos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_relleno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_paciente_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_paciente();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_paciente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_paciente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_ver_historia_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_ver_historia();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_ver_historia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_ver_historia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_resumen_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_resumen();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_resumen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_resumen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_examenes_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_examenes();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_examenes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_examenes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_telemedicina_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_telemedicina();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_telemedicina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_telemedicina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_tabla_info_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_tabla_info();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_tabla_info_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_tabla_info_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_audio_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_audio();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_audio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_audio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_opto_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_opto();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_opto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_opto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_btn_espiro_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_btn_espiro();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_btn_espiro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_btn_espiro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_consulta_filling_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_consulta_validate_filling();
  scCssBlur(oThis);
}

function sc_gs_control_consulta_filling_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_control_consulta_filling_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("tabla_info", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("btn_paciente", "", status);
	displayChange_field("btn_ver_historia", "", status);
	displayChange_field("btn_resumen", "", status);
	displayChange_field("btn_examenes", "", status);
	displayChange_field("btn_telemedicina", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("filling", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("btn_audio", "", status);
	displayChange_field("btn_opto", "", status);
	displayChange_field("btn_espiro", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("iframe_general", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tabla_info(row, status);
	displayChange_field_btn_paciente(row, status);
	displayChange_field_btn_ver_historia(row, status);
	displayChange_field_btn_resumen(row, status);
	displayChange_field_btn_examenes(row, status);
	displayChange_field_btn_telemedicina(row, status);
	displayChange_field_filling(row, status);
	displayChange_field_btn_audio(row, status);
	displayChange_field_btn_opto(row, status);
	displayChange_field_btn_espiro(row, status);
	displayChange_field_iframe_general(row, status);
}

function displayChange_field(field, row, status) {
	if ("tabla_info" == field) {
		displayChange_field_tabla_info(row, status);
	}
	if ("btn_paciente" == field) {
		displayChange_field_btn_paciente(row, status);
	}
	if ("btn_ver_historia" == field) {
		displayChange_field_btn_ver_historia(row, status);
	}
	if ("btn_resumen" == field) {
		displayChange_field_btn_resumen(row, status);
	}
	if ("btn_examenes" == field) {
		displayChange_field_btn_examenes(row, status);
	}
	if ("btn_telemedicina" == field) {
		displayChange_field_btn_telemedicina(row, status);
	}
	if ("filling" == field) {
		displayChange_field_filling(row, status);
	}
	if ("btn_audio" == field) {
		displayChange_field_btn_audio(row, status);
	}
	if ("btn_opto" == field) {
		displayChange_field_btn_opto(row, status);
	}
	if ("btn_espiro" == field) {
		displayChange_field_btn_espiro(row, status);
	}
	if ("iframe_general" == field) {
		displayChange_field_iframe_general(row, status);
	}
}

function displayChange_field_tabla_info(row, status) {
}

function displayChange_field_btn_paciente(row, status) {
}

function displayChange_field_btn_ver_historia(row, status) {
}

function displayChange_field_btn_resumen(row, status) {
}

function displayChange_field_btn_examenes(row, status) {
}

function displayChange_field_btn_telemedicina(row, status) {
}

function displayChange_field_filling(row, status) {
}

function displayChange_field_btn_audio(row, status) {
}

function displayChange_field_btn_opto(row, status) {
}

function displayChange_field_btn_espiro(row, status) {
}

function displayChange_field_iframe_general(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_control_consulta_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_control_consulta')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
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


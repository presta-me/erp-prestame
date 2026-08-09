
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
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_incon_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["arttrucado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bandera_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inconsistencia_maestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idcau_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_incons_det_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_incon_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_incon_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arttrucado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["arttrucado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bandera_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bandera_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inconsistencia_maestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inconsistencia_maestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcau_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcau_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_incons_det_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_incons_det_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["arttrucado_" + iSeqRow]["autocomp"]) {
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
  if ("cantidad_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_incons_det_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_id_incons_det__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_inconsistencias_detalles_id_incons_det__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_inconsistencias_detalles_id_incons_det__onfocus(this, iSeqRow) });
  $('#id_sc_field_inconsistencia_maestro_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_inconsistencia_maestro__onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_inconsistencias_detalles_inconsistencia_maestro__onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_inconsistencias_detalles_inconsistencia_maestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_inconsistencias_detalles_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inconsistencias_detalles_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_inconsistencias_detalles_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inconsistencias_detalles_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_incon_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_tipo_incon__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_inconsistencias_detalles_tipo_incon__onchange(this, iSeqRow) })
                                         .bind('click', function() { sc_form_inconsistencias_detalles_tipo_incon__onclick(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_inconsistencias_detalles_tipo_incon__onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_observacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_inconsistencias_detalles_observacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_inconsistencias_detalles_observacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_arttrucado_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_arttrucado__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_inconsistencias_detalles_arttrucado__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_inconsistencias_detalles_arttrucado__onfocus(this, iSeqRow) });
  $('#id_sc_field_bandera_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_bandera__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_inconsistencias_detalles_bandera__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inconsistencias_detalles_bandera__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcau_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_idcau__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_inconsistencias_detalles_idcau__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inconsistencias_detalles_idcau__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_inconsistencias_detalles_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inconsistencias_detalles_nombre__onfocus(this, iSeqRow) });
  $('.sc-ui-radio-tipo_incon_' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_inconsistencias_detalles_id_incons_det__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_id_incons_det_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_id_incons_det__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_id_incons_det__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_inconsistencia_maestro__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_inconsistencia_maestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_inconsistencia_maestro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_inconsistencia_maestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_articulo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_articulo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_cantidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_inconsistencias_detalles_event_cantidad__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_tipo_incon__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_tipo_incon_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_tipo_incon__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_tipo_incon__onclick(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_event_tipo_incon__onclick(iSeqRow);
}

function sc_form_inconsistencias_detalles_tipo_incon__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_observacion__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_observacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_observacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_observacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_arttrucado__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_arttrucado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_arttrucado__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_arttrucado__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_bandera__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_bandera_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_bandera__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_bandera__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_idcau__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_idcau_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_idcau__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_idcau__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inconsistencias_detalles_nombre__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_inconsistencias_detalles_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("nombre_", "", status);
	displayChange_field("cantidad_", "", status);
	displayChange_field("tipo_incon_", "", status);
	displayChange_field("arttrucado_", "", status);
	displayChange_field("observacion_", "", status);
	displayChange_field("bandera_", "", status);
	displayChange_field("articulo_", "", status);
	displayChange_field("inconsistencia_maestro_", "", status);
	displayChange_field("idcau_", "", status);
	displayChange_field("id_incons_det_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_nombre_(row, status);
	displayChange_field_cantidad_(row, status);
	displayChange_field_tipo_incon_(row, status);
	displayChange_field_arttrucado_(row, status);
	displayChange_field_observacion_(row, status);
	displayChange_field_bandera_(row, status);
	displayChange_field_articulo_(row, status);
	displayChange_field_inconsistencia_maestro_(row, status);
	displayChange_field_idcau_(row, status);
	displayChange_field_id_incons_det_(row, status);
}

function displayChange_field(field, row, status) {
	if ("nombre_" == field) {
		displayChange_field_nombre_(row, status);
	}
	if ("cantidad_" == field) {
		displayChange_field_cantidad_(row, status);
	}
	if ("tipo_incon_" == field) {
		displayChange_field_tipo_incon_(row, status);
	}
	if ("arttrucado_" == field) {
		displayChange_field_arttrucado_(row, status);
	}
	if ("observacion_" == field) {
		displayChange_field_observacion_(row, status);
	}
	if ("bandera_" == field) {
		displayChange_field_bandera_(row, status);
	}
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("inconsistencia_maestro_" == field) {
		displayChange_field_inconsistencia_maestro_(row, status);
	}
	if ("idcau_" == field) {
		displayChange_field_idcau_(row, status);
	}
	if ("id_incons_det_" == field) {
		displayChange_field_id_incons_det_(row, status);
	}
}

function displayChange_field_nombre_(row, status) {
}

function displayChange_field_cantidad_(row, status) {
}

function displayChange_field_tipo_incon_(row, status) {
}

function displayChange_field_arttrucado_(row, status) {
}

function displayChange_field_observacion_(row, status) {
}

function displayChange_field_bandera_(row, status) {
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_inconsistencia_maestro_(row, status) {
}

function displayChange_field_idcau_(row, status) {
}

function displayChange_field_id_incons_det_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_inconsistencias_detalles_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(37);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_inconsistencias_detalles')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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


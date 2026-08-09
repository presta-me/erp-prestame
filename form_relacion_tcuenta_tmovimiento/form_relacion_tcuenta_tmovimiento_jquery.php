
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
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["movimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_ser" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_af" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_ser" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_ser" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_af" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_af" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("movimiento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fuente_contable" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_inventario" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_id_onchange(this, iSeqRow) });
  $('#id_sc_field_movimiento' + iSeqRow).bind('blur', function() { sc_form_relacion_tcuenta_tmovimiento_movimiento_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_movimiento_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_relacion_tcuenta_tmovimiento_movimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_relacion_tcuenta_tmovimiento_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_relacion_tcuenta_tmovimiento_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_fuente_contable' + iSeqRow).bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_fuente_contable_onchange(this, iSeqRow) });
  $('#id_sc_field_mov_inventario' + iSeqRow).bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_mov_inventario_onchange(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_ser' + iSeqRow).bind('blur', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_ser_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_ser_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_ser_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_af' + iSeqRow).bind('blur', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_af_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_af_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_relacion_tcuenta_tmovimiento_detalle_af_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_relacion_tcuenta_tmovimiento_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_movimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_relacion_tcuenta_tmovimiento_validate_movimiento();
  scCssBlur(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_movimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_movimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_relacion_tcuenta_tmovimiento_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_fuente_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_mov_inventario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_relacion_tcuenta_tmovimiento_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_ser_onblur(oThis, iSeqRow) {
  do_ajax_form_relacion_tcuenta_tmovimiento_validate_detalle_ser();
  scCssBlur(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_ser_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_ser_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_af_onblur(oThis, iSeqRow) {
  do_ajax_form_relacion_tcuenta_tmovimiento_validate_detalle_af();
  scCssBlur(oThis);
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_af_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_relacion_tcuenta_tmovimiento_detalle_af_onfocus(oThis, iSeqRow) {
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
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("movimiento", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("detalle", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("detalle_ser", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("detalle_af", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_movimiento(row, status);
	displayChange_field_detalle(row, status);
	displayChange_field_detalle_ser(row, status);
	displayChange_field_detalle_af(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("movimiento" == field) {
		displayChange_field_movimiento(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
	if ("detalle_ser" == field) {
		displayChange_field_detalle_ser(row, status);
	}
	if ("detalle_af" == field) {
		displayChange_field_detalle_af(row, status);
	}
}

function displayChange_field_tipo_cuenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuenta");
	}
}

function displayChange_field_movimiento(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_movimiento__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_movimiento" + row).select2("destroy");
		}
		scJQSelect2Add(row, "movimiento");
	}
}

function displayChange_field_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_detalle_tcuenta_tmovimiento")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_detalle_tcuenta_tmovimiento")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_detalle_ser(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_detalle_servicio_tmovimiento")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_detalle_servicio_tmovimiento")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_detalle_af(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_detalle_activosfijos_tmovimiento")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_detalle_activosfijos_tmovimiento")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_tipo_cuenta("all", "on");
	displayChange_field_movimiento("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_relacion_tcuenta_tmovimiento_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(41);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_relacion_tcuenta_tmovimiento')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "tipo_cuenta" == specificField) {
    scJQSelect2Add_tipo_cuenta(seqRow);
  }
  if (null == specificField || "movimiento" == specificField) {
    scJQSelect2Add_movimiento(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_cuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuenta_obj" : "#id_sc_field_tipo_cuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cuenta_obj',
      dropdownCssClass: 'css_tipo_cuenta_obj',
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

function scJQSelect2Add_movimiento(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_movimiento_obj" : "#id_sc_field_movimiento" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_movimiento_obj',
      dropdownCssClass: 'css_movimiento_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuenta) { displayChange_field_tipo_cuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_movimiento) { displayChange_field_movimiento(iLine, "on"); } }, 150);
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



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
  scEventControl_data["id_salida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["orden_servicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detail" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_salida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_salida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["orden_servicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["orden_servicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detail" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detail" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("orden_servicio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sede" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro_stock" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_id_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_fecha_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_fecha_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_id_salida' + iSeqRow).bind('blur', function() { sc_form_solicitud_adicionales_id_salida_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_solicitud_adicionales_id_salida_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_solicitud_adicionales_id_salida_onfocus(this, iSeqRow) });
  $('#id_sc_field_orden_servicio' + iSeqRow).bind('blur', function() { sc_form_solicitud_adicionales_orden_servicio_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_solicitud_adicionales_orden_servicio_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_solicitud_adicionales_orden_servicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_sede_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_tipo_onchange(this, iSeqRow) });
  $('#id_sc_field_supervisor' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_supervisor_onchange(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_solicitud_adicionales_detalle_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_solicitud_adicionales_detalle_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_solicitud_adicionales_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_solicitud_adicionales_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_solicitud_adicionales_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_solicitud_adicionales_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_detail' + iSeqRow).bind('blur', function() { sc_form_solicitud_adicionales_detail_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_solicitud_adicionales_detail_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_solicitud_adicionales_detail_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro_stock' + iSeqRow).bind('change', function() { sc_form_solicitud_adicionales_subcentro_stock_onchange(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_solicitud_adicionales_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_id_salida_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitud_adicionales_validate_id_salida();
  scCssBlur(oThis);
}

function sc_form_solicitud_adicionales_id_salida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_id_salida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitud_adicionales_orden_servicio_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitud_adicionales_validate_orden_servicio();
  scCssBlur(oThis);
}

function sc_form_solicitud_adicionales_orden_servicio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_orden_servicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitud_adicionales_sede_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_supervisor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitud_adicionales_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_solicitud_adicionales_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitud_adicionales_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitud_adicionales_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_solicitud_adicionales_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_solicitud_adicionales_refresh_subcentro();
}

function sc_form_solicitud_adicionales_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitud_adicionales_detail_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitud_adicionales_validate_detail();
  scCssBlur(oThis);
}

function sc_form_solicitud_adicionales_detail_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitud_adicionales_detail_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitud_adicionales_subcentro_stock_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_salida", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("orden_servicio", "", status);
	displayChange_field("detalle", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("detail", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_salida(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_orden_servicio(row, status);
	displayChange_field_detalle(row, status);
	displayChange_field_detail(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_salida" == field) {
		displayChange_field_id_salida(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("orden_servicio" == field) {
		displayChange_field_orden_servicio(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
	if ("detail" == field) {
		displayChange_field_detail(row, status);
	}
}

function displayChange_field_id_salida(row, status) {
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

function displayChange_field_orden_servicio(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_orden_servicio__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_orden_servicio" + row).select2("destroy");
		}
		scJQSelect2Add(row, "orden_servicio");
	}
}

function displayChange_field_detalle(row, status) {
}

function displayChange_field_detail(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_solicitud_ad_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_solicitud_ad_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_orden_servicio("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_solicitud_adicionales_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(34);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_solicitud_adicionales')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "orden_servicio" == specificField) {
    scJQSelect2Add_orden_servicio(seqRow);
  }
  if (null == specificField || "sede" == specificField) {
    scJQSelect2Add_sede(seqRow);
  }
  if (null == specificField || "subcentro_stock" == specificField) {
    scJQSelect2Add_subcentro_stock(seqRow);
  }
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

function scJQSelect2Add_orden_servicio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_orden_servicio_obj" : "#id_sc_field_orden_servicio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_orden_servicio_obj',
      dropdownCssClass: 'css_orden_servicio_obj',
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

function scJQSelect2Add_sede(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sede_obj" : "#id_sc_field_sede" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sede_obj',
      dropdownCssClass: 'css_sede_obj',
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

function scJQSelect2Add_subcentro_stock(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro_stock_obj" : "#id_sc_field_subcentro_stock" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro_stock_obj',
      dropdownCssClass: 'css_subcentro_stock_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_orden_servicio) { displayChange_field_orden_servicio(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_sede) { displayChange_field_sede(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro_stock) { displayChange_field_subcentro_stock(iLine, "on"); } }, 150);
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


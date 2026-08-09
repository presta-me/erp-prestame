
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
  scEventControl_data["intro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_aplicacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aplicante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_inicio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_final" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias_acumulados" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias_solicitados" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias_dinero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["comentarios_aplicante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_aprobacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["comentarios_aprobador" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["intro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["intro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_aplicacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_aplicacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplicante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplicante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_inicio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_inicio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_final" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_final" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias_acumulados" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias_acumulados" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias_solicitados" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias_solicitados" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias_dinero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias_dinero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comentarios_aplicante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comentarios_aplicante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_aprobacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_aprobacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comentarios_aprobador" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comentarios_aprobador" + iSeqRow]["change"]) {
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
  $('#id_sc_field_intro' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_intro_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_rh_control_apruebavaca_1_intro_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_aplicacion' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_fecha_aplicacion_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_rh_control_apruebavaca_1_fecha_aplicacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplicante' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_aplicante_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_rh_control_apruebavaca_1_aplicante_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_inicio' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_fecha_inicio_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_rh_control_apruebavaca_1_fecha_inicio_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_final' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_fecha_final_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_rh_control_apruebavaca_1_fecha_final_onfocus(this, iSeqRow) });
  $('#id_sc_field_dias_acumulados' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_dias_acumulados_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_rh_control_apruebavaca_1_dias_acumulados_onfocus(this, iSeqRow) });
  $('#id_sc_field_dias_solicitados' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_dias_solicitados_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_rh_control_apruebavaca_1_dias_solicitados_onfocus(this, iSeqRow) });
  $('#id_sc_field_dias_dinero' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_dias_dinero_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_rh_control_apruebavaca_1_dias_dinero_onfocus(this, iSeqRow) });
  $('#id_sc_field_comentarios_aplicante' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_comentarios_aplicante_onblur(this, iSeqRow) })
                                                   .bind('focus', function() { sc_rh_control_apruebavaca_1_comentarios_aplicante_onfocus(this, iSeqRow) });
  $('#id_sc_field_comentarios_aprobador' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_comentarios_aprobador_onblur(this, iSeqRow) })
                                                   .bind('focus', function() { sc_rh_control_apruebavaca_1_comentarios_aprobador_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_aprobacion' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_fecha_aprobacion_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_rh_control_apruebavaca_1_fecha_aprobacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_aprobacion_hora' + iSeqRow).bind('blur', function() { sc_rh_control_apruebavaca_1_fecha_aprobacion_onblur(this, iSeqRow) })
                                                   .bind('focus', function() { sc_rh_control_apruebavaca_1_fecha_aprobacion_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_rh_control_apruebavaca_1_intro_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_intro();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_intro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_aplicacion_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_fecha_aplicacion();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_aplicacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_aplicante_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_aplicante();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_aplicante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_inicio_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_fecha_inicio();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_inicio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_final_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_fecha_final();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_final_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_dias_acumulados_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_dias_acumulados();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_dias_acumulados_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_dias_solicitados_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_dias_solicitados();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_dias_solicitados_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_dias_dinero_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_dias_dinero();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_dias_dinero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_comentarios_aplicante_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_comentarios_aplicante();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_comentarios_aplicante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_comentarios_aprobador_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_comentarios_aprobador();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_comentarios_aprobador_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_aprobacion_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_fecha_aprobacion();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_aprobacion_onblur(oThis, iSeqRow) {
  do_ajax_rh_control_apruebavaca_1_mob_validate_fecha_aprobacion();
  scCssBlur(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_aprobacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_rh_control_apruebavaca_1_fecha_aprobacion_onfocus(oThis, iSeqRow) {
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
	displayChange_field("intro", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("fecha_aplicacion", "", status);
	displayChange_field("aplicante", "", status);
	displayChange_field("fecha_inicio", "", status);
	displayChange_field("fecha_final", "", status);
	displayChange_field("dias_acumulados", "", status);
	displayChange_field("dias_solicitados", "", status);
	displayChange_field("dias_dinero", "", status);
	displayChange_field("comentarios_aplicante", "", status);
	displayChange_field("fecha_aprobacion", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("comentarios_aprobador", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_intro(row, status);
	displayChange_field_fecha_aplicacion(row, status);
	displayChange_field_aplicante(row, status);
	displayChange_field_fecha_inicio(row, status);
	displayChange_field_fecha_final(row, status);
	displayChange_field_dias_acumulados(row, status);
	displayChange_field_dias_solicitados(row, status);
	displayChange_field_dias_dinero(row, status);
	displayChange_field_comentarios_aplicante(row, status);
	displayChange_field_fecha_aprobacion(row, status);
	displayChange_field_comentarios_aprobador(row, status);
}

function displayChange_field(field, row, status) {
	if ("intro" == field) {
		displayChange_field_intro(row, status);
	}
	if ("fecha_aplicacion" == field) {
		displayChange_field_fecha_aplicacion(row, status);
	}
	if ("aplicante" == field) {
		displayChange_field_aplicante(row, status);
	}
	if ("fecha_inicio" == field) {
		displayChange_field_fecha_inicio(row, status);
	}
	if ("fecha_final" == field) {
		displayChange_field_fecha_final(row, status);
	}
	if ("dias_acumulados" == field) {
		displayChange_field_dias_acumulados(row, status);
	}
	if ("dias_solicitados" == field) {
		displayChange_field_dias_solicitados(row, status);
	}
	if ("dias_dinero" == field) {
		displayChange_field_dias_dinero(row, status);
	}
	if ("comentarios_aplicante" == field) {
		displayChange_field_comentarios_aplicante(row, status);
	}
	if ("fecha_aprobacion" == field) {
		displayChange_field_fecha_aprobacion(row, status);
	}
	if ("comentarios_aprobador" == field) {
		displayChange_field_comentarios_aprobador(row, status);
	}
}

function displayChange_field_intro(row, status) {
}

function displayChange_field_fecha_aplicacion(row, status) {
}

function displayChange_field_aplicante(row, status) {
}

function displayChange_field_fecha_inicio(row, status) {
}

function displayChange_field_fecha_final(row, status) {
}

function displayChange_field_dias_acumulados(row, status) {
}

function displayChange_field_dias_solicitados(row, status) {
}

function displayChange_field_dias_dinero(row, status) {
}

function displayChange_field_comentarios_aplicante(row, status) {
}

function displayChange_field_fecha_aprobacion(row, status) {
}

function displayChange_field_comentarios_aprobador(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_rh_control_apruebavaca_1_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(36);
		}
	}
}
                var scJQHtmlEditorData = (function() {
                    var data = {};
                    function scJQHtmlEditorData(a, b) {
                        if (a) {
                            if (typeof(a) === typeof({})) {
                                for (var d in a) {
                                    if (a.hasOwnProperty(d)) {
                                        data[d] = a[d];
                                    }
                                }
                            } else if ((typeof(a) === typeof('')) || (typeof(a) === typeof(1))) {
                                if (b) {
                                    data[a] = b;
                                } else {
                                    if (typeof(a) === typeof('')) {
                                        var v = data;
                                        a = a.split('.');
                                        a.forEach(function (r) {
                                            v = v[r];
                                        });
                                        return v;
                                    }
                                    return data[a];
                                }
                            }
                        }
                        return data;
                    }
                    return scJQHtmlEditorData;
                }());
 function scJQHtmlEditorAdd(iSeqRow) {
<?php
$sLangTest = '';
if(is_file('../_lib/lang/arr_langs_tinymce.php'))
{
    include('../_lib/lang/arr_langs_tinymce.php');
    if(isset($Nm_arr_lang_tinymce[ $this->Ini->str_lang ]))
    {
        $sLangTest = $Nm_arr_lang_tinymce[ $this->Ini->str_lang ];
    }
}
if(empty($sLangTest))
{
    $sLangTest = 'en_GB';
}
?>
 tinyMCE.init(scJQHtmlEditorData({
  mode: "textareas",
  theme: "modern",
  browser_spellcheck : true,
<?php
if ('novo' != $this->nmgp_opcao && isset($this->nmgp_cmp_readonly['comentarios_aprobador']) && $this->nmgp_cmp_readonly['comentarios_aprobador'] == 'on')
{
    unset($this->nmgp_cmp_readonly['comentarios_aprobador']);
?>
   readonly: "true",
<?php
}
?>
  relative_urls : false,
  remove_script_host : false,
  convert_urls  : true,
  language : '<?php echo $sLangTest; ?>',
  plugins : 'advlist,autolink,link,image,lists,charmap,print,preview,hr,anchor,pagebreak,searchreplace,wordcount,visualblocks,visualchars,code,fullscreen,insertdatetime,media,nonbreaking,table,directionality,emoticons,template,textcolor,paste,textcolor,colorpicker,textpattern,contextmenu',
  toolbar1: "newdocument,fullpage,separator,bold,italic,underline,strikethrough,separator,alignleft,aligncenter,alignright,alignjustify,separator,styleselect,fontsizeselect",
  statusbar : false,
  menubar : false,
  toolbar_items_size: 'small',
  content_style: ".mce-container-body {text-align: center !important}",
  editor_selector: "mceEditor_comentarios_aprobador" + iSeqRow,
  setup: function(ed) {
    ed.on("init", function (e) {
      if ($('textarea[name="comentarios_aprobador' + iSeqRow + '"]').prop('disabled') == true) {
        ed.setMode("readonly");
      }
    });
  }
 }));
} // scJQHtmlEditorAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQHtmlEditorAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd


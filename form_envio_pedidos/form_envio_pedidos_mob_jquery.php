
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
  scEventControl_data["fecha_envio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_envio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["transportadora" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["guia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_cajas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sede_destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idsoltraslado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_envio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_envio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_envio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_envio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["transportadora" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["transportadora" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["guia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["guia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_cajas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_cajas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sede_destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sede_destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idsoltraslado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idsoltraslado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idsoltraslado" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["sede_destino" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_envio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("transportadora" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_envio" + iSeq == fieldName) {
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
  $('#id_sc_field_fecha_envio' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_fecha_envio_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_envio_pedidos_fecha_envio_onfocus(this, iSeqRow) });
  $('#id_sc_field_transportadora' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_transportadora_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_envio_pedidos_transportadora_onfocus(this, iSeqRow) });
  $('#id_sc_field_guia' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_guia_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_envio_pedidos_guia_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_cajas' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_num_cajas_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_envio_pedidos_num_cajas_onfocus(this, iSeqRow) });
  $('#id_sc_field_idsoltraslado' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_idsoltraslado_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_envio_pedidos_idsoltraslado_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_envio' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_tipo_envio_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_envio_pedidos_tipo_envio_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_envio_pedidos_tipo_envio_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede_destino' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_sede_destino_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_envio_pedidos_sede_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_envio_pedidos_proveedor_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_envio_pedidos_proveedor_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_envio_pedidos_fecha_envio_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_fecha_envio();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_fecha_envio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_transportadora_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_transportadora();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_transportadora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_guia_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_guia();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_guia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_num_cajas_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_num_cajas();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_num_cajas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_idsoltraslado_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_idsoltraslado();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_idsoltraslado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_tipo_envio_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_tipo_envio();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_tipo_envio_onchange(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_event_tipo_envio_onchange();
}

function sc_form_envio_pedidos_tipo_envio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_sede_destino_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_sede_destino();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_sede_destino_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_envio_pedidos_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_envio_pedidos_mob_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_envio_pedidos_proveedor_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha_envio", "", status);
	displayChange_field("tipo_envio", "", status);
	displayChange_field("transportadora", "", status);
	displayChange_field("guia", "", status);
	displayChange_field("num_cajas", "", status);
	displayChange_field("sede_destino", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("idsoltraslado", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_envio(row, status);
	displayChange_field_tipo_envio(row, status);
	displayChange_field_transportadora(row, status);
	displayChange_field_guia(row, status);
	displayChange_field_num_cajas(row, status);
	displayChange_field_sede_destino(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_idsoltraslado(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_envio" == field) {
		displayChange_field_fecha_envio(row, status);
	}
	if ("tipo_envio" == field) {
		displayChange_field_tipo_envio(row, status);
	}
	if ("transportadora" == field) {
		displayChange_field_transportadora(row, status);
	}
	if ("guia" == field) {
		displayChange_field_guia(row, status);
	}
	if ("num_cajas" == field) {
		displayChange_field_num_cajas(row, status);
	}
	if ("sede_destino" == field) {
		displayChange_field_sede_destino(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("idsoltraslado" == field) {
		displayChange_field_idsoltraslado(row, status);
	}
}

function displayChange_field_fecha_envio(row, status) {
}

function displayChange_field_tipo_envio(row, status) {
}

function displayChange_field_transportadora(row, status) {
}

function displayChange_field_guia(row, status) {
}

function displayChange_field_num_cajas(row, status) {
}

function displayChange_field_sede_destino(row, status) {
}

function displayChange_field_proveedor(row, status) {
}

function displayChange_field_idsoltraslado(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_envio_pedidos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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
      setTimeout(function() { do_ajax_form_envio_pedidos_mob_validate_fecha_envio(iSeqRow); }, 200);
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd


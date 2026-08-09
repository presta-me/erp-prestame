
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
  scEventControl_data["server_config" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["smpt_server" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["smtp_user" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["smtp_password" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["email_account" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["smtp_port" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["server_config" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["server_config" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["smpt_server" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["smpt_server" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["smtp_user" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["smtp_user" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["smtp_password" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["smtp_password" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["email_account" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["email_account" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["smtp_port" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["smtp_port" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("server_config" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("server_config" + iSeq == fieldName) {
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
  $('#id_sc_field_server_config' + iSeqRow).bind('blur', function() { sc_control_configurar_smtp_server_server_config_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_configurar_smtp_server_server_config_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_configurar_smtp_server_server_config_onfocus(this, iSeqRow) });
  $('#id_sc_field_smpt_server' + iSeqRow).bind('blur', function() { sc_control_configurar_smtp_server_smpt_server_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_control_configurar_smtp_server_smpt_server_onfocus(this, iSeqRow) });
  $('#id_sc_field_smtp_user' + iSeqRow).bind('blur', function() { sc_control_configurar_smtp_server_smtp_user_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_configurar_smtp_server_smtp_user_onfocus(this, iSeqRow) });
  $('#id_sc_field_smtp_password' + iSeqRow).bind('blur', function() { sc_control_configurar_smtp_server_smtp_password_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_configurar_smtp_server_smtp_password_onfocus(this, iSeqRow) });
  $('#id_sc_field_email_account' + iSeqRow).bind('blur', function() { sc_control_configurar_smtp_server_email_account_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_configurar_smtp_server_email_account_onfocus(this, iSeqRow) });
  $('#id_sc_field_smtp_port' + iSeqRow).bind('blur', function() { sc_control_configurar_smtp_server_smtp_port_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_configurar_smtp_server_smtp_port_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_configurar_smtp_server_server_config_onblur(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_validate_server_config();
  scCssBlur(oThis);
}

function sc_control_configurar_smtp_server_server_config_onchange(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_event_server_config_onchange();
}

function sc_control_configurar_smtp_server_server_config_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_configurar_smtp_server_smpt_server_onblur(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_validate_smpt_server();
  scCssBlur(oThis);
}

function sc_control_configurar_smtp_server_smpt_server_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_configurar_smtp_server_smtp_user_onblur(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_validate_smtp_user();
  scCssBlur(oThis);
}

function sc_control_configurar_smtp_server_smtp_user_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_configurar_smtp_server_smtp_password_onblur(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_validate_smtp_password();
  scCssBlur(oThis);
}

function sc_control_configurar_smtp_server_smtp_password_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_configurar_smtp_server_email_account_onblur(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_validate_email_account();
  scCssBlur(oThis);
}

function sc_control_configurar_smtp_server_email_account_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_configurar_smtp_server_smtp_port_onblur(oThis, iSeqRow) {
  do_ajax_control_configurar_smtp_server_mob_validate_smtp_port();
  scCssBlur(oThis);
}

function sc_control_configurar_smtp_server_smtp_port_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("server_config", "", status);
	displayChange_field("smpt_server", "", status);
	displayChange_field("smtp_user", "", status);
	displayChange_field("smtp_password", "", status);
	displayChange_field("email_account", "", status);
	displayChange_field("smtp_port", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_server_config(row, status);
	displayChange_field_smpt_server(row, status);
	displayChange_field_smtp_user(row, status);
	displayChange_field_smtp_password(row, status);
	displayChange_field_email_account(row, status);
	displayChange_field_smtp_port(row, status);
}

function displayChange_field(field, row, status) {
	if ("server_config" == field) {
		displayChange_field_server_config(row, status);
	}
	if ("smpt_server" == field) {
		displayChange_field_smpt_server(row, status);
	}
	if ("smtp_user" == field) {
		displayChange_field_smtp_user(row, status);
	}
	if ("smtp_password" == field) {
		displayChange_field_smtp_password(row, status);
	}
	if ("email_account" == field) {
		displayChange_field_email_account(row, status);
	}
	if ("smtp_port" == field) {
		displayChange_field_smtp_port(row, status);
	}
}

function displayChange_field_server_config(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_server_config__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_server_config" + row).select2("destroy");
		}
		scJQSelect2Add(row, "server_config");
	}
}

function displayChange_field_smpt_server(row, status) {
}

function displayChange_field_smtp_user(row, status) {
}

function displayChange_field_smtp_password(row, status) {
}

function displayChange_field_email_account(row, status) {
}

function displayChange_field_smtp_port(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_server_config("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_configurar_smtp_server_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(42);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "server_config" == specificField) {
    scJQSelect2Add_server_config(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_server_config(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_server_config_obj" : "#id_sc_field_server_config" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_server_config_obj',
      dropdownCssClass: 'css_server_config_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_server_config) { displayChange_field_server_config(iLine, "on"); } }, 150);
} // scJQElementsAdd


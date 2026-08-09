
 <form name="form_ajax_redir_1" method="post" style="display: none">
  <input type="hidden" name="nmgp_parms">
  <input type="hidden" name="nmgp_outra_jan">
  <input type="hidden" name="script_case_session" value="<?php echo session_id() ?>">
 </form>
 <form name="form_ajax_redir_2" method="post" style="display: none">
  <input type="hidden" name="nmgp_parms">
  <input type="hidden" name="nmgp_url_saida">
  <input type="hidden" name="script_case_init">
  <input type="hidden" name="script_case_session" value="<?php echo session_id() ?>">
 </form>

 <SCRIPT>
<?php
sajax_show_javascript();
?>

  function scCenterElement(oElem)
  {
    var $oElem    = $(oElem),
        $oWindow  = $(this),
        iElemTop  = Math.round(($oWindow.height() - $oElem.height()) / 2),
        iElemLeft = Math.round(($oWindow.width()  - $oElem.width())  / 2);

    $oElem.offset({top: iElemTop, left: iElemLeft});
  } // scCenterElement

  function scAjaxHideAutocomp(sFrameId)
  {
    if (document.getElementById("id_ac_frame_" + sFrameId))
    {
      document.getElementById("id_ac_frame_" + sFrameId).style.display = "none";
    }
  } // scAjaxHideAutocomp

  function scAjaxShowAutocomp(sFrameId)
  {
    if (document.getElementById("id_ac_frame_" + sFrameId))
    {
      document.getElementById("id_ac_frame_" + sFrameId).style.display = "";
      document.getElementById("id_ac_" + sFrameId).focus();
    }
  } // scAjaxShowAutocomp

  function scAjaxHideDebug()
  {
    if (document.getElementById("id_debug_window"))
    {
      document.getElementById("id_debug_window").style.display = "none";
      document.getElementById("id_debug_text").innerHTML = "";
    }
  } // scAjaxHideDebug

  function scAjaxShowDebug(oTemp)
  {
    if (!document.getElementById("id_debug_window"))
    {
      return;
    }
    if (oTemp && oTemp != null)
    {
        oResp = oTemp;
    }
    if (oResp["htmOutput"] && "" != oResp["htmOutput"])
    {
      document.getElementById("id_debug_window").style.display = "";
      document.getElementById("id_debug_text").innerHTML = scAjaxFormatDebug(oResp["htmOutput"]) + document.getElementById("id_debug_text").innerHTML;
      scCenterElement(document.getElementById("id_debug_window"));
    }
  } // scAjaxShowDebug

  function scAjaxFormatDebug(sDebugMsg)
  {
    return "<table class=\"scFormMessageTable\" style=\"margin: 1px; width: 100%\"><tr><td class=\"scFormMessageMessage\">" + scAjaxSpecCharParser(sDebugMsg) + "</td></tr></table>";
  } // scAjaxFormatDebug

  function scAjaxHideErrorDisplay_default(sErrorId, bForce)
  {
    if (document.getElementById("id_error_display_" + sErrorId + "_frame"))
    {
        document.getElementById("id_error_display_" + sErrorId + "_frame").style.display = "none";
        document.getElementById("id_error_display_" + sErrorId + "_text").innerHTML = "";
        if (null == bForce)
        {
            bForce = true;
        }
        if (bForce)
        {
            var $oField = $('#id_sc_field_' + sErrorId);
            if (0 < $oField.length)
            {
                scAjax_removeFieldErrorStyle($oField);
            }
        }
    }
    if (document.getElementById("id_error_display_fixed"))
    {
        document.getElementById("id_error_display_fixed").style.display = "none";
    }
  } // scAjaxHideErrorDisplay_default

  function scAjaxShowErrorDisplay_default(sErrorId, sErrorMsg)
  {
    if (oResp && oResp['redirExitInfo'])
    {
      sErrorMsg += "<br /><input type=\"button\" onClick=\"window.location='" + oResp['redirExitInfo']['action'] + "'\" value=\"Ok\">";
    }
    sErrorMsg = scAjaxErrorSql(sErrorMsg);
    if (document.getElementById("id_error_display_" + sErrorId + "_frame"))
    {
      document.getElementById("id_error_display_" + sErrorId + "_frame").style.display = "";
      document.getElementById("id_error_display_" + sErrorId + "_text").innerHTML = sErrorMsg;
      if ("table" == sErrorId)
      {
        scCenterElement(document.getElementById("id_error_display_" + sErrorId + "_frame"));
      }
      var $oField = $('#id_sc_field_' + sErrorId);
      if (0 < $oField.length)
      {
        scAjax_applyFieldErrorStyle($oField);
      }
    }
    if (ajax_error_list && ajax_error_list[sErrorId] && ajax_error_list[sErrorId]["timeout"] && 0 < ajax_error_list[sErrorId]["timeout"])
    {
      setTimeout("scAjaxHideErrorDisplay('" + sErrorId + "', false)", ajax_error_list[sErrorId]["timeout"] * 1000);
    }
  } // scAjaxShowErrorDisplay_default

  var iErrorSqlId = 1;

  function scAjaxErrorSql(sErrorMsg)
  {
    var iTmpPos = sErrorMsg.indexOf("{SC_DB_ERROR_INI}"),
        sTmpId;
    while (-1 < iTmpPos)
    {
      sTmpId    = "sc_id_error_sql_" + iErrorSqlId;
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "<br /><span style=\"text-decoration: underline\" onClick=\"$('#" + sTmpId + "').show(); scCenterElement(document.getElementById('" + sTmpId + "'))\">" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_MID}");
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "</span><table class=\"scFormErrorTable\" id=\"" + sTmpId + "\" style=\"display: none; position: absolute\"><tr><td>" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_CLS}");
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "<br /><br /><span onClick=\"$('#" + sTmpId + "').hide()\">" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_END}");
      sErrorMsg = sErrorMsg.substr(0, iTmpPos) + "</span></td></tr></table>" + sErrorMsg.substr(iTmpPos + 17);
      iTmpPos   = sErrorMsg.indexOf("{SC_DB_ERROR_INI}");
      iErrorSqlId++;
    }
    return sErrorMsg;
  } // scAjaxErrorSql

  function scAjaxHideMessage_default()
  {
    if (document.getElementById("id_message_display_frame"))
    {
      document.getElementById("id_message_display_frame").style.display = "none";
      document.getElementById("id_message_display_text").innerHTML = "";
    }
  } // scAjaxHideMessage

  function scAjaxShowMessage_default()
  {
    if (!oResp["msgDisplay"] || !oResp["msgDisplay"]["msgText"])
    {
      return;
    }
    _scAjaxShowMessage_default({title: scMsgDefTitle, message: oResp["msgDisplay"]["msgText"], isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: false, toastPos: ""});
  } // scAjaxShowMessage

  var scMsgDefClose = "";

  function _scAjaxShowMessage_default(params) {
	var sTitle = params["title"],
		sMessage = params["message"],
		bModal = params["isModal"],
		iTimeout = params["timeout"],
		bButton = params["showButton"],
		sButton = params["buttonLabel"],
		iTop = params["topPos"],
		iLeft = params["leftPos"],
		iWidth = params["width"],
		iHeight = params["height"],
		sRedir = params["redirUrl"],
		sTarget = params["redirTarget"],
		sParam = params["redirParam"],
		bClose = params["showClose"],
		bBodyIcon = params["showBodyIcon"],
		bToast = params["isToast"],
		sToastPos = params["toastPos"];
    if ("" == sMessage) {
      if (bModal) {
        scMsgDefClick = "close_modal";
      }
      else {
        scMsgDefClick = "close";
      }
      _scAjaxMessageBtnClick();
      document.getElementById("id_message_display_title").innerHTML = scMsgDefTitle;
      document.getElementById("id_message_display_text").innerHTML = "";
      document.getElementById("id_message_display_buttone").value = scMsgDefButton;
      document.getElementById("id_message_display_buttond").style.display = "none";
    }
    else {
      document.getElementById("id_message_display_title").innerHTML = scAjaxSpecCharParser(sTitle);
      document.getElementById("id_message_display_text").innerHTML = scAjaxSpecCharParser(sMessage);
      document.getElementById("id_message_display_buttone").value = sButton;
      document.getElementById("id_message_display_buttond").style.display = bButton ? "" : "none";
      document.getElementById("id_message_display_buttond").style.display = bButton ? "" : "none";
      document.getElementById("id_message_display_title_line").style.display = (bClose || "" != sTitle) ? "" : "none";
      document.getElementById("id_message_display_close_icon").style.display = bClose ? "" : "none";
      if (document.getElementById("id_message_display_body_icon")) {
        document.getElementById("id_message_display_body_icon").style.display = bBodyIcon ? "" : "none";
      }
      $("#id_message_display_content").css('width', (0 < iWidth ? iWidth + 'px' : ''));
      $("#id_message_display_content").css('height', (0 < iHeight ? iHeight + 'px' : ''));
      if (bModal) {
        iWidth = iWidth || 250;
        iHeight = iHeight || 200;
        scMsgDefClose = "close_modal";
        tb_show('', '#TB_inline?height=' + (iHeight + 6) + '&width=' + (iWidth + 4) + '&inlineId=id_message_display_frame&modal=true', '');
        if (bButton) {
          if ("" != sRedir && "" != sTarget) {
            scMsgDefClick = "redir2_modal";
            document.form_ajax_redir_2.action = sRedir;
            document.form_ajax_redir_2.target = sTarget;
            document.form_ajax_redir_2.nmgp_parms.value = sParam;
            document.form_ajax_redir_2.script_case_init.value = scMsgDefScInit;
          }
          else if ("" != sRedir && "" == sTarget) {
            scMsgDefClick = "redir1";
            document.form_ajax_redir_1.action = sRedir;
            document.form_ajax_redir_1.nmgp_parms.value = sParam;
          }
          else {
            scMsgDefClick = "close_modal";
          }
        }
        else if (null != iTimeout && 0 < iTimeout) {
          scMsgDefClick = "close_modal";
          setTimeout("_scAjaxMessageBtnClick()", iTimeout * 1000);
        }
      }
      else
      {
        scMsgDefClose = "close";
        $("#id_message_display_frame").css('top', (0 < iTop ? iTop + 'px' : ''));
        $("#id_message_display_frame").css('left', (0 < iLeft ? iLeft + 'px' : ''));
        document.getElementById("id_message_display_frame").style.display = "";
        if (0 == iTop && 0 == iLeft) {
          scCenterElement(document.getElementById("id_message_display_frame"));
        }
        if (bButton) {
          if ("" != sRedir && "" != sTarget) {
            scMsgDefClick = "redir2";
            document.form_ajax_redir_2.action = sRedir;
            document.form_ajax_redir_2.target = sTarget;
            document.form_ajax_redir_2.nmgp_parms.value = sParam;
            document.form_ajax_redir_2.script_case_init.value = scMsgDefScInit;
          }
          else if ("" != sRedir && "" == sTarget) {
            scMsgDefClick = "redir1";
            document.form_ajax_redir_1.action = sRedir;
            document.form_ajax_redir_1.nmgp_parms.value = sParam;
          }
          else {
            scMsgDefClick = "close";
          }
        }
        else if (null != iTimeout && 0 < iTimeout) {
          scMsgDefClick = "close";
          setTimeout("_scAjaxMessageBtnClick()", iTimeout * 1000);
        }
      }
    }
  } // _scAjaxShowMessage_default

  function _scAjaxMessageBtnClose() {
    switch (scMsgDefClose) {
      case "close":
        document.getElementById("id_message_display_frame").style.display = "none";
        break;
      case "close_modal":
        tb_remove();
        break;
    }
  } // _scAjaxMessageBtnClick

  function _scAjaxMessageBtnClick() {
    switch (scMsgDefClick) {
      case "close":
        document.getElementById("id_message_display_frame").style.display = "none";
        break;
      case "close_modal":
        tb_remove();
        break;
      case "dismiss":
        scAjaxHideMessage();
        break;
      case "redir1":
        document.form_ajax_redir_1.submit();
        break;
      case "redir2":
        document.form_ajax_redir_2.submit();
        document.getElementById("id_message_display_frame").style.display = "none";
        break;
      case "redir2_modal":
        document.form_ajax_redir_2.submit();
        tb_remove();
        break;
    }
  } // _scAjaxMessageBtnClick

  function scAjaxHasError()
  {
    if (!oResp["result"])
    {
      return false;
    }
    return "ERROR" == oResp["result"];
  } // scAjaxHasError

  function scAjaxIsOk()
  {
    if (!oResp["result"])
    {
      return false;
    }
    return "OK" == oResp["result"] || "SET" == oResp["result"];
  } // scAjaxIsOk

  function scAjaxIsSet()
  {
    if (!oResp["result"])
    {
      return false;
    }
    return "SET" == oResp["result"];
  } // scAjaxIsSet

  function scAjaxCalendarReload()
  {
    if (oResp["calendarReload"] && "OK" == oResp["calendarReload"])
    {
      self.parent.calendar_reload();
      self.parent.tb_remove();
    }
  } // scCalendarReload

  function scAjaxUpdateErrors(sType)
  {
    ajax_error_geral = "";
    oFieldErrors     = {};
    if (oResp["errList"])
    {
      for (iFieldErrors = 0; iFieldErrors < oResp["errList"].length; iFieldErrors++)
      {
        sTestField = oResp["errList"][iFieldErrors]["fldName"];
        if ("geral_gs_form_concepto_laboral_mob" == sTestField)
        {
          if (ajax_error_geral != '') { ajax_error_geral += '<br>';}
          ajax_error_geral += scAjaxSpecCharParser(oResp["errList"][iFieldErrors]["msgText"]);
        }
        else
        {
          if (scFocusFirstErrorField && '' == scFocusFirstErrorName)
          {
            scFocusFirstErrorName = sTestField;
          }
          if (oResp["errList"][iFieldErrors]["numLinha"])
          {
            sTestField += oResp["errList"][iFieldErrors]["numLinha"];
          }
          if (!oFieldErrors[sTestField])
          {
            oFieldErrors[sTestField] = new Array();
          }
          oFieldErrors[sTestField][oFieldErrors[sTestField].length] = scAjaxSpecCharParser(oResp["errList"][iFieldErrors]["msgText"]);
        }
      }
    }
    for (iUpdateErrors = 0; iUpdateErrors < ajax_field_list.length; iUpdateErrors++)
    {
      sTestField = ajax_field_list[iUpdateErrors];
      if (oFieldErrors[sTestField])
      {
        ajax_error_list[sTestField][sType] = oFieldErrors[sTestField];
      }
    }
  } // scAjaxUpdateErrors

  function scAjaxUpdateFieldErrors(sField, sType)
  {
    aFieldErrors = new Array();
    if (oResp["errList"])
    {
      iErrorPos  = 0;
      for (iFieldErrors = 0; iFieldErrors < oResp["errList"].length; iFieldErrors++)
      {
        sTestField = oResp["errList"][iFieldErrors]["fldName"];
        if (oResp["errList"][iFieldErrors]["numLinha"])
        {
          sTestField += oResp["errList"][iFieldErrors]["numLinha"];
        }
        if (sField == sTestField)
        {
          aFieldErrors[iErrorPos] = scAjaxSpecCharParser(oResp["errList"][iFieldErrors]["msgText"]);
          iErrorPos++;
        }
      }
    }
        if (ajax_error_list[sField])
        {
        ajax_error_list[sField][sType] = aFieldErrors;
        }
  } // scAjaxUpdateFieldErrors

  function scAjaxListErrors(bLabel)
  {
    bFirst        = false;
    sAppErrorText = "";
    if ("" != ajax_error_geral)
    {
      bFirst         = true;
      sAppErrorText += ajax_error_geral;
    }
    for (iFieldList = 0; iFieldList < ajax_field_list.length; iFieldList++)
    {
      sFieldError = scAjaxListFieldErrors(ajax_field_list[iFieldList], bLabel);
      if ("" != sFieldError)
      {
        if (bFirst)
        {
          bFirst         = false
          sAppErrorText += "<hr size=\"1\" width=\"80%\" />";
        }
        sAppErrorText += sFieldError;
      }
    }
    return sAppErrorText;
  } // scAjaxListErrors

  function scAjaxListFieldErrors(sField, bLabel)
  {
    sErrorText = "";
    for (iErrorType = 0; iErrorType < ajax_error_type.length; iErrorType++)
    {
      if (ajax_error_list[sField])
      {
        for (iListErrors = 0; iListErrors < ajax_error_list[sField][ajax_error_type[iErrorType]].length; iListErrors++)
        {
          if (bLabel)
          {
            sErrorText += ajax_error_list[sField]["label"] + ": ";
          }
          sErrorText += ajax_error_list[sField][ajax_error_type[iErrorType]][iListErrors] + "<br />";
        }
      }
    }
    return sErrorText;
  } // scAjaxListFieldErrors

	function scAjaxClearErrors() {
		var fieldName;

		for (fieldName in ajax_error_list) {
            if (null != ajax_error_list[fieldName]) {
                ajax_error_list[fieldName]["valid"] = new Array();
                ajax_error_list[fieldName]["onblur"] = new Array();
                ajax_error_list[fieldName]["onchange"] = new Array();
                ajax_error_list[fieldName]["onclick"] = new Array();
                ajax_error_list[fieldName]["onfocus"] = new Array();
            }
		}
	} // scAjaxClearErrors

  function scAjaxSetVariables()
  {
    if (!oResp["varList"])
    {
      return true;
    }
    for (var iVarFields = 0; iVarFields < oResp["varList"].length; iVarFields++)
    {
      var sVarName  = oResp["varList"][iVarFields]["index"];
      var sVarValue = oResp["varList"][iVarFields]["value"];
	  eval(sVarName + " = \"" + sVarValue + "\";");
	}
  } // scAjaxSetVariables

  function scAjaxSetFields()
  {
    if (!oResp["fldList"])
    {
      return true;
    }
    for (iSetFields = 0; iSetFields < oResp["fldList"].length; iSetFields++)
    {
      var sFieldName = oResp["fldList"][iSetFields]["fldName"];
      var sFieldType = oResp["fldList"][iSetFields]["fldType"];

      if ("selectdd" == sFieldType)
      {
        var bSelectDD = true;
        sFieldType = "select";
      }
      else
      {
        var bSelectDD = false;
      }
      if ("select2_ac" == sFieldType)
      {
        var bSelect2AC = true;
        sFieldType = "select";
      }
      else
      {
        var bSelect2AC = false;
      }
      if (oResp["fldList"][iSetFields]["valList"])
      {
        var oFieldValues = oResp["fldList"][iSetFields]["valList"];
        if (0 == oFieldValues.length)
        {
          oFieldValues = null;
        }
      }
      else
      {
        var oFieldValues = null;
      }
      if (oResp["fldList"][iSetFields]["optList"])
      {
        var oFieldOptions = oResp["fldList"][iSetFields]["optList"];
      }
      else
      {
        var oFieldOptions = null;
      }
/*
      if ("_autocomp" == sFieldName.substr(sFieldName.length - 9) &&
          iSetFields > 0 &&
          sFieldName.substr(0, sFieldName.length - 9) == oResp["fldList"][iSetFields - 1]["fldName"] &&
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)) &&
          oFieldValues[0]['value'])
      {
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)).innerHTML = oFieldValues[0]['value'];
      }
*/

      if ("corhtml" == sFieldType)
      {
        sFieldType = 'text';

        /*sCor = (oFieldValues[0]['value']) ? oFieldValues[0]['value'] : "";
        setaCorPaleta(sFieldName, sCor);*/
      }

      if ("_autocomp" == sFieldName.substr(sFieldName.length - 9) &&
          iSetFields > 0 &&
          sFieldName.substr(0, sFieldName.length - 9) == oResp["fldList"][iSetFields - 1]["fldName"] &&
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)))
      {
          sLabel_auto_Comp = (oFieldValues[0]['value']) ? oFieldValues[0]['value'] : "";
          document.getElementById("div_ac_lab_" + sFieldName.substr(0, sFieldName.length - 9)).innerHTML = sLabel_auto_Comp;
      }


      if (oResp["fldList"][iSetFields]["colNum"])
      {
        var iColNum = oResp["fldList"][iSetFields]["colNum"];
      }
      else
      {
        var iColNum = 1;
      }
      if (oResp["fldList"][iSetFields]["row"])
      {
        var iRow = oResp["fldList"][iSetFields]["row"];
		var thisRow = oResp["fldList"][iSetFields]["row"];
      }
      else
      {
        var iRow = 1;
		var thisRow = "";
      }
      if (oResp["fldList"][iSetFields]["htmComp"])
      {
        var sHtmComp = oResp["fldList"][iSetFields]["htmComp"];
        sHtmComp     = sHtmComp.replace(/__AD__/gi, '"');
        sHtmComp     = sHtmComp.replace(/__AS__/gi, "'");
      }
      else
      {
        var sHtmComp = null;
      }
      if (oResp["fldList"][iSetFields]["imgFile"])
      {
        var sImgFile = oResp["fldList"][iSetFields]["imgFile"];
      }
      else
      {
        var sImgFile = "";
      }
      if (oResp["fldList"][iSetFields]["imgOrig"])
      {
        var sImgOrig = oResp["fldList"][iSetFields]["imgOrig"];
      }
      else
      {
        var sImgOrig = "";
      }
      if (oResp["fldList"][iSetFields]["keepImg"])
      {
        var sKeepImg = oResp["fldList"][iSetFields]["keepImg"];
      }
      else
      {
        var sKeepImg = "N";
      }
      if (oResp["fldList"][iSetFields]["hideName"])
      {
        var sHideName = oResp["fldList"][iSetFields]["hideName"];
      }
      else
      {
        var sHideName = "N";
      }
      if (oResp["fldList"][iSetFields]["imgLink"])
      {
        var sImgLink = oResp["fldList"][iSetFields]["imgLink"];
      }
      else
      {
        var sImgLink = null;
      }
      if (oResp["fldList"][iSetFields]["docLink"])
      {
        var sDocLink = oResp["fldList"][iSetFields]["docLink"];
      }
      else
      {
        var sDocLink = "";
      }
      if (oResp["fldList"][iSetFields]["docIcon"])
      {
        var sDocIcon = oResp["fldList"][iSetFields]["docIcon"];
      }
      else
      {
        var sDocIcon = "";
      }

      if (oResp["fldList"][iSetFields]["docReadonly"])
      {
        var sDocReadonly = oResp["fldList"][iSetFields]["docReadonly"];
      }
      else
      {
        var sDocReadonly = "";
      }

      if (oResp["fldList"][iSetFields]["optComp"])
      {
        var sOptComp = oResp["fldList"][iSetFields]["optComp"];
      }
      else
      {
        var sOptComp = "";
      }
      if (oResp["fldList"][iSetFields]["optClass"])
      {
        var sOptClass = oResp["fldList"][iSetFields]["optClass"];
      }
      else
      {
        var sOptClass = "";
      }
      if (oResp["fldList"][iSetFields]["optMulti"])
      {
        var sOptMulti = oResp["fldList"][iSetFields]["optMulti"];
      }
      else
      {
        var sOptMulti = "";
      }
      if (oResp["fldList"][iSetFields]["imgHtml"])
      {
        var sImgHtml = oResp["fldList"][iSetFields]["imgHtml"];
      }
      else
      {
        var sImgHtml = "";
      }
      if (oResp["fldList"][iSetFields]["mulHtml"])
      {
        var sMULHtml = oResp["fldList"][iSetFields]["mulHtml"];
      }
      else
      {
        var sMULHtml = "";
      }
      if (oResp["fldList"][iSetFields]["updInnerHtml"])
      {
        var sInnerHtml = scAjaxSpecCharParser(oResp["fldList"][iSetFields]["updInnerHtml"]);
      }
      else
      {
        var sInnerHtml = null;
      }
      if (oResp["fldList"][iSetFields]["lookupCons"])
      {
        var sLookupCons = scAjaxSpecCharParser(oResp["fldList"][iSetFields]["lookupCons"]);
      }
      else
      {
        var sLookupCons = "";
      }
      if (oResp["clearUpload"])
      {
        var sClearUpload = scAjaxSpecCharParser(oResp["clearUpload"]);
      }
      else
      {
        var sClearUpload = "N";
      }
      if (oResp["eventField"])
      {
        var sEventField = scAjaxSpecCharParser(oResp["eventField"]);
      }
      else
      {
        var sEventField = "__SC_NO_FIELD";
      }
      if (oResp["fldList"][iSetFields]["switch"])
      {
        var bSwitch = true == oResp["fldList"][iSetFields]["switch"];
      }
      else
      {
        var bSwitch = false;
      }
      if ("checkbox" == sFieldType)
      {
        scAjaxSetFieldCheckbox(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sInnerHtml, sOptComp, sOptClass, sOptMulti, bSwitch, sEventField);
      }
      else if ("duplosel" == sFieldType)
      {
        scAjaxSetFieldDuplosel(sFieldName, oFieldValues, oFieldOptions);
      }
      else if ("imagem" == sFieldType)
      {
        scAjaxSetFieldImage(sFieldName, oFieldValues, sImgFile, sImgOrig, sImgLink, sKeepImg, sHideName);
      }
      else if ("documento" == sFieldType)
      {
        scAjaxSetFieldDocument(sFieldName, oFieldValues, sDocLink, sDocIcon, sClearUpload, sDocReadonly);
      }
      else if ("label" == sFieldType)
      {
        scAjaxSetFieldLabel(sFieldName, oFieldValues, oFieldOptions, sLookupCons);
      }
      else if ("radio" == sFieldType)
      {
        scAjaxSetFieldRadio(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, bSwitch, sEventField);
      }
      else if ("select" == sFieldType)
      {
        scAjaxSetFieldSelect(sFieldName, oFieldValues, oFieldOptions, bSelectDD, bSelect2AC, iRow, sEventField, thisRow);
      }
      else if ("text" == sFieldType)
      {
        scAjaxSetFieldText(sFieldName, oFieldValues, sLookupCons, thisRow, sEventField);
      }
      else if ("color_palette" == sFieldType)
      {
        scAjaxSetFieldColorPalette(sFieldName, oFieldValues);
      }
      else if ("editor_html" == sFieldType)
      {
        scAjaxSetFieldEditorHtml(sFieldName, oFieldValues);
      }
      else if ("imagehtml" == sFieldType)
      {
        scAjaxSetFieldImageHtml(sFieldName, oFieldValues, sImgHtml);
      }
      else if ("innerhtml" == sFieldType)
      {
        scAjaxSetFieldInnerHtml(sFieldName, oFieldValues);
      }
      else if ("multi_upload" == sFieldType)
      {
        scAjaxSetFieldMultiUpload(sFieldName, sMULHtml);
      }
      else if ("recur_info" == sFieldType)
      {
        scAjaxSetFieldRecurInfo(sFieldName, sMULHtml);
      }
      else if ("signature" == sFieldType)
      {
        scAjaxSetFieldSignature(sFieldName, oFieldValues);
      }
      else if ("rating" == sFieldType)
      {
        scAjaxSetFieldRating(sFieldName, oFieldValues, thisRow);
      }
      scAjaxUpdateHeaderFooter(sFieldName, oFieldValues);
    }
  } // scAjaxSetFields

  function scAjaxUpdateHeaderFooter(sFieldName, oFieldValues)
  {
    if (self.updateHeaderFooter)
    {
      if (null == oFieldValues)
      {
        sNewValue = '';
      }
      else if (oFieldValues[0]["label"])
      {
        sNewValue = oFieldValues[0]["label"];
      }
      else
      {
        sNewValue = oFieldValues[0]["value"];
      }
      updateHeaderFooter(sFieldName, scAjaxSpecCharParser(sNewValue));
    }
  } // scAjaxUpdateHeaderFooter

  function scAjaxSetFieldText(sFieldName, oFieldValues, sLookupCons, thisRow, sEventField)
  {
    if (document.F1.elements[sFieldName])
    {
      var jqField = $("#id_sc_field_" + sFieldName),
          Temp_text = scAjaxReturnBreakLine(scAjaxSpecCharParser(scAjaxProtectBreakLine(oFieldValues[0]['value'])));
      if (jqField.length)
      {
        jqField.val(Temp_text);
        if (sEventField != sFieldName && sEventField != "__SC_NO_FIELD" && sEventField != "")
        {
          //jqField.trigger("change");
        }
      }
      else
      {
        eval("document.F1." + sFieldName + ".value = Temp_text");
      }
      if (scEventControl_data[sFieldName]) {
        scEventControl_data[sFieldName]["calculated"] = Temp_text;
      }
    }
    if (document.getElementById("id_lookup_" + sFieldName))
    {
      document.getElementById("id_lookup_" + sFieldName).innerHTML = sLookupCons;
    }
    if (oFieldValues[0]['label'])
    {
      scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues);
    }
    else
    {
      oFieldValues[0]['value'] = scAjaxBreakLine(oFieldValues[0]['value']);
      scAjaxSetReadonlyValue(sFieldName, oFieldValues[0]['value']);
    }
	scAjaxSetSliderValue(sFieldName, thisRow);
  } // scAjaxSetFieldText

  function scAjaxSetSliderValue(fieldName, thisRow)
  {
	  var sliderObject = $("#sc-ui-slide-" + fieldName);
	  if (!sliderObject.length) {
		  return;
	  }
	  scJQSlideValue(fieldName, thisRow);
  } // scAjaxSetSliderValue

  function scAjaxSetFieldColorPalette(sFieldName, oFieldValues)
  {
    if (document.F1.elements[sFieldName])
    {
        var Temp_text = scAjaxReturnBreakLine(scAjaxSpecCharParser(scAjaxProtectBreakLine(oFieldValues[0]['value'])));
        eval ("document.F1." + sFieldName + ".value = Temp_text");
    }
    if (oFieldValues[0]['label'])
    {
      scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues);
    }
    else
    {
      oFieldValues[0]['value'] = scAjaxBreakLine(oFieldValues[0]['value']);
	  setaCorPaleta(sFieldName, oFieldValues[0]['value']);
      scAjaxSetReadonlyValue(sFieldName, oFieldValues[0]['value']);
    }
  } // scAjaxSetFieldColorPalette

  function scAjaxSetFieldSelect(sFieldName, oFieldValues, oFieldOptions, bSelectDD, bSelect2AC, iRow, sEventField, thisRow)
  {
    sFieldNameHtml = sFieldName;
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    if (bSelectDD)
    {
        $("#id_sc_field_" + sFieldName).dropdownchecklist("destroy");
    }
    if (!document.F1.elements[sFieldName] && document.F1.elements[sFieldName + "[]"])
    {
      sFieldNameHtml += "[]";
    }
    if ("hidden" == document.F1.elements[sFieldNameHtml].type)
    {
      scAjaxSetFieldText(sFieldNameHtml, oFieldValues, "", "", sEventField);
      return;
    }

    if (null != oFieldOptions)
    {
      $("#id_sc_field_" + sFieldName).children().remove()
      if ("<select" != oFieldOptions.substr(0, 7))
      {
        var $oField = $("#id_sc_field_" + sFieldName);
        if (0 < $oField.length)
        {
          $oField.html(oFieldOptions);
        }
        else
        {
          document.getElementById("idAjaxSelect_" + sFieldName).innerHTML = oFieldOptions;
        }
      }
      else
      {
        document.getElementById("idAjaxSelect_" + sFieldName).innerHTML = oFieldOptions;
      }
    }
    var aValues = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        aValues[iFieldSelect] = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
      }
    }
    var oFormField = $("#id_sc_field_" + sFieldName);
    for (iFieldSelect = 0; iFieldSelect < oFormField[0].length; iFieldSelect++)
    {
      if (scAjaxInArray(oFormField[0].options[iFieldSelect].value, aValues))
      {
        oFormField[0].options[iFieldSelect].selected = true;
      }
      else
      {
        oFormField[0].options[iFieldSelect].selected = false;
      }
    }
	scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
    if (bSelectDD)
    {
        scJQDDCheckBoxAdd(thisRow, true);
    }
	if (bSelect2AC)
	{
		var newOption = new Option(oFieldValues[0]["label"], oFieldValues[0]["value"], true, true);
		$("#id_ac_" + sFieldName).append(newOption);
		$("#id_sc_field_" + sFieldName).val(oFieldValues[0]["value"]);
	}
	else if (oFormField.hasClass("select2-hidden-accessible"))
	{
        $("#id_sc_field_" + sFieldName).select2("destroy");
		var select2Field = sFieldName;
		if ("" != thisRow) {
			select2Field = select2Field.substr(0, select2Field.length - thisRow.toString().length);
		}
        scJQSelect2Add(thisRow, select2Field);
	}
  } // scAjaxSetFieldSelect

  function scAjaxSetFieldDuplosel(sFieldName, oFieldValues, oFieldOptions)
  {
    var sFieldNameOrig = sFieldName + "_orig";
    var sFieldNameDest = sFieldName + "_dest";
    var oFormFieldOrig = document.F1.elements[sFieldNameOrig];
    var oFormFieldDest = document.F1.elements[sFieldNameDest];

    if (null != oFieldOptions)
    {
      scAjaxClearSelect(sFieldNameOrig);
      for (iFieldSelect = 0; iFieldSelect < oFieldOptions.length; iFieldSelect++)
      {
        oFormFieldOrig.options[iFieldSelect] = new Option(scAjaxSpecCharParser(oFieldOptions[iFieldSelect]["label"]), scAjaxSpecCharParser(oFieldOptions[iFieldSelect]["value"]));
      }
    }
    while (oFormFieldDest.length > 0)
    {
      oFormFieldDest.options[0] = null;
    }
    var aValues = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        sNewOptionLabel = oFieldValues[iFieldSelect]["label"] ? scAjaxSpecCharParser(oFieldValues[iFieldSelect]["label"]) : scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
        sNewOptionValue = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
        if (sNewOptionValue.substr(0, 8) == "@NMorder")
        {
           sNewOptionValue                      = sNewOptionValue.substr(8);
           oFormFieldDest.options[iFieldSelect] = new Option(scAjaxSpecCharParser(sNewOptionLabel), sNewOptionValue);
           sNewOptionValue                      = sNewOptionValue.substr(1);
           aValues[iFieldSelect]                = sNewOptionValue;
        }
        else
        {
           aValues[iFieldSelect]                = sNewOptionValue;
           oFormFieldDest.options[iFieldSelect] = new Option(scAjaxSpecCharParser(sNewOptionLabel), sNewOptionValue);
        }
      }
    }
    for (iFieldSelect = 0; iFieldSelect < oFormFieldOrig.length; iFieldSelect++)
    {
      oFormFieldOrig.options[iFieldSelect].selected = false;
      if (scAjaxInArray(oFormFieldOrig.options[iFieldSelect].value, aValues))
      {
        oFormFieldOrig.options[iFieldSelect].disabled    = true;
        oFormFieldOrig.options[iFieldSelect].style.color = "#A0A0A0";
      }
      else
      {
        oFormFieldOrig.options[iFieldSelect].disabled = false;
      }
    }
    scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
  } // scAjaxSetFieldDuplosel

  function scAjaxSetFieldCheckbox(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sInnerHtml, sOptComp, sOptClass, sOptMulti, bSwitch, sEventField)
  {
	if (null == bSwitch)
	{
	  bSwitch = false;
	}
    if (document.getElementById("idAjaxCheckbox_" + sFieldName) && null != sInnerHtml)
    {
      document.getElementById("idAjaxCheckbox_" + sFieldName).innerHTML = sInnerHtml;
      return;
    }
    if (null != oFieldOptions)
    {
        scAjaxClearCheckbox(sFieldName);
    }
    if (document.F1.elements[sFieldName] && "hidden" == document.F1.elements[sFieldName].type)
    {
      scAjaxSetFieldText(sFieldName, oFieldValues, "", "", sEventField);
      return;
    }
    if (null != oFieldOptions && "" != oFieldOptions)
    {
/*      scAjaxClearCheckbox(sFieldName); */
      scAjaxRecreateOptions("Checkbox", "checkbox", sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, sOptClass, sOptMulti, bSwitch);
    }
    else
    {
      scAjaxSetCheckboxOptions(sFieldName, oFieldValues);
    }
	scAjaxSetSwitchOptions(sFieldName, "checkbox");
    scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
  } // scAjaxSetFieldCheckbox

  function scAjaxSetFieldRadio(sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, bSwitch, sEventField)
  {
	if (null == bSwitch)
	{
	  bSwitch = false;
	}
    if (document.F1.elements[sFieldName] && "hidden" == document.F1.elements[sFieldName].type)
    {
      scAjaxSetFieldText(sFieldName, oFieldValues, "", "", sEventField);
      return;
    }
    if (null != oFieldOptions)
    {
        scAjaxClearRadio(sFieldName);
    }
    if (null != oFieldOptions && "" != oFieldOptions)
    {
/*      scAjaxClearRadio(sFieldName); */
      scAjaxRecreateOptions("Radio", "radio", sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, "", "", bSwitch);
    }
    else
    {
      scAjaxSetRadioOptions(sFieldName, oFieldValues);
    }
	scAjaxSetSwitchOptions(sFieldName, "radio");
    scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, "<br />");
  } // scAjaxSetFieldRadio

  function scAjaxSetSwitchOptions(fieldName, fieldType)
  {
	var fieldOptions = $(".sc-ui-" + fieldType + "-" + fieldName + ".lc-switch");
	if (!fieldOptions.length) {
		return;
	}
	for (var i = 0; i < fieldOptions.length; i++) {
		if ($(fieldOptions[i]).prop("checked")) {
			$(fieldOptions[i]).lcs_on();
		}
		else {
			$(fieldOptions[i]).lcs_off();
		}
	}
  }

  function scAjaxSetFieldLabel(sFieldName, oFieldValues, oFieldOptions, sLookupCons)
  {
    sFieldValue = oFieldValues[0]["value"];
    if ("undefined" == typeof oFieldValues[0]["label"]) {
      sFieldLabel = oFieldValues[0]["value"];
    } else {
      sFieldLabel = oFieldValues[0]["label"];
    }
    sFieldLabel = scAjaxBreakLine(sFieldLabel);
    if (null != oFieldOptions)
    {
      for (iRecreate = 0; iRecreate < oFieldOptions.length; iRecreate++)
      {
        sOptText  = scAjaxSpecCharParser(oFieldOptions[iRecreate]["value"]);
        sOptValue = scAjaxSpecCharParser(oFieldOptions[iRecreate]["label"]);
        if (sFieldValue == sOptText)
        {
          sFieldLabel = sOptValue;
        }
      }
    }
    if (document.getElementById("id_ajax_label_" + sFieldName))
    {
      document.getElementById("id_ajax_label_" + sFieldName).innerHTML = scAjaxSpecCharParser(sFieldLabel);
    }
    if (document.F1.elements[sFieldName])
    {
//      document.F1.elements[sFieldName].value = scAjaxSpecCharParser(sFieldValue);
        Temp_text = scAjaxProtectBreakLine(sFieldValue);
        Temp_text = scAjaxSpecCharParser(Temp_text);
        document.F1.elements[sFieldName].value = scAjaxReturnBreakLine(Temp_text);

    }
    if (document.getElementById("id_lookup_" + sFieldName))
    {
      document.getElementById("id_lookup_" + sFieldName).innerHTML = sLookupCons;
    }
    scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(sFieldLabel));
  } // scAjaxSetFieldLabel

  function scAjaxSetFieldImage(sFieldName, oFieldValues, sImgFile, sImgOrig, sImgLink, sKeepImg, sHideName)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    if ("N" == sKeepImg && document.getElementById("id_ajax_img_"  + sFieldName))
    {
      document.getElementById("id_ajax_img_"  + sFieldName).src           = scAjaxSpecCharParser(sImgFile);
      document.getElementById("id_ajax_img_"  + sFieldName).style.display = ("" == sImgFile) ? "none" : "";
    }
    if (document.getElementById("id_ajax_link_" + sFieldName) && null != sImgLink)
    {
      document.getElementById("id_ajax_link_" + sFieldName).innerHTML = oFieldValues[0]["value"];
      document.getElementById("id_ajax_link_" + sFieldName).href      = scAjaxSpecCharParser(sImgLink);
    }
    if (document.getElementById("chk_ajax_img_" + sFieldName))
    {
      document.getElementById("chk_ajax_img_" + sFieldName).style.display = ("" == oFieldValues[0]["value"]) ? "none" : "";
    }
    if ("" == oFieldValues[0]["value"] && document.F1.elements[sFieldName + "_limpa"])
    {
      document.F1.elements[sFieldName + "_limpa"].checked = false;
    }
    if ("N" == sKeepImg && document.getElementById("txt_ajax_img_" + sFieldName))
    {
      document.getElementById("txt_ajax_img_" + sFieldName).innerHTML     = oFieldValues[0]["value"];
      document.getElementById("txt_ajax_img_" + sFieldName).style.display = ("" == oFieldValues[0]["value"] || "S" == sHideName) ? "none" : "";
    }
    if ("" != sImgOrig)
    {
      eval("if (var_ajax_img_" + sFieldName + ") var_ajax_img_" + sFieldName + " = '" + sImgOrig + "';");
      if (document.F1.elements["temp_out1_" + sFieldName])
      {
        document.F1.elements["temp_out_" + sFieldName].value = sImgFile;
        document.F1.elements["temp_out1_" + sFieldName].value = sImgOrig;
      }
      else if (document.F1.elements["temp_out_" + sFieldName])
      {
        document.F1.elements["temp_out_" + sFieldName].value = sImgOrig;
      }
    }
    if ("" != oFieldValues[0]["value"])
    {
      if (document.F1.elements[sFieldName + "_salva"]) document.F1.elements[sFieldName + "_salva"].value = oFieldValues[0]["value"];
    }
    else if (oResp && oResp["ajaxRequest"] && "navigate_form" == oResp["ajaxRequest"])
    {
      if (document.F1.elements[sFieldName + "_salva"]) document.F1.elements[sFieldName + "_salva"].value = "";
    }
    scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
  } // scAjaxSetFieldImage

  function scAjaxSetFieldDocument(sFieldName, oFieldValues, sDocLink, sDocIcon, sClearUpload, sDocReadonly)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    document.getElementById("id_ajax_doc_"  + sFieldName).innerHTML = scAjaxSpecCharParser(sDocLink);
    if (document.getElementById("id_ajax_doc_icon_"  + sFieldName))
    {
      document.getElementById("id_ajax_doc_icon_"  + sFieldName).src = scAjaxSpecCharParser(sDocIcon);
    }
    if ("" == oFieldValues[0]["value"])
    {
      document.getElementById("chk_ajax_img_" + sFieldName).style.display = "none";
      document.getElementById("id_ajax_doc_" + sFieldName).style.display = "none";
    }
    else
    {
      document.getElementById("chk_ajax_img_" + sFieldName).style.display = "";
      document.getElementById("id_ajax_doc_" + sFieldName).style.display = "";
    }
    if ("" == oFieldValues[0]["value"] && document.F1.elements[sFieldName + "_limpa"])
    {
      document.F1.elements[sFieldName + "_limpa"].checked = false;
    }
    if ("S" == sClearUpload && document.F1.elements[sFieldName + "_ul_name"])
    {
      document.F1.elements[sFieldName + "_ul_name"].value = "";
    }
    if ("" != sDocLink && sDocReadonly == "S")
    {
      scAjaxSetReadonlyValue(sFieldName, sDocLink);
    }
    else
    {
      scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
    }
  } // scAjaxSetFieldDocument

  function scAjaxSetFieldInnerHtml(sFieldName, oFieldValues)
  {
    if (document.getElementById(sFieldName))
    {
      document.getElementById(sFieldName).innerHTML = scAjaxSpecCharParser(oFieldValues[0]["value"]);
    }
  } // scAjaxSetFieldInnerHtml

  function scAjaxSetFieldMultiUpload(sFieldName, sMULHtml)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return;
    }
    $("#id_sc_loaded_" + sFieldName).html(scAjaxSpecCharParser(sMULHtml));
  } // scAjaxSetFieldMultiUpload

  function scAjaxExecFieldEditorHtml(strOption, bolUI, oField)
  {
	  	if(tinymce.majorVersion > 3)
		{
			if(strOption == 'mceAddControl')
			{
				tinymce.execCommand('mceAddEditor', bolUI, oField);
			}else
			if(strOption == 'mceRemoveControl')
			{
				tinymce.execCommand('mceRemoveEditor', bolUI, oField);
			}
		}
		else
		{
			tinyMCE.execCommand(strOption, bolUI, oField);
		}
  }

  function scAjaxSetFieldEditorHtml(sFieldName, oFieldValues)
  {
    if (!document.F1.elements[sFieldName])
    {
      return;
    }
	if(tinymce.majorVersion > 3)
	{
		var oFormField = tinyMCE.get(sFieldName);
	}
	else
	{
		var oFormField = tinyMCE.getInstanceById(sFieldName);
	}
    oFormField.setContent(scAjaxSpecCharParser(oFieldValues[0]["value"]));
    scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
  } // scAjaxSetFieldEditorHtml

  function scAjaxSetFieldImageHtml(sFieldName, oFieldValues, sImgHtml)
  {
    if (document.getElementById("id_imghtml_" + sFieldName))
    {
      document.getElementById("id_imghtml_" + sFieldName).innerHTML = scAjaxSpecCharParser(sImgHtml);
    }
  } // scAjaxSetFieldEditorHtml

  function scAjaxSetFieldRecurInfo(sFieldName, oFieldValues)
  {
	  var jsonData = "" != oFieldValues[0]["value"]
	               ? JSON.parse(oFieldValues[0]["value"])
				   : { repeat: "1", endon: "E", endafter: "", endin: ""};
	  $("#id_rinf_repeat_" + sFieldName).val(jsonData.repeat);
	  $(".cl_rinf_endon_" + sFieldName).filter(function(index) {return $(this).val() == jsonData.endon}).prop("checked", true),
	  $("#id_rinf_endafter_" + sFieldName).val(jsonData.endafter);
	  $("#id_rinf_endin_" + sFieldName).val(jsonData.endin);
	  scAjaxSetReadonlyValue(sFieldName, scAjaxSpecCharParser(oFieldValues[0]["value"]));
  } // scAjaxSetFieldRecurInfo

  function scAjaxSetFieldSignature(sFieldName, oFieldValues)
  {
	var fieldValue = scAjaxSpecCharParser(oFieldValues[0]['value']);
	if ("data:image/png;base64," != fieldValue.substr(0, 22) && "data:image/jsignature;base30," != fieldValue.substr(0, 29))
	{
		scJQSignatureClear(sFieldName);
		return;
	}
	$("#id_sc_field_" + sFieldName).val(fieldValue);
	scJQSignatureRedraw(sFieldName);
  } // scAjaxSetFieldSignature

  function scAjaxSetFieldRating(sFieldName, oFieldValues, thisRow)
  {
	$("#id_sc_field_" + sFieldName).val(oFieldValues[0]['value']);
	if ("" != thisRow) {
      sFieldName = sFieldName.substr(0, sFieldName.lastIndexOf("_") + 1);
	}
	scJQRatingRedraw(sFieldName, thisRow);
  } // scAjaxSetFieldRating

  function scAjaxSetCheckboxOptions(sFieldName, oFieldValues)
  {
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"] && !document.F1.elements[sFieldName + "[0]"])
    {
      return;
    }
    var aValues    = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        aValues[iFieldSelect] = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
      }
    }
    if (document.F1.elements[sFieldName + "[]"])
    {
      var oFormField = document.F1.elements[sFieldName + "[]"];
      if (oFormField.length)
      {
        for (iFieldCheckbox = 0; iFieldCheckbox < oFormField.length; iFieldCheckbox++)
        {
          if (scAjaxInArray(oFormField[iFieldCheckbox].value, aValues))
          {
            oFormField[iFieldCheckbox].checked = true;
          }
          else
          {
            oFormField[iFieldCheckbox].checked = false;
          }
        }
      }
      else
      {
        if (scAjaxInArray(oFormField.value, aValues))
        {
          oFormField.checked = true;
        }
        else
        {
          oFormField.checked = false;
        }
      }
    }
    else if (document.F1.elements[sFieldName + "[0]"])
    {
      for (iFieldCheckbox = 0; iFieldCheckbox < document.F1.elements.length; iFieldCheckbox++)
      {
        oFormElement = document.F1.elements[iFieldCheckbox];
        if (sFieldName + "[" == oFormElement.name.substr(0, sFieldName.length + 1) && scAjaxInArray(oFormElement.value, aValues))
        {
          oFormElement.checked = true;
        }
        else if (sFieldName + "[" == oFormElement.name.substr(0, sFieldName.length + 1))
        {
          oFormElement.checked = false;
        }
      }
    }
    else
    {
      oFormElement = document.F1.elements[sFieldName];
      if (scAjaxInArray(oFormElement.value, aValues))
      {
        oFormElement.checked = true;
      }
      else
      {
        oFormElement.checked = false;
      }
    }
  } // scAjaxSetCheckboxOptions

  function scAjaxSetRadioOptions(sFieldName, oFieldValues)
  {
    if (!document.F1.elements[sFieldName])
    {
      return;
    }
    var oFormField = document.F1.elements[sFieldName];
    var aValues    = new Array();
    if (null != oFieldValues)
    {
      for (iFieldSelect = 0; iFieldSelect < oFieldValues.length; iFieldSelect++)
      {
        aValues[iFieldSelect] = scAjaxSpecCharParser(oFieldValues[iFieldSelect]["value"]);
      }
    }
    for (iFieldRadio = 0; iFieldRadio < oFormField.length; iFieldRadio++)
    {
      oFormField[iFieldRadio].checked = false;
    }
    for (iFieldRadio = 0; iFieldRadio < oFormField.length; iFieldRadio++)
    {
      if (scAjaxInArray(oFormField[iFieldRadio].value, aValues))
      {
        oFormField[iFieldRadio].checked = true;
      }
    }
  } // scAjaxSetRadioOptions

  function scAjaxSetReadonlyValue(sFieldName, sFieldValue)
  {
    if (document.getElementById("id_read_on_" + sFieldName))
    {
      document.getElementById("id_read_on_" + sFieldName).innerHTML = sFieldValue;
    }
  } // scAjaxSetReadonlyValue

  function scAjaxSetReadonlyArrayValue(sFieldName, oFieldValues, sDelim)
  {
    if (null == oFieldValues)
    {
      return;
    }
    if (null == sDelim)
    {
      sDelim = " ";
    }
    sReadLabel = "";
    for (iReadArray = 0; iReadArray < oFieldValues.length; iReadArray++)
    {
      if (oFieldValues[iReadArray]["label"])
      {
        if ("" != sReadLabel)
        {
          sReadLabel += sDelim;
        }
        sReadLabel += oFieldValues[iReadArray]["label"];
      }
      else if (oFieldValues[iReadArray]["value"])
      {
        if ("" != sReadLabel)
        {
          sReadLabel += sDelim;
        }
        sReadLabel += oFieldValues[iReadArray]["value"];
      }
    }
    scAjaxSetReadonlyValue(sFieldName, sReadLabel);
  } // scAjaxSetReadonlyArrayValue

  function scAjaxGetFieldValue(sFieldGet)
  {
    sValue = "";
    if (!oResp["fldList"])
    {
      return sValue;
    }
    for (iFieldValue = 0; iFieldValue < oResp["fldList"].length; iFieldValue++)
    {
      var sFieldName  = oResp["fldList"][iFieldValue]["fldName"];
      if (oResp["fldList"][iFieldValue]["valList"])
      {
        var oFieldValues = oResp["fldList"][iFieldValue]["valList"];
        if (0 == oFieldValues.length)
        {
          oFieldValues = null;
        }
      }
      else
      {
        var oFieldValues = null;
      }
      if (sFieldGet == sFieldName && null != oFieldValues)
      {
        if (1 == oFieldValues.length)
        {
          sValue = scAjaxSpecCharParser(oFieldValues[0]["value"]);
        }
        else
        {
          sValue = new Array();
          for (jFieldValue = 0; jFieldValue < oFieldValues.length; jFieldValue++)
          {
            sValue[jFieldValue] = scAjaxSpecCharParser(oFieldValues[jFieldValue]["value"]);
          }
        }
      }
    }
    return sValue;
  } // scAjaxGetFieldValue

  function scAjaxGetKeyValue(sFieldGet)
  {
    sValue = "";
    if (!oResp["fldList"])
    {
      return sValue;
    }
    for (iKeyValue = 0; iKeyValue < oResp["fldList"].length; iKeyValue++)
    {
      var sFieldName = oResp["fldList"][iKeyValue]["fldName"];
      if (sFieldGet == sFieldName)
      {
        if (oResp["fldList"][iKeyValue]["keyVal"])
        {
          return scAjaxSpecCharParser(oResp["fldList"][iKeyValue]["keyVal"]);
        }
        else
        {
          return scAjaxGetFieldValue(sFieldGet);
        }
      }
    }
    return sValue;
  } // scAjaxGetKeyValue

  function scAjaxGetLineNumber()
  {
    sLineNumber = "";
    if (oResp["errList"])
    {
      for (iLineNumber = 0; iLineNumber < oResp["errList"].length; iLineNumber++)
      {
        if (oResp["errList"][iLineNumber]["numLinha"])
        {
          sLineNumber = oResp["errList"][iLineNumber]["numLinha"];
        }
      }
      return sLineNumber;
    }
    if (oResp["fldList"])
    {
      return oResp["fldList"][0]["numLinha"];
    }
    if (oResp["msgDisplay"])
    {
      return oResp["msgDisplay"]["numLinha"];
    }
    return sLineNumber;
  } // scAjaxGetLineNumber

  function scAjaxFieldExists(sFieldGet)
  {
    bExists = false;
    if (!oResp["fldList"])
    {
      return bExists;
    }
    for (iFieldValue = 0; iFieldValue < oResp["fldList"].length; iFieldValue++)
    {
      var sFieldName  = oResp["fldList"][iFieldValue]["fldName"];
      if (oResp["fldList"][iFieldValue]["valList"])
      {
        var oFieldValues = oResp["fldList"][iFieldValue]["valList"];
        if (0 == oFieldValues.length)
        {
          oFieldValues = null;
        }
      }
      else
      {
        var oFieldValues = null;
      }
      if (sFieldGet == sFieldName && null != oFieldValues)
      {
        bExists = true;
      }
    }
    return bExists;
  } // scAjaxFieldExists

  function scAjaxGetFieldText(sFieldName)
  {
    $oHidden = $("input[name='" + sFieldName + "']");
    if (!$oHidden.length)
    {
      $oHidden = $("input[name='" + sFieldName + "_']");
    }
    if ($oHidden.length)
    {
      for (var i = 0; i < $oHidden.length; i++)
      {
        if ("hidden" == $oHidden[i].type && $oHidden[i].form && $oHidden[i].form.name && "F1" == $oHidden[i].form.name)
        {
          return scAjaxSpecCharProtect($oHidden[i].value);//.replace(/[+]/g, "__NM_PLUS__");
        }
      }
    }
    $oField = $("#id_sc_field_" + sFieldName);
    if(!$oField.length)
    {
      $oField = $("#id_sc_field_" + sFieldName + "_");
    }
    if ($oField.length && "select" != $oField[0].type.substr(0, 6))
    {
      return scAjaxSpecCharProtect($oField.val());//.replace(/[+]/g, "__NM_PLUS__");
    }
    else if (document.F1.elements[sFieldName])
    {
      return scAjaxSpecCharProtect(document.F1.elements[sFieldName].value);//.replace(/[+]/g, "__NM_PLUS__");
    }
    else if (document.F1.elements[sFieldName + '_'])
    {
      return scAjaxSpecCharProtect(document.F1.elements[sFieldName + '_'].value);//.replace(/[+]/g, "__NM_PLUS__");
    }
    else
    {
      return '';
    }
  } // scAjaxGetFieldText

  function scAjaxGetFieldHidden(sFieldName)
  {
    for( i= 0; i < document.F1.elements.length; i++)
    {
       if (document.F1.elements[i].name == sFieldName)
       {
          return scAjaxSpecCharProtect(document.F1.elements[i].value);//.replace(/[+]/g, "__NM_PLUS__");
       }
    }
//    return document.F1.elements[sFieldName].value.replace(/[+]/g, "__NM_PLUS__");
  } // scAjaxGetFieldHidden

  function scAjaxGetFieldSelect(sFieldName)
  {
    sFieldNameHtml = sFieldName;
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"])
    {
      return "";
    }
    if (!document.F1.elements[sFieldName] && document.F1.elements[sFieldName + "[]"])
    {
      sFieldNameHtml += "[]";
    }
    if ("hidden" == document.F1.elements[sFieldNameHtml].type)
    {
      return scAjaxGetFieldHidden(sFieldNameHtml);
    }
    var oFormField = document.F1.elements[sFieldNameHtml];
    var iSelected  = oFormField.selectedIndex;
    if (-1 < iSelected)
    {
      return scAjaxSpecCharProtect(oFormField.options[iSelected].value);//.replace(/[+]/g, "__NM_PLUS__");
    }
    else
    {
      return "";
    }
  } // scAjaxGetFieldSelect

  function scAjaxGetFieldSelectMult(sFieldName, sFieldDelim)
  {
    sFieldNameHtml = sFieldName;
    if (!document.F1.elements[sFieldName] && document.F1.elements[sFieldName + "[]"])
    {
      sFieldNameHtml += "[]";
    }
    if ("hidden" == document.F1.elements[sFieldNameHtml].type)
    {
      return scAjaxGetFieldHidden(sFieldNameHtml);
    }
    var oFormField = document.F1.elements[sFieldNameHtml];
    var sFieldVals = "";
    for (iFieldSelect = 0; iFieldSelect < oFormField.length; iFieldSelect++)
    {
      if (oFormField[iFieldSelect].selected)
      {
        if ("" != sFieldVals)
        {
          sFieldVals += sFieldDelim;
        }
        sFieldVals += scAjaxSpecCharProtect(oFormField[iFieldSelect].value);//.replace(/[+]/g, "__NM_PLUS__");
      }
    }
    return sFieldVals;
  } // scAjaxGetFieldSelectMult

  function scAjaxGetFieldCheckbox(sFieldName, sDelim)
  {
    var aValues = new Array();
    var sValue  = "";
    if (!document.F1.elements[sFieldName] && !document.F1.elements[sFieldName + "[]"] && !document.F1.elements[sFieldName + "[0]"])
    {
      return sValue;
    }
    if (document.F1.elements[sFieldName + "[]"] && "hidden" == document.F1.elements[sFieldName + "[]"].type)
    {
      return scAjaxGetFieldHidden(sFieldName + "[]");
    }
    if (document.F1.elements[sFieldName] && "hidden" == document.F1.elements[sFieldName].type)
    {
      return scAjaxGetFieldHidden(sFieldName);
    }
    if (document.F1.elements[sFieldName + "[]"])
    {
      var oFormField = document.F1.elements[sFieldName + "[]"];
      if (oFormField.length)
      {
        for (iFieldCheck = 0; iFieldCheck < oFormField.length; iFieldCheck++)
        {
          if (oFormField[iFieldCheck].checked)
          {
            aValues[aValues.length] = oFormField[iFieldCheck].value;
          }
        }
      }
      else
      {
        if (oFormField.checked)
        {
          aValues[aValues.length] = oFormField.value;
        }
      }
    }
    else
    {
      for (iFieldCheck = 0; iFieldCheck < document.F1.elements.length; iFieldCheck++)
      {
        oFormElement = document.F1.elements[iFieldCheck];
        if (sFieldName + "[" == oFormElement.name.substr(0, sFieldName.length + 1) && oFormElement.checked)
        {
          aValues[aValues.length] = oFormElement.value;
        }
        else if (sFieldName == oFormElement.name && oFormElement.checked)
        {
          aValues[aValues.length] = oFormElement.value;
        }
      }
    }
    for (iFieldCheck = 0; iFieldCheck < aValues.length; iFieldCheck++)
    {
      sValue += scAjaxSpecCharProtect(aValues[iFieldCheck]);//.replace(/[+]/g, "__NM_PLUS__");
      if (iFieldCheck + 1 != aValues.length)
      {
        sValue += sDelim;
      }
    }
    return sValue;
  } // scAjaxGetFieldCheckbox

  function scAjaxGetFieldRadio(sFieldName)
  {
    if ("hidden" == document.F1.elements[sFieldName].type)
    {
      return scAjaxGetFieldHidden(sFieldName);
    }
    var sValue = "";
    if (!document.F1.elements[sFieldName])
    {
      return sValue;
    }
    var oFormField = document.F1.elements[sFieldName];
    if (!oFormField.length)
    {
        var sc_cmp_radio = eval("document.F1." + sFieldName);
        if (sc_cmp_radio.checked)
        {
           sValue = scAjaxSpecCharProtect(sc_cmp_radio.value);//.replace(/[+]/g, "__NM_PLUS__");
        }
    }
    else
    {
      for (iFieldRadio = 0; iFieldRadio < oFormField.length; iFieldRadio++)
      {
        if (oFormField[iFieldRadio].checked)
        {
          sValue = scAjaxSpecCharProtect(oFormField[iFieldRadio].value);//.replace(/[+]/g, "__NM_PLUS__");
        }
      }
    }
    return sValue;
  } // scAjaxGetFieldRadio

  function scAjaxGetFieldEditorHtml(sFieldName)
  {
    if ("hidden" == document.F1.elements[sFieldName].type)
    {
      return scAjaxGetFieldHidden(sFieldName);
    }
    var sValue = "";
    if (!document.F1.elements[sFieldName])
    {
      return sValue;
    }

	if(tinymce.majorVersion > 3)
	{
		var oFormField = tinyMCE.get(sFieldName);
	}
	else
	{
		var oFormField = tinyMCE.getInstanceById(sFieldName);
	}
    return scAjaxSpecCharParser(scAjaxSpecCharProtect(oFormField.getContent()));//.replace(/[+]/g, "__NM_PLUS__"));
  } // scAjaxGetFieldEditorHtml

  function scAjaxGetFieldSignature(sFieldName)
  {
    var signatureData = $("#sc-id-sign-" + sFieldName).jSignature("getData", "base30");
	$("#id_sc_field_" + sFieldName).val("data:" + signatureData[0] + "," + signatureData[1]);
	return $("#id_sc_field_" + sFieldName).val();
  } // scAjaxGetFieldEditorHtml

  function scAjaxGetFieldRecurInfo(sFieldName)
  {
	  var repeatInList = $(".cl_rinf_repeatin_" + sFieldName).filter(":checked"), repeatInValues = [], jsonData, i;
	  for (i = 0; i < repeatInList.length; i++) {
		  repeatInValues.push($(repeatInList[i]).val());
	  }
	  jsonData = {
		  repeat: $("#id_rinf_repeat_" + sFieldName).val(),
		  repeatin: repeatInValues.join(";"),
		  endon: $(".cl_rinf_endon_" + sFieldName).filter(":checked").val(),
		  endafter: $("#id_rinf_endafter_" + sFieldName).val(),
		  endin: $("#id_rinf_endin_" + sFieldName).val()
	  };
	  return JSON.stringify(jsonData);
  } // scAjaxGetFieldRecurInfo

  function scAjaxDoNothing(e)
  {
  } // scAjaxDoNothing

  function scAjaxInArray(mVal, aList)
  {
    for (iInArray = 0; iInArray < aList.length; iInArray++)
    {
      if (aList[iInArray] == mVal)
      {
        return true;
      }
    }
    return false;
  } // scAjaxInArray

  function scAjaxSpecCharParser(sParseString)
  {
    if (null == sParseString) {
      return "";
    }
    var ta = document.createElement("textarea");
    ta.innerHTML = sParseString.replace(/</g, "&lt;").replace(/>/g, "&gt;");
    return ta.value;
  } // scAjaxSpecCharParser

  function scAjaxSpecCharProtect(sOriginal)
  {
        var sProtected;
        sProtected = sOriginal.replace(/[+]/g, "__NM_PLUS__");
        sProtected = sProtected.replace(/[%]/g, "__NM_PERC__");
        return sProtected;
  } // scAjaxSpecCharProtect

  function scAjaxRecreateOptions(sFieldType, sHtmlType, sFieldName, oFieldValues, oFieldOptions, iColNum, sHtmComp, sOptComp, sOptClass, sOptMulti, bSwitch)
  {
    var sSuffix  = ("checkbox" == sHtmlType) ? "[]" : "";
    var sDivName = "idAjax" + sFieldType + "_" + sFieldName;
    var sDivText = "";
    var iCntLine = 0;
    var aValues  = new Array();
    var sClass;
    var markChangedClass;
    if (null != oFieldValues)
    {
      for (iRecreate = 0; iRecreate < oFieldValues.length; iRecreate++)
      {
        aValues[iRecreate] = scAjaxSpecCharParser(oFieldValues[iRecreate]["value"]);
      }
    }
    sDivText += "<table border=0>";
    if ("checkbox" == sHtmlType)
    {
        markChangedClass = "sc-ui-checkbox-" + sFieldName;
    }
    if ("radio" == sHtmlType)
    {
        markChangedClass = "sc-ui-radio-" + sFieldName;
    }
    for (iRecreate = 0; iRecreate < oFieldOptions.length; iRecreate++)
    {
        sOptText  = scAjaxSpecCharParser(oFieldOptions[iRecreate]["label"]);
        sOptValue = scAjaxSpecCharParser(oFieldOptions[iRecreate]["value"]);
        if (0 == iCntLine)
        {
            sDivText += "<tr>";
        }
        iCntLine++;
        if ("" != sOptClass)
        {
            sClass = " class=\"" + sOptClass;
            if ("" != sOptMulti)
            {
                sClass += " " + sOptClass + sOptMulti;
            }
            if ("" != markChangedClass)
            {
                sClass += " " + markChangedClass;
            }
            sClass += "\"";
        }
        else
        {
            sClass = " class=\"";
            if ("" != markChangedClass)
            {
                sClass += " " + markChangedClass;
            }
            sClass += "\"";
        }
        if (sHtmComp == null)
        {
            sHtmComp = "";
        }
        sChecked  = (scAjaxInArray(sOptValue, aValues)) ? " checked" : "";
        sDivText += "<td class=\"scFormDataFontOdd\">";
		if (bSwitch)
		{
			sDivText += "<div class=\"sc ";
			if ("Checkbox" == sFieldType)
			{
				sDivText += "switch";
			}
			else
			{
				sDivText += "radio";
			}
			sDivText += "\">";
		}
        sDivText += "<input id=\"id-opt-" + sFieldName + "-"  + iRecreate + "\" type=\"" + sHtmlType + "\" name=\"" + sFieldName + sSuffix + "\" value=\"" + sOptValue + "\"" + sChecked + " " + sHtmComp + " " + sOptComp + sClass + ">";
		if (bSwitch)
		{
			sDivText += "<span></span>";
		}
        sDivText += "<label for=\"id-opt-" + sFieldName + "-"  + iRecreate + "\">" + sOptText + "</label>";
		if (bSwitch)
		{
			sDivText += "</div>";
		}
        sDivText += "</td>";
        if (iColNum == iCntLine)
        {
            sDivText += "</tr>";
            iCntLine  = 0;
        }
    }
    sDivText += "</table>";
    document.getElementById(sDivName).innerHTML = sDivText;
    if ("" != markChangedClass)
    {
      $("." + markChangedClass).on("click", function() { scMarkFormAsChanged(); });
    }
  } // scAjaxRecreateOptions

  function scAjaxProcOn(bForce)
  {
    if (null == bForce)
    {
      bForce = false;
    }
    if (document.getElementById("id_div_process"))
    {
      if ($ && $.blockUI && !bForce)
      {
        $.blockUI({
          message: $("#id_div_process_block"),
          overlayCSS: { backgroundColor: sc_ajaxBg },
          css: {
            borderColor: sc_ajaxBordC,
            borderStyle: sc_ajaxBordS,
            borderWidth: sc_ajaxBordW
          }
        });
      }
      else
      {
        document.getElementById("id_div_process").style.display = "";
        document.getElementById("id_fatal_error").style.display = "none";
        if (null != scCenterElement)
        {
          scCenterElement(document.getElementById("id_div_process"));
        }
      }
    }
  } // scAjaxProcOn

  function scAjaxProcOff(bForce)
  {
    if (null == bForce)
    {
      bForce = false;
    }
    if (document.getElementById("id_div_process"))
    {
      if ($ && $.unblockUI && !bForce)
      {
        $.unblockUI();
      }
      else
      {
        document.getElementById("id_div_process").style.display = "none";
      }
    }
  } // scAjaxProcOff

  function scAjaxSetMaster()
  {
    if (!oResp["masterValue"])
    {
      return;
    }
	if (scMasterDetailParentIframe && "" != scMasterDetailParentIframe)
	{
      var dbParentFrame = $(parent.document).find("[name='" + scMasterDetailParentIframe + "']");
	  if (!dbParentFrame || !dbParentFrame[0] || !dbParentFrame[0].contentWindow.scAjaxDetailValue)
	  {
		return;
	  }
      for (iMaster = 0; iMaster < oResp["masterValue"].length; iMaster++)
      {
        dbParentFrame[0].contentWindow.scAjaxDetailValue(oResp["masterValue"][iMaster]["index"], oResp["masterValue"][iMaster]["value"]);
      }
	}
    if (!parent || !parent.scAjaxDetailValue)
    {
      return;
    }
    for (iMaster = 0; iMaster < oResp["masterValue"].length; iMaster++)
    {
      parent.scAjaxDetailValue(oResp["masterValue"][iMaster]["index"], oResp["masterValue"][iMaster]["value"]);
    }
  } // scAjaxSetMaster

  function scAjaxSetFocus()
  {
    if (!oResp["setFocus"] && '' == scFocusFirstErrorName)
    {
      return;
    }
    sFieldName = oResp["setFocus"];
    if (document.F1.elements[sFieldName])
    {
        scFocusField(sFieldName);
    }
    scAjaxFocusError();
  } // scAjaxSetFocus

  function scAjaxFocusError()
  {
    if ('' != scFocusFirstErrorName)
    {
      scFocusField(scFocusFirstErrorName);
      scFocusFirstErrorName = '';
    }
  } // scAjaxFocusError

  function scAjaxSetNavStatus(sBarPos)
  {
    if (!oResp["navStatus"])
    {
      return;
    }
    sNavRet = "S";
    sNavAva = "S";
    if (oResp["navStatus"]["ret"])
    {
      sNavRet = oResp["navStatus"]["ret"];
    }
    if (oResp["navStatus"]["ava"])
    {
      sNavAva = oResp["navStatus"]["ava"];
    }
    if ("S" != sNavRet && "N" != sNavRet)
    {
      sNavRet = "S";
    }
    if ("S" != sNavAva && "N" != sNavAva)
    {
      sNavAva = "S";
    }
    Nav_permite_ret = sNavRet;
    Nav_permite_ava = sNavAva;
    nav_atualiza(Nav_permite_ret, Nav_permite_ava, sBarPos);
  } // scAjaxSetNavStatus

  function scAjaxSetSummary()
  {
    if (!oResp["navSummary"])
    {
      return;
    }
    sreg_ini = oResp["navSummary"].reg_ini;
    sreg_qtd = oResp["navSummary"].reg_qtd;
    sreg_tot = oResp["navSummary"].reg_tot;
    summary_atualiza(sreg_ini, sreg_qtd, sreg_tot);
  } // scAjaxSetSummary

  function scAjaxSetNavpage()
  {
    navpage_atualiza(oResp["navPage"]);
  } // scAjaxSetNavpage


  function scAjaxRedir(oTemp)
  {
    if (oTemp && oTemp != null)
    {
        oResp = oTemp;
    }
    if (!oResp["redirInfo"])
    {
      return;
    }
    sMetodo = oResp["redirInfo"]["metodo"];
    sAction = oResp["redirInfo"]["action"];
    if ("location" == sMetodo)
    {
      if ("parent.parent" == oResp["redirInfo"]["target"])
      {
        parent.parent.location = sAction;
      }
      else if ("parent" == oResp["redirInfo"]["target"])
      {
        parent.location = sAction;
      }
      else if ("_blank" == oResp["redirInfo"]["target"])
      {
        window.open(sAction, "_blank");
      }
      else
      {
        document.location = sAction;
      }
    }
    else if ("html" == sMetodo)
    {
        document.write(scAjaxSpecCharParser(oResp["redirInfo"]["action"]));
    }
    else
    {
      if (oResp["redirInfo"]["target"] == "modal")
      {
          tb_show('', sAction + '?script_case_init=' +  oResp["redirInfo"]["script_case_init"] + '&script_case_session=<?php echo session_id() ?>&nmgp_parms=' + oResp["redirInfo"]["nmgp_parms"] + '&nmgp_outra_jan=true&nmgp_url_saida=modal&NMSC_modal=ok&TB_iframe=true&modal=true&height=' +  oResp["redirInfo"]["h_modal"] + '&width=' + oResp["redirInfo"]["w_modal"], '');
          return;
      }
      sFormRedir = (oResp["redirInfo"]["nmgp_outra_jan"]) ? "form_ajax_redir_1" : "form_ajax_redir_2";
      document.forms[sFormRedir].action           = sAction;
      document.forms[sFormRedir].target           = oResp["redirInfo"]["target"];
      document.forms[sFormRedir].nmgp_parms.value = oResp["redirInfo"]["nmgp_parms"];
      if ("form_ajax_redir_1" == sFormRedir)
      {
        document.forms[sFormRedir].nmgp_outra_jan.value = oResp["redirInfo"]["nmgp_outra_jan"];
      }
      else
      {
        document.forms[sFormRedir].nmgp_url_saida.value   = oResp["redirInfo"]["nmgp_url_saida"];
        document.forms[sFormRedir].script_case_init.value = oResp["redirInfo"]["script_case_init"];
      }
      document.forms[sFormRedir].submit();
    }
  } // scAjaxRedir

  function scAjaxSetDisplay(bReset)
  {
    if (null == bReset)
    {
      bReset = false;
    }
    var aDispData = new Array();
    var aDispCont = {};
    var vertButton;
    if (bReset)
    {
      for (iDisplay = 0; iDisplay < ajax_block_list.length; iDisplay++)
      {
        aDispCont[ajax_block_list[iDisplay]] = aDispData.length;
        aDispData[aDispData.length] = new Array(ajax_block_id[ajax_block_list[iDisplay]], "on");
      }
      for (iDisplay = 0; iDisplay < ajax_field_list.length; iDisplay++)
      {
        if (ajax_field_id[ajax_field_list[iDisplay]])
        {
          aFieldIds = ajax_field_id[ajax_field_list[iDisplay]];
          for (iDisplay2 = 0; iDisplay2 < aFieldIds.length; iDisplay2++)
          {
            aDispCont[aFieldIds[iDisplay2]] = aDispData.length;
            aDispData[aDispData.length] = new Array(aFieldIds[iDisplay2], "on");
          }
        }
      }
    }
	var blockDisplay = {};
    if (oResp["blockDisplay"])
    {
      for (iDisplay = 0; iDisplay < oResp["blockDisplay"].length; iDisplay++)
      {
        if (bReset)
        {
          aDispData[ aDispCont[ oResp["blockDisplay"][iDisplay][0] ] ][1] = oResp["blockDisplay"][iDisplay][1];
        }
        else
        {
          aDispData[aDispData.length] = new Array(ajax_block_id[ oResp["blockDisplay"][iDisplay][0] ], oResp["blockDisplay"][iDisplay][1]);
        }
		blockDisplay[ oResp["blockDisplay"][iDisplay][0] ] = oResp["blockDisplay"][iDisplay][1];
      }
	  //scCheckPagesWithoutBlock();
    }
	var fieldDisplay = {};
    if (oResp["fieldDisplay"])
    {
      for (iDisplay = 0; iDisplay < oResp["fieldDisplay"].length; iDisplay++)
      {
        for (iDisplay2 = 1; iDisplay2 < ajax_field_mult[ oResp["fieldDisplay"][iDisplay][0] ].length; iDisplay2++)
        {
          aFieldIds = ajax_field_id[ ajax_field_mult[ oResp["fieldDisplay"][iDisplay][0] ][iDisplay2] ];
          for (iDisplay3 = 0; iDisplay3 < aFieldIds.length; iDisplay3++)
          {
            if (bReset)
            {
              aDispData[ aDispCont[ aFieldIds[iDisplay3] ] ][1] = oResp["fieldDisplay"][iDisplay][1];
            }
            else
            {
              aDispData[aDispData.length] = new Array(aFieldIds[iDisplay3], oResp["fieldDisplay"][iDisplay][1]);
            }
			if ("hidden_field_data_" == aFieldIds[iDisplay3].substr(0, 18)) {
			  fieldDisplay[ aFieldIds[iDisplay3].substr(18) ] = oResp["fieldDisplay"][iDisplay][1];
			}
          }
        }
      }
    }
    if (oResp["buttonDisplay"])
    {
      for (iDisplay = 0; iDisplay < oResp["buttonDisplay"].length; iDisplay++)
      {
        var sBtnName2 = "";
        switch (oResp["buttonDisplay"][iDisplay][0])
        {
          case "first": var sBtnName = "sc_b_ini"; break;
          case "back": var sBtnName = "sc_b_ret"; break;
          case "forward": var sBtnName = "sc_b_avc"; break;
          case "last": var sBtnName = "sc_b_fim"; break;
          case "insert": var sBtnName = "sc_b_ins"; break;
          case "update": var sBtnName = "sc_b_upd"; break;
          case "delete": var sBtnName = "sc_b_del"; break;
          default: var sBtnName = "sc_b_" + oResp["buttonDisplay"][iDisplay][0]; sBtnName2 = "sc_" + oResp["buttonDisplay"][iDisplay][0]; sBtnName3 = "gbl_sc_" + oResp["buttonDisplay"][iDisplay][0]; break;
        }
        if ("sc_b_ini" == sBtnName || "sc_b_ret" == sBtnName || "sc_b_avc" == sBtnName || "sc_b_fim" == sBtnName)
        {
          scAjaxNavigateButtonDisplay(sBtnName, oResp["buttonDisplay"][iDisplay][1]);
        }
        else
        {
          aDispData[aDispData.length] = new Array(sBtnName, oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName + "_t", oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName + "_b", oResp["buttonDisplay"][iDisplay][1]);
        }
        if ("" != sBtnName2)
        {
          aDispData[aDispData.length] = new Array(sBtnName2, oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName2 + "_top", oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName2 + "_bot", oResp["buttonDisplay"][iDisplay][1]);
        }
        if ("" != sBtnName3)
        {
          aDispData[aDispData.length] = new Array(sBtnName3, oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName3 + "_top", oResp["buttonDisplay"][iDisplay][1]);
          aDispData[aDispData.length] = new Array(sBtnName3 + "_bot", oResp["buttonDisplay"][iDisplay][1]);
        }
      }
    }
    if (oResp["buttonDisplayVert"])
    {
      for (iDisplay = 0; iDisplay < oResp["buttonDisplayVert"].length; iDisplay++)
      {
        vertButton = oResp["buttonDisplayVert"][iDisplay];
        aDispData[aDispData.length] = new Array("sc_exc_line_" + vertButton.seq, vertButton.delete);
        if (vertButton.gridView)
        {
          aDispData[aDispData.length] = new Array("sc_open_line_" + vertButton.seq, vertButton.update);
        }
        else
        {
          aDispData[aDispData.length] = new Array("sc_upd_line_" + vertButton.seq, vertButton.update);
        }
      }
    }
    for (iDisplay = 0; iDisplay < aDispData.length; iDisplay++)
    {
      scAjaxElementDisplay(aDispData[iDisplay][0], aDispData[iDisplay][1]);
    }
	for (var blockId in blockDisplay) {
		displayChange_block(blockId, blockDisplay[blockId]);
	}
	for (var fieldId in fieldDisplay) {
		displayChange_field(fieldId, "", fieldDisplay[fieldId]);
	}
  } // scAjaxSetDisplay

  function scAjaxNavigateButtonDisplay(sButton, sStatus)
  {
    sButton2 = sButton + "_off";

    if ("off" == sStatus)
    {
      sStatus2 = "off";
    }
    else
    {
      if ("sc_b_ini" == sButton || "sc_b_ret" == sButton)
      {
        if ("S" == Nav_permite_ret)
        {
          sStatus  = "on";
          sStatus2 = "off";
        }
        else
        {
          sStatus  = "off";
          sStatus2 = "on";
        }
      }
      else
      {
        if ("S" == Nav_permite_ava)
        {
          sStatus  = "on";
          sStatus2 = "off";
        }
        else
        {
          sStatus  = "off";
          sStatus2 = "on";
        }
      }
    }

    scAjaxElementDisplay(sButton        , sStatus);
    scAjaxElementDisplay(sButton + "_t" , sStatus);
    scAjaxElementDisplay(sButton + "_b" , sStatus);
    scAjaxElementDisplay(sButton2       , sStatus2);
    scAjaxElementDisplay(sButton2 + "_t", sStatus2);
    scAjaxElementDisplay(sButton2 + "_b", sStatus2);
  } // scAjaxNavigateButtonDisplay

  function scAjaxElementDisplay(sElement, sAction)
  {
    if (ajax_block_tab && ajax_block_tab[sElement] && "" != ajax_block_tab[sElement])
    {
      scAjaxElementDisplay(ajax_block_tab[sElement], sAction);
    }
    if (document.getElementById(sElement))
    {

      if("off" == sAction)
      {
        $('#' + sElement).hide();
      }
      else
      {
        $('#' + sElement).show();
      }
      if (document.getElementById(sElement + "_dumb"))
      {
        if("off" == sAction)
        {
          $('#' + sElement + "_dumb").show();
        }
        else
        {
          $('#' + sElement + "_dumb").hide();
        }
      }
    }
  } // scAjaxElementDisplay

  function scAjaxSetLabel(bReset)
  {
    if (null == bReset)
    {
      bReset = false;
    }
    if (bReset)
    {
      for (iLabel = 0; iLabel < ajax_field_list.length; iLabel++)
      {
        if (ajax_field_list[iLabel] && ajax_error_list[ajax_field_list[iLabel]])
        {
          scAjaxFieldLabel(ajax_field_list[iLabel], ajax_error_list[ajax_field_list[iLabel]]["label"]);
        }
      }
    }
    if (oResp["fieldLabel"])
    {
      for (iLabel = 0; iLabel < oResp["fieldLabel"].length; iLabel++)
      {
        scAjaxFieldLabel(oResp["fieldLabel"][iLabel][0], scAjaxSpecCharParser(oResp["fieldLabel"][iLabel][1]));
      }
    }
  } // scAjaxSetLabel

  function scAjaxFieldLabel(sField, sLabel)
  {
    if (document.getElementById("id_label_" + sField))
    {
      if (document.getElementById("id_label_" + sField).innerHTML != sLabel)
      {
        document.getElementById("id_label_" + sField).innerHTML = sLabel;
      }
    }
    else if (document.getElementById("hidden_field_label_" + sField) && document.getElementById("hidden_field_label_" + sField).innerHTML != sLabel)
    {
      document.getElementById("hidden_field_label_" + sField).innerHTML = sLabel;
    }
  } // scAjaxFieldLabel

  function scAjaxSetReadonly(bReset)
  {
    if (null == bReset)
    {
      bReset = false;
    }
    if (bReset)
    {
      for (iRead = 0; iRead < ajax_field_list.length; iRead++)
      {
        scAjaxFieldRead(ajax_field_list[iRead], ajax_read_only[ajax_field_list[iRead]]);
      }
      for (iRead = 0; iRead < ajax_field_Dt_Hr.length; iRead++)
      {
        scAjaxFieldRead(ajax_field_Dt_Hr[iRead], ajax_read_only[ajax_field_Dt_Hr[iRead]]);
      }
    }
    if (oResp["readOnly"])
    {
      for (iRead = 0; iRead < oResp["readOnly"].length; iRead++)
      {
        if (ajax_read_only[ oResp["readOnly"][iRead][0] ])
        {
          scAjaxFieldRead(oResp["readOnly"][iRead][0], oResp["readOnly"][iRead][1]);
        }
        else if (oResp["rsSize"])
        {
          for (var i = 0; i <= oResp["rsSize"]; i++)
          {
            if (ajax_read_only[ oResp["readOnly"][iRead][0] + i ])
            {
              scAjaxFieldRead(oResp["readOnly"][iRead][0] + i, oResp["readOnly"][iRead][1]);
            }
          }
        }
      }
    }
  } // scAjaxSetReadonly

  function scAjaxFieldRead(sField, sStatus)
  {
    if ("on" == sStatus)
    {
      var sDisplayOff = "none";
      var sDisplayOn  = "";
    }
    else
    {
      var sDisplayOff = "";
      var sDisplayOn  = "none";
    }
    if (document.getElementById("id_read_off_" + sField))
    {
      document.getElementById("id_read_off_" + sField).style.display = sDisplayOff;
    }
    if (document.getElementById("id_sc_dragdrop_" + sField))
    {
      document.getElementById("id_sc_dragdrop_" + sField).style.display = sDisplayOff;
    }
    if (document.getElementById("id_read_on_" + sField))
    {
      document.getElementById("id_read_on_" + sField).style.display = sDisplayOn;
    }
  } // scAjaxFieldRead

  function scAjaxSetBtnVars()
  {
    if (oResp["btnVars"])
    {
      for (iBtn = 0; iBtn < oResp["btnVars"].length; iBtn++)
      {
        eval(oResp["btnVars"][iBtn][0] + " = scAjaxSpecCharParser('" + oResp["btnVars"][iBtn][1] + "');");
      }
    }
  } // scAjaxSetBtnVars

  function scAjaxClearText(sFormField)
  {
    document.F1.elements[sFormField].value = "";
  } // scAjaxClearText

  function scAjaxClearLabel(sFormField)
  {
    document.getElementById("id_ajax_label_" + sFormField).innerHTML = "";
  } // scAjaxClearLabel

  function scAjaxClearSelect(sFormField)
  {
    document.F1.elements[sFormField].length = 0;
  } // scAjaxClearSelect

  function scAjaxClearCheckbox(sFormField)
  {
    document.getElementById("idAjaxCheckbox_" + sFormField).innerHTML = "";
  } // scAjaxClearCheckbox

  function scAjaxClearRadio(sFormField)
  {
    document.getElementById("idAjaxRadio_" + sFormField).innerHTML = "";
  } // scAjaxClearRadio

  function scAjaxClearEditorHtml(sFormField)
  {
    if(tinymce.majorVersion > 3)
        {
                var oFormField = tinyMCE.get(sFieldName);
        }
        else
        {
                var oFormField = tinyMCE.getInstanceById(sFieldName);
        }
    oFormField.setContent("");
  } // scAjaxClearEditorHtml

  function scCheckPagesWithoutBlock()
  {
	var page_id, block_id, has_block_shown;
    for (page_id in ajax_page_blocks) {
	  has_block_shown = false;
      for (block_id in ajax_page_blocks[page_id]) {
		console.log(page_id + ' ' + ajax_page_blocks[page_id][block_id]);
		console.log($("#div_" + ajax_block_id[ajax_page_blocks[page_id][block_id]]).css('display'));
        //$("#div_" + ajax_block_id[block_id]);
      }
    }
  }

  function scAjaxJavascript()
  {
    if (oResp["ajaxJavascript"])
    {
      var sJsFunc = "";
      for (var i = 0; i < oResp["ajaxJavascript"].length; i++)
      {
        sJsFunc = scAjaxSpecCharParser(oResp["ajaxJavascript"][i][0]);
        if ("" != sJsFunc)
        {
          var aParam = new Array();
          if (oResp["ajaxJavascript"][i][1] && 0 < oResp["ajaxJavascript"][i][1].length)
          {
            for (var j = 0; j < oResp["ajaxJavascript"][i][1].length; j++)
            {
              aParam.push("'" + oResp["ajaxJavascript"][i][1][j] + "'");
            }
          }
          eval("if (" + sJsFunc + ") { " + sJsFunc + "(" + aParam.join(", ") + ") }");
        }
      }
    }
  } // scAjaxJavascript

  function scAjaxAlert(callbackOk)
  {
    if (oResp["ajaxAlert"] && oResp["ajaxAlert"]["message"] && "" != oResp["ajaxAlert"]["message"])
    {
      scJs_alert(oResp["ajaxAlert"]["message"], callbackOk, oResp["ajaxAlert"]["params"]);
    }
    else
    {
      callbackOk();
    }
  } // scAjaxAlert

	function scJs_alert_default(message, callbackOk) {
		alert(message);
		if (typeof callbackOk == "function") {
			callbackOk();
		}
	} // scJs_alert_default

	function scJs_confirm_default(message, callbackOk, callbackCancel) {
		if (confirm(message)) {
			callbackOk();
		}
		else {
			callbackCancel();
		}
	} // scJs_confirm_default

  function scAjaxMessage(oTemp)
  {
    if (oTemp && oTemp != null)
    {
        oResp = oTemp;
    }
    if (oResp["ajaxMessage"] && oResp["ajaxMessage"]["message"] && "" != oResp["ajaxMessage"]["message"])
    {
      var sTitle    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["title"])        ? oResp["ajaxMessage"]["title"]               : scMsgDefTitle,
          bModal    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["modal"])        ? ("Y" == oResp["ajaxMessage"]["modal"])      : false,
          iTimeout  = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["timeout"])      ? parseInt(oResp["ajaxMessage"]["timeout"])   : 0,
          bButton   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["button"])       ? ("Y" == oResp["ajaxMessage"]["button"])     : false,
          sButton   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["button_label"]) ? oResp["ajaxMessage"]["button_label"]        : "Ok",
          iTop      = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["top"])          ? parseInt(oResp["ajaxMessage"]["top"])       : 0,
          iLeft     = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["left"])         ? parseInt(oResp["ajaxMessage"]["left"])      : 0,
          iWidth    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["width"])        ? parseInt(oResp["ajaxMessage"]["width"])     : 0,
          iHeight   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["height"])       ? parseInt(oResp["ajaxMessage"]["height"])    : 0,
          bClose    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["show_close"])   ? ("Y" == oResp["ajaxMessage"]["show_close"]) : true,
          bBodyIcon = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["body_icon"])    ? ("Y" == oResp["ajaxMessage"]["body_icon"])  : true,
          sRedir    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["redir"])        ? oResp["ajaxMessage"]["redir"]               : "",
          sTarget   = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["redir_target"]) ? oResp["ajaxMessage"]["redir_target"]        : "",
          sParam    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["redir_par"])    ? oResp["ajaxMessage"]["redir_par"]           : "",
          bToast    = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["toast"])        ? ("Y" == oResp["ajaxMessage"]["toast"])      : false,
          sToastPos = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["toast_pos"])    ? oResp["ajaxMessage"]["toast_pos"]           : "",
          sType     = (oResp["ajaxMessage"] && oResp["ajaxMessage"]["type"])         ? oResp["ajaxMessage"]["type"]                : "";
      if (typeof scDisplayUserMessage == "function") {
        scDisplayUserMessage(oResp["ajaxMessage"]["message"]);
      }
      else {
		  var params = {
			  title: sTitle,
			  message: oResp["ajaxMessage"]["message"],
			  isModal: bModal,
			  timeout: iTimeout,
			  showButton: bButton,
			  buttonLabel: sButton,
			  topPos: iTop,
			  leftPos: iLeft,
			  width: iWidth,
			  height: iHeight,
			  redirUrl: sRedir,
			  redirTarget: sTarget,
			  redirParam: sParam,
			  showClose: bClose,
			  showBodyIcon: bBodyIcon,
			  isToast: bToast,
			  toastPos: sToastPos,
			  type: sType
		  };
        _scAjaxShowMessage(params);
      }
    }
  } // scAjaxMessage

  function scAjaxResponse(sResp)
  {
    eval("var oResp = " + sResp);
    return oResp;
  } // scAjaxResponse

  function scAjaxBreakLine(input)
  {
      if (null == input)
      {
          return "";
      }
      input += "";
      while (input.lastIndexOf(String.fromCharCode(10)) > -1)
      {
         input = input.replace(String.fromCharCode(10), '<br>');
      }
      return input;
  } // scAjaxBreakLine

  function scAjaxProtectBreakLine(input)
  {
      if (null == input)
      {
          return "";
      }
      var input1 = input + "";
      while (input1.lastIndexOf(String.fromCharCode(10)) > -1)
      {
         input1 = input1.replace(String.fromCharCode(10), '#@NM#@');
      }
      return input1;
  } // scAjaxProtectBreakLine

  function scAjaxReturnBreakLine(input)
  {
      if (null == input)
      {
          return "";
      }
      while (input.lastIndexOf('#@NM#@') > -1)
      {
         input = input.replace('#@NM#@', String.fromCharCode(10));
      }
      return input;
  } // scAjaxReturnBreakLine

  function scOpenMasterDetail(widget, url)
  {
	  var iframe = $(parent.document).find("[name='" +  widget+ "']");
	  iframe.attr("src", url);
  } // scOpenMasterDetail

  function scMoveMasterDetail(widget)
  {
	  var iframe = $(parent.document).find("[name='" +  widget+ "']");
	  iframe[0].contentWindow.nm_move("apl_detalhe", true);
  } // scMoveMasterDetail

	function scAjaxError_markList() {
	    if ('undefined' == typeof oResp.errList) {
	        return;
	    }
		var i, fieldName, fieldList = new Array();
		for (i = 0; i < oResp.errList.length; i++) {
			fieldName = oResp.errList[i]["fldName"];
			if (oResp.errList[i]["numLinha"]) {
				fieldName += oResp.errList[i]["numLinha"];
			}
            fieldList.push(fieldName);
		}
		scAjaxError_markFieldList(fieldList);
	} // scAjaxError_markList

	function scAjaxError_markFieldList(fieldList) {
		var i;
		for (i = 0; i < fieldList.length; i++) {
            scAjaxError_markField(fieldList[i]);
		}
	} // scAjaxError_markFieldList

	function scAjaxError_unmarkList() {
		var i;
		for (i = 0; i < ajax_field_list.length; i++) {
            scAjaxError_unmarkField(ajax_field_list[i]);
		}
	} // scAjaxError_unmarkList

	function scAjaxError_markField(fieldName) {
		var $oField = $("#id_sc_field_" + fieldName);
		if (0 < $oField.length) {
			scAjax_applyFieldErrorStyle($oField);
		}
	} // scAjaxError_markField

	function scAjaxError_unmarkField(fieldName) {
		var $oField = $("#id_sc_field_" + fieldName);
		if (0 < $oField.length) {
			scAjax_removeFieldErrorStyle($oField);
		}
	} // scAjaxError_unmarkField

	function scAjax_displayEmptyForm() {
        $("#sc-ui-empty-form").show();
        $(".sc-ui-page-tab-line").hide();
        $("#sc-id-required-row").hide();
        sc_hide_gs_form_concepto_laboral_mob_form();
	}

  function scAjax_applyFieldErrorStyle(fieldObj) {
    if (fieldObj.hasClass("sc-ui-pwd-toggle")) {
        fieldObj.addClass(sc_css_status_pwd_text);
        fieldObj.parent().addClass(sc_css_status_pwd_box);
      } else {
        fieldObj.addClass(sc_css_status);
      }
  }

  function scAjax_removeFieldErrorStyle(fieldObj) {
    if (fieldObj.hasClass("sc-ui-pwd-toggle")) {
        fieldObj.removeClass(sc_css_status_pwd_text);
        fieldObj.parent().removeClass(sc_css_status_pwd_box);
      } else {
        fieldObj.removeClass(sc_css_status);
      }
  }

  function scAjax_formReload() {
    nm_move('igual');
  }

  var scFormHasChanged = false;

  function scMarkFormAsChanged() {
    scFormHasChanged = true;
  }

  function scResetFormChanges() {
    scFormHasChanged = false;
  }

  var isRunning_scFormClose_F5 = false;
  function scFormClose_F5(exitUrl) {
    if (isRunning_scFormClose_F5) {
      return;
    }
    isRunning_scFormClose_F5 = true;
    setTimeout(function() { isRunning_scFormClose_F5 = false; }, 3000);

    document.F5.action = exitUrl;
    document.F5.submit();

  }

  var isRunning_scFormClose_F6 = false;
  function scFormClose_F6(exitUrl) {
    if (isRunning_scFormClose_F6) {
      return;
    }
    isRunning_scFormClose_F6 = true;
    setTimeout(function() { isRunning_scFormClose_F6 = false; }, 3000);

    document.F6.action = exitUrl;
    document.F6.submit();

  }

  // ---------- Validate restricciones
  function do_ajax_gs_form_concepto_laboral_mob_validate_restricciones()
  {
    var nomeCampo_restricciones = "restricciones";
    var var_restricciones = scAjaxGetFieldRadio(nomeCampo_restricciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_restricciones(var_restricciones, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_restricciones_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_restricciones

  function do_ajax_gs_form_concepto_laboral_mob_validate_restricciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "restricciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_restricciones_cb

  // ---------- Validate plantilla
  function do_ajax_gs_form_concepto_laboral_mob_validate_plantilla()
  {
    var nomeCampo_plantilla = "plantilla";
    var var_plantilla = scAjaxGetFieldSelect(nomeCampo_plantilla);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_plantilla(var_plantilla, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_plantilla

  function do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "plantilla";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_cb

  // ---------- Validate obs_restricciones
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones()
  {
    var nomeCampo_obs_restricciones = "obs_restricciones";
    var var_obs_restricciones = scAjaxGetFieldText(nomeCampo_obs_restricciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones(var_obs_restricciones, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_restricciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_restricciones_cb

  // ---------- Validate concepto_medico
  function do_ajax_gs_form_concepto_laboral_mob_validate_concepto_medico()
  {
    var nomeCampo_concepto_medico = "concepto_medico";
    var var_concepto_medico = scAjaxGetFieldRadio(nomeCampo_concepto_medico);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_concepto_medico(var_concepto_medico, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_concepto_medico_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_concepto_medico

  function do_ajax_gs_form_concepto_laboral_mob_validate_concepto_medico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "concepto_medico";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_concepto_medico_cb

  // ---------- Validate concepto_otro
  function do_ajax_gs_form_concepto_laboral_mob_validate_concepto_otro()
  {
    var nomeCampo_concepto_otro = "concepto_otro";
    var var_concepto_otro = scAjaxGetFieldText(nomeCampo_concepto_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_concepto_otro(var_concepto_otro, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_concepto_otro_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_concepto_otro

  function do_ajax_gs_form_concepto_laboral_mob_validate_concepto_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "concepto_otro";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_concepto_otro_cb

  // ---------- Validate presunta_enfermedad
  function do_ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad()
  {
    var nomeCampo_presunta_enfermedad = "presunta_enfermedad";
    var var_presunta_enfermedad = scAjaxGetFieldRadio(nomeCampo_presunta_enfermedad);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad(var_presunta_enfermedad, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad

  function do_ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "presunta_enfermedad";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_presunta_enfermedad_cb

  // ---------- Validate obs_presunta
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_presunta()
  {
    var nomeCampo_obs_presunta = "obs_presunta";
    var var_obs_presunta = scAjaxGetFieldText(nomeCampo_obs_presunta);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_presunta(var_obs_presunta, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_presunta_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_presunta

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_presunta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_presunta";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_presunta_cb

  // ---------- Validate secuelas_accidente
  function do_ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente()
  {
    var nomeCampo_secuelas_accidente = "secuelas_accidente";
    var var_secuelas_accidente = scAjaxGetFieldRadio(nomeCampo_secuelas_accidente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente(var_secuelas_accidente, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente

  function do_ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "secuelas_accidente";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_secuelas_accidente_cb

  // ---------- Validate obs_secuelas
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas()
  {
    var nomeCampo_obs_secuelas = "obs_secuelas";
    var var_obs_secuelas = scAjaxGetFieldText(nomeCampo_obs_secuelas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas(var_obs_secuelas, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_secuelas";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_secuelas_cb

  // ---------- Validate enfermedad_calificada
  function do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada()
  {
    var nomeCampo_enfermedad_calificada = "enfermedad_calificada";
    var var_enfermedad_calificada = scAjaxGetFieldRadio(nomeCampo_enfermedad_calificada);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada(var_enfermedad_calificada, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada

  function do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "enfermedad_calificada";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_calificada_cb

  // ---------- Validate obs_calificada
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_calificada()
  {
    var nomeCampo_obs_calificada = "obs_calificada";
    var var_obs_calificada = scAjaxGetFieldText(nomeCampo_obs_calificada);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_calificada(var_obs_calificada, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_calificada_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_calificada

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_calificada_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_calificada";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_calificada_cb

  // ---------- Validate enfermedad_comun
  function do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun()
  {
    var nomeCampo_enfermedad_comun = "enfermedad_comun";
    var var_enfermedad_comun = scAjaxGetFieldRadio(nomeCampo_enfermedad_comun);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun(var_enfermedad_comun, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun

  function do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "enfermedad_comun";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_enfermedad_comun_cb

  // ---------- Validate obs_comun
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_comun()
  {
    var nomeCampo_obs_comun = "obs_comun";
    var var_obs_comun = scAjaxGetFieldText(nomeCampo_obs_comun);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_comun(var_obs_comun, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_comun_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_comun

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_comun_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_comun";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_comun_cb

  // ---------- Validate fecha_retiro
  function do_ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro()
  {
    var nomeCampo_fecha_retiro = "fecha_retiro";
    var var_fecha_retiro = scAjaxGetFieldText(nomeCampo_fecha_retiro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro(var_fecha_retiro, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro

  function do_ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fecha_retiro";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_fecha_retiro_cb

  // ---------- Validate observaciones_concepto
  function do_ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto()
  {
    var nomeCampo_observaciones_concepto = "observaciones_concepto";
    var var_observaciones_concepto = scAjaxGetFieldText(nomeCampo_observaciones_concepto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto(var_observaciones_concepto, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto

  function do_ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "observaciones_concepto";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_observaciones_concepto_cb

  // ---------- Validate requ_alturas
  function do_ajax_gs_form_concepto_laboral_mob_validate_requ_alturas()
  {
    var nomeCampo_requ_alturas = "requ_alturas";
    var var_requ_alturas = scAjaxGetFieldRadio(nomeCampo_requ_alturas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_requ_alturas(var_requ_alturas, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_requ_alturas_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_requ_alturas

  function do_ajax_gs_form_concepto_laboral_mob_validate_requ_alturas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "requ_alturas";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_requ_alturas_cb

  // ---------- Validate obs_alturas
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_alturas()
  {
    var nomeCampo_obs_alturas = "obs_alturas";
    var var_obs_alturas = scAjaxGetFieldText(nomeCampo_obs_alturas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_alturas(var_obs_alturas, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_alturas_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_alturas

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_alturas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_alturas";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_alturas_cb

  // ---------- Validate requ_confinados
  function do_ajax_gs_form_concepto_laboral_mob_validate_requ_confinados()
  {
    var nomeCampo_requ_confinados = "requ_confinados";
    var var_requ_confinados = scAjaxGetFieldRadio(nomeCampo_requ_confinados);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_requ_confinados(var_requ_confinados, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_requ_confinados_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_requ_confinados

  function do_ajax_gs_form_concepto_laboral_mob_validate_requ_confinados_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "requ_confinados";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_requ_confinados_cb

  // ---------- Validate obs_confinados
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_confinados()
  {
    var nomeCampo_obs_confinados = "obs_confinados";
    var var_obs_confinados = scAjaxGetFieldText(nomeCampo_obs_confinados);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_confinados(var_obs_confinados, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_confinados_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_confinados

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_confinados_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_confinados";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_confinados_cb

  // ---------- Validate requ_alimentos
  function do_ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos()
  {
    var nomeCampo_requ_alimentos = "requ_alimentos";
    var var_requ_alimentos = scAjaxGetFieldRadio(nomeCampo_requ_alimentos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos(var_requ_alimentos, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos

  function do_ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "requ_alimentos";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_requ_alimentos_cb

  // ---------- Validate obs_alimentos
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos()
  {
    var nomeCampo_obs_alimentos = "obs_alimentos";
    var var_obs_alimentos = scAjaxGetFieldText(nomeCampo_obs_alimentos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos(var_obs_alimentos, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_alimentos";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_alimentos_cb

  // ---------- Validate dejar_fumar
  function do_ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar()
  {
    var nomeCampo_dejar_fumar = "dejar_fumar";
    var var_dejar_fumar = scAjaxGetFieldCheckbox(nomeCampo_dejar_fumar, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar(var_dejar_fumar, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar

  function do_ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dejar_fumar";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_dejar_fumar_cb

  // ---------- Validate obs_dejarfumar
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar()
  {
    var nomeCampo_obs_dejarfumar = "obs_dejarfumar";
    var var_obs_dejarfumar = scAjaxGetFieldText(nomeCampo_obs_dejarfumar);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar(var_obs_dejarfumar, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_dejarfumar";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_dejarfumar_cb

  // ---------- Validate habitos_saludables
  function do_ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables()
  {
    var nomeCampo_habitos_saludables = "habitos_saludables";
    var var_habitos_saludables = scAjaxGetFieldCheckbox(nomeCampo_habitos_saludables, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables(var_habitos_saludables, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables

  function do_ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "habitos_saludables";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_habitos_saludables_cb

  // ---------- Validate obs_habitos
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_habitos()
  {
    var nomeCampo_obs_habitos = "obs_habitos";
    var var_obs_habitos = scAjaxGetFieldText(nomeCampo_obs_habitos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_habitos(var_obs_habitos, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_habitos_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_habitos

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_habitos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_habitos";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_habitos_cb

  // ---------- Validate fortaleci_muscular
  function do_ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular()
  {
    var nomeCampo_fortaleci_muscular = "fortaleci_muscular";
    var var_fortaleci_muscular = scAjaxGetFieldCheckbox(nomeCampo_fortaleci_muscular, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular(var_fortaleci_muscular, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular

  function do_ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fortaleci_muscular";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_fortaleci_muscular_cb

  // ---------- Validate obs_fortaleci
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci()
  {
    var nomeCampo_obs_fortaleci = "obs_fortaleci";
    var var_obs_fortaleci = scAjaxGetFieldText(nomeCampo_obs_fortaleci);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci(var_obs_fortaleci, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_fortaleci";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_fortaleci_cb

  // ---------- Validate control_peso
  function do_ajax_gs_form_concepto_laboral_mob_validate_control_peso()
  {
    var nomeCampo_control_peso = "control_peso";
    var var_control_peso = scAjaxGetFieldCheckbox(nomeCampo_control_peso, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_control_peso(var_control_peso, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_control_peso_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_control_peso

  function do_ajax_gs_form_concepto_laboral_mob_validate_control_peso_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "control_peso";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_control_peso_cb

  // ---------- Validate obs_controlpeso
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso()
  {
    var nomeCampo_obs_controlpeso = "obs_controlpeso";
    var var_obs_controlpeso = scAjaxGetFieldText(nomeCampo_obs_controlpeso);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso(var_obs_controlpeso, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_controlpeso";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_controlpeso_cb

  // ---------- Validate acti_fisica
  function do_ajax_gs_form_concepto_laboral_mob_validate_acti_fisica()
  {
    var nomeCampo_acti_fisica = "acti_fisica";
    var var_acti_fisica = scAjaxGetFieldCheckbox(nomeCampo_acti_fisica, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_acti_fisica(var_acti_fisica, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_acti_fisica_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_acti_fisica

  function do_ajax_gs_form_concepto_laboral_mob_validate_acti_fisica_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "acti_fisica";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_acti_fisica_cb

  // ---------- Validate obs_acti
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_acti()
  {
    var nomeCampo_obs_acti = "obs_acti";
    var var_obs_acti = scAjaxGetFieldText(nomeCampo_obs_acti);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_acti(var_obs_acti, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_acti_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_acti

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_acti_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_acti";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_acti_cb

  // ---------- Validate hacer_deporte
  function do_ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte()
  {
    var nomeCampo_hacer_deporte = "hacer_deporte";
    var var_hacer_deporte = scAjaxGetFieldCheckbox(nomeCampo_hacer_deporte, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte(var_hacer_deporte, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte

  function do_ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "hacer_deporte";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_hacer_deporte_cb

  // ---------- Validate obs_deporte
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_deporte()
  {
    var nomeCampo_obs_deporte = "obs_deporte";
    var var_obs_deporte = scAjaxGetFieldText(nomeCampo_obs_deporte);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_deporte(var_obs_deporte, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_deporte_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_deporte

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_deporte_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_deporte";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_deporte_cb

  // ---------- Validate dejar_alcohol
  function do_ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol()
  {
    var nomeCampo_dejar_alcohol = "dejar_alcohol";
    var var_dejar_alcohol = scAjaxGetFieldCheckbox(nomeCampo_dejar_alcohol, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol(var_dejar_alcohol, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol

  function do_ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dejar_alcohol";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_dejar_alcohol_cb

  // ---------- Validate obs_alcohol
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol()
  {
    var nomeCampo_obs_alcohol = "obs_alcohol";
    var var_obs_alcohol = scAjaxGetFieldText(nomeCampo_obs_alcohol);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol(var_obs_alcohol, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_alcohol";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_alcohol_cb

  // ---------- Validate dieta
  function do_ajax_gs_form_concepto_laboral_mob_validate_dieta()
  {
    var nomeCampo_dieta = "dieta";
    var var_dieta = scAjaxGetFieldCheckbox(nomeCampo_dieta, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_dieta(var_dieta, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_dieta_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_dieta

  function do_ajax_gs_form_concepto_laboral_mob_validate_dieta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dieta";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_dieta_cb

  // ---------- Validate obs_dieta
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_dieta()
  {
    var nomeCampo_obs_dieta = "obs_dieta";
    var var_obs_dieta = scAjaxGetFieldText(nomeCampo_obs_dieta);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_dieta(var_obs_dieta, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_dieta_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_dieta

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_dieta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_dieta";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_dieta_cb

  // ---------- Validate manejo_medico
  function do_ajax_gs_form_concepto_laboral_mob_validate_manejo_medico()
  {
    var nomeCampo_manejo_medico = "manejo_medico";
    var var_manejo_medico = scAjaxGetFieldCheckbox(nomeCampo_manejo_medico, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_manejo_medico(var_manejo_medico, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_manejo_medico_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_manejo_medico

  function do_ajax_gs_form_concepto_laboral_mob_validate_manejo_medico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "manejo_medico";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_manejo_medico_cb

  // ---------- Validate obs_manejo
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_manejo()
  {
    var nomeCampo_obs_manejo = "obs_manejo";
    var var_obs_manejo = scAjaxGetFieldText(nomeCampo_obs_manejo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_manejo(var_obs_manejo, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_manejo_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_manejo

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_manejo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_manejo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_manejo_cb

  // ---------- Validate seguimiento_arp
  function do_ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp()
  {
    var nomeCampo_seguimiento_arp = "seguimiento_arp";
    var var_seguimiento_arp = scAjaxGetFieldCheckbox(nomeCampo_seguimiento_arp, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp(var_seguimiento_arp, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp

  function do_ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "seguimiento_arp";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_seguimiento_arp_cb

  // ---------- Validate obs_seguimiento
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento()
  {
    var nomeCampo_obs_seguimiento = "obs_seguimiento";
    var var_obs_seguimiento = scAjaxGetFieldText(nomeCampo_obs_seguimiento);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento(var_obs_seguimiento, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_seguimiento";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_seguimiento_cb

  // ---------- Validate remision_eps
  function do_ajax_gs_form_concepto_laboral_mob_validate_remision_eps()
  {
    var nomeCampo_remision_eps = "remision_eps";
    var var_remision_eps = scAjaxGetFieldCheckbox(nomeCampo_remision_eps, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_remision_eps(var_remision_eps, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_remision_eps_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_remision_eps

  function do_ajax_gs_form_concepto_laboral_mob_validate_remision_eps_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "remision_eps";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_remision_eps_cb

  // ---------- Validate obs_remision
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_remision()
  {
    var nomeCampo_obs_remision = "obs_remision";
    var var_obs_remision = scAjaxGetFieldText(nomeCampo_obs_remision);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_remision(var_obs_remision, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_remision_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_remision

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_remision_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_remision";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_remision_cb

  // ---------- Validate medias_antivarices
  function do_ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices()
  {
    var nomeCampo_medias_antivarices = "medias_antivarices";
    var var_medias_antivarices = scAjaxGetFieldCheckbox(nomeCampo_medias_antivarices, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices(var_medias_antivarices, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices

  function do_ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "medias_antivarices";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_medias_antivarices_cb

  // ---------- Validate obs_medias
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_medias()
  {
    var nomeCampo_obs_medias = "obs_medias";
    var var_obs_medias = scAjaxGetFieldText(nomeCampo_obs_medias);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_medias(var_obs_medias, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_medias_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_medias

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_medias_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_medias";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_medias_cb

  // ---------- Validate gafas_formuladas
  function do_ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas()
  {
    var nomeCampo_gafas_formuladas = "gafas_formuladas";
    var var_gafas_formuladas = scAjaxGetFieldCheckbox(nomeCampo_gafas_formuladas, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas(var_gafas_formuladas, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas

  function do_ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "gafas_formuladas";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_gafas_formuladas_cb

  // ---------- Validate obs_gafas
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_gafas()
  {
    var nomeCampo_obs_gafas = "obs_gafas";
    var var_obs_gafas = scAjaxGetFieldText(nomeCampo_obs_gafas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_gafas(var_obs_gafas, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_gafas_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_gafas

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_gafas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_gafas";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_gafas_cb

  // ---------- Validate correccion_visual
  function do_ajax_gs_form_concepto_laboral_mob_validate_correccion_visual()
  {
    var nomeCampo_correccion_visual = "correccion_visual";
    var var_correccion_visual = scAjaxGetFieldCheckbox(nomeCampo_correccion_visual, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_correccion_visual(var_correccion_visual, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_correccion_visual_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_correccion_visual

  function do_ajax_gs_form_concepto_laboral_mob_validate_correccion_visual_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "correccion_visual";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_correccion_visual_cb

  // ---------- Validate obs_visual
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_visual()
  {
    var nomeCampo_obs_visual = "obs_visual";
    var var_obs_visual = scAjaxGetFieldText(nomeCampo_obs_visual);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_visual(var_obs_visual, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_visual_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_visual

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_visual_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_visual";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_visual_cb

  // ---------- Validate visual_control
  function do_ajax_gs_form_concepto_laboral_mob_validate_visual_control()
  {
    var nomeCampo_visual_control = "visual_control";
    var var_visual_control = scAjaxGetFieldCheckbox(nomeCampo_visual_control, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_visual_control(var_visual_control, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_visual_control_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_visual_control

  function do_ajax_gs_form_concepto_laboral_mob_validate_visual_control_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "visual_control";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_visual_control_cb

  // ---------- Validate obs_visualcontrol
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol()
  {
    var nomeCampo_obs_visualcontrol = "obs_visualcontrol";
    var var_obs_visualcontrol = scAjaxGetFieldText(nomeCampo_obs_visualcontrol);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol(var_obs_visualcontrol, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_visualcontrol";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_visualcontrol_cb

  // ---------- Validate audio_control
  function do_ajax_gs_form_concepto_laboral_mob_validate_audio_control()
  {
    var nomeCampo_audio_control = "audio_control";
    var var_audio_control = scAjaxGetFieldCheckbox(nomeCampo_audio_control, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_audio_control(var_audio_control, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_audio_control_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_audio_control

  function do_ajax_gs_form_concepto_laboral_mob_validate_audio_control_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "audio_control";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_audio_control_cb

  // ---------- Validate obs_audiocontrol
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol()
  {
    var nomeCampo_obs_audiocontrol = "obs_audiocontrol";
    var var_obs_audiocontrol = scAjaxGetFieldText(nomeCampo_obs_audiocontrol);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol(var_obs_audiocontrol, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_audiocontrol";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_audiocontrol_cb

  // ---------- Validate espriometria_control
  function do_ajax_gs_form_concepto_laboral_mob_validate_espriometria_control()
  {
    var nomeCampo_espriometria_control = "espriometria_control";
    var var_espriometria_control = scAjaxGetFieldCheckbox(nomeCampo_espriometria_control, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_espriometria_control(var_espriometria_control, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_espriometria_control_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_espriometria_control

  function do_ajax_gs_form_concepto_laboral_mob_validate_espriometria_control_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "espriometria_control";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_espriometria_control_cb

  // ---------- Validate obs_espirometria
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria()
  {
    var nomeCampo_obs_espirometria = "obs_espirometria";
    var var_obs_espirometria = scAjaxGetFieldText(nomeCampo_obs_espirometria);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria(var_obs_espirometria, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_espirometria";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_espirometria_cb

  // ---------- Validate especialista
  function do_ajax_gs_form_concepto_laboral_mob_validate_especialista()
  {
    var nomeCampo_especialista = "especialista";
    var var_especialista = scAjaxGetFieldCheckbox(nomeCampo_especialista, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_especialista(var_especialista, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_especialista_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_especialista

  function do_ajax_gs_form_concepto_laboral_mob_validate_especialista_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "especialista";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_especialista_cb

  // ---------- Validate obs_especialista
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_especialista()
  {
    var nomeCampo_obs_especialista = "obs_especialista";
    var var_obs_especialista = scAjaxGetFieldText(nomeCampo_obs_especialista);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_especialista(var_obs_especialista, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_especialista_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_especialista

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_especialista_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_especialista";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_especialista_cb

  // ---------- Validate uso_epp
  function do_ajax_gs_form_concepto_laboral_mob_validate_uso_epp()
  {
    var nomeCampo_uso_epp = "uso_epp";
    var var_uso_epp = scAjaxGetFieldCheckbox(nomeCampo_uso_epp, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_uso_epp(var_uso_epp, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_uso_epp_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_uso_epp

  function do_ajax_gs_form_concepto_laboral_mob_validate_uso_epp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "uso_epp";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_uso_epp_cb

  // ---------- Validate obs_epp
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_epp()
  {
    var nomeCampo_obs_epp = "obs_epp";
    var var_obs_epp = scAjaxGetFieldText(nomeCampo_obs_epp);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_epp(var_obs_epp, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_epp_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_epp

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_epp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_epp";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_epp_cb

  // ---------- Validate sve_visual
  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_visual()
  {
    var nomeCampo_sve_visual = "sve_visual";
    var var_sve_visual = scAjaxGetFieldCheckbox(nomeCampo_sve_visual, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_sve_visual(var_sve_visual, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_sve_visual_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_visual

  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_visual_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sve_visual";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_visual_cb

  // ---------- Validate obs_svevisual
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual()
  {
    var nomeCampo_obs_svevisual = "obs_svevisual";
    var var_obs_svevisual = scAjaxGetFieldText(nomeCampo_obs_svevisual);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual(var_obs_svevisual, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_svevisual";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_svevisual_cb

  // ---------- Validate sve_auditivo
  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo()
  {
    var nomeCampo_sve_auditivo = "sve_auditivo";
    var var_sve_auditivo = scAjaxGetFieldCheckbox(nomeCampo_sve_auditivo, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo(var_sve_auditivo, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo

  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sve_auditivo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_auditivo_cb

  // ---------- Validate obs_sveauditivo
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo()
  {
    var nomeCampo_obs_sveauditivo = "obs_sveauditivo";
    var var_obs_sveauditivo = scAjaxGetFieldText(nomeCampo_obs_sveauditivo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo(var_obs_sveauditivo, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_sveauditivo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveauditivo_cb

  // ---------- Validate sve_cardio
  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_cardio()
  {
    var nomeCampo_sve_cardio = "sve_cardio";
    var var_sve_cardio = scAjaxGetFieldCheckbox(nomeCampo_sve_cardio, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_sve_cardio(var_sve_cardio, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_sve_cardio_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_cardio

  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_cardio_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sve_cardio";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_cardio_cb

  // ---------- Validate obs_cardio
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_cardio()
  {
    var nomeCampo_obs_cardio = "obs_cardio";
    var var_obs_cardio = scAjaxGetFieldText(nomeCampo_obs_cardio);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_cardio(var_obs_cardio, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_cardio_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_cardio

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_cardio_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_cardio";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_cardio_cb

  // ---------- Validate pausa_activa
  function do_ajax_gs_form_concepto_laboral_mob_validate_pausa_activa()
  {
    var nomeCampo_pausa_activa = "pausa_activa";
    var var_pausa_activa = scAjaxGetFieldCheckbox(nomeCampo_pausa_activa, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_pausa_activa(var_pausa_activa, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_pausa_activa_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_pausa_activa

  function do_ajax_gs_form_concepto_laboral_mob_validate_pausa_activa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "pausa_activa";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_pausa_activa_cb

  // ---------- Validate obs_pausa
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_pausa()
  {
    var nomeCampo_obs_pausa = "obs_pausa";
    var var_obs_pausa = scAjaxGetFieldText(nomeCampo_obs_pausa);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_pausa(var_obs_pausa, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_pausa_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_pausa

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_pausa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_pausa";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_pausa_cb

  // ---------- Validate sve_osteo
  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_osteo()
  {
    var nomeCampo_sve_osteo = "sve_osteo";
    var var_sve_osteo = scAjaxGetFieldCheckbox(nomeCampo_sve_osteo, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_sve_osteo(var_sve_osteo, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_sve_osteo_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_osteo

  function do_ajax_gs_form_concepto_laboral_mob_validate_sve_osteo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sve_osteo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_sve_osteo_cb

  // ---------- Validate obs_sveosteo
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo()
  {
    var nomeCampo_obs_sveosteo = "obs_sveosteo";
    var var_obs_sveosteo = scAjaxGetFieldText(nomeCampo_obs_sveosteo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo(var_obs_sveosteo, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_sveosteo";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_sveosteo_cb

  // ---------- Validate doble_auditiva
  function do_ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva()
  {
    var nomeCampo_doble_auditiva = "doble_auditiva";
    var var_doble_auditiva = scAjaxGetFieldCheckbox(nomeCampo_doble_auditiva, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva(var_doble_auditiva, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva

  function do_ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "doble_auditiva";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_doble_auditiva_cb

  // ---------- Validate obs_dobleauditiva
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva()
  {
    var nomeCampo_obs_dobleauditiva = "obs_dobleauditiva";
    var var_obs_dobleauditiva = scAjaxGetFieldText(nomeCampo_obs_dobleauditiva);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva(var_obs_dobleauditiva, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_dobleauditiva";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_dobleauditiva_cb

  // ---------- Validate peso_mayor
  function do_ajax_gs_form_concepto_laboral_mob_validate_peso_mayor()
  {
    var nomeCampo_peso_mayor = "peso_mayor";
    var var_peso_mayor = scAjaxGetFieldCheckbox(nomeCampo_peso_mayor, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_peso_mayor(var_peso_mayor, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_peso_mayor_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_peso_mayor

  function do_ajax_gs_form_concepto_laboral_mob_validate_peso_mayor_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "peso_mayor";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_peso_mayor_cb

  // ---------- Validate obs_pesomayor
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor()
  {
    var nomeCampo_obs_pesomayor = "obs_pesomayor";
    var var_obs_pesomayor = scAjaxGetFieldText(nomeCampo_obs_pesomayor);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor(var_obs_pesomayor, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_pesomayor";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_pesomayor_cb

  // ---------- Validate capacitacion
  function do_ajax_gs_form_concepto_laboral_mob_validate_capacitacion()
  {
    var nomeCampo_capacitacion = "capacitacion";
    var var_capacitacion = scAjaxGetFieldCheckbox(nomeCampo_capacitacion, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_capacitacion(var_capacitacion, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_capacitacion_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_capacitacion

  function do_ajax_gs_form_concepto_laboral_mob_validate_capacitacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "capacitacion";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_capacitacion_cb

  // ---------- Validate obs_capacitacion
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion()
  {
    var nomeCampo_obs_capacitacion = "obs_capacitacion";
    var var_obs_capacitacion = scAjaxGetFieldText(nomeCampo_obs_capacitacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion(var_obs_capacitacion, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_capacitacion";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_capacitacion_cb

  // ---------- Validate revision_puesto
  function do_ajax_gs_form_concepto_laboral_mob_validate_revision_puesto()
  {
    var nomeCampo_revision_puesto = "revision_puesto";
    var var_revision_puesto = scAjaxGetFieldCheckbox(nomeCampo_revision_puesto, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_revision_puesto(var_revision_puesto, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_revision_puesto_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_revision_puesto

  function do_ajax_gs_form_concepto_laboral_mob_validate_revision_puesto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "revision_puesto";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_revision_puesto_cb

  // ---------- Validate obs_puesto
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_puesto()
  {
    var nomeCampo_obs_puesto = "obs_puesto";
    var var_obs_puesto = scAjaxGetFieldText(nomeCampo_obs_puesto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_puesto(var_obs_puesto, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_puesto_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_puesto

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_puesto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_puesto";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_puesto_cb

  // ---------- Validate reubicacion
  function do_ajax_gs_form_concepto_laboral_mob_validate_reubicacion()
  {
    var nomeCampo_reubicacion = "reubicacion";
    var var_reubicacion = scAjaxGetFieldCheckbox(nomeCampo_reubicacion, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_reubicacion(var_reubicacion, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_reubicacion_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_reubicacion

  function do_ajax_gs_form_concepto_laboral_mob_validate_reubicacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "reubicacion";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_reubicacion_cb

  // ---------- Validate obs_reubicacion
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion()
  {
    var nomeCampo_obs_reubicacion = "obs_reubicacion";
    var var_obs_reubicacion = scAjaxGetFieldText(nomeCampo_obs_reubicacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion(var_obs_reubicacion, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_reubicacion";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_reubicacion_cb

  // ---------- Validate otros
  function do_ajax_gs_form_concepto_laboral_mob_validate_otros()
  {
    var nomeCampo_otros = "otros";
    var var_otros = scAjaxGetFieldCheckbox(nomeCampo_otros, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_otros(var_otros, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_otros_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_otros

  function do_ajax_gs_form_concepto_laboral_mob_validate_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "otros";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_otros_cb

  // ---------- Validate obs_otros
  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_otros()
  {
    var nomeCampo_obs_otros = "obs_otros";
    var var_obs_otros = scAjaxGetFieldText(nomeCampo_obs_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_obs_otros(var_obs_otros, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_obs_otros_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_otros

  function do_ajax_gs_form_concepto_laboral_mob_validate_obs_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "obs_otros";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_obs_otros_cb

  // ---------- Validate plantilla_rec
  function do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec()
  {
    var nomeCampo_plantilla_rec = "plantilla_rec";
    var var_plantilla_rec = scAjaxGetFieldSelect(nomeCampo_plantilla_rec);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec(var_plantilla_rec, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec

  function do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "plantilla_rec";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_plantilla_rec_cb

  // ---------- Validate recomendaciones
  function do_ajax_gs_form_concepto_laboral_mob_validate_recomendaciones()
  {
    var nomeCampo_recomendaciones = "recomendaciones";
    var var_recomendaciones = scAjaxGetFieldText(nomeCampo_recomendaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_concepto_laboral_mob_validate_recomendaciones(var_recomendaciones, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_validate_recomendaciones_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_validate_recomendaciones

  function do_ajax_gs_form_concepto_laboral_mob_validate_recomendaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "recomendaciones";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      var sImgStatus = sc_img_status_ok;
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      var sImgStatus = sc_img_status_err;
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    var $oImg = $('#id_sc_status_' + sFieldValid);
    if (0 < $oImg.length)
    {
      $oImg.attr('src', sImgStatus).css('display', '');
    }
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_gs_form_concepto_laboral_mob_validate_recomendaciones_cb

  // ---------- Event onclick plantilla
  function do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick()
  {
    var var_plantilla = scAjaxGetFieldSelect("plantilla");
    var var_obs_restricciones = scAjaxGetFieldText("obs_restricciones");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick(var_plantilla, var_obs_restricciones, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick

  function do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "plantilla";
    scAjaxUpdateFieldErrors(sFieldValid, "onclick");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    if (!scAjaxHasError())
    {
      scAjaxSetFields();
      scAjaxSetVariables();
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxSetMaster();
    scAjaxAlert(do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick_cb_after_alert);
  } // do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick_cb
  function do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_concepto_laboral_mob_event_plantilla_onclick_cb_after_alert

  // ---------- Event onclick plantilla_rec
  function do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick()
  {
    var var_plantilla_rec = scAjaxGetFieldSelect("plantilla_rec");
    var var_recomendaciones = scAjaxGetFieldText("recomendaciones");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick(var_plantilla_rec, var_recomendaciones, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick

  function do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "plantilla_rec";
    scAjaxUpdateFieldErrors(sFieldValid, "onclick");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors)
    {
      scAjaxHideErrorDisplay(sFieldValid);
    }
    else
    {
      scAjaxShowErrorDisplay(sFieldValid, sFieldErrors);
    }
    if (!scAjaxHasError())
    {
      scAjaxSetFields();
      scAjaxSetVariables();
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxSetMaster();
    scAjaxAlert(do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick_cb_after_alert);
  } // do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick_cb
  function do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_concepto_laboral_mob_event_plantilla_rec_onclick_cb_after_alert
function scAjaxShowErrorDisplay(sErrorId, sErrorMsg) {
	if ("table" != sErrorId && !$("id_error_display_" + sErrorId + "_frame").hasClass('scFormToastDivFixed')) {
		scAjaxShowErrorDisplay_default(sErrorId, sErrorMsg);
	}
	else {
		scAjaxShowErrorDisplay_toast(sErrorId, sErrorMsg);
	}
} // scAjaxShowErrorDisplay

function scAjaxHideErrorDisplay(sErrorId, sErrorMsg) {
	if ("table" != sErrorId && !$("id_error_display_" + sErrorId + "_frame").hasClass('scFormToastDivFixed')) {
		scAjaxHideErrorDisplay_default(sErrorId, sErrorMsg);
	}
	else {
		scAjaxHideErrorDisplay_toast(sErrorId, sErrorMsg);
	}
} // scAjaxHideErrorDisplay

function scAjaxShowErrorDisplay_toast(sErrorId, sErrorMsg) {
	params = {type: 'error'};
	scJs_alert_sweetalert(sErrorMsg, function() { scAjaxHideErrorDisplay(sErrorId, sErrorMsg); }, scJs_sweetalert_params(params));
} // scAjaxShowErrorDisplay_toast

function scAjaxHideErrorDisplay_toast(sErrorId, bForce) {
	if (document.getElementById("id_error_display_" + sErrorId + "_frame")) {
		if (null == bForce) {
			bForce = true;
		}
		if (bForce) {
			var $oField = $('#id_sc_field_' + sErrorId);
			if (0 < $oField.length) {
				$oField.removeClass(sc_css_status);
			}
		}
	}
} // scAjaxHideErrorDisplay_toast

function scAjaxShowMessage(messageType) {
	scAjaxShowMessage_toast(true, messageType);
} // scAjaxShowMessage_toast

function scAjaxHideMessage() {
} // scAjaxHideMessage_toast

function scAjaxShowMessage_toast(isToast, messageType) {
	if (!oResp["msgDisplay"] || !oResp["msgDisplay"]["msgText"]) {
		return;
	}

	if (oResp["msgDisplay"]["toast"] || isToast) {
		_scAjaxShowMessageToast({title: scMsgDefTitle, message: oResp["msgDisplay"]["msgText"], isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, toastPos: "", type: messageType});
	}
	else {
		scJs_alert(oResp["msgDisplay"]["msgText"], scForm_cancel, {});
	}
} // scAjaxShowMessage_toast

function _scAjaxShowMessageToast(params) {
	var sweetAlertParams = {toast: true, showConfirmButton: false};

	if ("" != params["type"]) {
		sweetAlertParams["type"] = params["type"];
	}

	if ("" != params["title"]) {
		sweetAlertParams["title"] = scAjaxSpecCharParser(params["title"]);
	}

	if ("" != params["toastPos"]) {
		sweetAlertParams["position"] = params["toastPos"];
	}

	if (null == sweetAlertParams["position"]) {
		sweetAlertParams["position"] = "top-end";
	}

	if (null == sweetAlertParams["timer"]) {
		sweetAlertParams["timer"] = 3000;
	}

	scJs_alert_sweetalert(scAjaxSpecCharParser(params["message"]), scForm_cancel, scJs_sweetalert_params(sweetAlertParams));
} // _scAjaxShowMessageToast

function _scAjaxShowMessage(params) {
	if (params["isToast"]) {
		_scAjaxShowMessageToast(params);
	}
	else {
		if ("" != params["redirUrl"] && "" != params["redirTarget"]) {
            document.form_ajax_redir_2.action = params["redirUrl"];
            document.form_ajax_redir_2.target = params["redirTarget"];
            document.form_ajax_redir_2.nmgp_parms.value = params["redirParams"];
            document.form_ajax_redir_2.script_case_init.value = scMsgDefScInit;
			callbackOk = function() { document.form_ajax_redir_2.submit(); };
		}
		else if ("" != params["redirUrl"] && "" == params["redirTarget"]) {
            document.form_ajax_redir_1.action = params["redirUrl"];
            document.form_ajax_redir_1.nmgp_parms.value = params["redirParams"];
			callbackOk = function() { document.form_ajax_redir_1.submit(); };
		}
		else {
			callbackOk = scForm_cancel;
		}

		var alertParams = {title: params["title"]};
		if (0 < params["width"]) {
			alertParams["width"] = params["width"];
		}
		if (0 < params["timeout"]) {
			alertParams["timer"] = params["timeout"] * 1000;
		}
		if (!params["showButton"]) {
			alertParams["showConfirmButton"] = false;
		}
		if ("" != params["buttonLabel"]) {
			alertParams["confirmButtonText"] = params["buttonLabel"];
		}
		if ("" != params["type"]) {
			alertParams["type"] = params["type"];
		}

		scJs_alert_sweetalert(params["message"], callbackOk, scJs_sweetalert_params(alertParams));
	}
} // _scAjaxShowMessage

<?php
$confirmButtonClass = '';
$cancelButtonClass  = '';
$confirmButtonFA    = '';
$cancelButtonFA     = '';
$confirmButtonFAPos = '';
$cancelButtonFAPos  = '';
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['style']) && '' != $this->arr_buttons['bsweetalert_ok']['style']) {
	$confirmButtonClass = 'scButton_' . $this->arr_buttons['bsweetalert_ok']['style'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['style']) && '' != $this->arr_buttons['bsweetalert_cancel']['style']) {
	$cancelButtonClass = 'scButton_' . $this->arr_buttons['bsweetalert_cancel']['style'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['fontawesomeicon']) && '' != $this->arr_buttons['bsweetalert_ok']['fontawesomeicon']) {
	$confirmButtonFA = $this->arr_buttons['bsweetalert_ok']['fontawesomeicon'];
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['fontawesomeicon']) && '' != $this->arr_buttons['bsweetalert_cancel']['fontawesomeicon']) {
	$cancelButtonFA = $this->arr_buttons['bsweetalert_cancel']['fontawesomeicon'];
}
if (isset($this->arr_buttons['bsweetalert_ok']) && isset($this->arr_buttons['bsweetalert_ok']['display_position']) && 'img_right' != $this->arr_buttons['bsweetalert_ok']['display_position']) {
	$confirmButtonFAPos = 'text_right';
}
if (isset($this->arr_buttons['bsweetalert_cancel']) && isset($this->arr_buttons['bsweetalert_cancel']['display_position']) && 'img_right' != $this->arr_buttons['bsweetalert_cancel']['display_position']) {
	$cancelButtonFAPos = 'text_right';
}
?>
function scJs_alert(message, callbackOk, params) {
    message = message.replace(/<!--SC_NL-->/gi, "<br />");
	scJs_alert_sweetalert(message, callbackOk, scJs_sweetalert_params(params));
} // scJs_alert

function scJs_confirm(message, callbackOk, callbackCancel) {
	scJs_confirm_sweetalert(message, callbackOk, callbackCancel);
} // scJs_confirm

function scJs_alert_sweetalert(message, callbackOk, params) {
	var sweetAlertConfig;

	if (null == params) {
		params = {};
	}

	params['html'] = message;

	sweetAlertConfig = params;

	Swal.fire(sweetAlertConfig).then(function (result) {
		if (result.value) {
			if (typeof callbackOk == "function") {
				callbackOk();
			}
		}
		else if (result.dismiss == Swal.DismissReason.timer || result.dismiss == Swal.DismissReason.close) {
			Swal.close();
            $(".swal2-container.swal2-shown").remove();
		}
        else {
            console.log(result.dismiss);
        }
	});
} // scJs_alert_sweetalert

function scJs_confirm_sweetalert(message, callbackOk, callbackCancel) {
	var sweetAlertConfig, params = {};

	params['html'] = message;
	params['type'] = 'question';
	params['showCancelButton'] = true;

	sweetAlertConfig = scJs_sweetalert_params(params);

	Swal.fire(sweetAlertConfig).then(function (result) {
		if (result.value) {
			callbackOk();
		}
		else if (result.dismiss === Swal.DismissReason.backdrop || result.dismiss === Swal.DismissReason.cancel || result.dismiss === Swal.DismissReason.esc) {
			callbackCancel();
		}
	});
} // scJs_confirm_sweetalert

function scJs_sweetalert_params(params) {
	var parName, confirmText, confirmFA, confirmPos, cancelText, cancelFA, cancelPos, sweetAlertConfig;

	sweetAlertConfig = {
		customClass: {
			popup: 'scSweetAlertPopup',
			header: 'scSweetAlertHeader',
			content: 'scSweetAlertMessage',
			confirmButton: '<?php echo $confirmButtonClass; ?>',
			cancelButton: '<?php echo $cancelButtonClass; ?>'
		}
	};

	confirmText = '<?php echo isset($this->arr_buttons['bsweetalert_ok']['value']) ? $this->arr_buttons['bsweetalert_ok']['value'] : $this->Ini->Nm_lang['lang_btns_cfrm'] ?>';
	confirmFA = '<?php echo $confirmButtonFA ?>';
	confirmPos = '<?php echo $confirmButtonFAPos ?>';
	cancelText = '<?php echo isset($this->arr_buttons['bsweetalert_cancel']['value']) ? $this->arr_buttons['bsweetalert_cancel']['value'] : $this->Ini->Nm_lang['lang_btns_cncl'] ?>';
	cancelFA = '<?php echo $cancelButtonFA ?>';
	cancelPos = '<?php echo $cancelButtonFAPos ?>';

	for (parName in params) {
		if ('confirmButtonText' == parName) {
			confirmText = params[parName];
		}
		else if ('confirmButtonFA' == parName) {
			confirmFA = params[parName];
		}
		else if ('confirmButtonFAPos' == parName) {
			confirmPos = params[parName];
		}
		else if ('cancelButtonText' == parName) {
			cancelText = params[parName];
		}
		else if ('cancelButtonFA' == parName) {
			cancelFA = params[parName];
		}
		else if ('cancelButtonFAPos' == parName) {
			cancelPos = params[parName];
		}
		else {
			sweetAlertConfig[parName] = params[parName];
		}
	}

	if ('' != confirmFA) {
		if ('text_right' == confirmPos) {
			confirmText = '<i class="fas ' + confirmFA + '"></i> ' + confirmText;
		}
		else {
			confirmText += ' <i class="fas ' + confirmFA + '"></i>';
		}
	}
	if ('' != cancelFA) {
		if ('text_right' == cancelPos) {
			cancelText = '<i class="fas ' + cancelFA + '"></i> ' + cancelText;
		}
		else {
			cancelText += ' <i class="fas ' + cancelFA + '"></i>';
		}
	}

	sweetAlertConfig['confirmButtonText'] = confirmText;
	sweetAlertConfig['cancelButtonText'] = cancelText;

	if (sweetAlertConfig['toast']) {
		sweetAlertConfig['showConfirmButton'] = false;
		sweetAlertConfig['showCancelButton'] = false;
		sweetAlertConfig['customClass']['popup'] = 'scToastPopup';
		sweetAlertConfig['customClass']['header'] = 'scToastHeader';
		sweetAlertConfig['customClass']['content'] = 'scToastMessage';
		if (null == sweetAlertConfig['timer']) {
			sweetAlertConfig['timer'] = 3000;
		}
		if (null == sweetAlertConfig["position"]) {
			sweetAlertConfig["position"] = "top-end";
		}
	}

	return sweetAlertConfig;
} // scJs_sweetalert_params

  // ---------- Form
  function do_ajax_gs_form_concepto_laboral_mob_submit_form()
  {
    if (scEventControl_active("")) {
      setTimeout(function() { do_ajax_gs_form_concepto_laboral_mob_submit_form(); }, 500);
      return;
    }
    scAjaxHideMessage();
    var var_restricciones = scAjaxGetFieldRadio("restricciones");
    var var_plantilla = scAjaxGetFieldSelect("plantilla");
    var var_obs_restricciones = scAjaxGetFieldText("obs_restricciones");
    var var_concepto_medico = scAjaxGetFieldRadio("concepto_medico");
    var var_concepto_otro = scAjaxGetFieldText("concepto_otro");
    var var_presunta_enfermedad = scAjaxGetFieldRadio("presunta_enfermedad");
    var var_obs_presunta = scAjaxGetFieldText("obs_presunta");
    var var_secuelas_accidente = scAjaxGetFieldRadio("secuelas_accidente");
    var var_obs_secuelas = scAjaxGetFieldText("obs_secuelas");
    var var_enfermedad_calificada = scAjaxGetFieldRadio("enfermedad_calificada");
    var var_obs_calificada = scAjaxGetFieldText("obs_calificada");
    var var_enfermedad_comun = scAjaxGetFieldRadio("enfermedad_comun");
    var var_obs_comun = scAjaxGetFieldText("obs_comun");
    var var_fecha_retiro = scAjaxGetFieldText("fecha_retiro");
    var var_observaciones_concepto = scAjaxGetFieldText("observaciones_concepto");
    var var_requ_alturas = scAjaxGetFieldRadio("requ_alturas");
    var var_obs_alturas = scAjaxGetFieldText("obs_alturas");
    var var_requ_confinados = scAjaxGetFieldRadio("requ_confinados");
    var var_obs_confinados = scAjaxGetFieldText("obs_confinados");
    var var_requ_alimentos = scAjaxGetFieldRadio("requ_alimentos");
    var var_obs_alimentos = scAjaxGetFieldText("obs_alimentos");
    var var_dejar_fumar = scAjaxGetFieldCheckbox("dejar_fumar", ";");
    var var_obs_dejarfumar = scAjaxGetFieldText("obs_dejarfumar");
    var var_habitos_saludables = scAjaxGetFieldCheckbox("habitos_saludables", ";");
    var var_obs_habitos = scAjaxGetFieldText("obs_habitos");
    var var_fortaleci_muscular = scAjaxGetFieldCheckbox("fortaleci_muscular", ";");
    var var_obs_fortaleci = scAjaxGetFieldText("obs_fortaleci");
    var var_control_peso = scAjaxGetFieldCheckbox("control_peso", ";");
    var var_obs_controlpeso = scAjaxGetFieldText("obs_controlpeso");
    var var_acti_fisica = scAjaxGetFieldCheckbox("acti_fisica", ";");
    var var_obs_acti = scAjaxGetFieldText("obs_acti");
    var var_hacer_deporte = scAjaxGetFieldCheckbox("hacer_deporte", ";");
    var var_obs_deporte = scAjaxGetFieldText("obs_deporte");
    var var_dejar_alcohol = scAjaxGetFieldCheckbox("dejar_alcohol", ";");
    var var_obs_alcohol = scAjaxGetFieldText("obs_alcohol");
    var var_dieta = scAjaxGetFieldCheckbox("dieta", ";");
    var var_obs_dieta = scAjaxGetFieldText("obs_dieta");
    var var_manejo_medico = scAjaxGetFieldCheckbox("manejo_medico", ";");
    var var_obs_manejo = scAjaxGetFieldText("obs_manejo");
    var var_seguimiento_arp = scAjaxGetFieldCheckbox("seguimiento_arp", ";");
    var var_obs_seguimiento = scAjaxGetFieldText("obs_seguimiento");
    var var_remision_eps = scAjaxGetFieldCheckbox("remision_eps", ";");
    var var_obs_remision = scAjaxGetFieldText("obs_remision");
    var var_medias_antivarices = scAjaxGetFieldCheckbox("medias_antivarices", ";");
    var var_obs_medias = scAjaxGetFieldText("obs_medias");
    var var_gafas_formuladas = scAjaxGetFieldCheckbox("gafas_formuladas", ";");
    var var_obs_gafas = scAjaxGetFieldText("obs_gafas");
    var var_correccion_visual = scAjaxGetFieldCheckbox("correccion_visual", ";");
    var var_obs_visual = scAjaxGetFieldText("obs_visual");
    var var_visual_control = scAjaxGetFieldCheckbox("visual_control", ";");
    var var_obs_visualcontrol = scAjaxGetFieldText("obs_visualcontrol");
    var var_audio_control = scAjaxGetFieldCheckbox("audio_control", ";");
    var var_obs_audiocontrol = scAjaxGetFieldText("obs_audiocontrol");
    var var_espriometria_control = scAjaxGetFieldCheckbox("espriometria_control", ";");
    var var_obs_espirometria = scAjaxGetFieldText("obs_espirometria");
    var var_especialista = scAjaxGetFieldCheckbox("especialista", ";");
    var var_obs_especialista = scAjaxGetFieldText("obs_especialista");
    var var_uso_epp = scAjaxGetFieldCheckbox("uso_epp", ";");
    var var_obs_epp = scAjaxGetFieldText("obs_epp");
    var var_sve_visual = scAjaxGetFieldCheckbox("sve_visual", ";");
    var var_obs_svevisual = scAjaxGetFieldText("obs_svevisual");
    var var_sve_auditivo = scAjaxGetFieldCheckbox("sve_auditivo", ";");
    var var_obs_sveauditivo = scAjaxGetFieldText("obs_sveauditivo");
    var var_sve_cardio = scAjaxGetFieldCheckbox("sve_cardio", ";");
    var var_obs_cardio = scAjaxGetFieldText("obs_cardio");
    var var_pausa_activa = scAjaxGetFieldCheckbox("pausa_activa", ";");
    var var_obs_pausa = scAjaxGetFieldText("obs_pausa");
    var var_sve_osteo = scAjaxGetFieldCheckbox("sve_osteo", ";");
    var var_obs_sveosteo = scAjaxGetFieldText("obs_sveosteo");
    var var_doble_auditiva = scAjaxGetFieldCheckbox("doble_auditiva", ";");
    var var_obs_dobleauditiva = scAjaxGetFieldText("obs_dobleauditiva");
    var var_peso_mayor = scAjaxGetFieldCheckbox("peso_mayor", ";");
    var var_obs_pesomayor = scAjaxGetFieldText("obs_pesomayor");
    var var_capacitacion = scAjaxGetFieldCheckbox("capacitacion", ";");
    var var_obs_capacitacion = scAjaxGetFieldText("obs_capacitacion");
    var var_revision_puesto = scAjaxGetFieldCheckbox("revision_puesto", ";");
    var var_obs_puesto = scAjaxGetFieldText("obs_puesto");
    var var_reubicacion = scAjaxGetFieldCheckbox("reubicacion", ";");
    var var_obs_reubicacion = scAjaxGetFieldText("obs_reubicacion");
    var var_otros = scAjaxGetFieldCheckbox("otros", ";");
    var var_obs_otros = scAjaxGetFieldText("obs_otros");
    var var_plantilla_rec = scAjaxGetFieldSelect("plantilla_rec");
    var var_recomendaciones = scAjaxGetFieldText("recomendaciones");
    var var_id_concepto = scAjaxGetFieldText("id_concepto");
    var var_nm_form_submit = document.F1.nm_form_submit.value;
    var var_nmgp_url_saida = document.F1.nmgp_url_saida.value;
    var var_nmgp_opcao = document.F1.nmgp_opcao.value;
    var var_nmgp_ancora = document.F1.nmgp_ancora.value;
    var var_nmgp_num_form = document.F1.nmgp_num_form.value;
    var var_nmgp_parms = document.F1.nmgp_parms.value;
    var var_script_case_init = document.F1.script_case_init.value;
    var var_csrf_token = scAjaxGetFieldText("csrf_token");
    scAjaxProcOn();
    x_ajax_gs_form_concepto_laboral_mob_submit_form(var_restricciones, var_plantilla, var_obs_restricciones, var_concepto_medico, var_concepto_otro, var_presunta_enfermedad, var_obs_presunta, var_secuelas_accidente, var_obs_secuelas, var_enfermedad_calificada, var_obs_calificada, var_enfermedad_comun, var_obs_comun, var_fecha_retiro, var_observaciones_concepto, var_requ_alturas, var_obs_alturas, var_requ_confinados, var_obs_confinados, var_requ_alimentos, var_obs_alimentos, var_dejar_fumar, var_obs_dejarfumar, var_habitos_saludables, var_obs_habitos, var_fortaleci_muscular, var_obs_fortaleci, var_control_peso, var_obs_controlpeso, var_acti_fisica, var_obs_acti, var_hacer_deporte, var_obs_deporte, var_dejar_alcohol, var_obs_alcohol, var_dieta, var_obs_dieta, var_manejo_medico, var_obs_manejo, var_seguimiento_arp, var_obs_seguimiento, var_remision_eps, var_obs_remision, var_medias_antivarices, var_obs_medias, var_gafas_formuladas, var_obs_gafas, var_correccion_visual, var_obs_visual, var_visual_control, var_obs_visualcontrol, var_audio_control, var_obs_audiocontrol, var_espriometria_control, var_obs_espirometria, var_especialista, var_obs_especialista, var_uso_epp, var_obs_epp, var_sve_visual, var_obs_svevisual, var_sve_auditivo, var_obs_sveauditivo, var_sve_cardio, var_obs_cardio, var_pausa_activa, var_obs_pausa, var_sve_osteo, var_obs_sveosteo, var_doble_auditiva, var_obs_dobleauditiva, var_peso_mayor, var_obs_pesomayor, var_capacitacion, var_obs_capacitacion, var_revision_puesto, var_obs_puesto, var_reubicacion, var_obs_reubicacion, var_otros, var_obs_otros, var_plantilla_rec, var_recomendaciones, var_id_concepto, var_nm_form_submit, var_nmgp_url_saida, var_nmgp_opcao, var_nmgp_ancora, var_nmgp_num_form, var_nmgp_parms, var_script_case_init, var_csrf_token, do_ajax_gs_form_concepto_laboral_mob_submit_form_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_submit_form

  function do_ajax_gs_form_concepto_laboral_mob_submit_form_cb(sResp)
  {
    scAjaxProcOff();
    oResp = scAjaxResponse(sResp);
    scAjaxCalendarReload();
    scAjaxUpdateErrors("valid");
    sAppErrors = scAjaxListErrors(true);
    if ("" == sAppErrors || "menu_link" == document.F1.nmgp_opcao.value)
    {
      $('.sc-js-ui-statusimg').css('display', 'none');
      scAjaxHideErrorDisplay("table");
    }
    else
    {
      scAjaxError_markList();
      scAjaxShowErrorDisplay("table", sAppErrors);
    }
    if (scAjaxIsOk())
    {
      scResetFormChanges();
      scAjaxShowMessage("success");
      scAjaxHideErrorDisplay("table");
      scAjaxHideErrorDisplay("restricciones");
      scAjaxHideErrorDisplay("plantilla");
      scAjaxHideErrorDisplay("obs_restricciones");
      scAjaxHideErrorDisplay("concepto_medico");
      scAjaxHideErrorDisplay("concepto_otro");
      scAjaxHideErrorDisplay("presunta_enfermedad");
      scAjaxHideErrorDisplay("obs_presunta");
      scAjaxHideErrorDisplay("secuelas_accidente");
      scAjaxHideErrorDisplay("obs_secuelas");
      scAjaxHideErrorDisplay("enfermedad_calificada");
      scAjaxHideErrorDisplay("obs_calificada");
      scAjaxHideErrorDisplay("enfermedad_comun");
      scAjaxHideErrorDisplay("obs_comun");
      scAjaxHideErrorDisplay("fecha_retiro");
      scAjaxHideErrorDisplay("observaciones_concepto");
      scAjaxHideErrorDisplay("requ_alturas");
      scAjaxHideErrorDisplay("obs_alturas");
      scAjaxHideErrorDisplay("requ_confinados");
      scAjaxHideErrorDisplay("obs_confinados");
      scAjaxHideErrorDisplay("requ_alimentos");
      scAjaxHideErrorDisplay("obs_alimentos");
      scAjaxHideErrorDisplay("dejar_fumar");
      scAjaxHideErrorDisplay("obs_dejarfumar");
      scAjaxHideErrorDisplay("habitos_saludables");
      scAjaxHideErrorDisplay("obs_habitos");
      scAjaxHideErrorDisplay("fortaleci_muscular");
      scAjaxHideErrorDisplay("obs_fortaleci");
      scAjaxHideErrorDisplay("control_peso");
      scAjaxHideErrorDisplay("obs_controlpeso");
      scAjaxHideErrorDisplay("acti_fisica");
      scAjaxHideErrorDisplay("obs_acti");
      scAjaxHideErrorDisplay("hacer_deporte");
      scAjaxHideErrorDisplay("obs_deporte");
      scAjaxHideErrorDisplay("dejar_alcohol");
      scAjaxHideErrorDisplay("obs_alcohol");
      scAjaxHideErrorDisplay("dieta");
      scAjaxHideErrorDisplay("obs_dieta");
      scAjaxHideErrorDisplay("manejo_medico");
      scAjaxHideErrorDisplay("obs_manejo");
      scAjaxHideErrorDisplay("seguimiento_arp");
      scAjaxHideErrorDisplay("obs_seguimiento");
      scAjaxHideErrorDisplay("remision_eps");
      scAjaxHideErrorDisplay("obs_remision");
      scAjaxHideErrorDisplay("medias_antivarices");
      scAjaxHideErrorDisplay("obs_medias");
      scAjaxHideErrorDisplay("gafas_formuladas");
      scAjaxHideErrorDisplay("obs_gafas");
      scAjaxHideErrorDisplay("correccion_visual");
      scAjaxHideErrorDisplay("obs_visual");
      scAjaxHideErrorDisplay("visual_control");
      scAjaxHideErrorDisplay("obs_visualcontrol");
      scAjaxHideErrorDisplay("audio_control");
      scAjaxHideErrorDisplay("obs_audiocontrol");
      scAjaxHideErrorDisplay("espriometria_control");
      scAjaxHideErrorDisplay("obs_espirometria");
      scAjaxHideErrorDisplay("especialista");
      scAjaxHideErrorDisplay("obs_especialista");
      scAjaxHideErrorDisplay("uso_epp");
      scAjaxHideErrorDisplay("obs_epp");
      scAjaxHideErrorDisplay("sve_visual");
      scAjaxHideErrorDisplay("obs_svevisual");
      scAjaxHideErrorDisplay("sve_auditivo");
      scAjaxHideErrorDisplay("obs_sveauditivo");
      scAjaxHideErrorDisplay("sve_cardio");
      scAjaxHideErrorDisplay("obs_cardio");
      scAjaxHideErrorDisplay("pausa_activa");
      scAjaxHideErrorDisplay("obs_pausa");
      scAjaxHideErrorDisplay("sve_osteo");
      scAjaxHideErrorDisplay("obs_sveosteo");
      scAjaxHideErrorDisplay("doble_auditiva");
      scAjaxHideErrorDisplay("obs_dobleauditiva");
      scAjaxHideErrorDisplay("peso_mayor");
      scAjaxHideErrorDisplay("obs_pesomayor");
      scAjaxHideErrorDisplay("capacitacion");
      scAjaxHideErrorDisplay("obs_capacitacion");
      scAjaxHideErrorDisplay("revision_puesto");
      scAjaxHideErrorDisplay("obs_puesto");
      scAjaxHideErrorDisplay("reubicacion");
      scAjaxHideErrorDisplay("obs_reubicacion");
      scAjaxHideErrorDisplay("otros");
      scAjaxHideErrorDisplay("obs_otros");
      scAjaxHideErrorDisplay("plantilla_rec");
      scAjaxHideErrorDisplay("recomendaciones");
      scLigEditLookupCall();
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) {
?>
      var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget']; ?>']");
      if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.nm_gp_move) {
        dbParentFrame[0].contentWindow.nm_gp_move("igual");
      }
<?php
}
?>
    }
    Nm_Proc_Atualiz = false;
    if (!scAjaxHasError())
    {
      scAjaxSetFields(false);
      scAjaxSetVariables();
      scAjaxSetMaster();
      if (scInlineFormSend())
      {
        self.parent.tb_remove();
        return;
      }
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxAlert(do_ajax_gs_form_concepto_laboral_mob_submit_form_cb_after_alert);
  } // do_ajax_gs_form_concepto_laboral_mob_submit_form_cb
  function do_ajax_gs_form_concepto_laboral_mob_submit_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_gs_form_concepto_laboral_mob_submit_form_cb_after_alert

  var scStatusDetail = {};

  function do_ajax_gs_form_concepto_laboral_mob_navigate_form()
  {
    perform_ajax_gs_form_concepto_laboral_mob_navigate_form();
  }

  function perform_ajax_gs_form_concepto_laboral_mob_navigate_form()
  {
    if (scRefreshTable())
    {
      return;
    }
    scAjaxHideMessage();
    scAjaxHideErrorDisplay("table");
    scAjaxHideErrorDisplay("restricciones");
    scAjaxHideErrorDisplay("plantilla");
    scAjaxHideErrorDisplay("obs_restricciones");
    scAjaxHideErrorDisplay("concepto_medico");
    scAjaxHideErrorDisplay("concepto_otro");
    scAjaxHideErrorDisplay("presunta_enfermedad");
    scAjaxHideErrorDisplay("obs_presunta");
    scAjaxHideErrorDisplay("secuelas_accidente");
    scAjaxHideErrorDisplay("obs_secuelas");
    scAjaxHideErrorDisplay("enfermedad_calificada");
    scAjaxHideErrorDisplay("obs_calificada");
    scAjaxHideErrorDisplay("enfermedad_comun");
    scAjaxHideErrorDisplay("obs_comun");
    scAjaxHideErrorDisplay("fecha_retiro");
    scAjaxHideErrorDisplay("observaciones_concepto");
    scAjaxHideErrorDisplay("requ_alturas");
    scAjaxHideErrorDisplay("obs_alturas");
    scAjaxHideErrorDisplay("requ_confinados");
    scAjaxHideErrorDisplay("obs_confinados");
    scAjaxHideErrorDisplay("requ_alimentos");
    scAjaxHideErrorDisplay("obs_alimentos");
    scAjaxHideErrorDisplay("dejar_fumar");
    scAjaxHideErrorDisplay("obs_dejarfumar");
    scAjaxHideErrorDisplay("habitos_saludables");
    scAjaxHideErrorDisplay("obs_habitos");
    scAjaxHideErrorDisplay("fortaleci_muscular");
    scAjaxHideErrorDisplay("obs_fortaleci");
    scAjaxHideErrorDisplay("control_peso");
    scAjaxHideErrorDisplay("obs_controlpeso");
    scAjaxHideErrorDisplay("acti_fisica");
    scAjaxHideErrorDisplay("obs_acti");
    scAjaxHideErrorDisplay("hacer_deporte");
    scAjaxHideErrorDisplay("obs_deporte");
    scAjaxHideErrorDisplay("dejar_alcohol");
    scAjaxHideErrorDisplay("obs_alcohol");
    scAjaxHideErrorDisplay("dieta");
    scAjaxHideErrorDisplay("obs_dieta");
    scAjaxHideErrorDisplay("manejo_medico");
    scAjaxHideErrorDisplay("obs_manejo");
    scAjaxHideErrorDisplay("seguimiento_arp");
    scAjaxHideErrorDisplay("obs_seguimiento");
    scAjaxHideErrorDisplay("remision_eps");
    scAjaxHideErrorDisplay("obs_remision");
    scAjaxHideErrorDisplay("medias_antivarices");
    scAjaxHideErrorDisplay("obs_medias");
    scAjaxHideErrorDisplay("gafas_formuladas");
    scAjaxHideErrorDisplay("obs_gafas");
    scAjaxHideErrorDisplay("correccion_visual");
    scAjaxHideErrorDisplay("obs_visual");
    scAjaxHideErrorDisplay("visual_control");
    scAjaxHideErrorDisplay("obs_visualcontrol");
    scAjaxHideErrorDisplay("audio_control");
    scAjaxHideErrorDisplay("obs_audiocontrol");
    scAjaxHideErrorDisplay("espriometria_control");
    scAjaxHideErrorDisplay("obs_espirometria");
    scAjaxHideErrorDisplay("especialista");
    scAjaxHideErrorDisplay("obs_especialista");
    scAjaxHideErrorDisplay("uso_epp");
    scAjaxHideErrorDisplay("obs_epp");
    scAjaxHideErrorDisplay("sve_visual");
    scAjaxHideErrorDisplay("obs_svevisual");
    scAjaxHideErrorDisplay("sve_auditivo");
    scAjaxHideErrorDisplay("obs_sveauditivo");
    scAjaxHideErrorDisplay("sve_cardio");
    scAjaxHideErrorDisplay("obs_cardio");
    scAjaxHideErrorDisplay("pausa_activa");
    scAjaxHideErrorDisplay("obs_pausa");
    scAjaxHideErrorDisplay("sve_osteo");
    scAjaxHideErrorDisplay("obs_sveosteo");
    scAjaxHideErrorDisplay("doble_auditiva");
    scAjaxHideErrorDisplay("obs_dobleauditiva");
    scAjaxHideErrorDisplay("peso_mayor");
    scAjaxHideErrorDisplay("obs_pesomayor");
    scAjaxHideErrorDisplay("capacitacion");
    scAjaxHideErrorDisplay("obs_capacitacion");
    scAjaxHideErrorDisplay("revision_puesto");
    scAjaxHideErrorDisplay("obs_puesto");
    scAjaxHideErrorDisplay("reubicacion");
    scAjaxHideErrorDisplay("obs_reubicacion");
    scAjaxHideErrorDisplay("otros");
    scAjaxHideErrorDisplay("obs_otros");
    scAjaxHideErrorDisplay("plantilla_rec");
    scAjaxHideErrorDisplay("recomendaciones");
    var var_id_concepto = document.F2.id_concepto.value;
    var var_nm_form_submit = document.F2.nm_form_submit.value;
    var var_nmgp_opcao = document.F2.nmgp_opcao.value;
    var var_nmgp_ordem = document.F2.nmgp_ordem.value;
    var var_nmgp_fast_search = document.F2.nmgp_fast_search.value;
    var var_nmgp_cond_fast_search = document.F2.nmgp_cond_fast_search.value;
    var var_nmgp_arg_fast_search = document.F2.nmgp_arg_fast_search.value;
    var var_nmgp_arg_dyn_search = document.F2.nmgp_arg_dyn_search.value;
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn();
    x_ajax_gs_form_concepto_laboral_mob_navigate_form(var_id_concepto, var_nm_form_submit, var_nmgp_opcao, var_nmgp_ordem, var_nmgp_fast_search,  var_nmgp_cond_fast_search,  var_nmgp_arg_fast_search, var_nmgp_arg_dyn_search, var_script_case_init, do_ajax_gs_form_concepto_laboral_mob_navigate_form_cb);
  } // do_ajax_gs_form_concepto_laboral_mob_navigate_form

  var scMasterDetailParentIframe = "<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget'] ?>";
  var scMasterDetailIframe = {};
<?php
foreach ($this->Ini->sc_lig_iframe as $tmp_i => $tmp_v)
{
?>
  scMasterDetailIframe["<?php echo $tmp_i; ?>"] = "<?php echo $tmp_v; ?>";
<?php
}
?>
  function do_ajax_gs_form_concepto_laboral_mob_navigate_form_cb(sResp)
  {
    scAjaxProcOff();
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    if (oResp['empty_filter'] && oResp['empty_filter'] == "ok")
    {
        document.F5.nmgp_opcao.value = "inicio";
        document.F5.nmgp_parms.value = "";
        document.F5.submit();
    }
    if ("ERROR" == oResp.result)
    {
        scAjaxShowErrorDisplay("table", oResp.errList[0].msgText);
        scAjaxProcOff();
        return;
    }
    else if (oResp["navSummary"].reg_tot == 0)
    {
       scAjax_displayEmptyForm();
    }
    scAjaxClearErrors()
    scResetFormChanges()
    sc_mupload_ok = true;
    scAjaxSetFields(false);
    scAjaxSetVariables();
    document.F2.id_concepto.value = scAjaxGetKeyValue("id_concepto");
    scAjaxSetSummary();
    scAjaxShowDebug();
    scAjaxSetLabel(true);
    scAjaxSetReadonly(true);
    scAjaxSetMaster();
    scAjaxSetNavStatus("t");
    scAjaxSetNavStatus("b");
    scAjaxSetDisplay(true);
    scAjaxSetBtnVars();
    $('.sc-js-ui-statusimg').css('display', 'none');
    scAjaxAlert(do_ajax_gs_form_concepto_laboral_mob_navigate_form_cb_after_alert);
  } // do_ajax_gs_form_concepto_laboral_mob_navigate_form_cb
  function do_ajax_gs_form_concepto_laboral_mob_navigate_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
<?php
if ($this->Embutida_form)
{
?>
    do_ajax_gs_form_concepto_laboral_mob_restore_buttons();
<?php
}
?>
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
    SC_btn_grp_text();
  } // do_ajax_gs_form_concepto_laboral_mob_navigate_form_cb_after_alert
  function sc_hide_gs_form_concepto_laboral_mob_form()
  {
    for (var block_id in ajax_block_id) {
      $("#div_" + ajax_block_id[block_id]).hide();
    }
  } // sc_hide_gs_form_concepto_laboral_mob_form


  function scAjaxDetailProc()
  {
    return true;
  } // scAjaxDetailProc


  var ajax_error_geral = "";

  var ajax_error_type = new Array("valid", "onblur", "onchange", "onclick", "onfocus");

  var ajax_field_list = new Array();
  var ajax_field_Dt_Hr = new Array();
  ajax_field_list[0] = "restricciones";
  ajax_field_list[1] = "plantilla";
  ajax_field_list[2] = "obs_restricciones";
  ajax_field_list[3] = "concepto_medico";
  ajax_field_list[4] = "concepto_otro";
  ajax_field_list[5] = "presunta_enfermedad";
  ajax_field_list[6] = "obs_presunta";
  ajax_field_list[7] = "secuelas_accidente";
  ajax_field_list[8] = "obs_secuelas";
  ajax_field_list[9] = "enfermedad_calificada";
  ajax_field_list[10] = "obs_calificada";
  ajax_field_list[11] = "enfermedad_comun";
  ajax_field_list[12] = "obs_comun";
  ajax_field_list[13] = "fecha_retiro";
  ajax_field_list[14] = "observaciones_concepto";
  ajax_field_list[15] = "requ_alturas";
  ajax_field_list[16] = "obs_alturas";
  ajax_field_list[17] = "requ_confinados";
  ajax_field_list[18] = "obs_confinados";
  ajax_field_list[19] = "requ_alimentos";
  ajax_field_list[20] = "obs_alimentos";
  ajax_field_list[21] = "dejar_fumar";
  ajax_field_list[22] = "obs_dejarfumar";
  ajax_field_list[23] = "habitos_saludables";
  ajax_field_list[24] = "obs_habitos";
  ajax_field_list[25] = "fortaleci_muscular";
  ajax_field_list[26] = "obs_fortaleci";
  ajax_field_list[27] = "control_peso";
  ajax_field_list[28] = "obs_controlpeso";
  ajax_field_list[29] = "acti_fisica";
  ajax_field_list[30] = "obs_acti";
  ajax_field_list[31] = "hacer_deporte";
  ajax_field_list[32] = "obs_deporte";
  ajax_field_list[33] = "dejar_alcohol";
  ajax_field_list[34] = "obs_alcohol";
  ajax_field_list[35] = "dieta";
  ajax_field_list[36] = "obs_dieta";
  ajax_field_list[37] = "manejo_medico";
  ajax_field_list[38] = "obs_manejo";
  ajax_field_list[39] = "seguimiento_arp";
  ajax_field_list[40] = "obs_seguimiento";
  ajax_field_list[41] = "remision_eps";
  ajax_field_list[42] = "obs_remision";
  ajax_field_list[43] = "medias_antivarices";
  ajax_field_list[44] = "obs_medias";
  ajax_field_list[45] = "gafas_formuladas";
  ajax_field_list[46] = "obs_gafas";
  ajax_field_list[47] = "correccion_visual";
  ajax_field_list[48] = "obs_visual";
  ajax_field_list[49] = "visual_control";
  ajax_field_list[50] = "obs_visualcontrol";
  ajax_field_list[51] = "audio_control";
  ajax_field_list[52] = "obs_audiocontrol";
  ajax_field_list[53] = "espriometria_control";
  ajax_field_list[54] = "obs_espirometria";
  ajax_field_list[55] = "especialista";
  ajax_field_list[56] = "obs_especialista";
  ajax_field_list[57] = "uso_epp";
  ajax_field_list[58] = "obs_epp";
  ajax_field_list[59] = "sve_visual";
  ajax_field_list[60] = "obs_svevisual";
  ajax_field_list[61] = "sve_auditivo";
  ajax_field_list[62] = "obs_sveauditivo";
  ajax_field_list[63] = "sve_cardio";
  ajax_field_list[64] = "obs_cardio";
  ajax_field_list[65] = "pausa_activa";
  ajax_field_list[66] = "obs_pausa";
  ajax_field_list[67] = "sve_osteo";
  ajax_field_list[68] = "obs_sveosteo";
  ajax_field_list[69] = "doble_auditiva";
  ajax_field_list[70] = "obs_dobleauditiva";
  ajax_field_list[71] = "peso_mayor";
  ajax_field_list[72] = "obs_pesomayor";
  ajax_field_list[73] = "capacitacion";
  ajax_field_list[74] = "obs_capacitacion";
  ajax_field_list[75] = "revision_puesto";
  ajax_field_list[76] = "obs_puesto";
  ajax_field_list[77] = "reubicacion";
  ajax_field_list[78] = "obs_reubicacion";
  ajax_field_list[79] = "otros";
  ajax_field_list[80] = "obs_otros";
  ajax_field_list[81] = "plantilla_rec";
  ajax_field_list[82] = "recomendaciones";

  var ajax_block_list = new Array();
  ajax_block_list[0] = "0";
  ajax_block_list[1] = "1";
  ajax_block_list[2] = "2";
  ajax_block_list[3] = "3";
  ajax_block_list[4] = "4";
  ajax_block_list[5] = "5";
  ajax_block_list[6] = "6";
  ajax_block_list[7] = "7";
  ajax_block_list[8] = "8";
  ajax_block_list[9] = "9";

  var ajax_error_list = {
    "restricciones": {"label": "Restricciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "plantilla": {"label": "Plantilla", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_restricciones": {"label": "Restricciones Médico Ocupacionales", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "concepto_medico": {"label": "Concepto Médico Ocupacional", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "concepto_otro": {"label": "Cual otro?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "presunta_enfermedad": {"label": "Hay evidencia de presunta enfermedad laboral", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_presunta": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "secuelas_accidente": {"label": "Presenta secuelas por presunto accidente laboral", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_secuelas": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "enfermedad_calificada": {"label": "Presenta enfermedad laboral calificada", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_calificada": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "enfermedad_comun": {"label": "Presenta enfermedad de muy probable origen común", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_comun": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fecha_retiro": {"label": "Fecha Retiro", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "observaciones_concepto": {"label": "Observaciones al concepto médico ocupacional", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "requ_alturas": {"label": "Para trabajar en alturas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_alturas": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "requ_confinados": {"label": "Para trabajar en espacios confinados", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_confinados": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "requ_alimentos": {"label": "Para manipulación de alimentos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_alimentos": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dejar_fumar": {"label": "Dejar  de  fumar", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_dejarfumar": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "habitos_saludables": {"label": "Habitos saludables", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_habitos": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fortaleci_muscular": {"label": "Fortalecimiento muscular", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_fortaleci": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "control_peso": {"label": "Control de peso", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_controlpeso": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "acti_fisica": {"label": "Actividad física aeróbica", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_acti": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "hacer_deporte": {"label": "Hacer deporte", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_deporte": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dejar_alcohol": {"label": "Dejar o reducir bebidas alcoholicas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_alcohol": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dieta": {"label": "Dieta balanceada", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_dieta": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "manejo_medico": {"label": "Continuar manejo médico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_manejo": {"label": " ", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "seguimiento_arp": {"label": "Seguimiento caso por ARL", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_seguimiento": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "remision_eps": {"label": "Remisión a EPS", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_remision": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "medias_antivarices": {"label": "Usar medias antivárices", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_medias": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "gafas_formuladas": {"label": "Gafas de seguridad formuladas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_gafas": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "correccion_visual": {"label": "Usar corrección visual", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_visual": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "visual_control": {"label": "Examen visual de control en un año", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_visualcontrol": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "audio_control": {"label": "Audiometría de control en un año", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_audiocontrol": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "espriometria_control": {"label": "Espriometría de control en un año", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_espirometria": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "especialista": {"label": "Remisión a Especialista", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_especialista": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "uso_epp": {"label": "Uso de EPP", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_epp": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sve_visual": {"label": "SVE visual", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_svevisual": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sve_auditivo": {"label": "SVE Auditivo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_sveauditivo": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sve_cardio": {"label": "SVE Cardiovascular", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_cardio": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "pausa_activa": {"label": "Pausas activas e higiene postural", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_pausa": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sve_osteo": {"label": "SVE Osteomuscular", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_sveosteo": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "doble_auditiva": {"label": "Doble protección auditiva", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_dobleauditiva": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "peso_mayor": {"label": "No levantar peso mayor de", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_pesomayor": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "capacitacion": {"label": "Capacitación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_capacitacion": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "revision_puesto": {"label": "Revisión puesto de trabajo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_puesto": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "reubicacion": {"label": "Reubicación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_reubicacion": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "otros": {"label": "Otras", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "obs_otros": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "plantilla_rec": {"label": "Plantilla", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "recomendaciones": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5}
  };
  var ajax_error_timeout = 5;

  var ajax_block_id = {
    "0": "hidden_bloco_0",
    "1": "hidden_bloco_1",
    "2": "hidden_bloco_2",
    "3": "hidden_bloco_3",
    "4": "hidden_bloco_4",
    "5": "hidden_bloco_5",
    "6": "hidden_bloco_6",
    "7": "hidden_bloco_7",
    "8": "hidden_bloco_8",
    "9": "hidden_bloco_9"
  };

  var ajax_block_tab = {
    "hidden_bloco_0": "",
    "hidden_bloco_1": "",
    "hidden_bloco_2": "",
    "hidden_bloco_3": "",
    "hidden_bloco_4": "",
    "hidden_bloco_5": "",
    "hidden_bloco_6": "",
    "hidden_bloco_7": "",
    "hidden_bloco_8": "",
    "hidden_bloco_9": ""
  };

  var ajax_field_mult = {
    "restricciones": new Array(),
    "plantilla": new Array(),
    "obs_restricciones": new Array(),
    "concepto_medico": new Array(),
    "concepto_otro": new Array(),
    "presunta_enfermedad": new Array(),
    "obs_presunta": new Array(),
    "secuelas_accidente": new Array(),
    "obs_secuelas": new Array(),
    "enfermedad_calificada": new Array(),
    "obs_calificada": new Array(),
    "enfermedad_comun": new Array(),
    "obs_comun": new Array(),
    "fecha_retiro": new Array(),
    "observaciones_concepto": new Array(),
    "requ_alturas": new Array(),
    "obs_alturas": new Array(),
    "requ_confinados": new Array(),
    "obs_confinados": new Array(),
    "requ_alimentos": new Array(),
    "obs_alimentos": new Array(),
    "dejar_fumar": new Array(),
    "obs_dejarfumar": new Array(),
    "habitos_saludables": new Array(),
    "obs_habitos": new Array(),
    "fortaleci_muscular": new Array(),
    "obs_fortaleci": new Array(),
    "control_peso": new Array(),
    "obs_controlpeso": new Array(),
    "acti_fisica": new Array(),
    "obs_acti": new Array(),
    "hacer_deporte": new Array(),
    "obs_deporte": new Array(),
    "dejar_alcohol": new Array(),
    "obs_alcohol": new Array(),
    "dieta": new Array(),
    "obs_dieta": new Array(),
    "manejo_medico": new Array(),
    "obs_manejo": new Array(),
    "seguimiento_arp": new Array(),
    "obs_seguimiento": new Array(),
    "remision_eps": new Array(),
    "obs_remision": new Array(),
    "medias_antivarices": new Array(),
    "obs_medias": new Array(),
    "gafas_formuladas": new Array(),
    "obs_gafas": new Array(),
    "correccion_visual": new Array(),
    "obs_visual": new Array(),
    "visual_control": new Array(),
    "obs_visualcontrol": new Array(),
    "audio_control": new Array(),
    "obs_audiocontrol": new Array(),
    "espriometria_control": new Array(),
    "obs_espirometria": new Array(),
    "especialista": new Array(),
    "obs_especialista": new Array(),
    "uso_epp": new Array(),
    "obs_epp": new Array(),
    "sve_visual": new Array(),
    "obs_svevisual": new Array(),
    "sve_auditivo": new Array(),
    "obs_sveauditivo": new Array(),
    "sve_cardio": new Array(),
    "obs_cardio": new Array(),
    "pausa_activa": new Array(),
    "obs_pausa": new Array(),
    "sve_osteo": new Array(),
    "obs_sveosteo": new Array(),
    "doble_auditiva": new Array(),
    "obs_dobleauditiva": new Array(),
    "peso_mayor": new Array(),
    "obs_pesomayor": new Array(),
    "capacitacion": new Array(),
    "obs_capacitacion": new Array(),
    "revision_puesto": new Array(),
    "obs_puesto": new Array(),
    "reubicacion": new Array(),
    "obs_reubicacion": new Array(),
    "otros": new Array(),
    "obs_otros": new Array(),
    "plantilla_rec": new Array(),
    "recomendaciones": new Array()
  };
  ajax_field_mult["restricciones"][1] = "restricciones";
  ajax_field_mult["plantilla"][1] = "plantilla";
  ajax_field_mult["obs_restricciones"][1] = "obs_restricciones";
  ajax_field_mult["concepto_medico"][1] = "concepto_medico";
  ajax_field_mult["concepto_otro"][1] = "concepto_otro";
  ajax_field_mult["presunta_enfermedad"][1] = "presunta_enfermedad";
  ajax_field_mult["obs_presunta"][1] = "obs_presunta";
  ajax_field_mult["secuelas_accidente"][1] = "secuelas_accidente";
  ajax_field_mult["obs_secuelas"][1] = "obs_secuelas";
  ajax_field_mult["enfermedad_calificada"][1] = "enfermedad_calificada";
  ajax_field_mult["obs_calificada"][1] = "obs_calificada";
  ajax_field_mult["enfermedad_comun"][1] = "enfermedad_comun";
  ajax_field_mult["obs_comun"][1] = "obs_comun";
  ajax_field_mult["fecha_retiro"][1] = "fecha_retiro";
  ajax_field_mult["observaciones_concepto"][1] = "observaciones_concepto";
  ajax_field_mult["requ_alturas"][1] = "requ_alturas";
  ajax_field_mult["obs_alturas"][1] = "obs_alturas";
  ajax_field_mult["requ_confinados"][1] = "requ_confinados";
  ajax_field_mult["obs_confinados"][1] = "obs_confinados";
  ajax_field_mult["requ_alimentos"][1] = "requ_alimentos";
  ajax_field_mult["obs_alimentos"][1] = "obs_alimentos";
  ajax_field_mult["dejar_fumar"][1] = "dejar_fumar";
  ajax_field_mult["obs_dejarfumar"][1] = "obs_dejarfumar";
  ajax_field_mult["habitos_saludables"][1] = "habitos_saludables";
  ajax_field_mult["obs_habitos"][1] = "obs_habitos";
  ajax_field_mult["fortaleci_muscular"][1] = "fortaleci_muscular";
  ajax_field_mult["obs_fortaleci"][1] = "obs_fortaleci";
  ajax_field_mult["control_peso"][1] = "control_peso";
  ajax_field_mult["obs_controlpeso"][1] = "obs_controlpeso";
  ajax_field_mult["acti_fisica"][1] = "acti_fisica";
  ajax_field_mult["obs_acti"][1] = "obs_acti";
  ajax_field_mult["hacer_deporte"][1] = "hacer_deporte";
  ajax_field_mult["obs_deporte"][1] = "obs_deporte";
  ajax_field_mult["dejar_alcohol"][1] = "dejar_alcohol";
  ajax_field_mult["obs_alcohol"][1] = "obs_alcohol";
  ajax_field_mult["dieta"][1] = "dieta";
  ajax_field_mult["obs_dieta"][1] = "obs_dieta";
  ajax_field_mult["manejo_medico"][1] = "manejo_medico";
  ajax_field_mult["obs_manejo"][1] = "obs_manejo";
  ajax_field_mult["seguimiento_arp"][1] = "seguimiento_arp";
  ajax_field_mult["obs_seguimiento"][1] = "obs_seguimiento";
  ajax_field_mult["remision_eps"][1] = "remision_eps";
  ajax_field_mult["obs_remision"][1] = "obs_remision";
  ajax_field_mult["medias_antivarices"][1] = "medias_antivarices";
  ajax_field_mult["obs_medias"][1] = "obs_medias";
  ajax_field_mult["gafas_formuladas"][1] = "gafas_formuladas";
  ajax_field_mult["obs_gafas"][1] = "obs_gafas";
  ajax_field_mult["correccion_visual"][1] = "correccion_visual";
  ajax_field_mult["obs_visual"][1] = "obs_visual";
  ajax_field_mult["visual_control"][1] = "visual_control";
  ajax_field_mult["obs_visualcontrol"][1] = "obs_visualcontrol";
  ajax_field_mult["audio_control"][1] = "audio_control";
  ajax_field_mult["obs_audiocontrol"][1] = "obs_audiocontrol";
  ajax_field_mult["espriometria_control"][1] = "espriometria_control";
  ajax_field_mult["obs_espirometria"][1] = "obs_espirometria";
  ajax_field_mult["especialista"][1] = "especialista";
  ajax_field_mult["obs_especialista"][1] = "obs_especialista";
  ajax_field_mult["uso_epp"][1] = "uso_epp";
  ajax_field_mult["obs_epp"][1] = "obs_epp";
  ajax_field_mult["sve_visual"][1] = "sve_visual";
  ajax_field_mult["obs_svevisual"][1] = "obs_svevisual";
  ajax_field_mult["sve_auditivo"][1] = "sve_auditivo";
  ajax_field_mult["obs_sveauditivo"][1] = "obs_sveauditivo";
  ajax_field_mult["sve_cardio"][1] = "sve_cardio";
  ajax_field_mult["obs_cardio"][1] = "obs_cardio";
  ajax_field_mult["pausa_activa"][1] = "pausa_activa";
  ajax_field_mult["obs_pausa"][1] = "obs_pausa";
  ajax_field_mult["sve_osteo"][1] = "sve_osteo";
  ajax_field_mult["obs_sveosteo"][1] = "obs_sveosteo";
  ajax_field_mult["doble_auditiva"][1] = "doble_auditiva";
  ajax_field_mult["obs_dobleauditiva"][1] = "obs_dobleauditiva";
  ajax_field_mult["peso_mayor"][1] = "peso_mayor";
  ajax_field_mult["obs_pesomayor"][1] = "obs_pesomayor";
  ajax_field_mult["capacitacion"][1] = "capacitacion";
  ajax_field_mult["obs_capacitacion"][1] = "obs_capacitacion";
  ajax_field_mult["revision_puesto"][1] = "revision_puesto";
  ajax_field_mult["obs_puesto"][1] = "obs_puesto";
  ajax_field_mult["reubicacion"][1] = "reubicacion";
  ajax_field_mult["obs_reubicacion"][1] = "obs_reubicacion";
  ajax_field_mult["otros"][1] = "otros";
  ajax_field_mult["obs_otros"][1] = "obs_otros";
  ajax_field_mult["plantilla_rec"][1] = "plantilla_rec";
  ajax_field_mult["recomendaciones"][1] = "recomendaciones";

  var ajax_field_id = {
    "restricciones": new Array("hidden_field_label_restricciones", "hidden_field_data_restricciones"),
    "plantilla": new Array("hidden_field_label_plantilla", "hidden_field_data_plantilla"),
    "obs_restricciones": new Array("hidden_field_label_obs_restricciones", "hidden_field_data_obs_restricciones"),
    "concepto_medico": new Array("hidden_field_label_concepto_medico", "hidden_field_data_concepto_medico"),
    "concepto_otro": new Array("hidden_field_label_concepto_otro", "hidden_field_data_concepto_otro"),
    "presunta_enfermedad": new Array("hidden_field_label_presunta_enfermedad", "hidden_field_data_presunta_enfermedad"),
    "obs_presunta": new Array("hidden_field_label_obs_presunta", "hidden_field_data_obs_presunta"),
    "secuelas_accidente": new Array("hidden_field_label_secuelas_accidente", "hidden_field_data_secuelas_accidente"),
    "obs_secuelas": new Array("hidden_field_label_obs_secuelas", "hidden_field_data_obs_secuelas"),
    "enfermedad_calificada": new Array("hidden_field_label_enfermedad_calificada", "hidden_field_data_enfermedad_calificada"),
    "obs_calificada": new Array("hidden_field_label_obs_calificada", "hidden_field_data_obs_calificada"),
    "enfermedad_comun": new Array("hidden_field_label_enfermedad_comun", "hidden_field_data_enfermedad_comun"),
    "obs_comun": new Array("hidden_field_label_obs_comun", "hidden_field_data_obs_comun"),
    "fecha_retiro": new Array("hidden_field_label_fecha_retiro", "hidden_field_data_fecha_retiro"),
    "observaciones_concepto": new Array("hidden_field_label_observaciones_concepto", "hidden_field_data_observaciones_concepto"),
    "requ_alturas": new Array("hidden_field_label_requ_alturas", "hidden_field_data_requ_alturas"),
    "obs_alturas": new Array("hidden_field_label_obs_alturas", "hidden_field_data_obs_alturas"),
    "requ_confinados": new Array("hidden_field_label_requ_confinados", "hidden_field_data_requ_confinados"),
    "obs_confinados": new Array("hidden_field_label_obs_confinados", "hidden_field_data_obs_confinados"),
    "requ_alimentos": new Array("hidden_field_label_requ_alimentos", "hidden_field_data_requ_alimentos"),
    "obs_alimentos": new Array("hidden_field_label_obs_alimentos", "hidden_field_data_obs_alimentos"),
    "dejar_fumar": new Array("hidden_field_label_dejar_fumar", "hidden_field_data_dejar_fumar"),
    "obs_dejarfumar": new Array("hidden_field_label_obs_dejarfumar", "hidden_field_data_obs_dejarfumar"),
    "habitos_saludables": new Array("hidden_field_label_habitos_saludables", "hidden_field_data_habitos_saludables"),
    "obs_habitos": new Array("hidden_field_label_obs_habitos", "hidden_field_data_obs_habitos"),
    "fortaleci_muscular": new Array("hidden_field_label_fortaleci_muscular", "hidden_field_data_fortaleci_muscular"),
    "obs_fortaleci": new Array("hidden_field_label_obs_fortaleci", "hidden_field_data_obs_fortaleci"),
    "control_peso": new Array("hidden_field_label_control_peso", "hidden_field_data_control_peso"),
    "obs_controlpeso": new Array("hidden_field_label_obs_controlpeso", "hidden_field_data_obs_controlpeso"),
    "acti_fisica": new Array("hidden_field_label_acti_fisica", "hidden_field_data_acti_fisica"),
    "obs_acti": new Array("hidden_field_label_obs_acti", "hidden_field_data_obs_acti"),
    "hacer_deporte": new Array("hidden_field_label_hacer_deporte", "hidden_field_data_hacer_deporte"),
    "obs_deporte": new Array("hidden_field_label_obs_deporte", "hidden_field_data_obs_deporte"),
    "dejar_alcohol": new Array("hidden_field_label_dejar_alcohol", "hidden_field_data_dejar_alcohol"),
    "obs_alcohol": new Array("hidden_field_label_obs_alcohol", "hidden_field_data_obs_alcohol"),
    "dieta": new Array("hidden_field_label_dieta", "hidden_field_data_dieta"),
    "obs_dieta": new Array("hidden_field_label_obs_dieta", "hidden_field_data_obs_dieta"),
    "manejo_medico": new Array("hidden_field_label_manejo_medico", "hidden_field_data_manejo_medico"),
    "obs_manejo": new Array("hidden_field_label_obs_manejo", "hidden_field_data_obs_manejo"),
    "seguimiento_arp": new Array("hidden_field_label_seguimiento_arp", "hidden_field_data_seguimiento_arp"),
    "obs_seguimiento": new Array("hidden_field_label_obs_seguimiento", "hidden_field_data_obs_seguimiento"),
    "remision_eps": new Array("hidden_field_label_remision_eps", "hidden_field_data_remision_eps"),
    "obs_remision": new Array("hidden_field_label_obs_remision", "hidden_field_data_obs_remision"),
    "medias_antivarices": new Array("hidden_field_label_medias_antivarices", "hidden_field_data_medias_antivarices"),
    "obs_medias": new Array("hidden_field_label_obs_medias", "hidden_field_data_obs_medias"),
    "gafas_formuladas": new Array("hidden_field_label_gafas_formuladas", "hidden_field_data_gafas_formuladas"),
    "obs_gafas": new Array("hidden_field_label_obs_gafas", "hidden_field_data_obs_gafas"),
    "correccion_visual": new Array("hidden_field_label_correccion_visual", "hidden_field_data_correccion_visual"),
    "obs_visual": new Array("hidden_field_label_obs_visual", "hidden_field_data_obs_visual"),
    "visual_control": new Array("hidden_field_label_visual_control", "hidden_field_data_visual_control"),
    "obs_visualcontrol": new Array("hidden_field_label_obs_visualcontrol", "hidden_field_data_obs_visualcontrol"),
    "audio_control": new Array("hidden_field_label_audio_control", "hidden_field_data_audio_control"),
    "obs_audiocontrol": new Array("hidden_field_label_obs_audiocontrol", "hidden_field_data_obs_audiocontrol"),
    "espriometria_control": new Array("hidden_field_label_espriometria_control", "hidden_field_data_espriometria_control"),
    "obs_espirometria": new Array("hidden_field_label_obs_espirometria", "hidden_field_data_obs_espirometria"),
    "especialista": new Array("hidden_field_label_especialista", "hidden_field_data_especialista"),
    "obs_especialista": new Array("hidden_field_label_obs_especialista", "hidden_field_data_obs_especialista"),
    "uso_epp": new Array("hidden_field_label_uso_epp", "hidden_field_data_uso_epp"),
    "obs_epp": new Array("hidden_field_label_obs_epp", "hidden_field_data_obs_epp"),
    "sve_visual": new Array("hidden_field_label_sve_visual", "hidden_field_data_sve_visual"),
    "obs_svevisual": new Array("hidden_field_label_obs_svevisual", "hidden_field_data_obs_svevisual"),
    "sve_auditivo": new Array("hidden_field_label_sve_auditivo", "hidden_field_data_sve_auditivo"),
    "obs_sveauditivo": new Array("hidden_field_label_obs_sveauditivo", "hidden_field_data_obs_sveauditivo"),
    "sve_cardio": new Array("hidden_field_label_sve_cardio", "hidden_field_data_sve_cardio"),
    "obs_cardio": new Array("hidden_field_label_obs_cardio", "hidden_field_data_obs_cardio"),
    "pausa_activa": new Array("hidden_field_label_pausa_activa", "hidden_field_data_pausa_activa"),
    "obs_pausa": new Array("hidden_field_label_obs_pausa", "hidden_field_data_obs_pausa"),
    "sve_osteo": new Array("hidden_field_label_sve_osteo", "hidden_field_data_sve_osteo"),
    "obs_sveosteo": new Array("hidden_field_label_obs_sveosteo", "hidden_field_data_obs_sveosteo"),
    "doble_auditiva": new Array("hidden_field_label_doble_auditiva", "hidden_field_data_doble_auditiva"),
    "obs_dobleauditiva": new Array("hidden_field_label_obs_dobleauditiva", "hidden_field_data_obs_dobleauditiva"),
    "peso_mayor": new Array("hidden_field_label_peso_mayor", "hidden_field_data_peso_mayor"),
    "obs_pesomayor": new Array("hidden_field_label_obs_pesomayor", "hidden_field_data_obs_pesomayor"),
    "capacitacion": new Array("hidden_field_label_capacitacion", "hidden_field_data_capacitacion"),
    "obs_capacitacion": new Array("hidden_field_label_obs_capacitacion", "hidden_field_data_obs_capacitacion"),
    "revision_puesto": new Array("hidden_field_label_revision_puesto", "hidden_field_data_revision_puesto"),
    "obs_puesto": new Array("hidden_field_label_obs_puesto", "hidden_field_data_obs_puesto"),
    "reubicacion": new Array("hidden_field_label_reubicacion", "hidden_field_data_reubicacion"),
    "obs_reubicacion": new Array("hidden_field_label_obs_reubicacion", "hidden_field_data_obs_reubicacion"),
    "otros": new Array("hidden_field_label_otros", "hidden_field_data_otros"),
    "obs_otros": new Array("hidden_field_label_obs_otros", "hidden_field_data_obs_otros"),
    "plantilla_rec": new Array("hidden_field_label_plantilla_rec", "hidden_field_data_plantilla_rec"),
    "recomendaciones": new Array("hidden_field_label_recomendaciones", "hidden_field_data_recomendaciones")
  };

  var ajax_read_only = {
    "restricciones": "off",
    "plantilla": "off",
    "obs_restricciones": "off",
    "concepto_medico": "off",
    "concepto_otro": "off",
    "presunta_enfermedad": "off",
    "obs_presunta": "off",
    "secuelas_accidente": "off",
    "obs_secuelas": "off",
    "enfermedad_calificada": "off",
    "obs_calificada": "off",
    "enfermedad_comun": "off",
    "obs_comun": "off",
    "fecha_retiro": "off",
    "observaciones_concepto": "off",
    "requ_alturas": "off",
    "obs_alturas": "off",
    "requ_confinados": "off",
    "obs_confinados": "off",
    "requ_alimentos": "off",
    "obs_alimentos": "off",
    "dejar_fumar": "off",
    "obs_dejarfumar": "off",
    "habitos_saludables": "off",
    "obs_habitos": "off",
    "fortaleci_muscular": "off",
    "obs_fortaleci": "off",
    "control_peso": "off",
    "obs_controlpeso": "off",
    "acti_fisica": "off",
    "obs_acti": "off",
    "hacer_deporte": "off",
    "obs_deporte": "off",
    "dejar_alcohol": "off",
    "obs_alcohol": "off",
    "dieta": "off",
    "obs_dieta": "off",
    "manejo_medico": "off",
    "obs_manejo": "off",
    "seguimiento_arp": "off",
    "obs_seguimiento": "off",
    "remision_eps": "off",
    "obs_remision": "off",
    "medias_antivarices": "off",
    "obs_medias": "off",
    "gafas_formuladas": "off",
    "obs_gafas": "off",
    "correccion_visual": "off",
    "obs_visual": "off",
    "visual_control": "off",
    "obs_visualcontrol": "off",
    "audio_control": "off",
    "obs_audiocontrol": "off",
    "espriometria_control": "off",
    "obs_espirometria": "off",
    "especialista": "off",
    "obs_especialista": "off",
    "uso_epp": "off",
    "obs_epp": "off",
    "sve_visual": "off",
    "obs_svevisual": "off",
    "sve_auditivo": "off",
    "obs_sveauditivo": "off",
    "sve_cardio": "off",
    "obs_cardio": "off",
    "pausa_activa": "off",
    "obs_pausa": "off",
    "sve_osteo": "off",
    "obs_sveosteo": "off",
    "doble_auditiva": "off",
    "obs_dobleauditiva": "off",
    "peso_mayor": "off",
    "obs_pesomayor": "off",
    "capacitacion": "off",
    "obs_capacitacion": "off",
    "revision_puesto": "off",
    "obs_puesto": "off",
    "reubicacion": "off",
    "obs_reubicacion": "off",
    "otros": "off",
    "obs_otros": "off",
    "plantilla_rec": "off",
    "recomendaciones": "off"
  };
  var bRefreshTable = false;
  function scRefreshTable()
  {
    return false;
  }

  function scAjaxDetailValue(sIndex, sValue)
  {
    var aValue = new Array();
    aValue[0] = {"value" : sValue};
    if ("restricciones" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("plantilla" == sIndex)
    {
      scAjaxSetFieldSelect(sIndex, aValue, null);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_restricciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("concepto_medico" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("concepto_otro" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("presunta_enfermedad" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_presunta" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("secuelas_accidente" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_secuelas" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("enfermedad_calificada" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_calificada" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("enfermedad_comun" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_comun" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("fecha_retiro" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("observaciones_concepto" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("requ_alturas" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_alturas" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("requ_confinados" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_confinados" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("requ_alimentos" == sIndex)
    {
      scAjaxSetFieldRadio(sIndex, aValue, null, 1, null, "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_alimentos" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dejar_fumar" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_dejarfumar" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("habitos_saludables" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_habitos" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("fortaleci_muscular" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_fortaleci" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("control_peso" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_controlpeso" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("acti_fisica" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_acti" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("hacer_deporte" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_deporte" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dejar_alcohol" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_alcohol" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("dieta" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_dieta" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("manejo_medico" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_manejo" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("seguimiento_arp" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_seguimiento" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("remision_eps" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_remision" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("medias_antivarices" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_medias" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("gafas_formuladas" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_gafas" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("correccion_visual" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_visual" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("visual_control" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_visualcontrol" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("audio_control" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_audiocontrol" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("espriometria_control" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_espirometria" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("especialista" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_especialista" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("uso_epp" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_epp" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("sve_visual" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_svevisual" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("sve_auditivo" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_sveauditivo" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("sve_cardio" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_cardio" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("pausa_activa" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_pausa" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("sve_osteo" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_sveosteo" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("doble_auditiva" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_dobleauditiva" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("peso_mayor" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_pesomayor" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("capacitacion" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_capacitacion" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("revision_puesto" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_puesto" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("reubicacion" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_reubicacion" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("otros" == sIndex)
    {
      scAjaxSetFieldCheckbox(sIndex, aValue, null, 1, null, null, "", "", "", false, true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("obs_otros" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("plantilla_rec" == sIndex)
    {
      scAjaxSetFieldSelect(sIndex, aValue, null);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    if ("recomendaciones" == sIndex)
    {
      scAjaxSetFieldText(sIndex, aValue, "", "", true);
      updateHeaderFooter(sIndex, aValue);

      if ($("#id_sc_field_" + sIndex).length) {
          $("#id_sc_field_" + sIndex).change();
      }
      else if (document.F1.elements[sIndex]) {
          $(document.F1.elements[sIndex]).change();
      }
      else if (document.F1.elements[sFieldName + "[]"]) {
          $(document.F1.elements[sFieldName + "[]"]).change();
      }

      return;
    }
    scAjaxSetFieldInnerHtml(sIndex, aValue);
  }
 </SCRIPT>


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
        if ("geral_causacion_sin_oc_mob" == sTestField)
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
        sc_hide_causacion_sin_oc_mob_form();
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

  // ---------- Validate serial
  function do_ajax_causacion_sin_oc_mob_validate_serial()
  {
    var nomeCampo_serial = "serial";
    var var_serial = scAjaxGetFieldText(nomeCampo_serial);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_serial(var_serial, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_serial_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_serial

  function do_ajax_causacion_sin_oc_mob_validate_serial_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "serial";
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
  } // do_ajax_causacion_sin_oc_mob_validate_serial_cb

  // ---------- Validate doc_equivalente
  function do_ajax_causacion_sin_oc_mob_validate_doc_equivalente()
  {
    var nomeCampo_doc_equivalente = "doc_equivalente";
    var var_doc_equivalente = scAjaxGetFieldRadio(nomeCampo_doc_equivalente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_doc_equivalente(var_doc_equivalente, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_doc_equivalente_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_doc_equivalente

  function do_ajax_causacion_sin_oc_mob_validate_doc_equivalente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "doc_equivalente";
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
  } // do_ajax_causacion_sin_oc_mob_validate_doc_equivalente_cb

  // ---------- Validate fechacausacion
  function do_ajax_causacion_sin_oc_mob_validate_fechacausacion()
  {
    var nomeCampo_fechacausacion = "fechacausacion";
    var var_fechacausacion = scAjaxGetFieldText(nomeCampo_fechacausacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_fechacausacion(var_fechacausacion, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_fechacausacion_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_fechacausacion

  function do_ajax_causacion_sin_oc_mob_validate_fechacausacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechacausacion";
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
  } // do_ajax_causacion_sin_oc_mob_validate_fechacausacion_cb

  // ---------- Validate fecha_limite
  function do_ajax_causacion_sin_oc_mob_validate_fecha_limite()
  {
    var nomeCampo_fecha_limite = "fecha_limite";
    var var_fecha_limite = scAjaxGetFieldText(nomeCampo_fecha_limite);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_fecha_limite(var_fecha_limite, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_fecha_limite_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_fecha_limite

  function do_ajax_causacion_sin_oc_mob_validate_fecha_limite_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fecha_limite";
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
  } // do_ajax_causacion_sin_oc_mob_validate_fecha_limite_cb

  // ---------- Validate subcentro
  function do_ajax_causacion_sin_oc_mob_validate_subcentro()
  {
    var nomeCampo_subcentro = "subcentro";
    var var_subcentro = scAjaxGetFieldSelect(nomeCampo_subcentro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_subcentro(var_subcentro, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_subcentro_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_subcentro

  function do_ajax_causacion_sin_oc_mob_validate_subcentro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "subcentro";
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
  } // do_ajax_causacion_sin_oc_mob_validate_subcentro_cb

  // ---------- Validate mov_dinamico
  function do_ajax_causacion_sin_oc_mob_validate_mov_dinamico()
  {
    var nomeCampo_mov_dinamico = "mov_dinamico";
    var var_mov_dinamico = scAjaxGetFieldSelect(nomeCampo_mov_dinamico);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_mov_dinamico(var_mov_dinamico, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_mov_dinamico_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_mov_dinamico

  function do_ajax_causacion_sin_oc_mob_validate_mov_dinamico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "mov_dinamico";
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
  } // do_ajax_causacion_sin_oc_mob_validate_mov_dinamico_cb

  // ---------- Validate compras_multisede
  function do_ajax_causacion_sin_oc_mob_validate_compras_multisede()
  {
    var nomeCampo_compras_multisede = "compras_multisede";
    var var_compras_multisede = scAjaxGetFieldCheckbox(nomeCampo_compras_multisede, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_compras_multisede(var_compras_multisede, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_compras_multisede_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_compras_multisede

  function do_ajax_causacion_sin_oc_mob_validate_compras_multisede_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "compras_multisede";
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
  } // do_ajax_causacion_sin_oc_mob_validate_compras_multisede_cb

  // ---------- Validate observacion
  function do_ajax_causacion_sin_oc_mob_validate_observacion()
  {
    var nomeCampo_observacion = "observacion";
    var var_observacion = scAjaxGetFieldText(nomeCampo_observacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_observacion(var_observacion, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_observacion_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_observacion

  function do_ajax_causacion_sin_oc_mob_validate_observacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "observacion";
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
  } // do_ajax_causacion_sin_oc_mob_validate_observacion_cb

  // ---------- Validate redondear_total
  function do_ajax_causacion_sin_oc_mob_validate_redondear_total()
  {
    var nomeCampo_redondear_total = "redondear_total";
    var var_redondear_total = scAjaxGetFieldCheckbox(nomeCampo_redondear_total, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_redondear_total(var_redondear_total, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_redondear_total_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_redondear_total

  function do_ajax_causacion_sin_oc_mob_validate_redondear_total_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "redondear_total";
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
  } // do_ajax_causacion_sin_oc_mob_validate_redondear_total_cb

  // ---------- Validate prefijo_man
  function do_ajax_causacion_sin_oc_mob_validate_prefijo_man()
  {
    var nomeCampo_prefijo_man = "prefijo_man";
    var var_prefijo_man = scAjaxGetFieldSelect(nomeCampo_prefijo_man);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_prefijo_man(var_prefijo_man, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_prefijo_man_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_prefijo_man

  function do_ajax_causacion_sin_oc_mob_validate_prefijo_man_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "prefijo_man";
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
  } // do_ajax_causacion_sin_oc_mob_validate_prefijo_man_cb

  // ---------- Validate proveedorid
  function do_ajax_causacion_sin_oc_mob_validate_proveedorid()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_proveedorid

  function do_ajax_causacion_sin_oc_mob_validate_proveedorid_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "proveedorid";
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
  } // do_ajax_causacion_sin_oc_mob_validate_proveedorid_cb

  // ---------- Validate factura_proveedor
  function do_ajax_causacion_sin_oc_mob_validate_factura_proveedor()
  {
    var nomeCampo_factura_proveedor = "factura_proveedor";
    var var_factura_proveedor = scAjaxGetFieldText(nomeCampo_factura_proveedor);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_factura_proveedor(var_factura_proveedor, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_factura_proveedor_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_factura_proveedor

  function do_ajax_causacion_sin_oc_mob_validate_factura_proveedor_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "factura_proveedor";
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
  } // do_ajax_causacion_sin_oc_mob_validate_factura_proveedor_cb

  // ---------- Validate fecha_facturap
  function do_ajax_causacion_sin_oc_mob_validate_fecha_facturap()
  {
    var nomeCampo_fecha_facturap = "fecha_facturap";
    var var_fecha_facturap = scAjaxGetFieldText(nomeCampo_fecha_facturap);
    var var_script_case_init = document.F1.script_case_init.value;
    setTimeout(function() {
      var var_fecha_facturap = scAjaxGetFieldText(nomeCampo_fecha_facturap);
      x_ajax_causacion_sin_oc_mob_validate_fecha_facturap(var_fecha_facturap, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_fecha_facturap_cb);
    }, 200);
  } // do_ajax_causacion_sin_oc_mob_validate_fecha_facturap

  function do_ajax_causacion_sin_oc_mob_validate_fecha_facturap_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fecha_facturap";
    scEventControl_onBlur(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "valid");
    sFieldErrors = scAjaxListFieldErrors(sFieldValid, false);
    if ("" == sFieldErrors || ($("#ui-datepicker-div").length && $("#ui-datepicker-div").filter(":visible").length))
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
  } // do_ajax_causacion_sin_oc_mob_validate_fecha_facturap_cb

  // ---------- Validate cuenta
  function do_ajax_causacion_sin_oc_mob_validate_cuenta()
  {
    var nomeCampo_cuenta = "cuenta";
    var var_cuenta = scAjaxGetFieldSelect(nomeCampo_cuenta);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_cuenta(var_cuenta, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_cuenta_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_cuenta

  function do_ajax_causacion_sin_oc_mob_validate_cuenta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cuenta";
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
  } // do_ajax_causacion_sin_oc_mob_validate_cuenta_cb

  // ---------- Validate cond_pago
  function do_ajax_causacion_sin_oc_mob_validate_cond_pago()
  {
    var nomeCampo_cond_pago = "cond_pago";
    var var_cond_pago = scAjaxGetFieldText(nomeCampo_cond_pago);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_cond_pago(var_cond_pago, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_cond_pago_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_cond_pago

  function do_ajax_causacion_sin_oc_mob_validate_cond_pago_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cond_pago";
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
  } // do_ajax_causacion_sin_oc_mob_validate_cond_pago_cb

  // ---------- Validate dpp_porcentaje
  function do_ajax_causacion_sin_oc_mob_validate_dpp_porcentaje()
  {
    var nomeCampo_dpp_porcentaje = "dpp_porcentaje";
    var var_dpp_porcentaje = scAjaxGetFieldText(nomeCampo_dpp_porcentaje);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_dpp_porcentaje(var_dpp_porcentaje, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_dpp_porcentaje_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_dpp_porcentaje

  function do_ajax_causacion_sin_oc_mob_validate_dpp_porcentaje_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dpp_porcentaje";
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
  } // do_ajax_causacion_sin_oc_mob_validate_dpp_porcentaje_cb

  // ---------- Validate por_dsctogeneral
  function do_ajax_causacion_sin_oc_mob_validate_por_dsctogeneral()
  {
    var nomeCampo_por_dsctogeneral = "por_dsctogeneral";
    var var_por_dsctogeneral = scAjaxGetFieldText(nomeCampo_por_dsctogeneral);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_por_dsctogeneral(var_por_dsctogeneral, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_por_dsctogeneral_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_por_dsctogeneral

  function do_ajax_causacion_sin_oc_mob_validate_por_dsctogeneral_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "por_dsctogeneral";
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
  } // do_ajax_causacion_sin_oc_mob_validate_por_dsctogeneral_cb

  // ---------- Validate reteica_new
  function do_ajax_causacion_sin_oc_mob_validate_reteica_new()
  {
    var nomeCampo_reteica_new = "reteica_new";
    var var_reteica_new = scAjaxGetFieldSelect(nomeCampo_reteica_new);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_reteica_new(var_reteica_new, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_reteica_new_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_reteica_new

  function do_ajax_causacion_sin_oc_mob_validate_reteica_new_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "reteica_new";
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
  } // do_ajax_causacion_sin_oc_mob_validate_reteica_new_cb

  // ---------- Validate flat_mandatario
  function do_ajax_causacion_sin_oc_mob_validate_flat_mandatario()
  {
    var nomeCampo_flat_mandatario = "flat_mandatario";
    var var_flat_mandatario = scAjaxGetFieldRadio(nomeCampo_flat_mandatario);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_flat_mandatario(var_flat_mandatario, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_flat_mandatario_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_flat_mandatario

  function do_ajax_causacion_sin_oc_mob_validate_flat_mandatario_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "flat_mandatario";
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
  } // do_ajax_causacion_sin_oc_mob_validate_flat_mandatario_cb

  // ---------- Validate prov_mandante
  function do_ajax_causacion_sin_oc_mob_validate_prov_mandante()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_prov_mandante

  function do_ajax_causacion_sin_oc_mob_validate_prov_mandante_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "prov_mandante";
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
  } // do_ajax_causacion_sin_oc_mob_validate_prov_mandante_cb

  // ---------- Validate cta_banc
  function do_ajax_causacion_sin_oc_mob_validate_cta_banc()
  {
    var nomeCampo_cta_banc = "cta_banc";
    var var_cta_banc = scAjaxGetFieldSelect(nomeCampo_cta_banc);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_cta_banc(var_cta_banc, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_cta_banc_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_cta_banc

  function do_ajax_causacion_sin_oc_mob_validate_cta_banc_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cta_banc";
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
  } // do_ajax_causacion_sin_oc_mob_validate_cta_banc_cb

  // ---------- Validate anticipos_pendientes
  function do_ajax_causacion_sin_oc_mob_validate_anticipos_pendientes()
  {
    var nomeCampo_anticipos_pendientes = "anticipos_pendientes";
    var var_anticipos_pendientes = scAjaxGetFieldText(nomeCampo_anticipos_pendientes);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_anticipos_pendientes(var_anticipos_pendientes, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_anticipos_pendientes_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_anticipos_pendientes

  function do_ajax_causacion_sin_oc_mob_validate_anticipos_pendientes_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "anticipos_pendientes";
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
  } // do_ajax_causacion_sin_oc_mob_validate_anticipos_pendientes_cb

  // ---------- Validate anticipo
  function do_ajax_causacion_sin_oc_mob_validate_anticipo()
  {
    var nomeCampo_anticipo = "anticipo";
    var var_anticipo = scAjaxGetFieldText(nomeCampo_anticipo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_anticipo(var_anticipo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_anticipo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_anticipo

  function do_ajax_causacion_sin_oc_mob_validate_anticipo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "anticipo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_anticipo_cb

  // ---------- Validate rete_laboral
  function do_ajax_causacion_sin_oc_mob_validate_rete_laboral()
  {
    var nomeCampo_rete_laboral = "rete_laboral";
    var var_rete_laboral = scAjaxGetFieldText(nomeCampo_rete_laboral);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_rete_laboral(var_rete_laboral, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_rete_laboral_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_rete_laboral

  function do_ajax_causacion_sin_oc_mob_validate_rete_laboral_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rete_laboral";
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
  } // do_ajax_causacion_sin_oc_mob_validate_rete_laboral_cb

  // ---------- Validate iva_costo
  function do_ajax_causacion_sin_oc_mob_validate_iva_costo()
  {
    var nomeCampo_iva_costo = "iva_costo";
    var var_iva_costo = scAjaxGetFieldRadio(nomeCampo_iva_costo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_iva_costo(var_iva_costo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_iva_costo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_iva_costo

  function do_ajax_causacion_sin_oc_mob_validate_iva_costo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "iva_costo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_iva_costo_cb

  // ---------- Validate cant_items
  function do_ajax_causacion_sin_oc_mob_validate_cant_items()
  {
    var nomeCampo_cant_items = "cant_items";
    var var_cant_items = scAjaxGetFieldHidden(nomeCampo_cant_items);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_cant_items(var_cant_items, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_cant_items_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_cant_items

  function do_ajax_causacion_sin_oc_mob_validate_cant_items_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cant_items";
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
  } // do_ajax_causacion_sin_oc_mob_validate_cant_items_cb

  // ---------- Validate retefuente
  function do_ajax_causacion_sin_oc_mob_validate_retefuente()
  {
    var nomeCampo_retefuente = "retefuente";
    var var_retefuente = scAjaxGetFieldHidden(nomeCampo_retefuente);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_retefuente(var_retefuente, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_retefuente_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_retefuente

  function do_ajax_causacion_sin_oc_mob_validate_retefuente_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "retefuente";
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
  } // do_ajax_causacion_sin_oc_mob_validate_retefuente_cb

  // ---------- Validate reteiva
  function do_ajax_causacion_sin_oc_mob_validate_reteiva()
  {
    var nomeCampo_reteiva = "reteiva";
    var var_reteiva = scAjaxGetFieldHidden(nomeCampo_reteiva);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_reteiva(var_reteiva, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_reteiva_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_reteiva

  function do_ajax_causacion_sin_oc_mob_validate_reteiva_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "reteiva";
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
  } // do_ajax_causacion_sin_oc_mob_validate_reteiva_cb

  // ---------- Validate reteica
  function do_ajax_causacion_sin_oc_mob_validate_reteica()
  {
    var nomeCampo_reteica = "reteica";
    var var_reteica = scAjaxGetFieldHidden(nomeCampo_reteica);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_reteica(var_reteica, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_reteica_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_reteica

  function do_ajax_causacion_sin_oc_mob_validate_reteica_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "reteica";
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
  } // do_ajax_causacion_sin_oc_mob_validate_reteica_cb

  // ---------- Validate valorbruto
  function do_ajax_causacion_sin_oc_mob_validate_valorbruto()
  {
    var nomeCampo_valorbruto = "valorbruto";
    var var_valorbruto = scAjaxGetFieldHidden(nomeCampo_valorbruto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_valorbruto(var_valorbruto, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_valorbruto_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_valorbruto

  function do_ajax_causacion_sin_oc_mob_validate_valorbruto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "valorbruto";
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
  } // do_ajax_causacion_sin_oc_mob_validate_valorbruto_cb

  // ---------- Validate descuento
  function do_ajax_causacion_sin_oc_mob_validate_descuento()
  {
    var nomeCampo_descuento = "descuento";
    var var_descuento = scAjaxGetFieldHidden(nomeCampo_descuento);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_descuento(var_descuento, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_descuento_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_descuento

  function do_ajax_causacion_sin_oc_mob_validate_descuento_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "descuento";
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
  } // do_ajax_causacion_sin_oc_mob_validate_descuento_cb

  // ---------- Validate base_calculo
  function do_ajax_causacion_sin_oc_mob_validate_base_calculo()
  {
    var nomeCampo_base_calculo = "base_calculo";
    var var_base_calculo = scAjaxGetFieldHidden(nomeCampo_base_calculo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_base_calculo(var_base_calculo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_base_calculo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_base_calculo

  function do_ajax_causacion_sin_oc_mob_validate_base_calculo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "base_calculo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_base_calculo_cb

  // ---------- Validate iva
  function do_ajax_causacion_sin_oc_mob_validate_iva()
  {
    var nomeCampo_iva = "iva";
    var var_iva = scAjaxGetFieldHidden(nomeCampo_iva);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_iva(var_iva, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_iva_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_iva

  function do_ajax_causacion_sin_oc_mob_validate_iva_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "iva";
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
  } // do_ajax_causacion_sin_oc_mob_validate_iva_cb

  // ---------- Validate imp_consumo
  function do_ajax_causacion_sin_oc_mob_validate_imp_consumo()
  {
    var nomeCampo_imp_consumo = "imp_consumo";
    var var_imp_consumo = scAjaxGetFieldHidden(nomeCampo_imp_consumo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_imp_consumo(var_imp_consumo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_imp_consumo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_imp_consumo

  function do_ajax_causacion_sin_oc_mob_validate_imp_consumo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "imp_consumo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_imp_consumo_cb

  // ---------- Validate sobretasa
  function do_ajax_causacion_sin_oc_mob_validate_sobretasa()
  {
    var nomeCampo_sobretasa = "sobretasa";
    var var_sobretasa = scAjaxGetFieldHidden(nomeCampo_sobretasa);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_sobretasa(var_sobretasa, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_sobretasa_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_sobretasa

  function do_ajax_causacion_sin_oc_mob_validate_sobretasa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sobretasa";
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
  } // do_ajax_causacion_sin_oc_mob_validate_sobretasa_cb

  // ---------- Validate dscto_condicionado
  function do_ajax_causacion_sin_oc_mob_validate_dscto_condicionado()
  {
    var nomeCampo_dscto_condicionado = "dscto_condicionado";
    var var_dscto_condicionado = scAjaxGetFieldHidden(nomeCampo_dscto_condicionado);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_dscto_condicionado(var_dscto_condicionado, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_dscto_condicionado_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_dscto_condicionado

  function do_ajax_causacion_sin_oc_mob_validate_dscto_condicionado_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dscto_condicionado";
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
  } // do_ajax_causacion_sin_oc_mob_validate_dscto_condicionado_cb

  // ---------- Validate total
  function do_ajax_causacion_sin_oc_mob_validate_total()
  {
    var nomeCampo_total = "total";
    var var_total = scAjaxGetFieldHidden(nomeCampo_total);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_total(var_total, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_total_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_total

  function do_ajax_causacion_sin_oc_mob_validate_total_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "total";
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
  } // do_ajax_causacion_sin_oc_mob_validate_total_cb

  // ---------- Validate letras
  function do_ajax_causacion_sin_oc_mob_validate_letras()
  {
    var nomeCampo_letras = "letras";
    var var_letras = scAjaxGetFieldHidden(nomeCampo_letras);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_letras(var_letras, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_letras_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_letras

  function do_ajax_causacion_sin_oc_mob_validate_letras_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "letras";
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
  } // do_ajax_causacion_sin_oc_mob_validate_letras_cb

  // ---------- Validate total_debito
  function do_ajax_causacion_sin_oc_mob_validate_total_debito()
  {
    var nomeCampo_total_debito = "total_debito";
    var var_total_debito = scAjaxGetFieldHidden(nomeCampo_total_debito);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_total_debito(var_total_debito, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_total_debito_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_total_debito

  function do_ajax_causacion_sin_oc_mob_validate_total_debito_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "total_debito";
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
  } // do_ajax_causacion_sin_oc_mob_validate_total_debito_cb

  // ---------- Validate total_credito
  function do_ajax_causacion_sin_oc_mob_validate_total_credito()
  {
    var nomeCampo_total_credito = "total_credito";
    var var_total_credito = scAjaxGetFieldHidden(nomeCampo_total_credito);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_total_credito(var_total_credito, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_total_credito_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_total_credito

  function do_ajax_causacion_sin_oc_mob_validate_total_credito_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "total_credito";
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
  } // do_ajax_causacion_sin_oc_mob_validate_total_credito_cb

  // ---------- Validate detalle_contables
  function do_ajax_causacion_sin_oc_mob_validate_detalle_contables()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_detalle_contables

  function do_ajax_causacion_sin_oc_mob_validate_detalle_contables_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "detalle_contables";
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
  } // do_ajax_causacion_sin_oc_mob_validate_detalle_contables_cb

  // ---------- Validate ajuste_auto
  function do_ajax_causacion_sin_oc_mob_validate_ajuste_auto()
  {
    var nomeCampo_ajuste_auto = "ajuste_auto";
    var var_ajuste_auto = scAjaxGetFieldRadio(nomeCampo_ajuste_auto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ajuste_auto(var_ajuste_auto, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ajuste_auto_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ajuste_auto

  function do_ajax_causacion_sin_oc_mob_validate_ajuste_auto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ajuste_auto";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ajuste_auto_cb

  // ---------- Validate ajuste_pos
  function do_ajax_causacion_sin_oc_mob_validate_ajuste_pos()
  {
    var nomeCampo_ajuste_pos = "ajuste_pos";
    var var_ajuste_pos = scAjaxGetFieldText(nomeCampo_ajuste_pos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ajuste_pos(var_ajuste_pos, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ajuste_pos_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ajuste_pos

  function do_ajax_causacion_sin_oc_mob_validate_ajuste_pos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ajuste_pos";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ajuste_pos_cb

  // ---------- Validate ajuste_neg
  function do_ajax_causacion_sin_oc_mob_validate_ajuste_neg()
  {
    var nomeCampo_ajuste_neg = "ajuste_neg";
    var var_ajuste_neg = scAjaxGetFieldText(nomeCampo_ajuste_neg);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ajuste_neg(var_ajuste_neg, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ajuste_neg_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ajuste_neg

  function do_ajax_causacion_sin_oc_mob_validate_ajuste_neg_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ajuste_neg";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ajuste_neg_cb

  // ---------- Validate virtual_art
  function do_ajax_causacion_sin_oc_mob_validate_virtual_art()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_art

  function do_ajax_causacion_sin_oc_mob_validate_virtual_art_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_art";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_art_cb

  // ---------- Validate exs
  function do_ajax_causacion_sin_oc_mob_validate_exs()
  {
    var nomeCampo_exs = "exs";
    var var_exs = scAjaxGetFieldText(nomeCampo_exs);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_exs(var_exs, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_exs_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_exs

  function do_ajax_causacion_sin_oc_mob_validate_exs_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "exs";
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
  } // do_ajax_causacion_sin_oc_mob_validate_exs_cb

  // ---------- Validate und_virtual
  function do_ajax_causacion_sin_oc_mob_validate_und_virtual()
  {
    var nomeCampo_und_virtual = "und_virtual";
    var var_und_virtual = scAjaxGetFieldSelect(nomeCampo_und_virtual);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_und_virtual(var_und_virtual, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_und_virtual_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_und_virtual

  function do_ajax_causacion_sin_oc_mob_validate_und_virtual_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "und_virtual";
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
  } // do_ajax_causacion_sin_oc_mob_validate_und_virtual_cb

  // ---------- Validate virtual_cant
  function do_ajax_causacion_sin_oc_mob_validate_virtual_cant()
  {
    var nomeCampo_virtual_cant = "virtual_cant";
    var var_virtual_cant = scAjaxGetFieldText(nomeCampo_virtual_cant);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_cant(var_virtual_cant, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_cant_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_cant

  function do_ajax_causacion_sin_oc_mob_validate_virtual_cant_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_cant";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_cant_cb

  // ---------- Validate virtual_valor
  function do_ajax_causacion_sin_oc_mob_validate_virtual_valor()
  {
    var nomeCampo_virtual_valor = "virtual_valor";
    var var_virtual_valor = scAjaxGetFieldText(nomeCampo_virtual_valor);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_valor(var_virtual_valor, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_valor_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_valor

  function do_ajax_causacion_sin_oc_mob_validate_virtual_valor_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_valor";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_valor_cb

  // ---------- Validate virtual_dscto
  function do_ajax_causacion_sin_oc_mob_validate_virtual_dscto()
  {
    var nomeCampo_virtual_dscto = "virtual_dscto";
    var var_virtual_dscto = scAjaxGetFieldText(nomeCampo_virtual_dscto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_dscto(var_virtual_dscto, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_dscto_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_dscto

  function do_ajax_causacion_sin_oc_mob_validate_virtual_dscto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_dscto";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_dscto_cb

  // ---------- Validate vehiculo_placa
  function do_ajax_causacion_sin_oc_mob_validate_vehiculo_placa()
  {
    var nomeCampo_vehiculo_placa = "vehiculo_placa";
    var var_vehiculo_placa = scAjaxGetFieldSelect(nomeCampo_vehiculo_placa);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_vehiculo_placa(var_vehiculo_placa, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_vehiculo_placa_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_vehiculo_placa

  function do_ajax_causacion_sin_oc_mob_validate_vehiculo_placa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "vehiculo_placa";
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
  } // do_ajax_causacion_sin_oc_mob_validate_vehiculo_placa_cb

  // ---------- Validate btn_articulo_atributos
  function do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos

  function do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "btn_articulo_atributos";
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
  } // do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_cb

  // ---------- Validate btn_articulo_atributos_vehiculo
  function do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo

  function do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "btn_articulo_atributos_vehiculo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_btn_articulo_atributos_vehiculo_cb

  // ---------- Validate virtual_lote
  function do_ajax_causacion_sin_oc_mob_validate_virtual_lote()
  {
    var nomeCampo_virtual_lote = "virtual_lote";
    var var_virtual_lote = scAjaxGetFieldText(nomeCampo_virtual_lote);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_lote(var_virtual_lote, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_lote_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_lote

  function do_ajax_causacion_sin_oc_mob_validate_virtual_lote_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_lote";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_lote_cb

  // ---------- Validate virtual_fechav
  function do_ajax_causacion_sin_oc_mob_validate_virtual_fechav()
  {
    var nomeCampo_virtual_fechav = "virtual_fechav";
    var var_virtual_fechav = scAjaxGetFieldText(nomeCampo_virtual_fechav);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_fechav(var_virtual_fechav, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_fechav_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_fechav

  function do_ajax_causacion_sin_oc_mob_validate_virtual_fechav_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_fechav";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_fechav_cb

  // ---------- Validate virtual_sub
  function do_ajax_causacion_sin_oc_mob_validate_virtual_sub()
  {
    var nomeCampo_virtual_sub = "virtual_sub";
    var var_virtual_sub = scAjaxGetFieldSelect(nomeCampo_virtual_sub);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_sub(var_virtual_sub, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_sub_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_sub

  function do_ajax_causacion_sin_oc_mob_validate_virtual_sub_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_sub";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_sub_cb

  // ---------- Validate boton_insertar
  function do_ajax_causacion_sin_oc_mob_validate_boton_insertar()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_boton_insertar

  function do_ajax_causacion_sin_oc_mob_validate_boton_insertar_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "boton_insertar";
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
  } // do_ajax_causacion_sin_oc_mob_validate_boton_insertar_cb

  // ---------- Validate virtual_color
  function do_ajax_causacion_sin_oc_mob_validate_virtual_color()
  {
    var nomeCampo_virtual_color = "virtual_color";
    var var_virtual_color = scAjaxGetFieldText(nomeCampo_virtual_color);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_virtual_color(var_virtual_color, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_virtual_color_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_color

  function do_ajax_causacion_sin_oc_mob_validate_virtual_color_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "virtual_color";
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
  } // do_ajax_causacion_sin_oc_mob_validate_virtual_color_cb

  // ---------- Validate detalle_causa
  function do_ajax_causacion_sin_oc_mob_validate_detalle_causa()
  {
    var nomeCampo_detalle_causa = "detalle_causa";
    var var_detalle_causa = scAjaxGetFieldText(nomeCampo_detalle_causa);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_detalle_causa(var_detalle_causa, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_detalle_causa_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_detalle_causa

  function do_ajax_causacion_sin_oc_mob_validate_detalle_causa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "detalle_causa";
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
  } // do_ajax_causacion_sin_oc_mob_validate_detalle_causa_cb

  // ---------- Validate det_conorden
  function do_ajax_causacion_sin_oc_mob_validate_det_conorden()
  {
    var nomeCampo_det_conorden = "det_conorden";
    var var_det_conorden = scAjaxGetFieldText(nomeCampo_det_conorden);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_det_conorden(var_det_conorden, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_det_conorden_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_det_conorden

  function do_ajax_causacion_sin_oc_mob_validate_det_conorden_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "det_conorden";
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
  } // do_ajax_causacion_sin_oc_mob_validate_det_conorden_cb

  // ---------- Validate flete
  function do_ajax_causacion_sin_oc_mob_validate_flete()
  {
    var nomeCampo_flete = "flete";
    var var_flete = scAjaxGetFieldText(nomeCampo_flete);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_flete(var_flete, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_flete_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_flete

  function do_ajax_causacion_sin_oc_mob_validate_flete_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "flete";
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
  } // do_ajax_causacion_sin_oc_mob_validate_flete_cb

  // ---------- Validate ivaflete
  function do_ajax_causacion_sin_oc_mob_validate_ivaflete()
  {
    var nomeCampo_ivaflete = "ivaflete";
    var var_ivaflete = scAjaxGetFieldSelect(nomeCampo_ivaflete);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ivaflete(var_ivaflete, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ivaflete_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ivaflete

  function do_ajax_causacion_sin_oc_mob_validate_ivaflete_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ivaflete";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ivaflete_cb

  // ---------- Validate rete_flete
  function do_ajax_causacion_sin_oc_mob_validate_rete_flete()
  {
    var nomeCampo_rete_flete = "rete_flete";
    var var_rete_flete = scAjaxGetFieldSelect(nomeCampo_rete_flete);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_rete_flete(var_rete_flete, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_rete_flete_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_rete_flete

  function do_ajax_causacion_sin_oc_mob_validate_rete_flete_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rete_flete";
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
  } // do_ajax_causacion_sin_oc_mob_validate_rete_flete_cb

  // ---------- Validate flete_contra
  function do_ajax_causacion_sin_oc_mob_validate_flete_contra()
  {
    var nomeCampo_flete_contra = "flete_contra";
    var var_flete_contra = scAjaxGetFieldText(nomeCampo_flete_contra);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_flete_contra(var_flete_contra, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_flete_contra_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_flete_contra

  function do_ajax_causacion_sin_oc_mob_validate_flete_contra_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "flete_contra";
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
  } // do_ajax_causacion_sin_oc_mob_validate_flete_contra_cb

  // ---------- Validate identificaoc
  function do_ajax_causacion_sin_oc_mob_validate_identificaoc()
  {
    var nomeCampo_identificaoc = "identificaoc";
    var var_identificaoc = scAjaxGetFieldText(nomeCampo_identificaoc);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_identificaoc(var_identificaoc, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_identificaoc_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_identificaoc

  function do_ajax_causacion_sin_oc_mob_validate_identificaoc_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "identificaoc";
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
  } // do_ajax_causacion_sin_oc_mob_validate_identificaoc_cb

  // ---------- Validate seguro
  function do_ajax_causacion_sin_oc_mob_validate_seguro()
  {
    var nomeCampo_seguro = "seguro";
    var var_seguro = scAjaxGetFieldText(nomeCampo_seguro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_seguro(var_seguro, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_seguro_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_seguro

  function do_ajax_causacion_sin_oc_mob_validate_seguro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "seguro";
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
  } // do_ajax_causacion_sin_oc_mob_validate_seguro_cb

  // ---------- Validate ivaseguro
  function do_ajax_causacion_sin_oc_mob_validate_ivaseguro()
  {
    var nomeCampo_ivaseguro = "ivaseguro";
    var var_ivaseguro = scAjaxGetFieldSelect(nomeCampo_ivaseguro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ivaseguro(var_ivaseguro, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ivaseguro_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ivaseguro

  function do_ajax_causacion_sin_oc_mob_validate_ivaseguro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ivaseguro";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ivaseguro_cb

  // ---------- Validate rete_seguro
  function do_ajax_causacion_sin_oc_mob_validate_rete_seguro()
  {
    var nomeCampo_rete_seguro = "rete_seguro";
    var var_rete_seguro = scAjaxGetFieldSelect(nomeCampo_rete_seguro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_rete_seguro(var_rete_seguro, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_rete_seguro_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_rete_seguro

  function do_ajax_causacion_sin_oc_mob_validate_rete_seguro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rete_seguro";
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
  } // do_ajax_causacion_sin_oc_mob_validate_rete_seguro_cb

  // ---------- Validate dpp
  function do_ajax_causacion_sin_oc_mob_validate_dpp()
  {
    var nomeCampo_dpp = "dpp";
    var var_dpp = scAjaxGetFieldText(nomeCampo_dpp);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_dpp(var_dpp, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_dpp_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_dpp

  function do_ajax_causacion_sin_oc_mob_validate_dpp_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "dpp";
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
  } // do_ajax_causacion_sin_oc_mob_validate_dpp_cb

  // ---------- Validate state
  function do_ajax_causacion_sin_oc_mob_validate_state()
  {
    var nomeCampo_state = "state";
    var var_state = scAjaxGetFieldText(nomeCampo_state);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_state(var_state, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_state_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_state

  function do_ajax_causacion_sin_oc_mob_validate_state_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "state";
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
  } // do_ajax_causacion_sin_oc_mob_validate_state_cb

  // ---------- Validate acarreos
  function do_ajax_causacion_sin_oc_mob_validate_acarreos()
  {
    var nomeCampo_acarreos = "acarreos";
    var var_acarreos = scAjaxGetFieldText(nomeCampo_acarreos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_acarreos(var_acarreos, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_acarreos_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_acarreos

  function do_ajax_causacion_sin_oc_mob_validate_acarreos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "acarreos";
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
  } // do_ajax_causacion_sin_oc_mob_validate_acarreos_cb

  // ---------- Validate iva_acarreo
  function do_ajax_causacion_sin_oc_mob_validate_iva_acarreo()
  {
    var nomeCampo_iva_acarreo = "iva_acarreo";
    var var_iva_acarreo = scAjaxGetFieldSelect(nomeCampo_iva_acarreo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_iva_acarreo(var_iva_acarreo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_iva_acarreo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_iva_acarreo

  function do_ajax_causacion_sin_oc_mob_validate_iva_acarreo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "iva_acarreo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_iva_acarreo_cb

  // ---------- Validate rete_acarreo
  function do_ajax_causacion_sin_oc_mob_validate_rete_acarreo()
  {
    var nomeCampo_rete_acarreo = "rete_acarreo";
    var var_rete_acarreo = scAjaxGetFieldSelect(nomeCampo_rete_acarreo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_rete_acarreo(var_rete_acarreo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_rete_acarreo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_rete_acarreo

  function do_ajax_causacion_sin_oc_mob_validate_rete_acarreo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rete_acarreo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_rete_acarreo_cb

  // ---------- Validate id
  function do_ajax_causacion_sin_oc_mob_validate_id()
  {
    var nomeCampo_id = "id";
    var var_id = scAjaxGetFieldHidden(nomeCampo_id);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_id(var_id, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_id_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_id

  function do_ajax_causacion_sin_oc_mob_validate_id_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "id";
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
  } // do_ajax_causacion_sin_oc_mob_validate_id_cb

  // ---------- Validate estado
  function do_ajax_causacion_sin_oc_mob_validate_estado()
  {
    var nomeCampo_estado = "estado";
    var var_estado = scAjaxGetFieldText(nomeCampo_estado);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_estado(var_estado, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_estado_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_estado

  function do_ajax_causacion_sin_oc_mob_validate_estado_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "estado";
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
  } // do_ajax_causacion_sin_oc_mob_validate_estado_cb

  // ---------- Validate flete_en_costo
  function do_ajax_causacion_sin_oc_mob_validate_flete_en_costo()
  {
    var nomeCampo_flete_en_costo = "flete_en_costo";
    var var_flete_en_costo = scAjaxGetFieldRadio(nomeCampo_flete_en_costo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_flete_en_costo(var_flete_en_costo, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_flete_en_costo_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_flete_en_costo

  function do_ajax_causacion_sin_oc_mob_validate_flete_en_costo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "flete_en_costo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_flete_en_costo_cb

  // ---------- Validate saldo_credito
  function do_ajax_causacion_sin_oc_mob_validate_saldo_credito()
  {
    var nomeCampo_saldo_credito = "saldo_credito";
    var var_saldo_credito = scAjaxGetFieldText(nomeCampo_saldo_credito);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_saldo_credito(var_saldo_credito, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_saldo_credito_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_saldo_credito

  function do_ajax_causacion_sin_oc_mob_validate_saldo_credito_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "saldo_credito";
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
  } // do_ajax_causacion_sin_oc_mob_validate_saldo_credito_cb

  // ---------- Validate cruce_anti_pro
  function do_ajax_causacion_sin_oc_mob_validate_cruce_anti_pro()
  {
    var nomeCampo_cruce_anti_pro = "cruce_anti_pro";
    var var_cruce_anti_pro = scAjaxGetFieldText(nomeCampo_cruce_anti_pro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_cruce_anti_pro(var_cruce_anti_pro, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_cruce_anti_pro_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_cruce_anti_pro

  function do_ajax_causacion_sin_oc_mob_validate_cruce_anti_pro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cruce_anti_pro";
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
  } // do_ajax_causacion_sin_oc_mob_validate_cruce_anti_pro_cb

  // ---------- Validate prorrat
  function do_ajax_causacion_sin_oc_mob_validate_prorrat()
  {
    var nomeCampo_prorrat = "prorrat";
    var var_prorrat = scAjaxGetFieldText(nomeCampo_prorrat);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_prorrat(var_prorrat, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_prorrat_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_prorrat

  function do_ajax_causacion_sin_oc_mob_validate_prorrat_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "prorrat";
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
  } // do_ajax_causacion_sin_oc_mob_validate_prorrat_cb

  // ---------- Validate doc
  function do_ajax_causacion_sin_oc_mob_validate_doc()
  {
    var nomeCampo_doc = "doc";
    var var_doc = scAjaxGetFieldText(nomeCampo_doc);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_doc(var_doc, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_doc_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_doc

  function do_ajax_causacion_sin_oc_mob_validate_doc_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "doc";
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
  } // do_ajax_causacion_sin_oc_mob_validate_doc_cb

  // ---------- Validate usuariocausacion
  function do_ajax_causacion_sin_oc_mob_validate_usuariocausacion()
  {
    var nomeCampo_usuariocausacion = "usuariocausacion";
    var var_usuariocausacion = scAjaxGetFieldHidden(nomeCampo_usuariocausacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_usuariocausacion(var_usuariocausacion, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_usuariocausacion_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_usuariocausacion

  function do_ajax_causacion_sin_oc_mob_validate_usuariocausacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "usuariocausacion";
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
  } // do_ajax_causacion_sin_oc_mob_validate_usuariocausacion_cb

  // ---------- Validate usuario
  function do_ajax_causacion_sin_oc_mob_validate_usuario()
  {
    var nomeCampo_usuario = "usuario";
    var var_usuario = scAjaxGetFieldHidden(nomeCampo_usuario);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_usuario(var_usuario, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_usuario_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_usuario

  function do_ajax_causacion_sin_oc_mob_validate_usuario_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "usuario";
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
  } // do_ajax_causacion_sin_oc_mob_validate_usuario_cb

  // ---------- Validate ccostos
  function do_ajax_causacion_sin_oc_mob_validate_ccostos()
  {
    var nomeCampo_ccostos = "ccostos";
    var var_ccostos = scAjaxGetFieldHidden(nomeCampo_ccostos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ccostos(var_ccostos, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ccostos_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ccostos

  function do_ajax_causacion_sin_oc_mob_validate_ccostos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ccostos";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ccostos_cb

  // ---------- Validate ofsolicita
  function do_ajax_causacion_sin_oc_mob_validate_ofsolicita()
  {
    var nomeCampo_ofsolicita = "ofsolicita";
    var var_ofsolicita = scAjaxGetFieldSelect(nomeCampo_ofsolicita);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_ofsolicita(var_ofsolicita, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_ofsolicita_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_ofsolicita

  function do_ajax_causacion_sin_oc_mob_validate_ofsolicita_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ofsolicita";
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
  } // do_ajax_causacion_sin_oc_mob_validate_ofsolicita_cb

  // ---------- Validate pedido
  function do_ajax_causacion_sin_oc_mob_validate_pedido()
  {
    var nomeCampo_pedido = "pedido";
    var var_pedido = scAjaxGetFieldHidden(nomeCampo_pedido);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_pedido(var_pedido, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_pedido_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_pedido

  function do_ajax_causacion_sin_oc_mob_validate_pedido_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "pedido";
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
  } // do_ajax_causacion_sin_oc_mob_validate_pedido_cb

  // ---------- Validate descripcion_mov
  function do_ajax_causacion_sin_oc_mob_validate_descripcion_mov()
  {
    var nomeCampo_descripcion_mov = "descripcion_mov";
    var var_descripcion_mov = scAjaxGetFieldHidden(nomeCampo_descripcion_mov);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_descripcion_mov(var_descripcion_mov, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_descripcion_mov_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_descripcion_mov

  function do_ajax_causacion_sin_oc_mob_validate_descripcion_mov_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "descripcion_mov";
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
  } // do_ajax_causacion_sin_oc_mob_validate_descripcion_mov_cb

  // ---------- Validate prefijo
  function do_ajax_causacion_sin_oc_mob_validate_prefijo()
  {
  } // do_ajax_causacion_sin_oc_mob_validate_prefijo

  function do_ajax_causacion_sin_oc_mob_validate_prefijo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "prefijo";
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
  } // do_ajax_causacion_sin_oc_mob_validate_prefijo_cb

  // ---------- Validate af
  function do_ajax_causacion_sin_oc_mob_validate_af()
  {
    var nomeCampo_af = "af";
    var var_af = scAjaxGetFieldText(nomeCampo_af);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_af(var_af, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_af_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_af

  function do_ajax_causacion_sin_oc_mob_validate_af_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "af";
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
  } // do_ajax_causacion_sin_oc_mob_validate_af_cb

  // ---------- Validate asientos
  function do_ajax_causacion_sin_oc_mob_validate_asientos()
  {
    var nomeCampo_asientos = "asientos";
    var var_asientos = scAjaxGetFieldText(nomeCampo_asientos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_causacion_sin_oc_mob_validate_asientos(var_asientos, var_script_case_init, do_ajax_causacion_sin_oc_mob_validate_asientos_cb);
  } // do_ajax_causacion_sin_oc_mob_validate_asientos

  function do_ajax_causacion_sin_oc_mob_validate_asientos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "asientos";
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
  } // do_ajax_causacion_sin_oc_mob_validate_asientos_cb

  // ---------- Refresh subcentro
  function do_ajax_causacion_sin_oc_mob_refresh_subcentro()
  {
    var var_subcentro = scAjaxGetFieldSelect("subcentro");
    var var_nmgp_refresh_fields = "mov_dinamico";
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_refresh_subcentro(var_subcentro, var_nmgp_refresh_fields, var_script_case_init, do_ajax_causacion_sin_oc_mob_refresh_subcentro_cb);
  } // do_ajax_causacion_sin_oc_mob_refresh_subcentro

  function do_ajax_causacion_sin_oc_mob_refresh_subcentro_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_causacion_sin_oc_mob_refresh_subcentro_cb

  // ---------- Refresh proveedorid
  function do_ajax_causacion_sin_oc_mob_refresh_proveedorid()
  {
    var var_proveedorid = scAjaxGetFieldText("proveedorid");
    var var_nmgp_refresh_fields = "cta_banc";
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_refresh_proveedorid(var_proveedorid, var_nmgp_refresh_fields, var_script_case_init, do_ajax_causacion_sin_oc_mob_refresh_proveedorid_cb);
  } // do_ajax_causacion_sin_oc_mob_refresh_proveedorid

  function do_ajax_causacion_sin_oc_mob_refresh_proveedorid_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_causacion_sin_oc_mob_refresh_proveedorid_cb

  // ---------- Refresh virtual_art
  function do_ajax_causacion_sin_oc_mob_refresh_virtual_art()
  {
    var var_virtual_art = scAjaxGetFieldText("virtual_art");
    var var_nmgp_refresh_fields = "und_virtual";
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_refresh_virtual_art(var_virtual_art, var_nmgp_refresh_fields, var_script_case_init, do_ajax_causacion_sin_oc_mob_refresh_virtual_art_cb);
  } // do_ajax_causacion_sin_oc_mob_refresh_virtual_art

  function do_ajax_causacion_sin_oc_mob_refresh_virtual_art_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_causacion_sin_oc_mob_refresh_virtual_art_cb

  // ---------- Event onclick acuse_rec
  function do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick()
  {
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick(var_script_case_init, do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick_cb);
  } // do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick

  function do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "acuse_rec";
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
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick_cb
  function do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_causacion_sin_oc_mob_event_acuse_rec_onclick_cb_after_alert

  // ---------- Event onclick flat_mandatario
  function do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick()
  {
    var var_flat_mandatario = scAjaxGetFieldRadio("flat_mandatario");
    var var_prov_mandante = scAjaxGetFieldText("prov_mandante");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick(var_flat_mandatario, var_prov_mandante, var_script_case_init, do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick_cb);
  } // do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick

  function do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "flat_mandatario";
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
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick_cb
  function do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick_cb_after_alert

  // ---------- Event onchange mov_dinamico
  function do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange()
  {
    var var_mov_dinamico = scAjaxGetFieldSelect("mov_dinamico");
    var var_prefijo = scAjaxGetFieldText("prefijo");
    var var_descripcion_mov = scAjaxGetFieldHidden("descripcion_mov");
    var var_pedido = scAjaxGetFieldHidden("pedido");
    var var_ccostos = scAjaxGetFieldHidden("ccostos");
    var var_ofsolicita = scAjaxGetFieldSelect("ofsolicita");
    var var_usuario = scAjaxGetFieldHidden("usuario");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange(var_mov_dinamico, var_prefijo, var_descripcion_mov, var_pedido, var_ccostos, var_ofsolicita, var_usuario, var_script_case_init, do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange_cb);
  } // do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange

  function do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "mov_dinamico";
    scEventControl_onChange(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "onchange");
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
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange_cb
  function do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_causacion_sin_oc_mob_event_mov_dinamico_onchange_cb_after_alert

  // ---------- Event onchange proveedorid
  function do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange()
  {
    var var_proveedorid = scAjaxGetFieldText("proveedorid");
    var var_cond_pago = scAjaxGetFieldText("cond_pago");
    var var_cuenta = scAjaxGetFieldSelect("cuenta");
    var var_dpp_porcentaje = scAjaxGetFieldText("dpp_porcentaje");
    var var_anticipos_pendientes = scAjaxGetFieldText("anticipos_pendientes");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_event_proveedorid_onchange(var_proveedorid, var_cond_pago, var_cuenta, var_dpp_porcentaje, var_anticipos_pendientes, var_script_case_init, do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange_cb);
  } // do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange

  function do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "proveedorid";
    scEventControl_onChange(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "onchange");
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
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange_cb
  function do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    do_ajax_causacion_sin_oc_mob_refresh_proveedorid();
    scAjaxRedir();
  } // do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange_cb_after_alert

  // ---------- Event onchange virtual_art
  function do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange()
  {
    var var_virtual_art = scAjaxGetFieldText("virtual_art");
    var var_und_virtual = scAjaxGetFieldSelect("und_virtual");
    var var_id = scAjaxGetFieldHidden("id");
    var var_exs = scAjaxGetFieldText("exs");
    var var_virtual_valor = scAjaxGetFieldText("virtual_valor");
    var var_virtual_lote = scAjaxGetFieldText("virtual_lote");
    var var_virtual_fechav = scAjaxGetFieldText("virtual_fechav");
    var var_btn_articulo_atributos = scAjaxGetFieldHidden("btn_articulo_atributos");
    var var_btn_articulo_atributos_vehiculo = scAjaxGetFieldHidden("btn_articulo_atributos_vehiculo");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_event_virtual_art_onchange(var_virtual_art, var_und_virtual, var_id, var_exs, var_virtual_valor, var_virtual_lote, var_virtual_fechav, var_btn_articulo_atributos, var_btn_articulo_atributos_vehiculo, var_script_case_init, do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange_cb);
  } // do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange

  function do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "virtual_art";
    scEventControl_onChange(sFieldValid);
    scAjaxUpdateFieldErrors(sFieldValid, "onchange");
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
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange_cb
  function do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    do_ajax_causacion_sin_oc_mob_refresh_virtual_art();
    scAjaxRedir();
  } // do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange_cb_after_alert

  // ---------- Event onclick scajaxbutton_boton_prod
  function do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick()
  {
    var var_virtual_art = scAjaxGetFieldText("virtual_art");
    var var_und_virtual = scAjaxGetFieldSelect("und_virtual");
    var var_virtual_cant = scAjaxGetFieldText("virtual_cant");
    var var_virtual_valor = scAjaxGetFieldText("virtual_valor");
    var var_virtual_dscto = scAjaxGetFieldText("virtual_dscto");
    var var_virtual_lote = scAjaxGetFieldText("virtual_lote");
    var var_virtual_fechav = scAjaxGetFieldText("virtual_fechav");
    var var_vehiculo_placa = scAjaxGetFieldSelect("vehiculo_placa");
    var var_virtual_color = scAjaxGetFieldText("virtual_color");
    var var_virtual_sub = scAjaxGetFieldSelect("virtual_sub");
    var var_compras_multisede = scAjaxGetFieldCheckbox("compras_multisede", ";");
    var var_state = scAjaxGetFieldText("state");
    var var_id = scAjaxGetFieldHidden("id");
    var var_pedido = scAjaxGetFieldHidden("pedido");
    var var_btn_articulo_atributos = scAjaxGetFieldHidden("btn_articulo_atributos");
    var var_dpp_porcentaje = scAjaxGetFieldText("dpp_porcentaje");
    var var_valorbruto = scAjaxGetFieldHidden("valorbruto");
    var var_base_calculo = scAjaxGetFieldHidden("base_calculo");
    var var_total = scAjaxGetFieldHidden("total");
    var var_descuento = scAjaxGetFieldHidden("descuento");
    var var_iva = scAjaxGetFieldHidden("iva");
    var var_letras = scAjaxGetFieldHidden("letras");
    var var_dscto_condicionado = scAjaxGetFieldHidden("dscto_condicionado");
    var var_reteiva = scAjaxGetFieldHidden("reteiva");
    var var_reteica = scAjaxGetFieldHidden("reteica");
    var var_retefuente = scAjaxGetFieldHidden("retefuente");
    var var_cant_items = scAjaxGetFieldHidden("cant_items");
    var var_imp_consumo = scAjaxGetFieldHidden("imp_consumo");
    var var_sobretasa = scAjaxGetFieldHidden("sobretasa");
    var var_ajuste_pos = scAjaxGetFieldText("ajuste_pos");
    var var_ajuste_neg = scAjaxGetFieldText("ajuste_neg");
    var var_por_dsctogeneral = scAjaxGetFieldText("por_dsctogeneral");
    var var_ofsolicita = scAjaxGetFieldSelect("ofsolicita");
    var var_total_debito = scAjaxGetFieldHidden("total_debito");
    var var_total_credito = scAjaxGetFieldHidden("total_credito");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick(var_virtual_art, var_und_virtual, var_virtual_cant, var_virtual_valor, var_virtual_dscto, var_virtual_lote, var_virtual_fechav, var_vehiculo_placa, var_virtual_color, var_virtual_sub, var_compras_multisede, var_state, var_id, var_pedido, var_btn_articulo_atributos, var_dpp_porcentaje, var_valorbruto, var_base_calculo, var_total, var_descuento, var_iva, var_letras, var_dscto_condicionado, var_reteiva, var_reteica, var_retefuente, var_cant_items, var_imp_consumo, var_sobretasa, var_ajuste_pos, var_ajuste_neg, var_por_dsctogeneral, var_ofsolicita, var_total_debito, var_total_credito, var_script_case_init, do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick_cb);
  } // do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick

  function do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "scajaxbutton_boton_prod";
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
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick_cb
  function do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_causacion_sin_oc_mob_event_scajaxbutton_boton_prod_onclick_cb_after_alert
function scAjaxShowErrorDisplay(sErrorId, sErrorMsg) {
	scAjaxShowErrorDisplay_default(sErrorId, sErrorMsg);
}

function scAjaxHideErrorDisplay(sErrorId, sErrorMsg) {
	scAjaxHideErrorDisplay_default(sErrorId, sErrorMsg);
}

function scAjaxShowMessage(messageType) {
	scAjaxShowMessage_default();
}

function scAjaxHideMessage() {
	scAjaxHideMessage_default();
}

function _scAjaxShowMessage(params) {
	_scAjaxShowMessage_default(params);
} // _scAjaxShowMessage

function scJs_alert(message, callbackOk, params) {
    message = message.replace(/<!--SC_NL-->/gi, "\n");
	scJs_alert_default(message, callbackOk);
} // scJs_alert

function scJs_confirm(message, callbackOk, callbackCancel) {
	scJs_confirm_default(message, callbackOk, callbackCancel);
} // scJs_confirm

  // ---------- Form
  function do_ajax_causacion_sin_oc_mob_submit_form()
  {
    if (scEventControl_active("")) {
      setTimeout(function() { do_ajax_causacion_sin_oc_mob_submit_form(); }, 500);
      return;
    }
    scAjaxHideMessage();
    var var_serial = scAjaxGetFieldText("serial");
    var var_doc_equivalente = scAjaxGetFieldRadio("doc_equivalente");
    var var_fechacausacion = scAjaxGetFieldText("fechacausacion");
    var var_fecha_limite = scAjaxGetFieldText("fecha_limite");
    var var_subcentro = scAjaxGetFieldSelect("subcentro");
    var var_mov_dinamico = scAjaxGetFieldSelect("mov_dinamico");
    var var_compras_multisede = scAjaxGetFieldCheckbox("compras_multisede", ";");
    var var_observacion = scAjaxGetFieldText("observacion");
    var var_redondear_total = scAjaxGetFieldCheckbox("redondear_total", ";");
    var var_prefijo_man = scAjaxGetFieldSelect("prefijo_man");
    var var_proveedorid = scAjaxGetFieldText("proveedorid");
    var var_factura_proveedor = scAjaxGetFieldText("factura_proveedor");
    var var_fecha_facturap = scAjaxGetFieldText("fecha_facturap");
    var var_cuenta = scAjaxGetFieldSelect("cuenta");
    var var_cond_pago = scAjaxGetFieldText("cond_pago");
    var var_dpp_porcentaje = scAjaxGetFieldText("dpp_porcentaje");
    var var_por_dsctogeneral = scAjaxGetFieldText("por_dsctogeneral");
    var var_reteica_new = scAjaxGetFieldSelect("reteica_new");
    var var_flat_mandatario = scAjaxGetFieldRadio("flat_mandatario");
    var var_prov_mandante = scAjaxGetFieldText("prov_mandante");
    var var_cta_banc = scAjaxGetFieldSelect("cta_banc");
    var var_anticipos_pendientes = scAjaxGetFieldText("anticipos_pendientes");
    var var_anticipo = scAjaxGetFieldText("anticipo");
    var var_rete_laboral = scAjaxGetFieldText("rete_laboral");
    var var_iva_costo = scAjaxGetFieldRadio("iva_costo");
    var var_cant_items = scAjaxGetFieldHidden("cant_items");
    var var_retefuente = scAjaxGetFieldHidden("retefuente");
    var var_reteiva = scAjaxGetFieldHidden("reteiva");
    var var_reteica = scAjaxGetFieldHidden("reteica");
    var var_valorbruto = scAjaxGetFieldHidden("valorbruto");
    var var_descuento = scAjaxGetFieldHidden("descuento");
    var var_base_calculo = scAjaxGetFieldHidden("base_calculo");
    var var_iva = scAjaxGetFieldHidden("iva");
    var var_imp_consumo = scAjaxGetFieldHidden("imp_consumo");
    var var_sobretasa = scAjaxGetFieldHidden("sobretasa");
    var var_dscto_condicionado = scAjaxGetFieldHidden("dscto_condicionado");
    var var_total = scAjaxGetFieldHidden("total");
    var var_letras = scAjaxGetFieldHidden("letras");
    var var_total_debito = scAjaxGetFieldHidden("total_debito");
    var var_total_credito = scAjaxGetFieldHidden("total_credito");
    var var_detalle_contables = scAjaxGetFieldHidden("detalle_contables");
    var var_ajuste_auto = scAjaxGetFieldRadio("ajuste_auto");
    var var_ajuste_pos = scAjaxGetFieldText("ajuste_pos");
    var var_ajuste_neg = scAjaxGetFieldText("ajuste_neg");
    var var_virtual_art = scAjaxGetFieldText("virtual_art");
    var var_exs = scAjaxGetFieldText("exs");
    var var_und_virtual = scAjaxGetFieldSelect("und_virtual");
    var var_virtual_cant = scAjaxGetFieldText("virtual_cant");
    var var_virtual_valor = scAjaxGetFieldText("virtual_valor");
    var var_virtual_dscto = scAjaxGetFieldText("virtual_dscto");
    var var_vehiculo_placa = scAjaxGetFieldSelect("vehiculo_placa");
    var var_btn_articulo_atributos = scAjaxGetFieldHidden("btn_articulo_atributos");
    var var_btn_articulo_atributos_vehiculo = scAjaxGetFieldHidden("btn_articulo_atributos_vehiculo");
    var var_virtual_lote = scAjaxGetFieldText("virtual_lote");
    var var_virtual_fechav = scAjaxGetFieldText("virtual_fechav");
    var var_virtual_sub = scAjaxGetFieldSelect("virtual_sub");
    var var_boton_insertar = scAjaxGetFieldHidden("boton_insertar");
    var var_virtual_color = scAjaxGetFieldText("virtual_color");
    var var_flete = scAjaxGetFieldText("flete");
    var var_ivaflete = scAjaxGetFieldSelect("ivaflete");
    var var_rete_flete = scAjaxGetFieldSelect("rete_flete");
    var var_flete_contra = scAjaxGetFieldText("flete_contra");
    var var_identificaoc = scAjaxGetFieldText("identificaoc");
    var var_seguro = scAjaxGetFieldText("seguro");
    var var_ivaseguro = scAjaxGetFieldSelect("ivaseguro");
    var var_rete_seguro = scAjaxGetFieldSelect("rete_seguro");
    var var_dpp = scAjaxGetFieldText("dpp");
    var var_state = scAjaxGetFieldText("state");
    var var_acarreos = scAjaxGetFieldText("acarreos");
    var var_iva_acarreo = scAjaxGetFieldSelect("iva_acarreo");
    var var_rete_acarreo = scAjaxGetFieldSelect("rete_acarreo");
    var var_id = scAjaxGetFieldHidden("id");
    var var_estado = scAjaxGetFieldText("estado");
    var var_flete_en_costo = scAjaxGetFieldRadio("flete_en_costo");
    var var_saldo_credito = scAjaxGetFieldText("saldo_credito");
    var var_doc = "";
    var var_usuariocausacion = scAjaxGetFieldHidden("usuariocausacion");
    var var_usuario = scAjaxGetFieldHidden("usuario");
    var var_ccostos = scAjaxGetFieldHidden("ccostos");
    var var_ofsolicita = scAjaxGetFieldSelect("ofsolicita");
    var var_pedido = scAjaxGetFieldHidden("pedido");
    var var_descripcion_mov = scAjaxGetFieldHidden("descripcion_mov");
    var var_prefijo = scAjaxGetFieldText("prefijo");
    var var_ul_info_doc = scJQMultiUploadPrepare_doc();
    var var_nm_form_submit = document.F1.nm_form_submit.value;
    var var_nmgp_url_saida = document.F1.nmgp_url_saida.value;
    var var_nmgp_opcao = document.F1.nmgp_opcao.value;
    var var_nmgp_ancora = document.F1.nmgp_ancora.value;
    var var_nmgp_num_form = document.F1.nmgp_num_form.value;
    var var_nmgp_parms = document.F1.nmgp_parms.value;
    var var_script_case_init = document.F1.script_case_init.value;
    var var_csrf_token = scAjaxGetFieldText("csrf_token");
    scAjaxProcOn();
    x_ajax_causacion_sin_oc_mob_submit_form(var_serial, var_doc_equivalente, var_fechacausacion, var_fecha_limite, var_subcentro, var_mov_dinamico, var_compras_multisede, var_observacion, var_redondear_total, var_prefijo_man, var_proveedorid, var_factura_proveedor, var_fecha_facturap, var_cuenta, var_cond_pago, var_dpp_porcentaje, var_por_dsctogeneral, var_reteica_new, var_flat_mandatario, var_prov_mandante, var_cta_banc, var_anticipos_pendientes, var_anticipo, var_rete_laboral, var_iva_costo, var_cant_items, var_retefuente, var_reteiva, var_reteica, var_valorbruto, var_descuento, var_base_calculo, var_iva, var_imp_consumo, var_sobretasa, var_dscto_condicionado, var_total, var_letras, var_total_debito, var_total_credito, var_detalle_contables, var_ajuste_auto, var_ajuste_pos, var_ajuste_neg, var_virtual_art, var_exs, var_und_virtual, var_virtual_cant, var_virtual_valor, var_virtual_dscto, var_vehiculo_placa, var_btn_articulo_atributos, var_btn_articulo_atributos_vehiculo, var_virtual_lote, var_virtual_fechav, var_virtual_sub, var_boton_insertar, var_virtual_color, var_flete, var_ivaflete, var_rete_flete, var_flete_contra, var_identificaoc, var_seguro, var_ivaseguro, var_rete_seguro, var_dpp, var_state, var_acarreos, var_iva_acarreo, var_rete_acarreo, var_id, var_estado, var_flete_en_costo, var_saldo_credito, var_doc, var_usuariocausacion, var_usuario, var_ccostos, var_ofsolicita, var_pedido, var_descripcion_mov, var_prefijo, var_ul_info_doc, var_nm_form_submit, var_nmgp_url_saida, var_nmgp_opcao, var_nmgp_ancora, var_nmgp_num_form, var_nmgp_parms, var_script_case_init, var_csrf_token, do_ajax_causacion_sin_oc_mob_submit_form_cb);
  } // do_ajax_causacion_sin_oc_mob_submit_form

  function do_ajax_causacion_sin_oc_mob_submit_form_cb(sResp)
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
      scAjaxHideErrorDisplay("serial");
      scAjaxHideErrorDisplay("doc_equivalente");
      scAjaxHideErrorDisplay("fechacausacion");
      scAjaxHideErrorDisplay("fecha_limite");
      scAjaxHideErrorDisplay("subcentro");
      scAjaxHideErrorDisplay("mov_dinamico");
      scAjaxHideErrorDisplay("compras_multisede");
      scAjaxHideErrorDisplay("observacion");
      scAjaxHideErrorDisplay("redondear_total");
      scAjaxHideErrorDisplay("prefijo_man");
      scAjaxHideErrorDisplay("proveedorid");
      scAjaxHideErrorDisplay("factura_proveedor");
      scAjaxHideErrorDisplay("fecha_facturap");
      scAjaxHideErrorDisplay("cuenta");
      scAjaxHideErrorDisplay("cond_pago");
      scAjaxHideErrorDisplay("dpp_porcentaje");
      scAjaxHideErrorDisplay("por_dsctogeneral");
      scAjaxHideErrorDisplay("reteica_new");
      scAjaxHideErrorDisplay("flat_mandatario");
      scAjaxHideErrorDisplay("prov_mandante");
      scAjaxHideErrorDisplay("cta_banc");
      scAjaxHideErrorDisplay("anticipos_pendientes");
      scAjaxHideErrorDisplay("anticipo");
      scAjaxHideErrorDisplay("rete_laboral");
      scAjaxHideErrorDisplay("iva_costo");
      scAjaxHideErrorDisplay("cant_items");
      scAjaxHideErrorDisplay("retefuente");
      scAjaxHideErrorDisplay("reteiva");
      scAjaxHideErrorDisplay("reteica");
      scAjaxHideErrorDisplay("valorbruto");
      scAjaxHideErrorDisplay("descuento");
      scAjaxHideErrorDisplay("base_calculo");
      scAjaxHideErrorDisplay("iva");
      scAjaxHideErrorDisplay("imp_consumo");
      scAjaxHideErrorDisplay("sobretasa");
      scAjaxHideErrorDisplay("dscto_condicionado");
      scAjaxHideErrorDisplay("total");
      scAjaxHideErrorDisplay("letras");
      scAjaxHideErrorDisplay("total_debito");
      scAjaxHideErrorDisplay("total_credito");
      scAjaxHideErrorDisplay("detalle_contables");
      scAjaxHideErrorDisplay("ajuste_auto");
      scAjaxHideErrorDisplay("ajuste_pos");
      scAjaxHideErrorDisplay("ajuste_neg");
      scAjaxHideErrorDisplay("virtual_art");
      scAjaxHideErrorDisplay("exs");
      scAjaxHideErrorDisplay("und_virtual");
      scAjaxHideErrorDisplay("virtual_cant");
      scAjaxHideErrorDisplay("virtual_valor");
      scAjaxHideErrorDisplay("virtual_dscto");
      scAjaxHideErrorDisplay("vehiculo_placa");
      scAjaxHideErrorDisplay("btn_articulo_atributos");
      scAjaxHideErrorDisplay("btn_articulo_atributos_vehiculo");
      scAjaxHideErrorDisplay("virtual_lote");
      scAjaxHideErrorDisplay("virtual_fechav");
      scAjaxHideErrorDisplay("virtual_sub");
      scAjaxHideErrorDisplay("boton_insertar");
      scAjaxHideErrorDisplay("virtual_color");
      scAjaxHideErrorDisplay("detalle_causa");
      scAjaxHideErrorDisplay("det_conorden");
      scAjaxHideErrorDisplay("flete");
      scAjaxHideErrorDisplay("ivaflete");
      scAjaxHideErrorDisplay("rete_flete");
      scAjaxHideErrorDisplay("flete_contra");
      scAjaxHideErrorDisplay("identificaoc");
      scAjaxHideErrorDisplay("seguro");
      scAjaxHideErrorDisplay("ivaseguro");
      scAjaxHideErrorDisplay("rete_seguro");
      scAjaxHideErrorDisplay("dpp");
      scAjaxHideErrorDisplay("state");
      scAjaxHideErrorDisplay("acarreos");
      scAjaxHideErrorDisplay("iva_acarreo");
      scAjaxHideErrorDisplay("rete_acarreo");
      scAjaxHideErrorDisplay("id");
      scAjaxHideErrorDisplay("estado");
      scAjaxHideErrorDisplay("flete_en_costo");
      scAjaxHideErrorDisplay("saldo_credito");
      scAjaxHideErrorDisplay("cruce_anti_pro");
      scAjaxHideErrorDisplay("prorrat");
      scAjaxHideErrorDisplay("doc");
      scAjaxHideErrorDisplay("usuariocausacion");
      scAjaxHideErrorDisplay("usuario");
      scAjaxHideErrorDisplay("ccostos");
      scAjaxHideErrorDisplay("ofsolicita");
      scAjaxHideErrorDisplay("pedido");
      scAjaxHideErrorDisplay("descripcion_mov");
      scAjaxHideErrorDisplay("prefijo");
      scAjaxHideErrorDisplay("af");
      scAjaxHideErrorDisplay("asientos");
      scLigEditLookupCall();
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard']) {
?>
      var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['parent_widget']; ?>']");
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
    scClearUploadQueue_doc('queue');
      scUploadQueue_doc = new Array();
      $("#id_sc_upload_done_doc" ).html("");
      $("#id_sc_upload_todo_doc" ).html("");
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_submit_form_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_submit_form_cb
  function do_ajax_causacion_sin_oc_mob_submit_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_causacion_sin_oc_mob_submit_form_cb_after_alert

  var scStatusDetail = {};
  scStatusDetail["detalle_causacion_sin_oc_rename_mob"] = "off";
  scStatusDetail["form__tmp_detalle_orden_compra_mob"] = "off";
  scStatusDetail["form_cruce_anticipos_prov_mob"] = "off";
  scStatusDetail["form__tmp_prorratear_mob"] = "off";
  scStatusDetail["form_af_causacion_mob"] = "off";
  scStatusDetail["form_asientos_detalle_causacion_mob"] = "off";

  function do_ajax_causacion_sin_oc_mob_navigate_form()
  {
    perform_ajax_causacion_sin_oc_mob_navigate_form();
  }

  function perform_ajax_causacion_sin_oc_mob_navigate_form()
  {
    if (scRefreshTable())
    {
      return;
    }
    scAjaxHideMessage();
    scAjaxHideErrorDisplay("table");
    scAjaxHideErrorDisplay("serial");
    scAjaxHideErrorDisplay("doc_equivalente");
    scAjaxHideErrorDisplay("fechacausacion");
    scAjaxHideErrorDisplay("fecha_limite");
    scAjaxHideErrorDisplay("subcentro");
    scAjaxHideErrorDisplay("mov_dinamico");
    scAjaxHideErrorDisplay("compras_multisede");
    scAjaxHideErrorDisplay("observacion");
    scAjaxHideErrorDisplay("redondear_total");
    scAjaxHideErrorDisplay("prefijo_man");
    scAjaxHideErrorDisplay("proveedorid");
    scAjaxHideErrorDisplay("factura_proveedor");
    scAjaxHideErrorDisplay("fecha_facturap");
    scAjaxHideErrorDisplay("cuenta");
    scAjaxHideErrorDisplay("cond_pago");
    scAjaxHideErrorDisplay("dpp_porcentaje");
    scAjaxHideErrorDisplay("por_dsctogeneral");
    scAjaxHideErrorDisplay("reteica_new");
    scAjaxHideErrorDisplay("flat_mandatario");
    scAjaxHideErrorDisplay("prov_mandante");
    scAjaxHideErrorDisplay("cta_banc");
    scAjaxHideErrorDisplay("anticipos_pendientes");
    scAjaxHideErrorDisplay("anticipo");
    scAjaxHideErrorDisplay("rete_laboral");
    scAjaxHideErrorDisplay("iva_costo");
    scAjaxHideErrorDisplay("cant_items");
    scAjaxHideErrorDisplay("retefuente");
    scAjaxHideErrorDisplay("reteiva");
    scAjaxHideErrorDisplay("reteica");
    scAjaxHideErrorDisplay("valorbruto");
    scAjaxHideErrorDisplay("descuento");
    scAjaxHideErrorDisplay("base_calculo");
    scAjaxHideErrorDisplay("iva");
    scAjaxHideErrorDisplay("imp_consumo");
    scAjaxHideErrorDisplay("sobretasa");
    scAjaxHideErrorDisplay("dscto_condicionado");
    scAjaxHideErrorDisplay("total");
    scAjaxHideErrorDisplay("letras");
    scAjaxHideErrorDisplay("total_debito");
    scAjaxHideErrorDisplay("total_credito");
    scAjaxHideErrorDisplay("detalle_contables");
    scAjaxHideErrorDisplay("ajuste_auto");
    scAjaxHideErrorDisplay("ajuste_pos");
    scAjaxHideErrorDisplay("ajuste_neg");
    scAjaxHideErrorDisplay("virtual_art");
    scAjaxHideErrorDisplay("exs");
    scAjaxHideErrorDisplay("und_virtual");
    scAjaxHideErrorDisplay("virtual_cant");
    scAjaxHideErrorDisplay("virtual_valor");
    scAjaxHideErrorDisplay("virtual_dscto");
    scAjaxHideErrorDisplay("vehiculo_placa");
    scAjaxHideErrorDisplay("btn_articulo_atributos");
    scAjaxHideErrorDisplay("btn_articulo_atributos_vehiculo");
    scAjaxHideErrorDisplay("virtual_lote");
    scAjaxHideErrorDisplay("virtual_fechav");
    scAjaxHideErrorDisplay("virtual_sub");
    scAjaxHideErrorDisplay("boton_insertar");
    scAjaxHideErrorDisplay("virtual_color");
    scAjaxHideErrorDisplay("detalle_causa");
    scAjaxHideErrorDisplay("det_conorden");
    scAjaxHideErrorDisplay("flete");
    scAjaxHideErrorDisplay("ivaflete");
    scAjaxHideErrorDisplay("rete_flete");
    scAjaxHideErrorDisplay("flete_contra");
    scAjaxHideErrorDisplay("identificaoc");
    scAjaxHideErrorDisplay("seguro");
    scAjaxHideErrorDisplay("ivaseguro");
    scAjaxHideErrorDisplay("rete_seguro");
    scAjaxHideErrorDisplay("dpp");
    scAjaxHideErrorDisplay("state");
    scAjaxHideErrorDisplay("acarreos");
    scAjaxHideErrorDisplay("iva_acarreo");
    scAjaxHideErrorDisplay("rete_acarreo");
    scAjaxHideErrorDisplay("id");
    scAjaxHideErrorDisplay("estado");
    scAjaxHideErrorDisplay("flete_en_costo");
    scAjaxHideErrorDisplay("saldo_credito");
    scAjaxHideErrorDisplay("cruce_anti_pro");
    scAjaxHideErrorDisplay("prorrat");
    scAjaxHideErrorDisplay("doc");
    scAjaxHideErrorDisplay("usuariocausacion");
    scAjaxHideErrorDisplay("usuario");
    scAjaxHideErrorDisplay("ccostos");
    scAjaxHideErrorDisplay("ofsolicita");
    scAjaxHideErrorDisplay("pedido");
    scAjaxHideErrorDisplay("descripcion_mov");
    scAjaxHideErrorDisplay("prefijo");
    scAjaxHideErrorDisplay("af");
    scAjaxHideErrorDisplay("asientos");
    var var_id = document.F2.id.value;
    var var_nm_form_submit = document.F2.nm_form_submit.value;
    var var_nmgp_opcao = document.F2.nmgp_opcao.value;
    var var_nmgp_ordem = document.F2.nmgp_ordem.value;
    var var_nmgp_arg_dyn_search = document.F2.nmgp_arg_dyn_search.value;
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn();
    scStatusDetail["detalle_causacion_sin_oc_rename_mob"] = "on";
    scStatusDetail["form__tmp_detalle_orden_compra_mob"] = "on";
    scStatusDetail["form_cruce_anticipos_prov_mob"] = "on";
    scStatusDetail["form__tmp_prorratear_mob"] = "on";
    scStatusDetail["form_af_causacion_mob"] = "on";
    scStatusDetail["form_asientos_detalle_causacion_mob"] = "on";
    x_ajax_causacion_sin_oc_mob_navigate_form(var_id, var_nm_form_submit, var_nmgp_opcao, var_nmgp_ordem, var_nmgp_arg_dyn_search, var_script_case_init, do_ajax_causacion_sin_oc_mob_navigate_form_cb);
  } // do_ajax_causacion_sin_oc_mob_navigate_form

  var scMasterDetailParentIframe = "<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['parent_widget'] ?>";
  var scMasterDetailIframe = {};
<?php
foreach ($this->Ini->sc_lig_iframe as $tmp_i => $tmp_v)
{
?>
  scMasterDetailIframe["<?php echo $tmp_i; ?>"] = "<?php echo $tmp_v; ?>";
<?php
}
?>
  function do_ajax_causacion_sin_oc_mob_navigate_form_cb(sResp)
  {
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
    scClearUploadQueue_doc('all');
    scAjaxSetFields(false);
    scAjaxSetVariables();
    document.F2.id.value = scAjaxGetKeyValue("id");
    scAjaxShowDebug();
    scAjaxSetLabel(true);
    scAjaxSetReadonly(true);
    scAjaxSetMaster();
    scAjaxSetNavStatus("t");
    scAjaxSetDisplay(true);
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob"] && "nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob" != scMasterDetailIframe["nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob').contentWindow.nm_move('apl_detalhe', true, '500');
        document.getElementById('nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob').style.height = "500";
        document.getElementById('nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob"] && "nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob" != scMasterDetailIframe["nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob').contentWindow.nm_move('apl_detalhe', true);
        document.getElementById('nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob').style.height = "1";
        document.getElementById('nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_cruce_anticipos_prov_mob"] && "nmsc_iframe_liga_form_cruce_anticipos_prov_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_cruce_anticipos_prov_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_cruce_anticipos_prov_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_cruce_anticipos_prov_mob').contentWindow.nm_move('apl_detalhe', true);
        document.getElementById('nmsc_iframe_liga_form_cruce_anticipos_prov_mob').style.height = "1";
        document.getElementById('nmsc_iframe_liga_form_cruce_anticipos_prov_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form__tmp_prorratear_mob"] && "nmsc_iframe_liga_form__tmp_prorratear_mob" != scMasterDetailIframe["nmsc_iframe_liga_form__tmp_prorratear_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form__tmp_prorratear_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form__tmp_prorratear_mob').contentWindow.nm_move('apl_detalhe', true, '600');
        document.getElementById('nmsc_iframe_liga_form__tmp_prorratear_mob').style.height = "600";
        document.getElementById('nmsc_iframe_liga_form__tmp_prorratear_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_af_causacion_mob"] && "nmsc_iframe_liga_form_af_causacion_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_af_causacion_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_af_causacion_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_af_causacion_mob').contentWindow.nm_move('apl_detalhe', true, '600');
        document.getElementById('nmsc_iframe_liga_form_af_causacion_mob').style.height = "600";
        document.getElementById('nmsc_iframe_liga_form_af_causacion_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_asientos_detalle_causacion_mob"] && "nmsc_iframe_liga_form_asientos_detalle_causacion_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_asientos_detalle_causacion_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_asientos_detalle_causacion_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_asientos_detalle_causacion_mob').contentWindow.nm_move('apl_detalhe', true, '800');
        document.getElementById('nmsc_iframe_liga_form_asientos_detalle_causacion_mob').style.height = "800";
        document.getElementById('nmsc_iframe_liga_form_asientos_detalle_causacion_mob').style.display = "none";
    }
    scAjaxSetBtnVars();
    $('.sc-js-ui-statusimg').css('display', 'none');
    scAjaxAlert(do_ajax_causacion_sin_oc_mob_navigate_form_cb_after_alert);
  } // do_ajax_causacion_sin_oc_mob_navigate_form_cb
  function do_ajax_causacion_sin_oc_mob_navigate_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
<?php
if ($this->Embutida_form)
{
?>
    do_ajax_causacion_sin_oc_mob_restore_buttons();
<?php
}
?>
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_causacion_sin_oc_mob_navigate_form_cb_after_alert
  function sc_hide_causacion_sin_oc_mob_form()
  {
    for (var block_id in ajax_block_id) {
      $("#div_" + ajax_block_id[block_id]).hide();
    }
  } // sc_hide_causacion_sin_oc_mob_form


  function do_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid()
  {
    var var_proveedorid = scAjaxGetFieldText("proveedorid");
    var var_script_case_init = document.F1.script_case_init.value;
    var nmgp_refresh_fields = "proveedorid";
    x_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid(var_proveedorid, nmgp_refresh_fields, var_script_case_init, do_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid_cb);
  } // do_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid

  function do_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
  } // do_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid_cb

  function scClearUploadQueue_doc(clearMode)
  {
     if ("all" == clearMode)
     {
        $("#id_sc_upload_done_doc").html("");
        $("#id_sc_upload_todo_doc").html("");
        $("#id_sc_loaded_doc").html("");
     }
     scUploadQueue_doc.length = 0;
     var $elemSubmit = $("#id_sc_submit_doc");
     $elemSubmit.unbind("click").removeClass("sc_upload_submit");
  } // scClearUploadQueue


  function scAjaxDetailStatus(sDetailApp)
  {
    if (scStatusDetail[sDetailApp])
    {
      scStatusDetail[sDetailApp] = "off";
      if (document.getElementById("nmsc_iframe_liga_" + sDetailApp)) {
        document.getElementById("nmsc_iframe_liga_" + sDetailApp).style.display = "";
      }
    }
    else
    {
      mobileSuffix = sDetailApp.slice(-4);
      if ("_mob" != mobileSuffix && scStatusDetail[sDetailApp + "_mob"])
      {
        scStatusDetail[sDetailApp + "_mob"] = "off";
        if (document.getElementById("nmsc_iframe_liga_" + sDetailApp + "_mob")) {
          document.getElementById("nmsc_iframe_liga_" + sDetailApp + "_mob").style.display = "";
        }
      }
    }
    if (scAjaxDetailProc())
    {
      scAjaxProcOff();
    }
  } // scAjaxDetailStatus

  function scAjaxDetailHeight(sDetailApp, iDetailHeight)
  {
    $("#nmsc_iframe_liga_" + sDetailApp).css("height", iDetailHeight + "px");
    $("#nmsc_iframe_liga_" + sDetailApp + "_mob").css("height", iDetailHeight + "px");
  } // scAjaxDetailHeight

  function scAjaxDetailProc()
  {
    if ("off" == scStatusDetail["detalle_causacion_sin_oc_rename_mob"] && "off" == scStatusDetail["form__tmp_detalle_orden_compra_mob"] && "off" == scStatusDetail["form_cruce_anticipos_prov_mob"] && "off" == scStatusDetail["form__tmp_prorratear_mob"] && "off" == scStatusDetail["form_af_causacion_mob"] && "off" == scStatusDetail["form_asientos_detalle_causacion_mob"])
    {
      return true;
    }
    return false;
  } // scAjaxDetailProc


  var ajax_error_geral = "";

  var ajax_error_type = new Array("valid", "onblur", "onchange", "onclick", "onfocus");

  var ajax_field_list = new Array();
  var ajax_field_Dt_Hr = new Array();
  ajax_field_list[0] = "serial";
  ajax_field_list[1] = "doc_equivalente";
  ajax_field_list[2] = "fechacausacion";
  ajax_field_list[3] = "fecha_limite";
  ajax_field_list[4] = "subcentro";
  ajax_field_list[5] = "mov_dinamico";
  ajax_field_list[6] = "compras_multisede";
  ajax_field_list[7] = "observacion";
  ajax_field_list[8] = "redondear_total";
  ajax_field_list[9] = "prefijo_man";
  ajax_field_list[10] = "proveedorid";
  ajax_field_list[11] = "factura_proveedor";
  ajax_field_list[12] = "fecha_facturap";
  ajax_field_list[13] = "cuenta";
  ajax_field_list[14] = "cond_pago";
  ajax_field_list[15] = "dpp_porcentaje";
  ajax_field_list[16] = "por_dsctogeneral";
  ajax_field_list[17] = "reteica_new";
  ajax_field_list[18] = "flat_mandatario";
  ajax_field_list[19] = "prov_mandante";
  ajax_field_list[20] = "cta_banc";
  ajax_field_list[21] = "anticipos_pendientes";
  ajax_field_list[22] = "anticipo";
  ajax_field_list[23] = "rete_laboral";
  ajax_field_list[24] = "iva_costo";
  ajax_field_list[25] = "cant_items";
  ajax_field_list[26] = "retefuente";
  ajax_field_list[27] = "reteiva";
  ajax_field_list[28] = "reteica";
  ajax_field_list[29] = "valorbruto";
  ajax_field_list[30] = "descuento";
  ajax_field_list[31] = "base_calculo";
  ajax_field_list[32] = "iva";
  ajax_field_list[33] = "imp_consumo";
  ajax_field_list[34] = "sobretasa";
  ajax_field_list[35] = "dscto_condicionado";
  ajax_field_list[36] = "total";
  ajax_field_list[37] = "letras";
  ajax_field_list[38] = "total_debito";
  ajax_field_list[39] = "total_credito";
  ajax_field_list[40] = "detalle_contables";
  ajax_field_list[41] = "ajuste_auto";
  ajax_field_list[42] = "ajuste_pos";
  ajax_field_list[43] = "ajuste_neg";
  ajax_field_list[44] = "virtual_art";
  ajax_field_list[45] = "exs";
  ajax_field_list[46] = "und_virtual";
  ajax_field_list[47] = "virtual_cant";
  ajax_field_list[48] = "virtual_valor";
  ajax_field_list[49] = "virtual_dscto";
  ajax_field_list[50] = "vehiculo_placa";
  ajax_field_list[51] = "btn_articulo_atributos";
  ajax_field_list[52] = "btn_articulo_atributos_vehiculo";
  ajax_field_list[53] = "virtual_lote";
  ajax_field_list[54] = "virtual_fechav";
  ajax_field_list[55] = "virtual_sub";
  ajax_field_list[56] = "boton_insertar";
  ajax_field_list[57] = "virtual_color";
  ajax_field_list[58] = "detalle_causa";
  ajax_field_list[59] = "det_conorden";
  ajax_field_list[60] = "flete";
  ajax_field_list[61] = "ivaflete";
  ajax_field_list[62] = "rete_flete";
  ajax_field_list[63] = "flete_contra";
  ajax_field_list[64] = "identificaoc";
  ajax_field_list[65] = "seguro";
  ajax_field_list[66] = "ivaseguro";
  ajax_field_list[67] = "rete_seguro";
  ajax_field_list[68] = "dpp";
  ajax_field_list[69] = "state";
  ajax_field_list[70] = "acarreos";
  ajax_field_list[71] = "iva_acarreo";
  ajax_field_list[72] = "rete_acarreo";
  ajax_field_list[73] = "id";
  ajax_field_list[74] = "estado";
  ajax_field_list[75] = "flete_en_costo";
  ajax_field_list[76] = "saldo_credito";
  ajax_field_list[77] = "cruce_anti_pro";
  ajax_field_list[78] = "prorrat";
  ajax_field_list[79] = "doc";
  ajax_field_list[80] = "usuariocausacion";
  ajax_field_list[81] = "usuario";
  ajax_field_list[82] = "ccostos";
  ajax_field_list[83] = "ofsolicita";
  ajax_field_list[84] = "pedido";
  ajax_field_list[85] = "descripcion_mov";
  ajax_field_list[86] = "prefijo";
  ajax_field_list[87] = "af";
  ajax_field_list[88] = "asientos";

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
  ajax_block_list[10] = "10";
  ajax_block_list[11] = "11";
  ajax_block_list[12] = "12";

  var ajax_error_list = {
    "serial": {"label": "Documento N°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "doc_equivalente": {"label": "Doc. Soporte", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechacausacion": {"label": "Fecha causación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fecha_limite": {"label": "Fecha vencimiento", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "subcentro": {"label": "Subcentro de costos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "mov_dinamico": {"label": "Tipo Movimiento", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "compras_multisede": {"label": "Utiliza varios subcentros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "observacion": {"label": "Observación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "redondear_total": {"label": "No Redondear Total", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "prefijo_man": {"label": "Prefijo Man", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "proveedorid": {"label": "Proveedor", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "factura_proveedor": {"label": "Factura Proveedor", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fecha_facturap": {"label": "Fecha Factura", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cuenta": {"label": "Parámetro Contable", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cond_pago": {"label": "Plazo pago (Días)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dpp_porcentaje": {"label": "Dscto. por Pronto Pago (%)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "por_dsctogeneral": {"label": "Dscto. aplicado (%)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "reteica_new": {"label": "Reteica", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "flat_mandatario": {"label": "¿Intermediario o Mandatario?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "prov_mandante": {"label": "Proveedor mandante", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cta_banc": {"label": "Productos Bancarios", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "anticipos_pendientes": {"label": "Anticipos ", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "anticipo": {"label": "Anticipos Autorizados", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rete_laboral": {"label": "Rete Laboral", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "iva_costo": {"label": "¿Incluir IVA en costo del producto?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cant_items": {"label": "Cant Items", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "retefuente": {"label": "Retefuente", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "reteiva": {"label": "Reteiva", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "reteica": {"label": "Reteica", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "valorbruto": {"label": "Valor Bruto", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "descuento": {"label": "Descuento", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "base_calculo": {"label": "Base Calculo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "iva": {"label": "Iva", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "imp_consumo": {"label": "INC", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sobretasa": {"label": "Otros IMP.", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dscto_condicionado": {"label": "Otros Descuentos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "total": {"label": "Total", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "letras": {"label": "Son:", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "total_debito": {"label": "Total Debito", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "total_credito": {"label": "Total Credito", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "detalle_contables": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ajuste_auto": {"label": "Ajuste Automatico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ajuste_pos": {"label": "Ajuste Pos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ajuste_neg": {"label": "Ajuste Neg", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_art": {"label": "Articulo (Busqueda avanzada <b>(F9)</b>)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "exs": {"label": "Cant. Exist.", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "und_virtual": {"label": "Und.", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_cant": {"label": "Cant.", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_valor": {"label": "Valor", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_dscto": {"label": "Dscto. (%)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "vehiculo_placa": {"label": "Vehículo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "btn_articulo_atributos": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "btn_articulo_atributos_vehiculo": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_lote": {"label": "Lote / Serie No.", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_fechav": {"label": "Fecha Vence", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_sub": {"label": "Sub C.", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "boton_insertar": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "virtual_color": {"label": "Atributos Color", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "detalle_causa": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "det_conorden": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "flete": {"label": "Flete Factura", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ivaflete": {"label": "¿Incluir IVA al flete factura?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rete_flete": {"label": "Rete Flete", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "flete_contra": {"label": "Flete contra entrega", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "identificaoc": {"label": "Identificaoc", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "seguro": {"label": "Seguro Factura", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ivaseguro": {"label": "¿Incluir IVA al Seguro?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rete_seguro": {"label": "Rete Seguro", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "dpp": {"label": "dpp-valor Dscto. por Pronto Pago (%)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "state": {"label": "State", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "acarreos": {"label": "Aranceles y Acarreos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "iva_acarreo": {"label": "¿Incluir IVA al Acarreo?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rete_acarreo": {"label": "Rete Acarreo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "id": {"label": "Causación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "estado": {"label": "Estado", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "flete_en_costo": {"label": "¿Incluir flete en costo del producto?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "saldo_credito": {"label": "Saldo Credito", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cruce_anti_pro": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "prorrat": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "doc": {"label": "PDF - Tamaño máx. 2M", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "usuariocausacion": {"label": "Usuario", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "usuario": {"label": "Orden de compra realizada por:", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ccostos": {"label": "Linea de Negocio", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ofsolicita": {"label": "Centro de Costo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "pedido": {"label": "Pedido", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "descripcion_mov": {"label": "Tipo de movimiento", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "prefijo": {"label": "prefijo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "af": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "asientos": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5}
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
    "9": "hidden_bloco_9",
    "10": "hidden_bloco_10",
    "11": "hidden_bloco_11",
    "12": "hidden_bloco_12"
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
    "hidden_bloco_9": "",
    "hidden_bloco_10": "",
    "hidden_bloco_11": "",
    "hidden_bloco_12": ""
  };

  var ajax_field_mult = {
    "serial": new Array(),
    "doc_equivalente": new Array(),
    "fechacausacion": new Array(),
    "fecha_limite": new Array(),
    "subcentro": new Array(),
    "mov_dinamico": new Array(),
    "compras_multisede": new Array(),
    "observacion": new Array(),
    "redondear_total": new Array(),
    "prefijo_man": new Array(),
    "proveedorid": new Array(),
    "factura_proveedor": new Array(),
    "fecha_facturap": new Array(),
    "cuenta": new Array(),
    "cond_pago": new Array(),
    "dpp_porcentaje": new Array(),
    "por_dsctogeneral": new Array(),
    "reteica_new": new Array(),
    "flat_mandatario": new Array(),
    "prov_mandante": new Array(),
    "cta_banc": new Array(),
    "anticipos_pendientes": new Array(),
    "anticipo": new Array(),
    "rete_laboral": new Array(),
    "iva_costo": new Array(),
    "cant_items": new Array(),
    "retefuente": new Array(),
    "reteiva": new Array(),
    "reteica": new Array(),
    "valorbruto": new Array(),
    "descuento": new Array(),
    "base_calculo": new Array(),
    "iva": new Array(),
    "imp_consumo": new Array(),
    "sobretasa": new Array(),
    "dscto_condicionado": new Array(),
    "total": new Array(),
    "letras": new Array(),
    "total_debito": new Array(),
    "total_credito": new Array(),
    "detalle_contables": new Array(),
    "ajuste_auto": new Array(),
    "ajuste_pos": new Array(),
    "ajuste_neg": new Array(),
    "virtual_art": new Array(),
    "exs": new Array(),
    "und_virtual": new Array(),
    "virtual_cant": new Array(),
    "virtual_valor": new Array(),
    "virtual_dscto": new Array(),
    "vehiculo_placa": new Array(),
    "btn_articulo_atributos": new Array(),
    "btn_articulo_atributos_vehiculo": new Array(),
    "virtual_lote": new Array(),
    "virtual_fechav": new Array(),
    "virtual_sub": new Array(),
    "boton_insertar": new Array(),
    "virtual_color": new Array(),
    "detalle_causa": new Array(),
    "det_conorden": new Array(),
    "flete": new Array(),
    "ivaflete": new Array(),
    "rete_flete": new Array(),
    "flete_contra": new Array(),
    "identificaoc": new Array(),
    "seguro": new Array(),
    "ivaseguro": new Array(),
    "rete_seguro": new Array(),
    "dpp": new Array(),
    "state": new Array(),
    "acarreos": new Array(),
    "iva_acarreo": new Array(),
    "rete_acarreo": new Array(),
    "id": new Array(),
    "estado": new Array(),
    "flete_en_costo": new Array(),
    "saldo_credito": new Array(),
    "cruce_anti_pro": new Array(),
    "prorrat": new Array(),
    "doc": new Array(),
    "usuariocausacion": new Array(),
    "usuario": new Array(),
    "ccostos": new Array(),
    "ofsolicita": new Array(),
    "pedido": new Array(),
    "descripcion_mov": new Array(),
    "prefijo": new Array(),
    "af": new Array(),
    "asientos": new Array()
  };
  ajax_field_mult["serial"][1] = "serial";
  ajax_field_mult["doc_equivalente"][1] = "doc_equivalente";
  ajax_field_mult["fechacausacion"][1] = "fechacausacion";
  ajax_field_mult["fecha_limite"][1] = "fecha_limite";
  ajax_field_mult["subcentro"][1] = "subcentro";
  ajax_field_mult["mov_dinamico"][1] = "mov_dinamico";
  ajax_field_mult["compras_multisede"][1] = "compras_multisede";
  ajax_field_mult["observacion"][1] = "observacion";
  ajax_field_mult["redondear_total"][1] = "redondear_total";
  ajax_field_mult["prefijo_man"][1] = "prefijo_man";
  ajax_field_mult["proveedorid"][1] = "proveedorid";
  ajax_field_mult["factura_proveedor"][1] = "factura_proveedor";
  ajax_field_mult["fecha_facturap"][1] = "fecha_facturap";
  ajax_field_mult["cuenta"][1] = "cuenta";
  ajax_field_mult["cond_pago"][1] = "cond_pago";
  ajax_field_mult["dpp_porcentaje"][1] = "dpp_porcentaje";
  ajax_field_mult["por_dsctogeneral"][1] = "por_dsctogeneral";
  ajax_field_mult["reteica_new"][1] = "reteica_new";
  ajax_field_mult["flat_mandatario"][1] = "flat_mandatario";
  ajax_field_mult["prov_mandante"][1] = "prov_mandante";
  ajax_field_mult["cta_banc"][1] = "cta_banc";
  ajax_field_mult["anticipos_pendientes"][1] = "anticipos_pendientes";
  ajax_field_mult["anticipo"][1] = "anticipo";
  ajax_field_mult["rete_laboral"][1] = "rete_laboral";
  ajax_field_mult["iva_costo"][1] = "iva_costo";
  ajax_field_mult["cant_items"][1] = "cant_items";
  ajax_field_mult["retefuente"][1] = "retefuente";
  ajax_field_mult["reteiva"][1] = "reteiva";
  ajax_field_mult["reteica"][1] = "reteica";
  ajax_field_mult["valorbruto"][1] = "valorbruto";
  ajax_field_mult["descuento"][1] = "descuento";
  ajax_field_mult["base_calculo"][1] = "base_calculo";
  ajax_field_mult["iva"][1] = "iva";
  ajax_field_mult["imp_consumo"][1] = "imp_consumo";
  ajax_field_mult["sobretasa"][1] = "sobretasa";
  ajax_field_mult["dscto_condicionado"][1] = "dscto_condicionado";
  ajax_field_mult["total"][1] = "total";
  ajax_field_mult["letras"][1] = "letras";
  ajax_field_mult["total_debito"][1] = "total_debito";
  ajax_field_mult["total_credito"][1] = "total_credito";
  ajax_field_mult["detalle_contables"][1] = "detalle_contables";
  ajax_field_mult["ajuste_auto"][1] = "ajuste_auto";
  ajax_field_mult["ajuste_pos"][1] = "ajuste_pos";
  ajax_field_mult["ajuste_neg"][1] = "ajuste_neg";
  ajax_field_mult["virtual_art"][1] = "virtual_art";
  ajax_field_mult["exs"][1] = "exs";
  ajax_field_mult["und_virtual"][1] = "und_virtual";
  ajax_field_mult["virtual_cant"][1] = "virtual_cant";
  ajax_field_mult["virtual_valor"][1] = "virtual_valor";
  ajax_field_mult["virtual_dscto"][1] = "virtual_dscto";
  ajax_field_mult["vehiculo_placa"][1] = "vehiculo_placa";
  ajax_field_mult["btn_articulo_atributos"][1] = "btn_articulo_atributos";
  ajax_field_mult["btn_articulo_atributos_vehiculo"][1] = "btn_articulo_atributos_vehiculo";
  ajax_field_mult["virtual_lote"][1] = "virtual_lote";
  ajax_field_mult["virtual_fechav"][1] = "virtual_fechav";
  ajax_field_mult["virtual_sub"][1] = "virtual_sub";
  ajax_field_mult["boton_insertar"][1] = "boton_insertar";
  ajax_field_mult["virtual_color"][1] = "virtual_color";
  ajax_field_mult["detalle_causa"][1] = "detalle_causa";
  ajax_field_mult["det_conorden"][1] = "det_conorden";
  ajax_field_mult["flete"][1] = "flete";
  ajax_field_mult["ivaflete"][1] = "ivaflete";
  ajax_field_mult["rete_flete"][1] = "rete_flete";
  ajax_field_mult["flete_contra"][1] = "flete_contra";
  ajax_field_mult["identificaoc"][1] = "identificaoc";
  ajax_field_mult["seguro"][1] = "seguro";
  ajax_field_mult["ivaseguro"][1] = "ivaseguro";
  ajax_field_mult["rete_seguro"][1] = "rete_seguro";
  ajax_field_mult["dpp"][1] = "dpp";
  ajax_field_mult["state"][1] = "state";
  ajax_field_mult["acarreos"][1] = "acarreos";
  ajax_field_mult["iva_acarreo"][1] = "iva_acarreo";
  ajax_field_mult["rete_acarreo"][1] = "rete_acarreo";
  ajax_field_mult["id"][1] = "id";
  ajax_field_mult["estado"][1] = "estado";
  ajax_field_mult["flete_en_costo"][1] = "flete_en_costo";
  ajax_field_mult["saldo_credito"][1] = "saldo_credito";
  ajax_field_mult["cruce_anti_pro"][1] = "cruce_anti_pro";
  ajax_field_mult["prorrat"][1] = "prorrat";
  ajax_field_mult["doc"][1] = "doc";
  ajax_field_mult["usuariocausacion"][1] = "usuariocausacion";
  ajax_field_mult["usuario"][1] = "usuario";
  ajax_field_mult["ccostos"][1] = "ccostos";
  ajax_field_mult["ofsolicita"][1] = "ofsolicita";
  ajax_field_mult["pedido"][1] = "pedido";
  ajax_field_mult["descripcion_mov"][1] = "descripcion_mov";
  ajax_field_mult["prefijo"][1] = "prefijo";
  ajax_field_mult["af"][1] = "af";
  ajax_field_mult["asientos"][1] = "asientos";

  var ajax_field_id = {
    "serial": new Array("hidden_field_label_serial", "hidden_field_data_serial"),
    "doc_equivalente": new Array("hidden_field_label_doc_equivalente", "hidden_field_data_doc_equivalente"),
    "fechacausacion": new Array("hidden_field_label_fechacausacion", "hidden_field_data_fechacausacion"),
    "fecha_limite": new Array("hidden_field_label_fecha_limite", "hidden_field_data_fecha_limite"),
    "subcentro": new Array("hidden_field_label_subcentro", "hidden_field_data_subcentro"),
    "mov_dinamico": new Array("hidden_field_label_mov_dinamico", "hidden_field_data_mov_dinamico"),
    "compras_multisede": new Array("hidden_field_label_compras_multisede", "hidden_field_data_compras_multisede"),
    "observacion": new Array("hidden_field_label_observacion", "hidden_field_data_observacion"),
    "redondear_total": new Array("hidden_field_label_redondear_total", "hidden_field_data_redondear_total"),
    "prefijo_man": new Array("hidden_field_label_prefijo_man", "hidden_field_data_prefijo_man"),
    "proveedorid": new Array("hidden_field_label_proveedorid", "hidden_field_data_proveedorid"),
    "factura_proveedor": new Array("hidden_field_label_factura_proveedor", "hidden_field_data_factura_proveedor"),
    "fecha_facturap": new Array("hidden_field_label_fecha_facturap", "hidden_field_data_fecha_facturap"),
    "cuenta": new Array("hidden_field_label_cuenta", "hidden_field_data_cuenta"),
    "cond_pago": new Array("hidden_field_label_cond_pago", "hidden_field_data_cond_pago"),
    "dpp_porcentaje": new Array("hidden_field_label_dpp_porcentaje", "hidden_field_data_dpp_porcentaje"),
    "por_dsctogeneral": new Array("hidden_field_label_por_dsctogeneral", "hidden_field_data_por_dsctogeneral"),
    "reteica_new": new Array("hidden_field_label_reteica_new", "hidden_field_data_reteica_new"),
    "flat_mandatario": new Array("hidden_field_label_flat_mandatario", "hidden_field_data_flat_mandatario"),
    "prov_mandante": new Array("hidden_field_label_prov_mandante", "hidden_field_data_prov_mandante"),
    "cta_banc": new Array("hidden_field_label_cta_banc", "hidden_field_data_cta_banc"),
    "anticipos_pendientes": new Array("hidden_field_label_anticipos_pendientes", "hidden_field_data_anticipos_pendientes"),
    "anticipo": new Array("hidden_field_label_anticipo", "hidden_field_data_anticipo"),
    "rete_laboral": new Array("hidden_field_label_rete_laboral", "hidden_field_data_rete_laboral"),
    "iva_costo": new Array("hidden_field_label_iva_costo", "hidden_field_data_iva_costo"),
    "cant_items": new Array("hidden_field_label_cant_items", "hidden_field_data_cant_items"),
    "retefuente": new Array("hidden_field_label_retefuente", "hidden_field_data_retefuente"),
    "reteiva": new Array("hidden_field_label_reteiva", "hidden_field_data_reteiva"),
    "reteica": new Array("hidden_field_label_reteica", "hidden_field_data_reteica"),
    "valorbruto": new Array("hidden_field_label_valorbruto", "hidden_field_data_valorbruto"),
    "descuento": new Array("hidden_field_label_descuento", "hidden_field_data_descuento"),
    "base_calculo": new Array("hidden_field_label_base_calculo", "hidden_field_data_base_calculo"),
    "iva": new Array("hidden_field_label_iva", "hidden_field_data_iva"),
    "imp_consumo": new Array("hidden_field_label_imp_consumo", "hidden_field_data_imp_consumo"),
    "sobretasa": new Array("hidden_field_label_sobretasa", "hidden_field_data_sobretasa"),
    "dscto_condicionado": new Array("hidden_field_label_dscto_condicionado", "hidden_field_data_dscto_condicionado"),
    "total": new Array("hidden_field_label_total", "hidden_field_data_total"),
    "letras": new Array("hidden_field_label_letras", "hidden_field_data_letras"),
    "total_debito": new Array("hidden_field_label_total_debito", "hidden_field_data_total_debito"),
    "total_credito": new Array("hidden_field_label_total_credito", "hidden_field_data_total_credito"),
    "detalle_contables": new Array("hidden_field_label_detalle_contables", "hidden_field_data_detalle_contables"),
    "ajuste_auto": new Array("hidden_field_label_ajuste_auto", "hidden_field_data_ajuste_auto"),
    "ajuste_pos": new Array("hidden_field_label_ajuste_pos", "hidden_field_data_ajuste_pos"),
    "ajuste_neg": new Array("hidden_field_label_ajuste_neg", "hidden_field_data_ajuste_neg"),
    "virtual_art": new Array("hidden_field_label_virtual_art", "hidden_field_data_virtual_art"),
    "exs": new Array("hidden_field_label_exs", "hidden_field_data_exs"),
    "und_virtual": new Array("hidden_field_label_und_virtual", "hidden_field_data_und_virtual"),
    "virtual_cant": new Array("hidden_field_label_virtual_cant", "hidden_field_data_virtual_cant"),
    "virtual_valor": new Array("hidden_field_label_virtual_valor", "hidden_field_data_virtual_valor"),
    "virtual_dscto": new Array("hidden_field_label_virtual_dscto", "hidden_field_data_virtual_dscto"),
    "vehiculo_placa": new Array("hidden_field_label_vehiculo_placa", "hidden_field_data_vehiculo_placa"),
    "btn_articulo_atributos": new Array("hidden_field_label_btn_articulo_atributos", "hidden_field_data_btn_articulo_atributos"),
    "btn_articulo_atributos_vehiculo": new Array("hidden_field_label_btn_articulo_atributos_vehiculo", "hidden_field_data_btn_articulo_atributos_vehiculo"),
    "virtual_lote": new Array("hidden_field_label_virtual_lote", "hidden_field_data_virtual_lote"),
    "virtual_fechav": new Array("hidden_field_label_virtual_fechav", "hidden_field_data_virtual_fechav"),
    "virtual_sub": new Array("hidden_field_label_virtual_sub", "hidden_field_data_virtual_sub"),
    "boton_insertar": new Array("hidden_field_label_boton_insertar", "hidden_field_data_boton_insertar"),
    "detalle_causa": new Array("hidden_field_label_detalle_causa", "hidden_field_data_detalle_causa"),
    "det_conorden": new Array("hidden_field_label_det_conorden", "hidden_field_data_det_conorden"),
    "flete": new Array("hidden_field_label_flete", "hidden_field_data_flete"),
    "ivaflete": new Array("hidden_field_label_ivaflete", "hidden_field_data_ivaflete"),
    "rete_flete": new Array("hidden_field_label_rete_flete", "hidden_field_data_rete_flete"),
    "flete_contra": new Array("hidden_field_label_flete_contra", "hidden_field_data_flete_contra"),
    "seguro": new Array("hidden_field_label_seguro", "hidden_field_data_seguro"),
    "ivaseguro": new Array("hidden_field_label_ivaseguro", "hidden_field_data_ivaseguro"),
    "rete_seguro": new Array("hidden_field_label_rete_seguro", "hidden_field_data_rete_seguro"),
    "acarreos": new Array("hidden_field_label_acarreos", "hidden_field_data_acarreos"),
    "iva_acarreo": new Array("hidden_field_label_iva_acarreo", "hidden_field_data_iva_acarreo"),
    "rete_acarreo": new Array("hidden_field_label_rete_acarreo", "hidden_field_data_rete_acarreo"),
    "flete_en_costo": new Array("hidden_field_label_flete_en_costo", "hidden_field_data_flete_en_costo"),
    "cruce_anti_pro": new Array("hidden_field_label_cruce_anti_pro", "hidden_field_data_cruce_anti_pro"),
    "prorrat": new Array("hidden_field_label_prorrat", "hidden_field_data_prorrat"),
    "doc": new Array("hidden_field_label_doc", "hidden_field_data_doc"),
    "descripcion_mov": new Array("hidden_field_label_descripcion_mov", "hidden_field_data_descripcion_mov"),
    "af": new Array("hidden_field_label_af", "hidden_field_data_af"),
    "asientos": new Array("hidden_field_label_asientos", "hidden_field_data_asientos")
  };

  var ajax_read_only = {
    "serial": "off",
    "doc_equivalente": "off",
    "fechacausacion": "off",
    "fecha_limite": "off",
    "subcentro": "off",
    "mov_dinamico": "off",
    "compras_multisede": "off",
    "observacion": "off",
    "redondear_total": "off",
    "prefijo_man": "off",
    "proveedorid": "off",
    "factura_proveedor": "off",
    "fecha_facturap": "off",
    "cuenta": "off",
    "cond_pago": "off",
    "dpp_porcentaje": "off",
    "por_dsctogeneral": "off",
    "reteica_new": "off",
    "flat_mandatario": "off",
    "prov_mandante": "off",
    "cta_banc": "off",
    "anticipos_pendientes": "off",
    "anticipo": "off",
    "rete_laboral": "off",
    "iva_costo": "off",
    "cant_items": "off",
    "retefuente": "off",
    "reteiva": "off",
    "reteica": "off",
    "valorbruto": "off",
    "descuento": "off",
    "base_calculo": "off",
    "iva": "off",
    "imp_consumo": "off",
    "sobretasa": "off",
    "dscto_condicionado": "off",
    "total": "off",
    "letras": "off",
    "total_debito": "off",
    "total_credito": "off",
    "detalle_contables": "off",
    "ajuste_auto": "off",
    "ajuste_pos": "off",
    "ajuste_neg": "off",
    "virtual_art": "off",
    "exs": "off",
    "und_virtual": "off",
    "virtual_cant": "off",
    "virtual_valor": "off",
    "virtual_dscto": "off",
    "vehiculo_placa": "off",
    "btn_articulo_atributos": "off",
    "btn_articulo_atributos_vehiculo": "off",
    "virtual_lote": "off",
    "virtual_fechav": "off",
    "virtual_sub": "off",
    "boton_insertar": "off",
    "virtual_color": "off",
    "detalle_causa": "off",
    "det_conorden": "off",
    "flete": "off",
    "ivaflete": "off",
    "rete_flete": "off",
    "flete_contra": "off",
    "identificaoc": "off",
    "seguro": "off",
    "ivaseguro": "off",
    "rete_seguro": "off",
    "dpp": "off",
    "state": "off",
    "acarreos": "off",
    "iva_acarreo": "off",
    "rete_acarreo": "off",
    "id": "on",
    "estado": "off",
    "flete_en_costo": "off",
    "saldo_credito": "off",
    "cruce_anti_pro": "off",
    "prorrat": "off",
    "doc": "off",
    "usuariocausacion": "off",
    "usuario": "off",
    "ccostos": "off",
    "ofsolicita": "off",
    "pedido": "off",
    "descripcion_mov": "off",
    "prefijo": "off",
    "af": "off",
    "asientos": "off"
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
    if ("serial" == sIndex)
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
    if ("doc_equivalente" == sIndex)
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
    if ("fechacausacion" == sIndex)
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
    if ("fecha_limite" == sIndex)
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
    if ("subcentro" == sIndex)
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
    if ("mov_dinamico" == sIndex)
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
    if ("compras_multisede" == sIndex)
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
    if ("observacion" == sIndex)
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
    if ("redondear_total" == sIndex)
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
    if ("prefijo_man" == sIndex)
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
    if ("proveedorid" == sIndex)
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
    if ("factura_proveedor" == sIndex)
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
    if ("fecha_facturap" == sIndex)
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
    if ("cuenta" == sIndex)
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
    if ("cond_pago" == sIndex)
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
    if ("dpp_porcentaje" == sIndex)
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
    if ("por_dsctogeneral" == sIndex)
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
    if ("reteica_new" == sIndex)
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
    if ("flat_mandatario" == sIndex)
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
    if ("prov_mandante" == sIndex)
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
    if ("cta_banc" == sIndex)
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
    if ("anticipos_pendientes" == sIndex)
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
    if ("anticipo" == sIndex)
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
    if ("rete_laboral" == sIndex)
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
    if ("iva_costo" == sIndex)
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
    if ("cant_items" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("retefuente" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("reteiva" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("reteica" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("valorbruto" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("descuento" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("base_calculo" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("iva" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("imp_consumo" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("sobretasa" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("dscto_condicionado" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("total" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("letras" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("total_debito" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("total_credito" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("detalle_contables" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("ajuste_auto" == sIndex)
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
    if ("ajuste_pos" == sIndex)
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
    if ("ajuste_neg" == sIndex)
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
    if ("virtual_art" == sIndex)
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
    if ("exs" == sIndex)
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
    if ("und_virtual" == sIndex)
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
    if ("virtual_cant" == sIndex)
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
    if ("virtual_valor" == sIndex)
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
    if ("virtual_dscto" == sIndex)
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
    if ("vehiculo_placa" == sIndex)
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
    if ("btn_articulo_atributos" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("btn_articulo_atributos_vehiculo" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("virtual_lote" == sIndex)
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
    if ("virtual_fechav" == sIndex)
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
    if ("virtual_sub" == sIndex)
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
    if ("boton_insertar" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("virtual_color" == sIndex)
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
    if ("detalle_causa" == sIndex)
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
    if ("det_conorden" == sIndex)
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
    if ("flete" == sIndex)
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
    if ("ivaflete" == sIndex)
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
    if ("rete_flete" == sIndex)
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
    if ("flete_contra" == sIndex)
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
    if ("identificaoc" == sIndex)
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
    if ("seguro" == sIndex)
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
    if ("ivaseguro" == sIndex)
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
    if ("rete_seguro" == sIndex)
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
    if ("dpp" == sIndex)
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
    if ("state" == sIndex)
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
    if ("acarreos" == sIndex)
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
    if ("iva_acarreo" == sIndex)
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
    if ("rete_acarreo" == sIndex)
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
    if ("id" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("estado" == sIndex)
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
    if ("flete_en_costo" == sIndex)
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
    if ("saldo_credito" == sIndex)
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
    if ("cruce_anti_pro" == sIndex)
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
    if ("prorrat" == sIndex)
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
    if ("doc" == sIndex)
    {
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
    if ("usuariocausacion" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("usuario" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("ccostos" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("ofsolicita" == sIndex)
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
    if ("pedido" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("descripcion_mov" == sIndex)
    {
      scAjaxSetFieldLabel(sIndex, aValue);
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
    if ("prefijo" == sIndex)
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
    if ("af" == sIndex)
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
    if ("asientos" == sIndex)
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

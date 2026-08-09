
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
        if ("geral_form_empleados_mob" == sTestField)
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
        sc_hide_form_empleados_mob_form();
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

  // ---------- Validate foto
  function do_ajax_form_empleados_mob_validate_foto()
  {
    var nomeCampo_foto = "foto";
    var var_foto = scAjaxGetFieldText(nomeCampo_foto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_foto(var_foto, var_script_case_init, do_ajax_form_empleados_mob_validate_foto_cb);
  } // do_ajax_form_empleados_mob_validate_foto

  function do_ajax_form_empleados_mob_validate_foto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "foto";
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
  } // do_ajax_form_empleados_mob_validate_foto_cb

  // ---------- Validate presentacion
  function do_ajax_form_empleados_mob_validate_presentacion()
  {
    var nomeCampo_presentacion = "presentacion";
    var var_presentacion = scAjaxGetFieldHidden(nomeCampo_presentacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_presentacion(var_presentacion, var_script_case_init, do_ajax_form_empleados_mob_validate_presentacion_cb);
  } // do_ajax_form_empleados_mob_validate_presentacion

  function do_ajax_form_empleados_mob_validate_presentacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "presentacion";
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
  } // do_ajax_form_empleados_mob_validate_presentacion_cb

  // ---------- Validate activo
  function do_ajax_form_empleados_mob_validate_activo()
  {
    var nomeCampo_activo = "activo";
    var var_activo = scAjaxGetFieldSelect(nomeCampo_activo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_activo(var_activo, var_script_case_init, do_ajax_form_empleados_mob_validate_activo_cb);
  } // do_ajax_form_empleados_mob_validate_activo

  function do_ajax_form_empleados_mob_validate_activo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "activo";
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
  } // do_ajax_form_empleados_mob_validate_activo_cb

  // ---------- Validate identificatipo
  function do_ajax_form_empleados_mob_validate_identificatipo()
  {
    var nomeCampo_identificatipo = "identificatipo";
    var var_identificatipo = scAjaxGetFieldSelect(nomeCampo_identificatipo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_identificatipo(var_identificatipo, var_script_case_init, do_ajax_form_empleados_mob_validate_identificatipo_cb);
  } // do_ajax_form_empleados_mob_validate_identificatipo

  function do_ajax_form_empleados_mob_validate_identificatipo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "identificatipo";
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
  } // do_ajax_form_empleados_mob_validate_identificatipo_cb

  // ---------- Validate id_empleado
  function do_ajax_form_empleados_mob_validate_id_empleado()
  {
    var nomeCampo_id_empleado = "id_empleado";
    var var_id_empleado = scAjaxGetFieldText(nomeCampo_id_empleado);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_id_empleado(var_id_empleado, var_script_case_init, do_ajax_form_empleados_mob_validate_id_empleado_cb);
  } // do_ajax_form_empleados_mob_validate_id_empleado

  function do_ajax_form_empleados_mob_validate_id_empleado_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "id_empleado";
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
  } // do_ajax_form_empleados_mob_validate_id_empleado_cb

  // ---------- Validate digito_verificacion
  function do_ajax_form_empleados_mob_validate_digito_verificacion()
  {
    var nomeCampo_digito_verificacion = "digito_verificacion";
    var var_digito_verificacion = scAjaxGetFieldHidden(nomeCampo_digito_verificacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_digito_verificacion(var_digito_verificacion, var_script_case_init, do_ajax_form_empleados_mob_validate_digito_verificacion_cb);
  } // do_ajax_form_empleados_mob_validate_digito_verificacion

  function do_ajax_form_empleados_mob_validate_digito_verificacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "digito_verificacion";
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
  } // do_ajax_form_empleados_mob_validate_digito_verificacion_cb

  // ---------- Validate invisible_en_identificacion
  function do_ajax_form_empleados_mob_validate_invisible_en_identificacion()
  {
  } // do_ajax_form_empleados_mob_validate_invisible_en_identificacion

  function do_ajax_form_empleados_mob_validate_invisible_en_identificacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "invisible_en_identificacion";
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
  } // do_ajax_form_empleados_mob_validate_invisible_en_identificacion_cb

  // ---------- Validate departamento_expedicion_identificacion
  function do_ajax_form_empleados_mob_validate_departamento_expedicion_identificacion()
  {
    var nomeCampo_departamento_expedicion_identificacion = "departamento_expedicion_identificacion";
    var var_departamento_expedicion_identificacion = scAjaxGetFieldSelect(nomeCampo_departamento_expedicion_identificacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_departamento_expedicion_identificacion(var_departamento_expedicion_identificacion, var_script_case_init, do_ajax_form_empleados_mob_validate_departamento_expedicion_identificacion_cb);
  } // do_ajax_form_empleados_mob_validate_departamento_expedicion_identificacion

  function do_ajax_form_empleados_mob_validate_departamento_expedicion_identificacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "departamento_expedicion_identificacion";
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
  } // do_ajax_form_empleados_mob_validate_departamento_expedicion_identificacion_cb

  // ---------- Validate ciudad_expedicion_identificacion
  function do_ajax_form_empleados_mob_validate_ciudad_expedicion_identificacion()
  {
    var nomeCampo_ciudad_expedicion_identificacion = "ciudad_expedicion_identificacion";
    var var_ciudad_expedicion_identificacion = scAjaxGetFieldSelect(nomeCampo_ciudad_expedicion_identificacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_ciudad_expedicion_identificacion(var_ciudad_expedicion_identificacion, var_script_case_init, do_ajax_form_empleados_mob_validate_ciudad_expedicion_identificacion_cb);
  } // do_ajax_form_empleados_mob_validate_ciudad_expedicion_identificacion

  function do_ajax_form_empleados_mob_validate_ciudad_expedicion_identificacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ciudad_expedicion_identificacion";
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
  } // do_ajax_form_empleados_mob_validate_ciudad_expedicion_identificacion_cb

  // ---------- Validate primer_nombre
  function do_ajax_form_empleados_mob_validate_primer_nombre()
  {
    var nomeCampo_primer_nombre = "primer_nombre";
    var var_primer_nombre = scAjaxGetFieldText(nomeCampo_primer_nombre);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_primer_nombre(var_primer_nombre, var_script_case_init, do_ajax_form_empleados_mob_validate_primer_nombre_cb);
  } // do_ajax_form_empleados_mob_validate_primer_nombre

  function do_ajax_form_empleados_mob_validate_primer_nombre_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "primer_nombre";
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
  } // do_ajax_form_empleados_mob_validate_primer_nombre_cb

  // ---------- Validate segundo_nombre
  function do_ajax_form_empleados_mob_validate_segundo_nombre()
  {
    var nomeCampo_segundo_nombre = "segundo_nombre";
    var var_segundo_nombre = scAjaxGetFieldText(nomeCampo_segundo_nombre);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_segundo_nombre(var_segundo_nombre, var_script_case_init, do_ajax_form_empleados_mob_validate_segundo_nombre_cb);
  } // do_ajax_form_empleados_mob_validate_segundo_nombre

  function do_ajax_form_empleados_mob_validate_segundo_nombre_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "segundo_nombre";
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
  } // do_ajax_form_empleados_mob_validate_segundo_nombre_cb

  // ---------- Validate primer_apellido
  function do_ajax_form_empleados_mob_validate_primer_apellido()
  {
    var nomeCampo_primer_apellido = "primer_apellido";
    var var_primer_apellido = scAjaxGetFieldText(nomeCampo_primer_apellido);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_primer_apellido(var_primer_apellido, var_script_case_init, do_ajax_form_empleados_mob_validate_primer_apellido_cb);
  } // do_ajax_form_empleados_mob_validate_primer_apellido

  function do_ajax_form_empleados_mob_validate_primer_apellido_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "primer_apellido";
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
  } // do_ajax_form_empleados_mob_validate_primer_apellido_cb

  // ---------- Validate segundo_apellido
  function do_ajax_form_empleados_mob_validate_segundo_apellido()
  {
    var nomeCampo_segundo_apellido = "segundo_apellido";
    var var_segundo_apellido = scAjaxGetFieldText(nomeCampo_segundo_apellido);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_segundo_apellido(var_segundo_apellido, var_script_case_init, do_ajax_form_empleados_mob_validate_segundo_apellido_cb);
  } // do_ajax_form_empleados_mob_validate_segundo_apellido

  function do_ajax_form_empleados_mob_validate_segundo_apellido_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "segundo_apellido";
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
  } // do_ajax_form_empleados_mob_validate_segundo_apellido_cb

  // ---------- Validate sexo
  function do_ajax_form_empleados_mob_validate_sexo()
  {
    var nomeCampo_sexo = "sexo";
    var var_sexo = scAjaxGetFieldSelect(nomeCampo_sexo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_sexo(var_sexo, var_script_case_init, do_ajax_form_empleados_mob_validate_sexo_cb);
  } // do_ajax_form_empleados_mob_validate_sexo

  function do_ajax_form_empleados_mob_validate_sexo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sexo";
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
  } // do_ajax_form_empleados_mob_validate_sexo_cb

  // ---------- Validate estadociv
  function do_ajax_form_empleados_mob_validate_estadociv()
  {
    var nomeCampo_estadociv = "estadociv";
    var var_estadociv = scAjaxGetFieldSelect(nomeCampo_estadociv);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_estadociv(var_estadociv, var_script_case_init, do_ajax_form_empleados_mob_validate_estadociv_cb);
  } // do_ajax_form_empleados_mob_validate_estadociv

  function do_ajax_form_empleados_mob_validate_estadociv_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "estadociv";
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
  } // do_ajax_form_empleados_mob_validate_estadociv_cb

  // ---------- Validate pais
  function do_ajax_form_empleados_mob_validate_pais()
  {
  } // do_ajax_form_empleados_mob_validate_pais

  function do_ajax_form_empleados_mob_validate_pais_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "pais";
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
  } // do_ajax_form_empleados_mob_validate_pais_cb

  // ---------- Validate departamento
  function do_ajax_form_empleados_mob_validate_departamento()
  {
    var nomeCampo_departamento = "departamento";
    var var_departamento = scAjaxGetFieldSelect(nomeCampo_departamento);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_departamento(var_departamento, var_script_case_init, do_ajax_form_empleados_mob_validate_departamento_cb);
  } // do_ajax_form_empleados_mob_validate_departamento

  function do_ajax_form_empleados_mob_validate_departamento_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "departamento";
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
  } // do_ajax_form_empleados_mob_validate_departamento_cb

  // ---------- Validate municipio
  function do_ajax_form_empleados_mob_validate_municipio()
  {
    var nomeCampo_municipio = "municipio";
    var var_municipio = scAjaxGetFieldSelect(nomeCampo_municipio);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_municipio(var_municipio, var_script_case_init, do_ajax_form_empleados_mob_validate_municipio_cb);
  } // do_ajax_form_empleados_mob_validate_municipio

  function do_ajax_form_empleados_mob_validate_municipio_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "municipio";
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
  } // do_ajax_form_empleados_mob_validate_municipio_cb

  // ---------- Validate direccion
  function do_ajax_form_empleados_mob_validate_direccion()
  {
    var nomeCampo_direccion = "direccion";
    var var_direccion = scAjaxGetFieldText(nomeCampo_direccion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_direccion(var_direccion, var_script_case_init, do_ajax_form_empleados_mob_validate_direccion_cb);
  } // do_ajax_form_empleados_mob_validate_direccion

  function do_ajax_form_empleados_mob_validate_direccion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "direccion";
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
  } // do_ajax_form_empleados_mob_validate_direccion_cb

  // ---------- Validate mail
  function do_ajax_form_empleados_mob_validate_mail()
  {
    var nomeCampo_mail = "mail";
    var var_mail = scAjaxGetFieldText(nomeCampo_mail);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_mail(var_mail, var_script_case_init, do_ajax_form_empleados_mob_validate_mail_cb);
  } // do_ajax_form_empleados_mob_validate_mail

  function do_ajax_form_empleados_mob_validate_mail_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "mail";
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
  } // do_ajax_form_empleados_mob_validate_mail_cb

  // ---------- Validate telefono
  function do_ajax_form_empleados_mob_validate_telefono()
  {
    var nomeCampo_telefono = "telefono";
    var var_telefono = scAjaxGetFieldText(nomeCampo_telefono);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_telefono(var_telefono, var_script_case_init, do_ajax_form_empleados_mob_validate_telefono_cb);
  } // do_ajax_form_empleados_mob_validate_telefono

  function do_ajax_form_empleados_mob_validate_telefono_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "telefono";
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
  } // do_ajax_form_empleados_mob_validate_telefono_cb

  // ---------- Validate celular
  function do_ajax_form_empleados_mob_validate_celular()
  {
    var nomeCampo_celular = "celular";
    var var_celular = scAjaxGetFieldText(nomeCampo_celular);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_celular(var_celular, var_script_case_init, do_ajax_form_empleados_mob_validate_celular_cb);
  } // do_ajax_form_empleados_mob_validate_celular

  function do_ajax_form_empleados_mob_validate_celular_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "celular";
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
  } // do_ajax_form_empleados_mob_validate_celular_cb

  // ---------- Validate nom_contacto
  function do_ajax_form_empleados_mob_validate_nom_contacto()
  {
    var nomeCampo_nom_contacto = "nom_contacto";
    var var_nom_contacto = scAjaxGetFieldText(nomeCampo_nom_contacto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_nom_contacto(var_nom_contacto, var_script_case_init, do_ajax_form_empleados_mob_validate_nom_contacto_cb);
  } // do_ajax_form_empleados_mob_validate_nom_contacto

  function do_ajax_form_empleados_mob_validate_nom_contacto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nom_contacto";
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
  } // do_ajax_form_empleados_mob_validate_nom_contacto_cb

  // ---------- Validate tel_contacto
  function do_ajax_form_empleados_mob_validate_tel_contacto()
  {
    var nomeCampo_tel_contacto = "tel_contacto";
    var var_tel_contacto = scAjaxGetFieldText(nomeCampo_tel_contacto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tel_contacto(var_tel_contacto, var_script_case_init, do_ajax_form_empleados_mob_validate_tel_contacto_cb);
  } // do_ajax_form_empleados_mob_validate_tel_contacto

  function do_ajax_form_empleados_mob_validate_tel_contacto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tel_contacto";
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
  } // do_ajax_form_empleados_mob_validate_tel_contacto_cb

  // ---------- Validate fnacimiento
  function do_ajax_form_empleados_mob_validate_fnacimiento()
  {
    var nomeCampo_fnacimiento = "fnacimiento";
    var var_fnacimiento = scAjaxGetFieldText(nomeCampo_fnacimiento);
    var var_script_case_init = document.F1.script_case_init.value;
    setTimeout(function() {
      var var_fnacimiento = scAjaxGetFieldText(nomeCampo_fnacimiento);
      x_ajax_form_empleados_mob_validate_fnacimiento(var_fnacimiento, var_script_case_init, do_ajax_form_empleados_mob_validate_fnacimiento_cb);
    }, 200);
  } // do_ajax_form_empleados_mob_validate_fnacimiento

  function do_ajax_form_empleados_mob_validate_fnacimiento_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fnacimiento";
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
  } // do_ajax_form_empleados_mob_validate_fnacimiento_cb

  // ---------- Validate lugarnac
  function do_ajax_form_empleados_mob_validate_lugarnac()
  {
  } // do_ajax_form_empleados_mob_validate_lugarnac

  function do_ajax_form_empleados_mob_validate_lugarnac_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "lugarnac";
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
  } // do_ajax_form_empleados_mob_validate_lugarnac_cb

  // ---------- Validate estrato
  function do_ajax_form_empleados_mob_validate_estrato()
  {
    var nomeCampo_estrato = "estrato";
    var var_estrato = scAjaxGetFieldSelect(nomeCampo_estrato);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_estrato(var_estrato, var_script_case_init, do_ajax_form_empleados_mob_validate_estrato_cb);
  } // do_ajax_form_empleados_mob_validate_estrato

  function do_ajax_form_empleados_mob_validate_estrato_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "estrato";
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
  } // do_ajax_form_empleados_mob_validate_estrato_cb

  // ---------- Validate tipo_sangre
  function do_ajax_form_empleados_mob_validate_tipo_sangre()
  {
    var nomeCampo_tipo_sangre = "tipo_sangre";
    var var_tipo_sangre = scAjaxGetFieldSelect(nomeCampo_tipo_sangre);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tipo_sangre(var_tipo_sangre, var_script_case_init, do_ajax_form_empleados_mob_validate_tipo_sangre_cb);
  } // do_ajax_form_empleados_mob_validate_tipo_sangre

  function do_ajax_form_empleados_mob_validate_tipo_sangre_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipo_sangre";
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
  } // do_ajax_form_empleados_mob_validate_tipo_sangre_cb

  // ---------- Validate rh
  function do_ajax_form_empleados_mob_validate_rh()
  {
    var nomeCampo_rh = "rh";
    var var_rh = scAjaxGetFieldSelect(nomeCampo_rh);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_rh(var_rh, var_script_case_init, do_ajax_form_empleados_mob_validate_rh_cb);
  } // do_ajax_form_empleados_mob_validate_rh

  function do_ajax_form_empleados_mob_validate_rh_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "rh";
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
  } // do_ajax_form_empleados_mob_validate_rh_cb

  // ---------- Validate escolaridad
  function do_ajax_form_empleados_mob_validate_escolaridad()
  {
    var nomeCampo_escolaridad = "escolaridad";
    var var_escolaridad = scAjaxGetFieldRadio(nomeCampo_escolaridad);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_escolaridad(var_escolaridad, var_script_case_init, do_ajax_form_empleados_mob_validate_escolaridad_cb);
  } // do_ajax_form_empleados_mob_validate_escolaridad

  function do_ajax_form_empleados_mob_validate_escolaridad_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "escolaridad";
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
  } // do_ajax_form_empleados_mob_validate_escolaridad_cb

  // ---------- Validate casa_propia
  function do_ajax_form_empleados_mob_validate_casa_propia()
  {
    var nomeCampo_casa_propia = "casa_propia";
    var var_casa_propia = scAjaxGetFieldRadio(nomeCampo_casa_propia);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_casa_propia(var_casa_propia, var_script_case_init, do_ajax_form_empleados_mob_validate_casa_propia_cb);
  } // do_ajax_form_empleados_mob_validate_casa_propia

  function do_ajax_form_empleados_mob_validate_casa_propia_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "casa_propia";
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
  } // do_ajax_form_empleados_mob_validate_casa_propia_cb

  // ---------- Validate profesion
  function do_ajax_form_empleados_mob_validate_profesion()
  {
    var nomeCampo_profesion = "profesion";
    var var_profesion = scAjaxGetFieldText(nomeCampo_profesion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_profesion(var_profesion, var_script_case_init, do_ajax_form_empleados_mob_validate_profesion_cb);
  } // do_ajax_form_empleados_mob_validate_profesion

  function do_ajax_form_empleados_mob_validate_profesion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "profesion";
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
  } // do_ajax_form_empleados_mob_validate_profesion_cb

  // ---------- Validate fecha_ing
  function do_ajax_form_empleados_mob_validate_fecha_ing()
  {
    var nomeCampo_fecha_ing = "fecha_ing";
    var var_fecha_ing = scAjaxGetFieldText(nomeCampo_fecha_ing);
    var var_script_case_init = document.F1.script_case_init.value;
    setTimeout(function() {
      var var_fecha_ing = scAjaxGetFieldText(nomeCampo_fecha_ing);
      x_ajax_form_empleados_mob_validate_fecha_ing(var_fecha_ing, var_script_case_init, do_ajax_form_empleados_mob_validate_fecha_ing_cb);
    }, 200);
  } // do_ajax_form_empleados_mob_validate_fecha_ing

  function do_ajax_form_empleados_mob_validate_fecha_ing_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fecha_ing";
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
  } // do_ajax_form_empleados_mob_validate_fecha_ing_cb

  // ---------- Validate fechafin
  function do_ajax_form_empleados_mob_validate_fechafin()
  {
    var nomeCampo_fechafin = "fechafin";
    var var_fechafin = scAjaxGetFieldText(nomeCampo_fechafin);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fechafin(var_fechafin, var_script_case_init, do_ajax_form_empleados_mob_validate_fechafin_cb);
  } // do_ajax_form_empleados_mob_validate_fechafin

  function do_ajax_form_empleados_mob_validate_fechafin_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechafin";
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
  } // do_ajax_form_empleados_mob_validate_fechafin_cb

  // ---------- Validate tipocont
  function do_ajax_form_empleados_mob_validate_tipocont()
  {
    var nomeCampo_tipocont = "tipocont";
    var var_tipocont = scAjaxGetFieldSelect(nomeCampo_tipocont);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tipocont(var_tipocont, var_script_case_init, do_ajax_form_empleados_mob_validate_tipocont_cb);
  } // do_ajax_form_empleados_mob_validate_tipocont

  function do_ajax_form_empleados_mob_validate_tipocont_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipocont";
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
  } // do_ajax_form_empleados_mob_validate_tipocont_cb

  // ---------- Validate tipo_tra_minsalud
  function do_ajax_form_empleados_mob_validate_tipo_tra_minsalud()
  {
    var nomeCampo_tipo_tra_minsalud = "tipo_tra_minsalud";
    var var_tipo_tra_minsalud = scAjaxGetFieldSelect(nomeCampo_tipo_tra_minsalud);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tipo_tra_minsalud(var_tipo_tra_minsalud, var_script_case_init, do_ajax_form_empleados_mob_validate_tipo_tra_minsalud_cb);
  } // do_ajax_form_empleados_mob_validate_tipo_tra_minsalud

  function do_ajax_form_empleados_mob_validate_tipo_tra_minsalud_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipo_tra_minsalud";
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
  } // do_ajax_form_empleados_mob_validate_tipo_tra_minsalud_cb

  // ---------- Validate subtipo_minsalud
  function do_ajax_form_empleados_mob_validate_subtipo_minsalud()
  {
    var nomeCampo_subtipo_minsalud = "subtipo_minsalud";
    var var_subtipo_minsalud = scAjaxGetFieldSelect(nomeCampo_subtipo_minsalud);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_subtipo_minsalud(var_subtipo_minsalud, var_script_case_init, do_ajax_form_empleados_mob_validate_subtipo_minsalud_cb);
  } // do_ajax_form_empleados_mob_validate_subtipo_minsalud

  function do_ajax_form_empleados_mob_validate_subtipo_minsalud_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "subtipo_minsalud";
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
  } // do_ajax_form_empleados_mob_validate_subtipo_minsalud_cb

  // ---------- Validate termino_contrato
  function do_ajax_form_empleados_mob_validate_termino_contrato()
  {
    var nomeCampo_termino_contrato = "termino_contrato";
    var var_termino_contrato = scAjaxGetFieldSelect(nomeCampo_termino_contrato);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_termino_contrato(var_termino_contrato, var_script_case_init, do_ajax_form_empleados_mob_validate_termino_contrato_cb);
  } // do_ajax_form_empleados_mob_validate_termino_contrato

  function do_ajax_form_empleados_mob_validate_termino_contrato_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "termino_contrato";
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
  } // do_ajax_form_empleados_mob_validate_termino_contrato_cb

  // ---------- Validate empresa
  function do_ajax_form_empleados_mob_validate_empresa()
  {
    var nomeCampo_empresa = "empresa";
    var var_empresa = scAjaxGetFieldSelect(nomeCampo_empresa);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_empresa(var_empresa, var_script_case_init, do_ajax_form_empleados_mob_validate_empresa_cb);
  } // do_ajax_form_empleados_mob_validate_empresa

  function do_ajax_form_empleados_mob_validate_empresa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "empresa";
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
  } // do_ajax_form_empleados_mob_validate_empresa_cb

  // ---------- Validate ccost
  function do_ajax_form_empleados_mob_validate_ccost()
  {
    var nomeCampo_ccost = "ccost";
    var var_ccost = scAjaxGetFieldSelect(nomeCampo_ccost);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_ccost(var_ccost, var_script_case_init, do_ajax_form_empleados_mob_validate_ccost_cb);
  } // do_ajax_form_empleados_mob_validate_ccost

  function do_ajax_form_empleados_mob_validate_ccost_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ccost";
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
  } // do_ajax_form_empleados_mob_validate_ccost_cb

  // ---------- Validate cargo
  function do_ajax_form_empleados_mob_validate_cargo()
  {
    var nomeCampo_cargo = "cargo";
    var var_cargo = scAjaxGetFieldSelect(nomeCampo_cargo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_cargo(var_cargo, var_script_case_init, do_ajax_form_empleados_mob_validate_cargo_cb);
  } // do_ajax_form_empleados_mob_validate_cargo

  function do_ajax_form_empleados_mob_validate_cargo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cargo";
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
  } // do_ajax_form_empleados_mob_validate_cargo_cb

  // ---------- Validate salario
  function do_ajax_form_empleados_mob_validate_salario()
  {
    var nomeCampo_salario = "salario";
    var var_salario = scAjaxGetFieldText(nomeCampo_salario);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_salario(var_salario, var_script_case_init, do_ajax_form_empleados_mob_validate_salario_cb);
  } // do_ajax_form_empleados_mob_validate_salario

  function do_ajax_form_empleados_mob_validate_salario_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "salario";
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
  } // do_ajax_form_empleados_mob_validate_salario_cb

  // ---------- Validate tipo_salario
  function do_ajax_form_empleados_mob_validate_tipo_salario()
  {
    var nomeCampo_tipo_salario = "tipo_salario";
    var var_tipo_salario = scAjaxGetFieldRadio(nomeCampo_tipo_salario);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tipo_salario(var_tipo_salario, var_script_case_init, do_ajax_form_empleados_mob_validate_tipo_salario_cb);
  } // do_ajax_form_empleados_mob_validate_tipo_salario

  function do_ajax_form_empleados_mob_validate_tipo_salario_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipo_salario";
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
  } // do_ajax_form_empleados_mob_validate_tipo_salario_cb

  // ---------- Validate formapago
  function do_ajax_form_empleados_mob_validate_formapago()
  {
    var nomeCampo_formapago = "formapago";
    var var_formapago = scAjaxGetFieldRadio(nomeCampo_formapago);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_formapago(var_formapago, var_script_case_init, do_ajax_form_empleados_mob_validate_formapago_cb);
  } // do_ajax_form_empleados_mob_validate_formapago

  function do_ajax_form_empleados_mob_validate_formapago_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "formapago";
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
  } // do_ajax_form_empleados_mob_validate_formapago_cb

  // ---------- Validate pago_auxilio
  function do_ajax_form_empleados_mob_validate_pago_auxilio()
  {
    var nomeCampo_pago_auxilio = "pago_auxilio";
    var var_pago_auxilio = scAjaxGetFieldCheckbox(nomeCampo_pago_auxilio, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_pago_auxilio(var_pago_auxilio, var_script_case_init, do_ajax_form_empleados_mob_validate_pago_auxilio_cb);
  } // do_ajax_form_empleados_mob_validate_pago_auxilio

  function do_ajax_form_empleados_mob_validate_pago_auxilio_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "pago_auxilio";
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
  } // do_ajax_form_empleados_mob_validate_pago_auxilio_cb

  // ---------- Validate quincena_auxilio
  function do_ajax_form_empleados_mob_validate_quincena_auxilio()
  {
    var nomeCampo_quincena_auxilio = "quincena_auxilio";
    var var_quincena_auxilio = scAjaxGetFieldRadio(nomeCampo_quincena_auxilio);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_quincena_auxilio(var_quincena_auxilio, var_script_case_init, do_ajax_form_empleados_mob_validate_quincena_auxilio_cb);
  } // do_ajax_form_empleados_mob_validate_quincena_auxilio

  function do_ajax_form_empleados_mob_validate_quincena_auxilio_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "quincena_auxilio";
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
  } // do_ajax_form_empleados_mob_validate_quincena_auxilio_cb

  // ---------- Validate tipo_parametro
  function do_ajax_form_empleados_mob_validate_tipo_parametro()
  {
    var nomeCampo_tipo_parametro = "tipo_parametro";
    var var_tipo_parametro = scAjaxGetFieldSelect(nomeCampo_tipo_parametro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tipo_parametro(var_tipo_parametro, var_script_case_init, do_ajax_form_empleados_mob_validate_tipo_parametro_cb);
  } // do_ajax_form_empleados_mob_validate_tipo_parametro

  function do_ajax_form_empleados_mob_validate_tipo_parametro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipo_parametro";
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
  } // do_ajax_form_empleados_mob_validate_tipo_parametro_cb

  // ---------- Validate immediate_boss
  function do_ajax_form_empleados_mob_validate_immediate_boss()
  {
  } // do_ajax_form_empleados_mob_validate_immediate_boss

  function do_ajax_form_empleados_mob_validate_immediate_boss_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "immediate_boss";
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
  } // do_ajax_form_empleados_mob_validate_immediate_boss_cb

  // ---------- Validate aprobar_sol_empleado
  function do_ajax_form_empleados_mob_validate_aprobar_sol_empleado()
  {
    var nomeCampo_aprobar_sol_empleado = "aprobar_sol_empleado";
    var var_aprobar_sol_empleado = scAjaxGetFieldCheckbox(nomeCampo_aprobar_sol_empleado, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_aprobar_sol_empleado(var_aprobar_sol_empleado, var_script_case_init, do_ajax_form_empleados_mob_validate_aprobar_sol_empleado_cb);
  } // do_ajax_form_empleados_mob_validate_aprobar_sol_empleado

  function do_ajax_form_empleados_mob_validate_aprobar_sol_empleado_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "aprobar_sol_empleado";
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
  } // do_ajax_form_empleados_mob_validate_aprobar_sol_empleado_cb

  // ---------- Validate prima_minimo
  function do_ajax_form_empleados_mob_validate_prima_minimo()
  {
    var nomeCampo_prima_minimo = "prima_minimo";
    var var_prima_minimo = scAjaxGetFieldCheckbox(nomeCampo_prima_minimo, ";");
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_prima_minimo(var_prima_minimo, var_script_case_init, do_ajax_form_empleados_mob_validate_prima_minimo_cb);
  } // do_ajax_form_empleados_mob_validate_prima_minimo

  function do_ajax_form_empleados_mob_validate_prima_minimo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "prima_minimo";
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
  } // do_ajax_form_empleados_mob_validate_prima_minimo_cb

  // ---------- Validate metodo_pago
  function do_ajax_form_empleados_mob_validate_metodo_pago()
  {
    var nomeCampo_metodo_pago = "metodo_pago";
    var var_metodo_pago = scAjaxGetFieldSelect(nomeCampo_metodo_pago);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_metodo_pago(var_metodo_pago, var_script_case_init, do_ajax_form_empleados_mob_validate_metodo_pago_cb);
  } // do_ajax_form_empleados_mob_validate_metodo_pago

  function do_ajax_form_empleados_mob_validate_metodo_pago_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "metodo_pago";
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
  } // do_ajax_form_empleados_mob_validate_metodo_pago_cb

  // ---------- Validate operador_pila
  function do_ajax_form_empleados_mob_validate_operador_pila()
  {
  } // do_ajax_form_empleados_mob_validate_operador_pila

  function do_ajax_form_empleados_mob_validate_operador_pila_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "operador_pila";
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
  } // do_ajax_form_empleados_mob_validate_operador_pila_cb

  // ---------- Validate banco
  function do_ajax_form_empleados_mob_validate_banco()
  {
    var nomeCampo_banco = "banco";
    var var_banco = scAjaxGetFieldSelect(nomeCampo_banco);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_banco(var_banco, var_script_case_init, do_ajax_form_empleados_mob_validate_banco_cb);
  } // do_ajax_form_empleados_mob_validate_banco

  function do_ajax_form_empleados_mob_validate_banco_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "banco";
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
  } // do_ajax_form_empleados_mob_validate_banco_cb

  // ---------- Validate tipocuenta
  function do_ajax_form_empleados_mob_validate_tipocuenta()
  {
    var nomeCampo_tipocuenta = "tipocuenta";
    var var_tipocuenta = scAjaxGetFieldSelect(nomeCampo_tipocuenta);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_tipocuenta(var_tipocuenta, var_script_case_init, do_ajax_form_empleados_mob_validate_tipocuenta_cb);
  } // do_ajax_form_empleados_mob_validate_tipocuenta

  function do_ajax_form_empleados_mob_validate_tipocuenta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "tipocuenta";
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
  } // do_ajax_form_empleados_mob_validate_tipocuenta_cb

  // ---------- Validate ncuenta
  function do_ajax_form_empleados_mob_validate_ncuenta()
  {
    var nomeCampo_ncuenta = "ncuenta";
    var var_ncuenta = scAjaxGetFieldText(nomeCampo_ncuenta);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_ncuenta(var_ncuenta, var_script_case_init, do_ajax_form_empleados_mob_validate_ncuenta_cb);
  } // do_ajax_form_empleados_mob_validate_ncuenta

  function do_ajax_form_empleados_mob_validate_ncuenta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ncuenta";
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
  } // do_ajax_form_empleados_mob_validate_ncuenta_cb

  // ---------- Validate eps
  function do_ajax_form_empleados_mob_validate_eps()
  {
    var nomeCampo_eps = "eps";
    var var_eps = scAjaxGetFieldSelect(nomeCampo_eps);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_eps(var_eps, var_script_case_init, do_ajax_form_empleados_mob_validate_eps_cb);
  } // do_ajax_form_empleados_mob_validate_eps

  function do_ajax_form_empleados_mob_validate_eps_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "eps";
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
  } // do_ajax_form_empleados_mob_validate_eps_cb

  // ---------- Validate fechaeps
  function do_ajax_form_empleados_mob_validate_fechaeps()
  {
    var nomeCampo_fechaeps = "fechaeps";
    var var_fechaeps = scAjaxGetFieldText(nomeCampo_fechaeps);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fechaeps(var_fechaeps, var_script_case_init, do_ajax_form_empleados_mob_validate_fechaeps_cb);
  } // do_ajax_form_empleados_mob_validate_fechaeps

  function do_ajax_form_empleados_mob_validate_fechaeps_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechaeps";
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
  } // do_ajax_form_empleados_mob_validate_fechaeps_cb

  // ---------- Validate arl
  function do_ajax_form_empleados_mob_validate_arl()
  {
    var nomeCampo_arl = "arl";
    var var_arl = scAjaxGetFieldSelect(nomeCampo_arl);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_arl(var_arl, var_script_case_init, do_ajax_form_empleados_mob_validate_arl_cb);
  } // do_ajax_form_empleados_mob_validate_arl

  function do_ajax_form_empleados_mob_validate_arl_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arl";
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
  } // do_ajax_form_empleados_mob_validate_arl_cb

  // ---------- Validate fechaarl
  function do_ajax_form_empleados_mob_validate_fechaarl()
  {
    var nomeCampo_fechaarl = "fechaarl";
    var var_fechaarl = scAjaxGetFieldText(nomeCampo_fechaarl);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fechaarl(var_fechaarl, var_script_case_init, do_ajax_form_empleados_mob_validate_fechaarl_cb);
  } // do_ajax_form_empleados_mob_validate_fechaarl

  function do_ajax_form_empleados_mob_validate_fechaarl_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechaarl";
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
  } // do_ajax_form_empleados_mob_validate_fechaarl_cb

  // ---------- Validate fpen
  function do_ajax_form_empleados_mob_validate_fpen()
  {
    var nomeCampo_fpen = "fpen";
    var var_fpen = scAjaxGetFieldSelect(nomeCampo_fpen);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fpen(var_fpen, var_script_case_init, do_ajax_form_empleados_mob_validate_fpen_cb);
  } // do_ajax_form_empleados_mob_validate_fpen

  function do_ajax_form_empleados_mob_validate_fpen_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fpen";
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
  } // do_ajax_form_empleados_mob_validate_fpen_cb

  // ---------- Validate fechapen
  function do_ajax_form_empleados_mob_validate_fechapen()
  {
    var nomeCampo_fechapen = "fechapen";
    var var_fechapen = scAjaxGetFieldText(nomeCampo_fechapen);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fechapen(var_fechapen, var_script_case_init, do_ajax_form_empleados_mob_validate_fechapen_cb);
  } // do_ajax_form_empleados_mob_validate_fechapen

  function do_ajax_form_empleados_mob_validate_fechapen_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechapen";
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
  } // do_ajax_form_empleados_mob_validate_fechapen_cb

  // ---------- Validate fondocesan
  function do_ajax_form_empleados_mob_validate_fondocesan()
  {
    var nomeCampo_fondocesan = "fondocesan";
    var var_fondocesan = scAjaxGetFieldSelect(nomeCampo_fondocesan);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fondocesan(var_fondocesan, var_script_case_init, do_ajax_form_empleados_mob_validate_fondocesan_cb);
  } // do_ajax_form_empleados_mob_validate_fondocesan

  function do_ajax_form_empleados_mob_validate_fondocesan_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fondocesan";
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
  } // do_ajax_form_empleados_mob_validate_fondocesan_cb

  // ---------- Validate fechafondocesa
  function do_ajax_form_empleados_mob_validate_fechafondocesa()
  {
    var nomeCampo_fechafondocesa = "fechafondocesa";
    var var_fechafondocesa = scAjaxGetFieldText(nomeCampo_fechafondocesa);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fechafondocesa(var_fechafondocesa, var_script_case_init, do_ajax_form_empleados_mob_validate_fechafondocesa_cb);
  } // do_ajax_form_empleados_mob_validate_fechafondocesa

  function do_ajax_form_empleados_mob_validate_fechafondocesa_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechafondocesa";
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
  } // do_ajax_form_empleados_mob_validate_fechafondocesa_cb

  // ---------- Validate caja
  function do_ajax_form_empleados_mob_validate_caja()
  {
    var nomeCampo_caja = "caja";
    var var_caja = scAjaxGetFieldSelect(nomeCampo_caja);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_caja(var_caja, var_script_case_init, do_ajax_form_empleados_mob_validate_caja_cb);
  } // do_ajax_form_empleados_mob_validate_caja

  function do_ajax_form_empleados_mob_validate_caja_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "caja";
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
  } // do_ajax_form_empleados_mob_validate_caja_cb

  // ---------- Validate fechacaja
  function do_ajax_form_empleados_mob_validate_fechacaja()
  {
    var nomeCampo_fechacaja = "fechacaja";
    var var_fechacaja = scAjaxGetFieldText(nomeCampo_fechacaja);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fechacaja(var_fechacaja, var_script_case_init, do_ajax_form_empleados_mob_validate_fechacaja_cb);
  } // do_ajax_form_empleados_mob_validate_fechacaja

  function do_ajax_form_empleados_mob_validate_fechacaja_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fechacaja";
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
  } // do_ajax_form_empleados_mob_validate_fechacaja_cb

  // ---------- Validate act_decreto_2090
  function do_ajax_form_empleados_mob_validate_act_decreto_2090()
  {
    var nomeCampo_act_decreto_2090 = "act_decreto_2090";
    var var_act_decreto_2090 = scAjaxGetFieldSelect(nomeCampo_act_decreto_2090);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_act_decreto_2090(var_act_decreto_2090, var_script_case_init, do_ajax_form_empleados_mob_validate_act_decreto_2090_cb);
  } // do_ajax_form_empleados_mob_validate_act_decreto_2090

  function do_ajax_form_empleados_mob_validate_act_decreto_2090_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "act_decreto_2090";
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
  } // do_ajax_form_empleados_mob_validate_act_decreto_2090_cb

  // ---------- Validate riesgo
  function do_ajax_form_empleados_mob_validate_riesgo()
  {
    var nomeCampo_riesgo = "riesgo";
    var var_riesgo = scAjaxGetFieldSelect(nomeCampo_riesgo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_riesgo(var_riesgo, var_script_case_init, do_ajax_form_empleados_mob_validate_riesgo_cb);
  } // do_ajax_form_empleados_mob_validate_riesgo

  function do_ajax_form_empleados_mob_validate_riesgo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "riesgo";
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
  } // do_ajax_form_empleados_mob_validate_riesgo_cb

  // ---------- Validate pratica_deporte
  function do_ajax_form_empleados_mob_validate_pratica_deporte()
  {
    var nomeCampo_pratica_deporte = "pratica_deporte";
    var var_pratica_deporte = scAjaxGetFieldSelect(nomeCampo_pratica_deporte);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_pratica_deporte(var_pratica_deporte, var_script_case_init, do_ajax_form_empleados_mob_validate_pratica_deporte_cb);
  } // do_ajax_form_empleados_mob_validate_pratica_deporte

  function do_ajax_form_empleados_mob_validate_pratica_deporte_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "pratica_deporte";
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
  } // do_ajax_form_empleados_mob_validate_pratica_deporte_cb

  // ---------- Validate cual_deporte
  function do_ajax_form_empleados_mob_validate_cual_deporte()
  {
    var nomeCampo_cual_deporte = "cual_deporte";
    var var_cual_deporte = scAjaxGetFieldText(nomeCampo_cual_deporte);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_cual_deporte(var_cual_deporte, var_script_case_init, do_ajax_form_empleados_mob_validate_cual_deporte_cb);
  } // do_ajax_form_empleados_mob_validate_cual_deporte

  function do_ajax_form_empleados_mob_validate_cual_deporte_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cual_deporte";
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
  } // do_ajax_form_empleados_mob_validate_cual_deporte_cb

  // ---------- Validate alergico
  function do_ajax_form_empleados_mob_validate_alergico()
  {
    var nomeCampo_alergico = "alergico";
    var var_alergico = scAjaxGetFieldSelect(nomeCampo_alergico);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_alergico(var_alergico, var_script_case_init, do_ajax_form_empleados_mob_validate_alergico_cb);
  } // do_ajax_form_empleados_mob_validate_alergico

  function do_ajax_form_empleados_mob_validate_alergico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "alergico";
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
  } // do_ajax_form_empleados_mob_validate_alergico_cb

  // ---------- Validate nombre_alergia
  function do_ajax_form_empleados_mob_validate_nombre_alergia()
  {
    var nomeCampo_nombre_alergia = "nombre_alergia";
    var var_nombre_alergia = scAjaxGetFieldText(nomeCampo_nombre_alergia);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_nombre_alergia(var_nombre_alergia, var_script_case_init, do_ajax_form_empleados_mob_validate_nombre_alergia_cb);
  } // do_ajax_form_empleados_mob_validate_nombre_alergia

  function do_ajax_form_empleados_mob_validate_nombre_alergia_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nombre_alergia";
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
  } // do_ajax_form_empleados_mob_validate_nombre_alergia_cb

  // ---------- Validate personas_acargo
  function do_ajax_form_empleados_mob_validate_personas_acargo()
  {
    var nomeCampo_personas_acargo = "personas_acargo";
    var var_personas_acargo = scAjaxGetFieldText(nomeCampo_personas_acargo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_personas_acargo(var_personas_acargo, var_script_case_init, do_ajax_form_empleados_mob_validate_personas_acargo_cb);
  } // do_ajax_form_empleados_mob_validate_personas_acargo

  function do_ajax_form_empleados_mob_validate_personas_acargo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "personas_acargo";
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
  } // do_ajax_form_empleados_mob_validate_personas_acargo_cb

  // ---------- Validate num_hijos
  function do_ajax_form_empleados_mob_validate_num_hijos()
  {
    var nomeCampo_num_hijos = "num_hijos";
    var var_num_hijos = scAjaxGetFieldText(nomeCampo_num_hijos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_num_hijos(var_num_hijos, var_script_case_init, do_ajax_form_empleados_mob_validate_num_hijos_cb);
  } // do_ajax_form_empleados_mob_validate_num_hijos

  function do_ajax_form_empleados_mob_validate_num_hijos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "num_hijos";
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
  } // do_ajax_form_empleados_mob_validate_num_hijos_cb

  // ---------- Validate fexpcarnet
  function do_ajax_form_empleados_mob_validate_fexpcarnet()
  {
    var nomeCampo_fexpcarnet = "fexpcarnet";
    var var_fexpcarnet = scAjaxGetFieldText(nomeCampo_fexpcarnet);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fexpcarnet(var_fexpcarnet, var_script_case_init, do_ajax_form_empleados_mob_validate_fexpcarnet_cb);
  } // do_ajax_form_empleados_mob_validate_fexpcarnet

  function do_ajax_form_empleados_mob_validate_fexpcarnet_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fexpcarnet";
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
  } // do_ajax_form_empleados_mob_validate_fexpcarnet_cb

  // ---------- Validate nrocarnet
  function do_ajax_form_empleados_mob_validate_nrocarnet()
  {
    var nomeCampo_nrocarnet = "nrocarnet";
    var var_nrocarnet = scAjaxGetFieldText(nomeCampo_nrocarnet);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_nrocarnet(var_nrocarnet, var_script_case_init, do_ajax_form_empleados_mob_validate_nrocarnet_cb);
  } // do_ajax_form_empleados_mob_validate_nrocarnet

  function do_ajax_form_empleados_mob_validate_nrocarnet_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nrocarnet";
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
  } // do_ajax_form_empleados_mob_validate_nrocarnet_cb

  // ---------- Validate fvencecarnet
  function do_ajax_form_empleados_mob_validate_fvencecarnet()
  {
    var nomeCampo_fvencecarnet = "fvencecarnet";
    var var_fvencecarnet = scAjaxGetFieldText(nomeCampo_fvencecarnet);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_fvencecarnet(var_fvencecarnet, var_script_case_init, do_ajax_form_empleados_mob_validate_fvencecarnet_cb);
  } // do_ajax_form_empleados_mob_validate_fvencecarnet

  function do_ajax_form_empleados_mob_validate_fvencecarnet_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "fvencecarnet";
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
  } // do_ajax_form_empleados_mob_validate_fvencecarnet_cb

  // ---------- Validate motivoret
  function do_ajax_form_empleados_mob_validate_motivoret()
  {
    var nomeCampo_motivoret = "motivoret";
    var var_motivoret = scAjaxGetFieldSelect(nomeCampo_motivoret);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_motivoret(var_motivoret, var_script_case_init, do_ajax_form_empleados_mob_validate_motivoret_cb);
  } // do_ajax_form_empleados_mob_validate_motivoret

  function do_ajax_form_empleados_mob_validate_motivoret_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "motivoret";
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
  } // do_ajax_form_empleados_mob_validate_motivoret_cb

  // ---------- Validate codvendedor
  function do_ajax_form_empleados_mob_validate_codvendedor()
  {
    var nomeCampo_codvendedor = "codvendedor";
    var var_codvendedor = scAjaxGetFieldText(nomeCampo_codvendedor);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_codvendedor(var_codvendedor, var_script_case_init, do_ajax_form_empleados_mob_validate_codvendedor_cb);
  } // do_ajax_form_empleados_mob_validate_codvendedor

  function do_ajax_form_empleados_mob_validate_codvendedor_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "codvendedor";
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
  } // do_ajax_form_empleados_mob_validate_codvendedor_cb

  // ---------- Validate observacion
  function do_ajax_form_empleados_mob_validate_observacion()
  {
    var nomeCampo_observacion = "observacion";
    var var_observacion = scAjaxGetFieldText(nomeCampo_observacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_observacion(var_observacion, var_script_case_init, do_ajax_form_empleados_mob_validate_observacion_cb);
  } // do_ajax_form_empleados_mob_validate_observacion

  function do_ajax_form_empleados_mob_validate_observacion_cb(sResp)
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
  } // do_ajax_form_empleados_mob_validate_observacion_cb

  // ---------- Validate firma_digital
  function do_ajax_form_empleados_mob_validate_firma_digital()
  {
    var nomeCampo_firma_digital = "firma_digital";
    var var_firma_digital = scAjaxGetFieldText(nomeCampo_firma_digital);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_firma_digital(var_firma_digital, var_script_case_init, do_ajax_form_empleados_mob_validate_firma_digital_cb);
  } // do_ajax_form_empleados_mob_validate_firma_digital

  function do_ajax_form_empleados_mob_validate_firma_digital_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "firma_digital";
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
  } // do_ajax_form_empleados_mob_validate_firma_digital_cb

  // ---------- Validate cap
  function do_ajax_form_empleados_mob_validate_cap()
  {
    var nomeCampo_cap = "cap";
    var var_cap = scAjaxGetFieldText(nomeCampo_cap);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_cap(var_cap, var_script_case_init, do_ajax_form_empleados_mob_validate_cap_cb);
  } // do_ajax_form_empleados_mob_validate_cap

  function do_ajax_form_empleados_mob_validate_cap_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cap";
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
  } // do_ajax_form_empleados_mob_validate_cap_cb

  // ---------- Validate contract
  function do_ajax_form_empleados_mob_validate_contract()
  {
    var nomeCampo_contract = "contract";
    var var_contract = scAjaxGetFieldText(nomeCampo_contract);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_contract(var_contract, var_script_case_init, do_ajax_form_empleados_mob_validate_contract_cb);
  } // do_ajax_form_empleados_mob_validate_contract

  function do_ajax_form_empleados_mob_validate_contract_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "contract";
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
  } // do_ajax_form_empleados_mob_validate_contract_cb

  // ---------- Validate vacas
  function do_ajax_form_empleados_mob_validate_vacas()
  {
    var nomeCampo_vacas = "vacas";
    var var_vacas = scAjaxGetFieldText(nomeCampo_vacas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_vacas(var_vacas, var_script_case_init, do_ajax_form_empleados_mob_validate_vacas_cb);
  } // do_ajax_form_empleados_mob_validate_vacas

  function do_ajax_form_empleados_mob_validate_vacas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "vacas";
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
  } // do_ajax_form_empleados_mob_validate_vacas_cb

  // ---------- Validate nov_fija
  function do_ajax_form_empleados_mob_validate_nov_fija()
  {
    var nomeCampo_nov_fija = "nov_fija";
    var var_nov_fija = scAjaxGetFieldText(nomeCampo_nov_fija);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_nov_fija(var_nov_fija, var_script_case_init, do_ajax_form_empleados_mob_validate_nov_fija_cb);
  } // do_ajax_form_empleados_mob_validate_nov_fija

  function do_ajax_form_empleados_mob_validate_nov_fija_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nov_fija";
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
  } // do_ajax_form_empleados_mob_validate_nov_fija_cb

  // ---------- Validate resultado_exam
  function do_ajax_form_empleados_mob_validate_resultado_exam()
  {
    var nomeCampo_resultado_exam = "resultado_exam";
    var var_resultado_exam = scAjaxGetFieldText(nomeCampo_resultado_exam);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_form_empleados_mob_validate_resultado_exam(var_resultado_exam, var_script_case_init, do_ajax_form_empleados_mob_validate_resultado_exam_cb);
  } // do_ajax_form_empleados_mob_validate_resultado_exam

  function do_ajax_form_empleados_mob_validate_resultado_exam_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "resultado_exam";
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
  } // do_ajax_form_empleados_mob_validate_resultado_exam_cb

  // ---------- Refresh departamento_expedicion_identificacion
  function do_ajax_form_empleados_mob_refresh_departamento_expedicion_identificacion()
  {
    var var_departamento_expedicion_identificacion = scAjaxGetFieldSelect("departamento_expedicion_identificacion");
    var var_nmgp_refresh_fields = "ciudad_expedicion_identificacion";
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_form_empleados_mob_refresh_departamento_expedicion_identificacion(var_departamento_expedicion_identificacion, var_nmgp_refresh_fields, var_script_case_init, do_ajax_form_empleados_mob_refresh_departamento_expedicion_identificacion_cb);
  } // do_ajax_form_empleados_mob_refresh_departamento_expedicion_identificacion

  function do_ajax_form_empleados_mob_refresh_departamento_expedicion_identificacion_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_form_empleados_mob_refresh_departamento_expedicion_identificacion_cb

  // ---------- Refresh departamento
  function do_ajax_form_empleados_mob_refresh_departamento()
  {
    var var_departamento = scAjaxGetFieldSelect("departamento");
    var var_nmgp_refresh_fields = "municipio";
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_form_empleados_mob_refresh_departamento(var_departamento, var_nmgp_refresh_fields, var_script_case_init, do_ajax_form_empleados_mob_refresh_departamento_cb);
  } // do_ajax_form_empleados_mob_refresh_departamento

  function do_ajax_form_empleados_mob_refresh_departamento_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
    scAjaxShowDebug();
    scAjaxSetMaster();
    scAjaxSetFocus();
  } // do_ajax_form_empleados_mob_refresh_departamento_cb

  // ---------- Event onchange cargo
  function do_ajax_form_empleados_mob_event_cargo_onchange()
  {
    var var_cargo = scAjaxGetFieldSelect("cargo");
    var var_salario = scAjaxGetFieldText("salario");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_form_empleados_mob_event_cargo_onchange(var_cargo, var_salario, var_script_case_init, do_ajax_form_empleados_mob_event_cargo_onchange_cb);
  } // do_ajax_form_empleados_mob_event_cargo_onchange

  function do_ajax_form_empleados_mob_event_cargo_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "cargo";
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
    scAjaxAlert(do_ajax_form_empleados_mob_event_cargo_onchange_cb_after_alert);
  } // do_ajax_form_empleados_mob_event_cargo_onchange_cb
  function do_ajax_form_empleados_mob_event_cargo_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_form_empleados_mob_event_cargo_onchange_cb_after_alert

  // ---------- Event onchange id_empleado
  function do_ajax_form_empleados_mob_event_id_empleado_onchange()
  {
    var var_id_empleado = scAjaxGetFieldText("id_empleado");
    var var_primer_nombre = scAjaxGetFieldText("primer_nombre");
    var var_segundo_nombre = scAjaxGetFieldText("segundo_nombre");
    var var_primer_apellido = scAjaxGetFieldText("primer_apellido");
    var var_segundo_apellido = scAjaxGetFieldText("segundo_apellido");
    var var_sexo = scAjaxGetFieldSelect("sexo");
    var var_estadociv = scAjaxGetFieldSelect("estadociv");
    var var_direccion = scAjaxGetFieldText("direccion");
    var var_mail = scAjaxGetFieldText("mail");
    var var_telefono = scAjaxGetFieldText("telefono");
    var var_celular = scAjaxGetFieldText("celular");
    var var_fnacimiento = scAjaxGetFieldText("fnacimiento");
    var var_lugarnac = scAjaxGetFieldText("id_ac_lugarnac");
    var var_estrato = scAjaxGetFieldSelect("estrato");
    var var_tipo_sangre = scAjaxGetFieldSelect("tipo_sangre");
    var var_rh = scAjaxGetFieldSelect("rh");
    var var_escolaridad = scAjaxGetFieldRadio("escolaridad");
    var var_casa_propia = scAjaxGetFieldRadio("casa_propia");
    var var_profesion = scAjaxGetFieldText("profesion");
    var var_pratica_deporte = scAjaxGetFieldSelect("pratica_deporte");
    var var_cual_deporte = scAjaxGetFieldText("cual_deporte");
    var var_alergico = scAjaxGetFieldSelect("alergico");
    var var_nombre_alergia = scAjaxGetFieldText("nombre_alergia");
    var var_personas_acargo = scAjaxGetFieldText("personas_acargo");
    var var_num_hijos = scAjaxGetFieldText("num_hijos");
    var var_fexpcarnet = scAjaxGetFieldText("fexpcarnet");
    var var_nrocarnet = scAjaxGetFieldText("nrocarnet");
    var var_fvencecarnet = scAjaxGetFieldText("fvencecarnet");
    var var_motivoret = scAjaxGetFieldSelect("motivoret");
    var var_observacion = scAjaxGetFieldText("observacion");
    var var_fecha_ing = scAjaxGetFieldText("fecha_ing");
    var var_fechafin = scAjaxGetFieldText("fechafin");
    var var_tipocont = scAjaxGetFieldSelect("tipocont");
    var var_termino_contrato = scAjaxGetFieldSelect("termino_contrato");
    var var_empresa = scAjaxGetFieldSelect("empresa");
    var var_ccost = scAjaxGetFieldSelect("ccost");
    var var_cargo = scAjaxGetFieldSelect("cargo");
    var var_salario = scAjaxGetFieldText("salario");
    var var_formapago = scAjaxGetFieldRadio("formapago");
    var var_tipo_parametro = scAjaxGetFieldSelect("tipo_parametro");
    var var_immediate_boss = scAjaxGetFieldText("immediate_boss");
    var var_activo = scAjaxGetFieldSelect("activo");
    var var_foto = scAjaxGetFieldText("foto");
    var var_banco = scAjaxGetFieldSelect("banco");
    var var_tipocuenta = scAjaxGetFieldSelect("tipocuenta");
    var var_ncuenta = scAjaxGetFieldText("ncuenta");
    var var_firma_digital = scAjaxGetFieldText("firma_digital");
    var var_eps = scAjaxGetFieldSelect("eps");
    var var_fechaeps = scAjaxGetFieldText("fechaeps");
    var var_arl = scAjaxGetFieldSelect("arl");
    var var_fechaarl = scAjaxGetFieldText("fechaarl");
    var var_fpen = scAjaxGetFieldSelect("fpen");
    var var_fechapen = scAjaxGetFieldText("fechapen");
    var var_fondocesan = scAjaxGetFieldSelect("fondocesan");
    var var_fechafondocesa = scAjaxGetFieldText("fechafondocesa");
    var var_caja = scAjaxGetFieldSelect("caja");
    var var_fechacaja = scAjaxGetFieldText("fechacaja");
    var var_riesgo = scAjaxGetFieldSelect("riesgo");
    var var_digito_verificacion = scAjaxGetFieldHidden("digito_verificacion");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_form_empleados_mob_event_id_empleado_onchange(var_id_empleado, var_primer_nombre, var_segundo_nombre, var_primer_apellido, var_segundo_apellido, var_sexo, var_estadociv, var_direccion, var_mail, var_telefono, var_celular, var_fnacimiento, var_lugarnac, var_estrato, var_tipo_sangre, var_rh, var_escolaridad, var_casa_propia, var_profesion, var_pratica_deporte, var_cual_deporte, var_alergico, var_nombre_alergia, var_personas_acargo, var_num_hijos, var_fexpcarnet, var_nrocarnet, var_fvencecarnet, var_motivoret, var_observacion, var_fecha_ing, var_fechafin, var_tipocont, var_termino_contrato, var_empresa, var_ccost, var_cargo, var_salario, var_formapago, var_tipo_parametro, var_immediate_boss, var_activo, var_foto, var_banco, var_tipocuenta, var_ncuenta, var_firma_digital, var_eps, var_fechaeps, var_arl, var_fechaarl, var_fpen, var_fechapen, var_fondocesan, var_fechafondocesa, var_caja, var_fechacaja, var_riesgo, var_digito_verificacion, var_script_case_init, do_ajax_form_empleados_mob_event_id_empleado_onchange_cb);
  } // do_ajax_form_empleados_mob_event_id_empleado_onchange

  function do_ajax_form_empleados_mob_event_id_empleado_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "id_empleado";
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
    scAjaxAlert(do_ajax_form_empleados_mob_event_id_empleado_onchange_cb_after_alert);
  } // do_ajax_form_empleados_mob_event_id_empleado_onchange_cb
  function do_ajax_form_empleados_mob_event_id_empleado_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_form_empleados_mob_event_id_empleado_onchange_cb_after_alert

  // ---------- Event onchange tipocont
  function do_ajax_form_empleados_mob_event_tipocont_onchange()
  {
    var var_tipocont = scAjaxGetFieldSelect("tipocont");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_form_empleados_mob_event_tipocont_onchange(var_tipocont, var_script_case_init, do_ajax_form_empleados_mob_event_tipocont_onchange_cb);
  } // do_ajax_form_empleados_mob_event_tipocont_onchange

  function do_ajax_form_empleados_mob_event_tipocont_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "tipocont";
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
    scAjaxAlert(do_ajax_form_empleados_mob_event_tipocont_onchange_cb_after_alert);
  } // do_ajax_form_empleados_mob_event_tipocont_onchange_cb
  function do_ajax_form_empleados_mob_event_tipocont_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_form_empleados_mob_event_tipocont_onchange_cb_after_alert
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
  function do_ajax_form_empleados_mob_submit_form()
  {
    if (scEventControl_active("")) {
      setTimeout(function() { do_ajax_form_empleados_mob_submit_form(); }, 500);
      return;
    }
    scAjaxHideMessage();
    var var_foto = scAjaxGetFieldText("foto");
    var var_presentacion = scAjaxGetFieldHidden("presentacion");
    var var_activo = scAjaxGetFieldSelect("activo");
    var var_identificatipo = scAjaxGetFieldSelect("identificatipo");
    var var_id_empleado = scAjaxGetFieldText("id_empleado");
    var var_digito_verificacion = scAjaxGetFieldHidden("digito_verificacion");
    var var_invisible_en_identificacion = scAjaxGetFieldHidden("invisible_en_identificacion");
    var var_departamento_expedicion_identificacion = scAjaxGetFieldSelect("departamento_expedicion_identificacion");
    var var_ciudad_expedicion_identificacion = scAjaxGetFieldSelect("ciudad_expedicion_identificacion");
    var var_primer_nombre = scAjaxGetFieldText("primer_nombre");
    var var_segundo_nombre = scAjaxGetFieldText("segundo_nombre");
    var var_primer_apellido = scAjaxGetFieldText("primer_apellido");
    var var_segundo_apellido = scAjaxGetFieldText("segundo_apellido");
    var var_sexo = scAjaxGetFieldSelect("sexo");
    var var_estadociv = scAjaxGetFieldSelect("estadociv");
    var var_pais = scAjaxGetFieldText("pais");
    var var_departamento = scAjaxGetFieldSelect("departamento");
    var var_municipio = scAjaxGetFieldSelect("municipio");
    var var_direccion = scAjaxGetFieldText("direccion");
    var var_mail = scAjaxGetFieldText("mail");
    var var_telefono = scAjaxGetFieldText("telefono");
    var var_celular = scAjaxGetFieldText("celular");
    var var_nom_contacto = scAjaxGetFieldText("nom_contacto");
    var var_tel_contacto = scAjaxGetFieldText("tel_contacto");
    var var_fnacimiento = scAjaxGetFieldText("fnacimiento");
    var var_lugarnac = scAjaxGetFieldText("lugarnac");
    var var_estrato = scAjaxGetFieldSelect("estrato");
    var var_tipo_sangre = scAjaxGetFieldSelect("tipo_sangre");
    var var_rh = scAjaxGetFieldSelect("rh");
    var var_escolaridad = scAjaxGetFieldRadio("escolaridad");
    var var_casa_propia = scAjaxGetFieldRadio("casa_propia");
    var var_profesion = scAjaxGetFieldText("profesion");
    var var_fecha_ing = scAjaxGetFieldText("fecha_ing");
    var var_fechafin = scAjaxGetFieldText("fechafin");
    var var_tipocont = scAjaxGetFieldSelect("tipocont");
    var var_tipo_tra_minsalud = scAjaxGetFieldSelect("tipo_tra_minsalud");
    var var_subtipo_minsalud = scAjaxGetFieldSelect("subtipo_minsalud");
    var var_termino_contrato = scAjaxGetFieldSelect("termino_contrato");
    var var_empresa = scAjaxGetFieldSelect("empresa");
    var var_ccost = scAjaxGetFieldSelect("ccost");
    var var_cargo = scAjaxGetFieldSelect("cargo");
    var var_salario = scAjaxGetFieldText("salario");
    var var_tipo_salario = scAjaxGetFieldRadio("tipo_salario");
    var var_formapago = scAjaxGetFieldRadio("formapago");
    var var_pago_auxilio = scAjaxGetFieldCheckbox("pago_auxilio", ";");
    var var_quincena_auxilio = scAjaxGetFieldRadio("quincena_auxilio");
    var var_tipo_parametro = scAjaxGetFieldSelect("tipo_parametro");
    var var_immediate_boss = scAjaxGetFieldText("immediate_boss");
    var var_aprobar_sol_empleado = scAjaxGetFieldCheckbox("aprobar_sol_empleado", ";");
    var var_prima_minimo = scAjaxGetFieldCheckbox("prima_minimo", ";");
    var var_metodo_pago = scAjaxGetFieldSelect("metodo_pago");
    var var_operador_pila = scAjaxGetFieldText("operador_pila");
    var var_banco = scAjaxGetFieldSelect("banco");
    var var_tipocuenta = scAjaxGetFieldSelect("tipocuenta");
    var var_ncuenta = scAjaxGetFieldText("ncuenta");
    var var_eps = scAjaxGetFieldSelect("eps");
    var var_fechaeps = scAjaxGetFieldText("fechaeps");
    var var_arl = scAjaxGetFieldSelect("arl");
    var var_fechaarl = scAjaxGetFieldText("fechaarl");
    var var_fpen = scAjaxGetFieldSelect("fpen");
    var var_fechapen = scAjaxGetFieldText("fechapen");
    var var_fondocesan = scAjaxGetFieldSelect("fondocesan");
    var var_fechafondocesa = scAjaxGetFieldText("fechafondocesa");
    var var_caja = scAjaxGetFieldSelect("caja");
    var var_fechacaja = scAjaxGetFieldText("fechacaja");
    var var_act_decreto_2090 = scAjaxGetFieldSelect("act_decreto_2090");
    var var_riesgo = scAjaxGetFieldSelect("riesgo");
    var var_pratica_deporte = scAjaxGetFieldSelect("pratica_deporte");
    var var_cual_deporte = scAjaxGetFieldText("cual_deporte");
    var var_alergico = scAjaxGetFieldSelect("alergico");
    var var_nombre_alergia = scAjaxGetFieldText("nombre_alergia");
    var var_personas_acargo = scAjaxGetFieldText("personas_acargo");
    var var_num_hijos = scAjaxGetFieldText("num_hijos");
    var var_fexpcarnet = scAjaxGetFieldText("fexpcarnet");
    var var_nrocarnet = scAjaxGetFieldText("nrocarnet");
    var var_fvencecarnet = scAjaxGetFieldText("fvencecarnet");
    var var_motivoret = scAjaxGetFieldSelect("motivoret");
    var var_codvendedor = scAjaxGetFieldText("codvendedor");
    var var_observacion = scAjaxGetFieldText("observacion");
    var var_firma_digital = scAjaxGetFieldText("firma_digital");
    var var_id_t = scAjaxGetFieldText("id_t");
    var var_foto_ul_name = scAjaxSpecCharProtect(document.F1.foto_ul_name.value);//.replace(/[+]/g, "__NM_PLUS__");
    var var_foto_ul_type = document.F1.foto_ul_type.value;
    var var_firma_digital_ul_name = scAjaxSpecCharProtect(document.F1.firma_digital_ul_name.value);//.replace(/[+]/g, "__NM_PLUS__");
    var var_firma_digital_ul_type = document.F1.firma_digital_ul_type.value;
    var var_foto_salva = scAjaxSpecCharProtect(document.F1.foto_salva.value);//.replace(/[+]/g, "__NM_PLUS__");
    var var_foto_limpa = document.F1.foto_limpa.checked ? "S" : "N";
    var var_firma_digital_salva = scAjaxSpecCharProtect(document.F1.firma_digital_salva.value);//.replace(/[+]/g, "__NM_PLUS__");
    var var_firma_digital_limpa = document.F1.firma_digital_limpa.checked ? "S" : "N";
    var var_nm_form_submit = document.F1.nm_form_submit.value;
    var var_nmgp_url_saida = document.F1.nmgp_url_saida.value;
    var var_nmgp_opcao = document.F1.nmgp_opcao.value;
    var var_nmgp_ancora = document.F1.nmgp_ancora.value;
    var var_nmgp_num_form = document.F1.nmgp_num_form.value;
    var var_nmgp_parms = document.F1.nmgp_parms.value;
    var var_script_case_init = document.F1.script_case_init.value;
    var var_csrf_token = scAjaxGetFieldText("csrf_token");
    scAjaxProcOn();
    x_ajax_form_empleados_mob_submit_form(var_foto, var_presentacion, var_activo, var_identificatipo, var_id_empleado, var_digito_verificacion, var_invisible_en_identificacion, var_departamento_expedicion_identificacion, var_ciudad_expedicion_identificacion, var_primer_nombre, var_segundo_nombre, var_primer_apellido, var_segundo_apellido, var_sexo, var_estadociv, var_pais, var_departamento, var_municipio, var_direccion, var_mail, var_telefono, var_celular, var_nom_contacto, var_tel_contacto, var_fnacimiento, var_lugarnac, var_estrato, var_tipo_sangre, var_rh, var_escolaridad, var_casa_propia, var_profesion, var_fecha_ing, var_fechafin, var_tipocont, var_tipo_tra_minsalud, var_subtipo_minsalud, var_termino_contrato, var_empresa, var_ccost, var_cargo, var_salario, var_tipo_salario, var_formapago, var_pago_auxilio, var_quincena_auxilio, var_tipo_parametro, var_immediate_boss, var_aprobar_sol_empleado, var_prima_minimo, var_metodo_pago, var_operador_pila, var_banco, var_tipocuenta, var_ncuenta, var_eps, var_fechaeps, var_arl, var_fechaarl, var_fpen, var_fechapen, var_fondocesan, var_fechafondocesa, var_caja, var_fechacaja, var_act_decreto_2090, var_riesgo, var_pratica_deporte, var_cual_deporte, var_alergico, var_nombre_alergia, var_personas_acargo, var_num_hijos, var_fexpcarnet, var_nrocarnet, var_fvencecarnet, var_motivoret, var_codvendedor, var_observacion, var_firma_digital, var_id_t, var_foto_ul_name, var_foto_ul_type, var_firma_digital_ul_name, var_firma_digital_ul_type, var_foto_salva, var_foto_limpa, var_firma_digital_salva, var_firma_digital_limpa, var_nm_form_submit, var_nmgp_url_saida, var_nmgp_opcao, var_nmgp_ancora, var_nmgp_num_form, var_nmgp_parms, var_script_case_init, var_csrf_token, do_ajax_form_empleados_mob_submit_form_cb);
  } // do_ajax_form_empleados_mob_submit_form

  function do_ajax_form_empleados_mob_submit_form_cb(sResp)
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
      scAjaxHideErrorDisplay("foto");
      scAjaxHideErrorDisplay("presentacion");
      scAjaxHideErrorDisplay("activo");
      scAjaxHideErrorDisplay("identificatipo");
      scAjaxHideErrorDisplay("id_empleado");
      scAjaxHideErrorDisplay("digito_verificacion");
      scAjaxHideErrorDisplay("invisible_en_identificacion");
      scAjaxHideErrorDisplay("departamento_expedicion_identificacion");
      scAjaxHideErrorDisplay("ciudad_expedicion_identificacion");
      scAjaxHideErrorDisplay("primer_nombre");
      scAjaxHideErrorDisplay("segundo_nombre");
      scAjaxHideErrorDisplay("primer_apellido");
      scAjaxHideErrorDisplay("segundo_apellido");
      scAjaxHideErrorDisplay("sexo");
      scAjaxHideErrorDisplay("estadociv");
      scAjaxHideErrorDisplay("pais");
      scAjaxHideErrorDisplay("departamento");
      scAjaxHideErrorDisplay("municipio");
      scAjaxHideErrorDisplay("direccion");
      scAjaxHideErrorDisplay("mail");
      scAjaxHideErrorDisplay("telefono");
      scAjaxHideErrorDisplay("celular");
      scAjaxHideErrorDisplay("nom_contacto");
      scAjaxHideErrorDisplay("tel_contacto");
      scAjaxHideErrorDisplay("fnacimiento");
      scAjaxHideErrorDisplay("lugarnac");
      scAjaxHideErrorDisplay("estrato");
      scAjaxHideErrorDisplay("tipo_sangre");
      scAjaxHideErrorDisplay("rh");
      scAjaxHideErrorDisplay("escolaridad");
      scAjaxHideErrorDisplay("casa_propia");
      scAjaxHideErrorDisplay("profesion");
      scAjaxHideErrorDisplay("fecha_ing");
      scAjaxHideErrorDisplay("fechafin");
      scAjaxHideErrorDisplay("tipocont");
      scAjaxHideErrorDisplay("tipo_tra_minsalud");
      scAjaxHideErrorDisplay("subtipo_minsalud");
      scAjaxHideErrorDisplay("termino_contrato");
      scAjaxHideErrorDisplay("empresa");
      scAjaxHideErrorDisplay("ccost");
      scAjaxHideErrorDisplay("cargo");
      scAjaxHideErrorDisplay("salario");
      scAjaxHideErrorDisplay("tipo_salario");
      scAjaxHideErrorDisplay("formapago");
      scAjaxHideErrorDisplay("pago_auxilio");
      scAjaxHideErrorDisplay("quincena_auxilio");
      scAjaxHideErrorDisplay("tipo_parametro");
      scAjaxHideErrorDisplay("immediate_boss");
      scAjaxHideErrorDisplay("aprobar_sol_empleado");
      scAjaxHideErrorDisplay("prima_minimo");
      scAjaxHideErrorDisplay("metodo_pago");
      scAjaxHideErrorDisplay("operador_pila");
      scAjaxHideErrorDisplay("banco");
      scAjaxHideErrorDisplay("tipocuenta");
      scAjaxHideErrorDisplay("ncuenta");
      scAjaxHideErrorDisplay("eps");
      scAjaxHideErrorDisplay("fechaeps");
      scAjaxHideErrorDisplay("arl");
      scAjaxHideErrorDisplay("fechaarl");
      scAjaxHideErrorDisplay("fpen");
      scAjaxHideErrorDisplay("fechapen");
      scAjaxHideErrorDisplay("fondocesan");
      scAjaxHideErrorDisplay("fechafondocesa");
      scAjaxHideErrorDisplay("caja");
      scAjaxHideErrorDisplay("fechacaja");
      scAjaxHideErrorDisplay("act_decreto_2090");
      scAjaxHideErrorDisplay("riesgo");
      scAjaxHideErrorDisplay("pratica_deporte");
      scAjaxHideErrorDisplay("cual_deporte");
      scAjaxHideErrorDisplay("alergico");
      scAjaxHideErrorDisplay("nombre_alergia");
      scAjaxHideErrorDisplay("personas_acargo");
      scAjaxHideErrorDisplay("num_hijos");
      scAjaxHideErrorDisplay("fexpcarnet");
      scAjaxHideErrorDisplay("nrocarnet");
      scAjaxHideErrorDisplay("fvencecarnet");
      scAjaxHideErrorDisplay("motivoret");
      scAjaxHideErrorDisplay("codvendedor");
      scAjaxHideErrorDisplay("observacion");
      scAjaxHideErrorDisplay("firma_digital");
      scAjaxHideErrorDisplay("cap");
      scAjaxHideErrorDisplay("contract");
      scAjaxHideErrorDisplay("vacas");
      scAjaxHideErrorDisplay("nov_fija");
      scAjaxHideErrorDisplay("resultado_exam");
      scLigEditLookupCall();
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) {
?>
      var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['parent_widget']; ?>']");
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
      if (document.F1.foto_limpa && document.F1.foto_limpa.checked)
      {
        var oImgTemp = {0: {"value" : ""}};
        scAjaxSetFieldImage("foto", oImgTemp, "", "", "", "N");
      }
      if (document.F1.firma_digital_limpa && document.F1.firma_digital_limpa.checked)
      {
        var oImgTemp = {0: {"value" : ""}};
        scAjaxSetFieldImage("firma_digital", oImgTemp, "", "", "", "N");
      }
    document.F1.foto_ul_name.value = '';
    document.F1.foto_ul_type.value = '';
    document.F1.firma_digital_ul_name.value = '';
    document.F1.firma_digital_ul_type.value = '';
    }
    scAjaxShowDebug();
    scAjaxSetDisplay();
    scAjaxSetLabel();
    scAjaxSetReadonly();
    scAjaxAlert(do_ajax_form_empleados_mob_submit_form_cb_after_alert);
  } // do_ajax_form_empleados_mob_submit_form_cb
  function do_ajax_form_empleados_mob_submit_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_form_empleados_mob_submit_form_cb_after_alert

  var scStatusDetail = {};
  scStatusDetail["form_empleados_capacitacion_mob"] = "off";
  scStatusDetail["form_rh_historico_contrato_mob"] = "off";
  scStatusDetail["form_rh_vacaciones_periodo_mob"] = "off";
  scStatusDetail["form_rh_novedades_periodicas_mob"] = "off";
  scStatusDetail["form_rh_resultados_examenes_detalles_mob"] = "off";

  function do_ajax_form_empleados_mob_navigate_form()
  {
    perform_ajax_form_empleados_mob_navigate_form();
  }

  function perform_ajax_form_empleados_mob_navigate_form()
  {
    if (scRefreshTable())
    {
      return;
    }
    scAjaxHideMessage();
    scAjaxHideErrorDisplay("table");
    scAjaxHideErrorDisplay("foto");
    scAjaxHideErrorDisplay("presentacion");
    scAjaxHideErrorDisplay("activo");
    scAjaxHideErrorDisplay("identificatipo");
    scAjaxHideErrorDisplay("id_empleado");
    scAjaxHideErrorDisplay("digito_verificacion");
    scAjaxHideErrorDisplay("invisible_en_identificacion");
    scAjaxHideErrorDisplay("departamento_expedicion_identificacion");
    scAjaxHideErrorDisplay("ciudad_expedicion_identificacion");
    scAjaxHideErrorDisplay("primer_nombre");
    scAjaxHideErrorDisplay("segundo_nombre");
    scAjaxHideErrorDisplay("primer_apellido");
    scAjaxHideErrorDisplay("segundo_apellido");
    scAjaxHideErrorDisplay("sexo");
    scAjaxHideErrorDisplay("estadociv");
    scAjaxHideErrorDisplay("pais");
    scAjaxHideErrorDisplay("departamento");
    scAjaxHideErrorDisplay("municipio");
    scAjaxHideErrorDisplay("direccion");
    scAjaxHideErrorDisplay("mail");
    scAjaxHideErrorDisplay("telefono");
    scAjaxHideErrorDisplay("celular");
    scAjaxHideErrorDisplay("nom_contacto");
    scAjaxHideErrorDisplay("tel_contacto");
    scAjaxHideErrorDisplay("fnacimiento");
    scAjaxHideErrorDisplay("lugarnac");
    scAjaxHideErrorDisplay("estrato");
    scAjaxHideErrorDisplay("tipo_sangre");
    scAjaxHideErrorDisplay("rh");
    scAjaxHideErrorDisplay("escolaridad");
    scAjaxHideErrorDisplay("casa_propia");
    scAjaxHideErrorDisplay("profesion");
    scAjaxHideErrorDisplay("fecha_ing");
    scAjaxHideErrorDisplay("fechafin");
    scAjaxHideErrorDisplay("tipocont");
    scAjaxHideErrorDisplay("tipo_tra_minsalud");
    scAjaxHideErrorDisplay("subtipo_minsalud");
    scAjaxHideErrorDisplay("termino_contrato");
    scAjaxHideErrorDisplay("empresa");
    scAjaxHideErrorDisplay("ccost");
    scAjaxHideErrorDisplay("cargo");
    scAjaxHideErrorDisplay("salario");
    scAjaxHideErrorDisplay("tipo_salario");
    scAjaxHideErrorDisplay("formapago");
    scAjaxHideErrorDisplay("pago_auxilio");
    scAjaxHideErrorDisplay("quincena_auxilio");
    scAjaxHideErrorDisplay("tipo_parametro");
    scAjaxHideErrorDisplay("immediate_boss");
    scAjaxHideErrorDisplay("aprobar_sol_empleado");
    scAjaxHideErrorDisplay("prima_minimo");
    scAjaxHideErrorDisplay("metodo_pago");
    scAjaxHideErrorDisplay("operador_pila");
    scAjaxHideErrorDisplay("banco");
    scAjaxHideErrorDisplay("tipocuenta");
    scAjaxHideErrorDisplay("ncuenta");
    scAjaxHideErrorDisplay("eps");
    scAjaxHideErrorDisplay("fechaeps");
    scAjaxHideErrorDisplay("arl");
    scAjaxHideErrorDisplay("fechaarl");
    scAjaxHideErrorDisplay("fpen");
    scAjaxHideErrorDisplay("fechapen");
    scAjaxHideErrorDisplay("fondocesan");
    scAjaxHideErrorDisplay("fechafondocesa");
    scAjaxHideErrorDisplay("caja");
    scAjaxHideErrorDisplay("fechacaja");
    scAjaxHideErrorDisplay("act_decreto_2090");
    scAjaxHideErrorDisplay("riesgo");
    scAjaxHideErrorDisplay("pratica_deporte");
    scAjaxHideErrorDisplay("cual_deporte");
    scAjaxHideErrorDisplay("alergico");
    scAjaxHideErrorDisplay("nombre_alergia");
    scAjaxHideErrorDisplay("personas_acargo");
    scAjaxHideErrorDisplay("num_hijos");
    scAjaxHideErrorDisplay("fexpcarnet");
    scAjaxHideErrorDisplay("nrocarnet");
    scAjaxHideErrorDisplay("fvencecarnet");
    scAjaxHideErrorDisplay("motivoret");
    scAjaxHideErrorDisplay("codvendedor");
    scAjaxHideErrorDisplay("observacion");
    scAjaxHideErrorDisplay("firma_digital");
    scAjaxHideErrorDisplay("cap");
    scAjaxHideErrorDisplay("contract");
    scAjaxHideErrorDisplay("vacas");
    scAjaxHideErrorDisplay("nov_fija");
    scAjaxHideErrorDisplay("resultado_exam");
    var var_id_t = document.F2.id_t.value;
    var var_nm_form_submit = document.F2.nm_form_submit.value;
    var var_nmgp_opcao = document.F2.nmgp_opcao.value;
    var var_nmgp_ordem = document.F2.nmgp_ordem.value;
    var var_nmgp_arg_dyn_search = document.F2.nmgp_arg_dyn_search.value;
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn();
    scStatusDetail["form_empleados_capacitacion_mob"] = "on";
    scStatusDetail["form_rh_historico_contrato_mob"] = "on";
    scStatusDetail["form_rh_vacaciones_periodo_mob"] = "on";
    scStatusDetail["form_rh_novedades_periodicas_mob"] = "on";
    scStatusDetail["form_rh_resultados_examenes_detalles_mob"] = "on";
    x_ajax_form_empleados_mob_navigate_form(var_id_t, var_nm_form_submit, var_nmgp_opcao, var_nmgp_ordem, var_nmgp_arg_dyn_search, var_script_case_init, do_ajax_form_empleados_mob_navigate_form_cb);
  } // do_ajax_form_empleados_mob_navigate_form

  var scMasterDetailParentIframe = "<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['parent_widget'] ?>";
  var scMasterDetailIframe = {};
<?php
foreach ($this->Ini->sc_lig_iframe as $tmp_i => $tmp_v)
{
?>
  scMasterDetailIframe["<?php echo $tmp_i; ?>"] = "<?php echo $tmp_v; ?>";
<?php
}
?>
  function do_ajax_form_empleados_mob_navigate_form_cb(sResp)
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
    scAjaxSetFields(false);
    scAjaxSetVariables();
    document.F2.id_t.value = scAjaxGetKeyValue("id_t");
    scAjaxSetSummary();
    scAjaxSetNavpage();
    scAjaxShowDebug();
    scAjaxSetLabel(true);
    scAjaxSetReadonly(true);
    scAjaxSetMaster();
    scAjaxSetNavStatus("t");
    scAjaxSetNavStatus("b");
    scAjaxSetDisplay(true);
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_empleados_capacitacion_mob"] && "nmsc_iframe_liga_form_empleados_capacitacion_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_empleados_capacitacion_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_empleados_capacitacion_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_empleados_capacitacion_mob').contentWindow.nm_move('apl_detalhe', true, '400');
        document.getElementById('nmsc_iframe_liga_form_empleados_capacitacion_mob').style.height = "400";
        document.getElementById('nmsc_iframe_liga_form_empleados_capacitacion_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_rh_historico_contrato_mob"] && "nmsc_iframe_liga_form_rh_historico_contrato_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_rh_historico_contrato_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_rh_historico_contrato_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_rh_historico_contrato_mob').contentWindow.nm_move('apl_detalhe', true, '400');
        document.getElementById('nmsc_iframe_liga_form_rh_historico_contrato_mob').style.height = "400";
        document.getElementById('nmsc_iframe_liga_form_rh_historico_contrato_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_rh_vacaciones_periodo_mob"] && "nmsc_iframe_liga_form_rh_vacaciones_periodo_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_rh_vacaciones_periodo_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_rh_vacaciones_periodo_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_rh_vacaciones_periodo_mob').contentWindow.nm_move('apl_detalhe', true, '700');
        document.getElementById('nmsc_iframe_liga_form_rh_vacaciones_periodo_mob').style.height = "700";
        document.getElementById('nmsc_iframe_liga_form_rh_vacaciones_periodo_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_rh_novedades_periodicas_mob"] && "nmsc_iframe_liga_form_rh_novedades_periodicas_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_rh_novedades_periodicas_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_rh_novedades_periodicas_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_rh_novedades_periodicas_mob').contentWindow.nm_move('apl_detalhe', true);
        document.getElementById('nmsc_iframe_liga_form_rh_novedades_periodicas_mob').style.height = "1";
        document.getElementById('nmsc_iframe_liga_form_rh_novedades_periodicas_mob').style.display = "none";
    }
    if (scMasterDetailIframe && scMasterDetailIframe["nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob"] && "nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob" != scMasterDetailIframe["nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob"]) {
        scMoveMasterDetail(scMasterDetailIframe["nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob"]);
    }
    else {
        document.getElementById('nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob').contentWindow.nm_move('apl_detalhe', true, '500');
        document.getElementById('nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob').style.height = "500";
        document.getElementById('nmsc_iframe_liga_form_rh_resultados_examenes_detalles_mob').style.display = "none";
    }
    document.F1.foto_ul_name.value = '';
    document.F1.foto_ul_type.value = '';
    document.F1.firma_digital_ul_name.value = '';
    document.F1.firma_digital_ul_type.value = '';
    scAjaxSetBtnVars();
    $('.sc-js-ui-statusimg').css('display', 'none');
    scAjaxAlert(do_ajax_form_empleados_mob_navigate_form_cb_after_alert);
  } // do_ajax_form_empleados_mob_navigate_form_cb
  function do_ajax_form_empleados_mob_navigate_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
<?php
if ($this->Embutida_form)
{
?>
    do_ajax_form_empleados_mob_restore_buttons();
<?php
}
?>
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_form_empleados_mob_navigate_form_cb_after_alert
  function sc_hide_form_empleados_mob_form()
  {
    for (var block_id in ajax_block_id) {
      $("#div_" + ajax_block_id[block_id]).hide();
    }
  } // sc_hide_form_empleados_mob_form


  function do_ajax_form_empleados_mob_lkpedt_refresh_departamento()
  {
    var var_departamento = scAjaxGetFieldSelect("departamento");
    var var_script_case_init = document.F1.script_case_init.value;
    var nmgp_refresh_fields = "departamento";
    x_ajax_form_empleados_mob_lkpedt_refresh_departamento(var_departamento, nmgp_refresh_fields, var_script_case_init, do_ajax_form_empleados_mob_lkpedt_refresh_departamento_cb);
  } // do_ajax_form_empleados_mob_lkpedt_refresh_departamento

  function do_ajax_form_empleados_mob_lkpedt_refresh_departamento_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
  } // do_ajax_form_empleados_mob_lkpedt_refresh_departamento_cb

  function do_ajax_form_empleados_mob_lkpedt_refresh_municipio()
  {
    var var_municipio = scAjaxGetFieldSelect("municipio");
    var var_departamento = scAjaxGetFieldSelect("departamento");
    var var_script_case_init = document.F1.script_case_init.value;
    var nmgp_refresh_fields = "municipio";
    x_ajax_form_empleados_mob_lkpedt_refresh_municipio(var_municipio, var_departamento, nmgp_refresh_fields, var_script_case_init, do_ajax_form_empleados_mob_lkpedt_refresh_municipio_cb);
  } // do_ajax_form_empleados_mob_lkpedt_refresh_municipio

  function do_ajax_form_empleados_mob_lkpedt_refresh_municipio_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
  } // do_ajax_form_empleados_mob_lkpedt_refresh_municipio_cb

  function do_ajax_form_empleados_mob_lkpedt_refresh_cargo()
  {
    var var_cargo = scAjaxGetFieldSelect("cargo");
    var var_script_case_init = document.F1.script_case_init.value;
    var nmgp_refresh_fields = "cargo";
    x_ajax_form_empleados_mob_lkpedt_refresh_cargo(var_cargo, nmgp_refresh_fields, var_script_case_init, do_ajax_form_empleados_mob_lkpedt_refresh_cargo_cb);
  } // do_ajax_form_empleados_mob_lkpedt_refresh_cargo

  function do_ajax_form_empleados_mob_lkpedt_refresh_cargo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    scAjaxSetFields(false);
    scAjaxSetVariables();
  } // do_ajax_form_empleados_mob_lkpedt_refresh_cargo_cb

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
    if ("off" == scStatusDetail["form_empleados_capacitacion_mob"] && "off" == scStatusDetail["form_rh_historico_contrato_mob"] && "off" == scStatusDetail["form_rh_vacaciones_periodo_mob"] && "off" == scStatusDetail["form_rh_novedades_periodicas_mob"] && "off" == scStatusDetail["form_rh_resultados_examenes_detalles_mob"])
    {
      return true;
    }
    return false;
  } // scAjaxDetailProc


  var ajax_error_geral = "";

  var ajax_error_type = new Array("valid", "onblur", "onchange", "onclick", "onfocus");

  var ajax_field_list = new Array();
  var ajax_field_Dt_Hr = new Array();
  ajax_field_list[0] = "foto";
  ajax_field_list[1] = "presentacion";
  ajax_field_list[2] = "activo";
  ajax_field_list[3] = "identificatipo";
  ajax_field_list[4] = "id_empleado";
  ajax_field_list[5] = "digito_verificacion";
  ajax_field_list[6] = "invisible_en_identificacion";
  ajax_field_list[7] = "departamento_expedicion_identificacion";
  ajax_field_list[8] = "ciudad_expedicion_identificacion";
  ajax_field_list[9] = "primer_nombre";
  ajax_field_list[10] = "segundo_nombre";
  ajax_field_list[11] = "primer_apellido";
  ajax_field_list[12] = "segundo_apellido";
  ajax_field_list[13] = "sexo";
  ajax_field_list[14] = "estadociv";
  ajax_field_list[15] = "pais";
  ajax_field_list[16] = "departamento";
  ajax_field_list[17] = "municipio";
  ajax_field_list[18] = "direccion";
  ajax_field_list[19] = "mail";
  ajax_field_list[20] = "telefono";
  ajax_field_list[21] = "celular";
  ajax_field_list[22] = "nom_contacto";
  ajax_field_list[23] = "tel_contacto";
  ajax_field_list[24] = "fnacimiento";
  ajax_field_list[25] = "lugarnac";
  ajax_field_list[26] = "estrato";
  ajax_field_list[27] = "tipo_sangre";
  ajax_field_list[28] = "rh";
  ajax_field_list[29] = "escolaridad";
  ajax_field_list[30] = "casa_propia";
  ajax_field_list[31] = "profesion";
  ajax_field_list[32] = "fecha_ing";
  ajax_field_list[33] = "fechafin";
  ajax_field_list[34] = "tipocont";
  ajax_field_list[35] = "tipo_tra_minsalud";
  ajax_field_list[36] = "subtipo_minsalud";
  ajax_field_list[37] = "termino_contrato";
  ajax_field_list[38] = "empresa";
  ajax_field_list[39] = "ccost";
  ajax_field_list[40] = "cargo";
  ajax_field_list[41] = "salario";
  ajax_field_list[42] = "tipo_salario";
  ajax_field_list[43] = "formapago";
  ajax_field_list[44] = "pago_auxilio";
  ajax_field_list[45] = "quincena_auxilio";
  ajax_field_list[46] = "tipo_parametro";
  ajax_field_list[47] = "immediate_boss";
  ajax_field_list[48] = "aprobar_sol_empleado";
  ajax_field_list[49] = "prima_minimo";
  ajax_field_list[50] = "metodo_pago";
  ajax_field_list[51] = "operador_pila";
  ajax_field_list[52] = "banco";
  ajax_field_list[53] = "tipocuenta";
  ajax_field_list[54] = "ncuenta";
  ajax_field_list[55] = "eps";
  ajax_field_list[56] = "fechaeps";
  ajax_field_list[57] = "arl";
  ajax_field_list[58] = "fechaarl";
  ajax_field_list[59] = "fpen";
  ajax_field_list[60] = "fechapen";
  ajax_field_list[61] = "fondocesan";
  ajax_field_list[62] = "fechafondocesa";
  ajax_field_list[63] = "caja";
  ajax_field_list[64] = "fechacaja";
  ajax_field_list[65] = "act_decreto_2090";
  ajax_field_list[66] = "riesgo";
  ajax_field_list[67] = "pratica_deporte";
  ajax_field_list[68] = "cual_deporte";
  ajax_field_list[69] = "alergico";
  ajax_field_list[70] = "nombre_alergia";
  ajax_field_list[71] = "personas_acargo";
  ajax_field_list[72] = "num_hijos";
  ajax_field_list[73] = "fexpcarnet";
  ajax_field_list[74] = "nrocarnet";
  ajax_field_list[75] = "fvencecarnet";
  ajax_field_list[76] = "motivoret";
  ajax_field_list[77] = "codvendedor";
  ajax_field_list[78] = "observacion";
  ajax_field_list[79] = "firma_digital";
  ajax_field_list[80] = "cap";
  ajax_field_list[81] = "contract";
  ajax_field_list[82] = "vacas";
  ajax_field_list[83] = "nov_fija";
  ajax_field_list[84] = "resultado_exam";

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
  ajax_block_list[13] = "13";
  ajax_block_list[14] = "14";
  ajax_block_list[15] = "15";

  var ajax_error_list = {
    "foto": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "presentacion": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "activo": {"label": "Empleado Activo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "identificatipo": {"label": "Tipo de Identificación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "id_empleado": {"label": "Identificación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "digito_verificacion": {"label": "Dígito Verificación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "invisible_en_identificacion": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "departamento_expedicion_identificacion": {"label": "Departamento de expedición", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ciudad_expedicion_identificacion": {"label": "Municipio de expedición", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "primer_nombre": {"label": "Primer Nombre", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "segundo_nombre": {"label": "Segundo Nombre", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "primer_apellido": {"label": "Primer Apellido", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "segundo_apellido": {"label": "Segundo Apellido", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sexo": {"label": "Sexo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "estadociv": {"label": "Estado Civil", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "pais": {"label": "País", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "departamento": {"label": "Departamento", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "municipio": {"label": "Municipio", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "direccion": {"label": "Dirección", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "mail": {"label": "Correo Electronico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "telefono": {"label": "Telefono", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "celular": {"label": "Celular", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nom_contacto": {"label": "Contacto en caso de emergencia", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tel_contacto": {"label": "Tel. Contacto", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fnacimiento": {"label": "Fecha de Nacimiento", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "lugarnac": {"label": "Lugar de Nacimieno", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "estrato": {"label": "Estrato", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipo_sangre": {"label": "Tipo Sangre", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "rh": {"label": "RH", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "escolaridad": {"label": "Escolaridad", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "casa_propia": {"label": "Casa Propia", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "profesion": {"label": "Profesion", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fecha_ing": {"label": "Fecha de Inicio Contrato", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechafin": {"label": "Fecha Finalización Contrato", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipocont": {"label": "Modalidad de Contrato", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipo_tra_minsalud": {"label": "Tipo Trabajador MIN. SALUD", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "subtipo_minsalud": {"label": "Subtipo Minsalud", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "termino_contrato": {"label": "Tipo  del Contrato", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "empresa": {"label": "Linea de Negocio", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ccost": {"label": "Subcentro de costos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cargo": {"label": "Cargo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "salario": {"label": "Sueldo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipo_salario": {"label": "Tipo Salario", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "formapago": {"label": "Forma de Pago", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "pago_auxilio": {"label": "Auxilio de Transporte", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "quincena_auxilio": {"label": "Pago de Auxilio Transporte", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipo_parametro": {"label": "Tipo Parametro", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "immediate_boss": {"label": "Jefe Inmediato", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "aprobar_sol_empleado": {"label": "Aprueba solicitud de empleados ?", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "prima_minimo": {"label": "Prima servicio y Cesantías  base SMLV", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "metodo_pago": {"label": "Metodo Pago", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "operador_pila": {"label": "Operador Pila", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "banco": {"label": "Banco", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "tipocuenta": {"label": "Tipo de Cuenta", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ncuenta": {"label": "No de Cuenta", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "eps": {"label": "E.P.S", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechaeps": {"label": "F. Ingreso E.P.S", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arl": {"label": "A.R.L", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechaarl": {"label": "F. Ingreso A.R.L", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fpen": {"label": "Fondo de Pensiones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechapen": {"label": "F. Ingreso Fondo de Pensión", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fondocesan": {"label": "Fondo de Cesantias", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechafondocesa": {"label": "F. Ingreso Fondo Cesantias", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "caja": {"label": "Caja de Compensación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fechacaja": {"label": "F. Ingreso Caja de Compensación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "act_decreto_2090": {"label": "Act Decreto 2090", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "riesgo": {"label": "Clase Riesgo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "pratica_deporte": {"label": "Practica Deporte", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cual_deporte": {"label": "Cual Deporte", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "alergico": {"label": "Alergico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nombre_alergia": {"label": "Nombre Alergia", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "personas_acargo": {"label": "Personas a cargo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "num_hijos": {"label": "Num Hijos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fexpcarnet": {"label": "Fecha Expedición Carné", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nrocarnet": {"label": "Nro.Carné", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "fvencecarnet": {"label": "Fecha de Vencimiento Carné", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "motivoret": {"label": "Motivo Retiro", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "codvendedor": {"label": "Cod. Vendedor", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "observacion": {"label": "Observaciones Importantes", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "firma_digital": {"label": "Firma Digital", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cap": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "contract": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "vacas": {"label": "vacas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nov_fija": {"label": "nov_fija", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "resultado_exam": {"label": "", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5}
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
    "12": "hidden_bloco_12",
    "13": "hidden_bloco_13",
    "14": "hidden_bloco_14",
    "15": "hidden_bloco_15"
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
    "hidden_bloco_12": "",
    "hidden_bloco_13": "",
    "hidden_bloco_14": "",
    "hidden_bloco_15": ""
  };

  var ajax_field_mult = {
    "foto": new Array(),
    "presentacion": new Array(),
    "activo": new Array(),
    "identificatipo": new Array(),
    "id_empleado": new Array(),
    "digito_verificacion": new Array(),
    "invisible_en_identificacion": new Array(),
    "departamento_expedicion_identificacion": new Array(),
    "ciudad_expedicion_identificacion": new Array(),
    "primer_nombre": new Array(),
    "segundo_nombre": new Array(),
    "primer_apellido": new Array(),
    "segundo_apellido": new Array(),
    "sexo": new Array(),
    "estadociv": new Array(),
    "pais": new Array(),
    "departamento": new Array(),
    "municipio": new Array(),
    "direccion": new Array(),
    "mail": new Array(),
    "telefono": new Array(),
    "celular": new Array(),
    "nom_contacto": new Array(),
    "tel_contacto": new Array(),
    "fnacimiento": new Array(),
    "lugarnac": new Array(),
    "estrato": new Array(),
    "tipo_sangre": new Array(),
    "rh": new Array(),
    "escolaridad": new Array(),
    "casa_propia": new Array(),
    "profesion": new Array(),
    "fecha_ing": new Array(),
    "fechafin": new Array(),
    "tipocont": new Array(),
    "tipo_tra_minsalud": new Array(),
    "subtipo_minsalud": new Array(),
    "termino_contrato": new Array(),
    "empresa": new Array(),
    "ccost": new Array(),
    "cargo": new Array(),
    "salario": new Array(),
    "tipo_salario": new Array(),
    "formapago": new Array(),
    "pago_auxilio": new Array(),
    "quincena_auxilio": new Array(),
    "tipo_parametro": new Array(),
    "immediate_boss": new Array(),
    "aprobar_sol_empleado": new Array(),
    "prima_minimo": new Array(),
    "metodo_pago": new Array(),
    "operador_pila": new Array(),
    "banco": new Array(),
    "tipocuenta": new Array(),
    "ncuenta": new Array(),
    "eps": new Array(),
    "fechaeps": new Array(),
    "arl": new Array(),
    "fechaarl": new Array(),
    "fpen": new Array(),
    "fechapen": new Array(),
    "fondocesan": new Array(),
    "fechafondocesa": new Array(),
    "caja": new Array(),
    "fechacaja": new Array(),
    "act_decreto_2090": new Array(),
    "riesgo": new Array(),
    "pratica_deporte": new Array(),
    "cual_deporte": new Array(),
    "alergico": new Array(),
    "nombre_alergia": new Array(),
    "personas_acargo": new Array(),
    "num_hijos": new Array(),
    "fexpcarnet": new Array(),
    "nrocarnet": new Array(),
    "fvencecarnet": new Array(),
    "motivoret": new Array(),
    "codvendedor": new Array(),
    "observacion": new Array(),
    "firma_digital": new Array(),
    "cap": new Array(),
    "contract": new Array(),
    "vacas": new Array(),
    "nov_fija": new Array(),
    "resultado_exam": new Array()
  };
  ajax_field_mult["foto"][1] = "foto";
  ajax_field_mult["presentacion"][1] = "presentacion";
  ajax_field_mult["activo"][1] = "activo";
  ajax_field_mult["identificatipo"][1] = "identificatipo";
  ajax_field_mult["id_empleado"][1] = "id_empleado";
  ajax_field_mult["digito_verificacion"][1] = "digito_verificacion";
  ajax_field_mult["invisible_en_identificacion"][1] = "invisible_en_identificacion";
  ajax_field_mult["departamento_expedicion_identificacion"][1] = "departamento_expedicion_identificacion";
  ajax_field_mult["ciudad_expedicion_identificacion"][1] = "ciudad_expedicion_identificacion";
  ajax_field_mult["primer_nombre"][1] = "primer_nombre";
  ajax_field_mult["segundo_nombre"][1] = "segundo_nombre";
  ajax_field_mult["primer_apellido"][1] = "primer_apellido";
  ajax_field_mult["segundo_apellido"][1] = "segundo_apellido";
  ajax_field_mult["sexo"][1] = "sexo";
  ajax_field_mult["estadociv"][1] = "estadociv";
  ajax_field_mult["pais"][1] = "pais";
  ajax_field_mult["departamento"][1] = "departamento";
  ajax_field_mult["municipio"][1] = "municipio";
  ajax_field_mult["direccion"][1] = "direccion";
  ajax_field_mult["mail"][1] = "mail";
  ajax_field_mult["telefono"][1] = "telefono";
  ajax_field_mult["celular"][1] = "celular";
  ajax_field_mult["nom_contacto"][1] = "nom_contacto";
  ajax_field_mult["tel_contacto"][1] = "tel_contacto";
  ajax_field_mult["fnacimiento"][1] = "fnacimiento";
  ajax_field_mult["lugarnac"][1] = "lugarnac";
  ajax_field_mult["estrato"][1] = "estrato";
  ajax_field_mult["tipo_sangre"][1] = "tipo_sangre";
  ajax_field_mult["rh"][1] = "rh";
  ajax_field_mult["escolaridad"][1] = "escolaridad";
  ajax_field_mult["casa_propia"][1] = "casa_propia";
  ajax_field_mult["profesion"][1] = "profesion";
  ajax_field_mult["fecha_ing"][1] = "fecha_ing";
  ajax_field_mult["fechafin"][1] = "fechafin";
  ajax_field_mult["tipocont"][1] = "tipocont";
  ajax_field_mult["tipo_tra_minsalud"][1] = "tipo_tra_minsalud";
  ajax_field_mult["subtipo_minsalud"][1] = "subtipo_minsalud";
  ajax_field_mult["termino_contrato"][1] = "termino_contrato";
  ajax_field_mult["empresa"][1] = "empresa";
  ajax_field_mult["ccost"][1] = "ccost";
  ajax_field_mult["cargo"][1] = "cargo";
  ajax_field_mult["salario"][1] = "salario";
  ajax_field_mult["tipo_salario"][1] = "tipo_salario";
  ajax_field_mult["formapago"][1] = "formapago";
  ajax_field_mult["pago_auxilio"][1] = "pago_auxilio";
  ajax_field_mult["quincena_auxilio"][1] = "quincena_auxilio";
  ajax_field_mult["tipo_parametro"][1] = "tipo_parametro";
  ajax_field_mult["immediate_boss"][1] = "immediate_boss";
  ajax_field_mult["aprobar_sol_empleado"][1] = "aprobar_sol_empleado";
  ajax_field_mult["prima_minimo"][1] = "prima_minimo";
  ajax_field_mult["metodo_pago"][1] = "metodo_pago";
  ajax_field_mult["operador_pila"][1] = "operador_pila";
  ajax_field_mult["banco"][1] = "banco";
  ajax_field_mult["tipocuenta"][1] = "tipocuenta";
  ajax_field_mult["ncuenta"][1] = "ncuenta";
  ajax_field_mult["eps"][1] = "eps";
  ajax_field_mult["fechaeps"][1] = "fechaeps";
  ajax_field_mult["arl"][1] = "arl";
  ajax_field_mult["fechaarl"][1] = "fechaarl";
  ajax_field_mult["fpen"][1] = "fpen";
  ajax_field_mult["fechapen"][1] = "fechapen";
  ajax_field_mult["fondocesan"][1] = "fondocesan";
  ajax_field_mult["fechafondocesa"][1] = "fechafondocesa";
  ajax_field_mult["caja"][1] = "caja";
  ajax_field_mult["fechacaja"][1] = "fechacaja";
  ajax_field_mult["act_decreto_2090"][1] = "act_decreto_2090";
  ajax_field_mult["riesgo"][1] = "riesgo";
  ajax_field_mult["pratica_deporte"][1] = "pratica_deporte";
  ajax_field_mult["cual_deporte"][1] = "cual_deporte";
  ajax_field_mult["alergico"][1] = "alergico";
  ajax_field_mult["nombre_alergia"][1] = "nombre_alergia";
  ajax_field_mult["personas_acargo"][1] = "personas_acargo";
  ajax_field_mult["num_hijos"][1] = "num_hijos";
  ajax_field_mult["fexpcarnet"][1] = "fexpcarnet";
  ajax_field_mult["nrocarnet"][1] = "nrocarnet";
  ajax_field_mult["fvencecarnet"][1] = "fvencecarnet";
  ajax_field_mult["motivoret"][1] = "motivoret";
  ajax_field_mult["codvendedor"][1] = "codvendedor";
  ajax_field_mult["observacion"][1] = "observacion";
  ajax_field_mult["firma_digital"][1] = "firma_digital";
  ajax_field_mult["cap"][1] = "cap";
  ajax_field_mult["contract"][1] = "contract";
  ajax_field_mult["vacas"][1] = "vacas";
  ajax_field_mult["nov_fija"][1] = "nov_fija";
  ajax_field_mult["resultado_exam"][1] = "resultado_exam";

  var ajax_field_id = {
    "foto": new Array("hidden_field_label_foto", "hidden_field_data_foto"),
    "presentacion": new Array("hidden_field_label_presentacion", "hidden_field_data_presentacion"),
    "activo": new Array("hidden_field_label_activo", "hidden_field_data_activo"),
    "identificatipo": new Array("hidden_field_label_identificatipo", "hidden_field_data_identificatipo"),
    "id_empleado": new Array("hidden_field_label_id_empleado", "hidden_field_data_id_empleado"),
    "digito_verificacion": new Array("hidden_field_label_digito_verificacion", "hidden_field_data_digito_verificacion"),
    "invisible_en_identificacion": new Array("hidden_field_label_invisible_en_identificacion", "hidden_field_data_invisible_en_identificacion"),
    "departamento_expedicion_identificacion": new Array("hidden_field_label_departamento_expedicion_identificacion", "hidden_field_data_departamento_expedicion_identificacion"),
    "ciudad_expedicion_identificacion": new Array("hidden_field_label_ciudad_expedicion_identificacion", "hidden_field_data_ciudad_expedicion_identificacion"),
    "primer_nombre": new Array("hidden_field_label_primer_nombre", "hidden_field_data_primer_nombre"),
    "segundo_nombre": new Array("hidden_field_label_segundo_nombre", "hidden_field_data_segundo_nombre"),
    "primer_apellido": new Array("hidden_field_label_primer_apellido", "hidden_field_data_primer_apellido"),
    "segundo_apellido": new Array("hidden_field_label_segundo_apellido", "hidden_field_data_segundo_apellido"),
    "sexo": new Array("hidden_field_label_sexo", "hidden_field_data_sexo"),
    "estadociv": new Array("hidden_field_label_estadociv", "hidden_field_data_estadociv"),
    "pais": new Array("hidden_field_label_pais", "hidden_field_data_pais"),
    "departamento": new Array("hidden_field_label_departamento", "hidden_field_data_departamento"),
    "municipio": new Array("hidden_field_label_municipio", "hidden_field_data_municipio"),
    "direccion": new Array("hidden_field_label_direccion", "hidden_field_data_direccion"),
    "mail": new Array("hidden_field_label_mail", "hidden_field_data_mail"),
    "telefono": new Array("hidden_field_label_telefono", "hidden_field_data_telefono"),
    "celular": new Array("hidden_field_label_celular", "hidden_field_data_celular"),
    "nom_contacto": new Array("hidden_field_label_nom_contacto", "hidden_field_data_nom_contacto"),
    "tel_contacto": new Array("hidden_field_label_tel_contacto", "hidden_field_data_tel_contacto"),
    "fnacimiento": new Array("hidden_field_label_fnacimiento", "hidden_field_data_fnacimiento"),
    "lugarnac": new Array("hidden_field_label_lugarnac", "hidden_field_data_lugarnac"),
    "estrato": new Array("hidden_field_label_estrato", "hidden_field_data_estrato"),
    "tipo_sangre": new Array("hidden_field_label_tipo_sangre", "hidden_field_data_tipo_sangre"),
    "rh": new Array("hidden_field_label_rh", "hidden_field_data_rh"),
    "escolaridad": new Array("hidden_field_label_escolaridad", "hidden_field_data_escolaridad"),
    "casa_propia": new Array("hidden_field_label_casa_propia", "hidden_field_data_casa_propia"),
    "profesion": new Array("hidden_field_label_profesion", "hidden_field_data_profesion"),
    "fecha_ing": new Array("hidden_field_label_fecha_ing", "hidden_field_data_fecha_ing"),
    "fechafin": new Array("hidden_field_label_fechafin", "hidden_field_data_fechafin"),
    "tipocont": new Array("hidden_field_label_tipocont", "hidden_field_data_tipocont"),
    "tipo_tra_minsalud": new Array("hidden_field_label_tipo_tra_minsalud", "hidden_field_data_tipo_tra_minsalud"),
    "subtipo_minsalud": new Array("hidden_field_label_subtipo_minsalud", "hidden_field_data_subtipo_minsalud"),
    "termino_contrato": new Array("hidden_field_label_termino_contrato", "hidden_field_data_termino_contrato"),
    "empresa": new Array("hidden_field_label_empresa", "hidden_field_data_empresa"),
    "ccost": new Array("hidden_field_label_ccost", "hidden_field_data_ccost"),
    "cargo": new Array("hidden_field_label_cargo", "hidden_field_data_cargo"),
    "salario": new Array("hidden_field_label_salario", "hidden_field_data_salario"),
    "tipo_salario": new Array("hidden_field_label_tipo_salario", "hidden_field_data_tipo_salario"),
    "formapago": new Array("hidden_field_label_formapago", "hidden_field_data_formapago"),
    "pago_auxilio": new Array("hidden_field_label_pago_auxilio", "hidden_field_data_pago_auxilio"),
    "quincena_auxilio": new Array("hidden_field_label_quincena_auxilio", "hidden_field_data_quincena_auxilio"),
    "tipo_parametro": new Array("hidden_field_label_tipo_parametro", "hidden_field_data_tipo_parametro"),
    "immediate_boss": new Array("hidden_field_label_immediate_boss", "hidden_field_data_immediate_boss"),
    "aprobar_sol_empleado": new Array("hidden_field_label_aprobar_sol_empleado", "hidden_field_data_aprobar_sol_empleado"),
    "prima_minimo": new Array("hidden_field_label_prima_minimo", "hidden_field_data_prima_minimo"),
    "metodo_pago": new Array("hidden_field_label_metodo_pago", "hidden_field_data_metodo_pago"),
    "operador_pila": new Array("hidden_field_label_operador_pila", "hidden_field_data_operador_pila"),
    "banco": new Array("hidden_field_label_banco", "hidden_field_data_banco"),
    "tipocuenta": new Array("hidden_field_label_tipocuenta", "hidden_field_data_tipocuenta"),
    "ncuenta": new Array("hidden_field_label_ncuenta", "hidden_field_data_ncuenta"),
    "eps": new Array("hidden_field_label_eps", "hidden_field_data_eps"),
    "fechaeps": new Array("hidden_field_label_fechaeps", "hidden_field_data_fechaeps"),
    "arl": new Array("hidden_field_label_arl", "hidden_field_data_arl"),
    "fechaarl": new Array("hidden_field_label_fechaarl", "hidden_field_data_fechaarl"),
    "fpen": new Array("hidden_field_label_fpen", "hidden_field_data_fpen"),
    "fechapen": new Array("hidden_field_label_fechapen", "hidden_field_data_fechapen"),
    "fondocesan": new Array("hidden_field_label_fondocesan", "hidden_field_data_fondocesan"),
    "fechafondocesa": new Array("hidden_field_label_fechafondocesa", "hidden_field_data_fechafondocesa"),
    "caja": new Array("hidden_field_label_caja", "hidden_field_data_caja"),
    "fechacaja": new Array("hidden_field_label_fechacaja", "hidden_field_data_fechacaja"),
    "act_decreto_2090": new Array("hidden_field_label_act_decreto_2090", "hidden_field_data_act_decreto_2090"),
    "riesgo": new Array("hidden_field_label_riesgo", "hidden_field_data_riesgo"),
    "pratica_deporte": new Array("hidden_field_label_pratica_deporte", "hidden_field_data_pratica_deporte"),
    "cual_deporte": new Array("hidden_field_label_cual_deporte", "hidden_field_data_cual_deporte"),
    "alergico": new Array("hidden_field_label_alergico", "hidden_field_data_alergico"),
    "nombre_alergia": new Array("hidden_field_label_nombre_alergia", "hidden_field_data_nombre_alergia"),
    "personas_acargo": new Array("hidden_field_label_personas_acargo", "hidden_field_data_personas_acargo"),
    "num_hijos": new Array("hidden_field_label_num_hijos", "hidden_field_data_num_hijos"),
    "fexpcarnet": new Array("hidden_field_label_fexpcarnet", "hidden_field_data_fexpcarnet"),
    "nrocarnet": new Array("hidden_field_label_nrocarnet", "hidden_field_data_nrocarnet"),
    "fvencecarnet": new Array("hidden_field_label_fvencecarnet", "hidden_field_data_fvencecarnet"),
    "motivoret": new Array("hidden_field_label_motivoret", "hidden_field_data_motivoret"),
    "codvendedor": new Array("hidden_field_label_codvendedor", "hidden_field_data_codvendedor"),
    "observacion": new Array("hidden_field_label_observacion", "hidden_field_data_observacion"),
    "firma_digital": new Array("hidden_field_label_firma_digital", "hidden_field_data_firma_digital"),
    "cap": new Array("hidden_field_label_cap", "hidden_field_data_cap"),
    "contract": new Array("hidden_field_label_contract", "hidden_field_data_contract"),
    "vacas": new Array("hidden_field_label_vacas", "hidden_field_data_vacas"),
    "nov_fija": new Array("hidden_field_label_nov_fija", "hidden_field_data_nov_fija"),
    "resultado_exam": new Array("hidden_field_label_resultado_exam", "hidden_field_data_resultado_exam")
  };

  var ajax_read_only = {
    "foto": "off",
    "presentacion": "off",
    "activo": "off",
    "identificatipo": "off",
    "id_empleado": "off",
    "digito_verificacion": "off",
    "invisible_en_identificacion": "off",
    "departamento_expedicion_identificacion": "off",
    "ciudad_expedicion_identificacion": "off",
    "primer_nombre": "off",
    "segundo_nombre": "off",
    "primer_apellido": "off",
    "segundo_apellido": "off",
    "sexo": "off",
    "estadociv": "off",
    "pais": "off",
    "departamento": "off",
    "municipio": "off",
    "direccion": "off",
    "mail": "off",
    "telefono": "off",
    "celular": "off",
    "nom_contacto": "off",
    "tel_contacto": "off",
    "fnacimiento": "off",
    "lugarnac": "off",
    "estrato": "off",
    "tipo_sangre": "off",
    "rh": "off",
    "escolaridad": "off",
    "casa_propia": "off",
    "profesion": "off",
    "fecha_ing": "off",
    "fechafin": "off",
    "tipocont": "off",
    "tipo_tra_minsalud": "off",
    "subtipo_minsalud": "off",
    "termino_contrato": "off",
    "empresa": "off",
    "ccost": "off",
    "cargo": "off",
    "salario": "off",
    "tipo_salario": "off",
    "formapago": "off",
    "pago_auxilio": "off",
    "quincena_auxilio": "off",
    "tipo_parametro": "off",
    "immediate_boss": "off",
    "aprobar_sol_empleado": "off",
    "prima_minimo": "off",
    "metodo_pago": "off",
    "operador_pila": "off",
    "banco": "off",
    "tipocuenta": "off",
    "ncuenta": "off",
    "eps": "off",
    "fechaeps": "off",
    "arl": "off",
    "fechaarl": "off",
    "fpen": "off",
    "fechapen": "off",
    "fondocesan": "off",
    "fechafondocesa": "off",
    "caja": "off",
    "fechacaja": "off",
    "act_decreto_2090": "off",
    "riesgo": "off",
    "pratica_deporte": "off",
    "cual_deporte": "off",
    "alergico": "off",
    "nombre_alergia": "off",
    "personas_acargo": "off",
    "num_hijos": "off",
    "fexpcarnet": "off",
    "nrocarnet": "off",
    "fvencecarnet": "off",
    "motivoret": "off",
    "codvendedor": "off",
    "observacion": "off",
    "firma_digital": "off",
    "cap": "off",
    "contract": "off",
    "vacas": "off",
    "nov_fija": "off",
    "resultado_exam": "off"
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
    if ("foto" == sIndex)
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
    if ("presentacion" == sIndex)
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
    if ("activo" == sIndex)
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
    if ("identificatipo" == sIndex)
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
    if ("id_empleado" == sIndex)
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
    if ("digito_verificacion" == sIndex)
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
    if ("invisible_en_identificacion" == sIndex)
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
    if ("departamento_expedicion_identificacion" == sIndex)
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
    if ("ciudad_expedicion_identificacion" == sIndex)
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
    if ("primer_nombre" == sIndex)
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
    if ("segundo_nombre" == sIndex)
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
    if ("primer_apellido" == sIndex)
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
    if ("segundo_apellido" == sIndex)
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
    if ("sexo" == sIndex)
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
    if ("estadociv" == sIndex)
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
    if ("pais" == sIndex)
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
    if ("departamento" == sIndex)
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
    if ("municipio" == sIndex)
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
    if ("direccion" == sIndex)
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
    if ("mail" == sIndex)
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
    if ("telefono" == sIndex)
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
    if ("celular" == sIndex)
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
    if ("nom_contacto" == sIndex)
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
    if ("tel_contacto" == sIndex)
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
    if ("fnacimiento" == sIndex)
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
    if ("lugarnac" == sIndex)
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
    if ("estrato" == sIndex)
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
    if ("tipo_sangre" == sIndex)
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
    if ("rh" == sIndex)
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
    if ("escolaridad" == sIndex)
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
    if ("casa_propia" == sIndex)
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
    if ("profesion" == sIndex)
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
    if ("fecha_ing" == sIndex)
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
    if ("fechafin" == sIndex)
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
    if ("tipocont" == sIndex)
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
    if ("tipo_tra_minsalud" == sIndex)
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
    if ("subtipo_minsalud" == sIndex)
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
    if ("termino_contrato" == sIndex)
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
    if ("empresa" == sIndex)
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
    if ("ccost" == sIndex)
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
    if ("cargo" == sIndex)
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
    if ("salario" == sIndex)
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
    if ("tipo_salario" == sIndex)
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
    if ("formapago" == sIndex)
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
    if ("pago_auxilio" == sIndex)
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
    if ("quincena_auxilio" == sIndex)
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
    if ("tipo_parametro" == sIndex)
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
    if ("immediate_boss" == sIndex)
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
    if ("aprobar_sol_empleado" == sIndex)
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
    if ("prima_minimo" == sIndex)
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
    if ("metodo_pago" == sIndex)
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
    if ("operador_pila" == sIndex)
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
    if ("banco" == sIndex)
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
    if ("tipocuenta" == sIndex)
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
    if ("ncuenta" == sIndex)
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
    if ("eps" == sIndex)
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
    if ("fechaeps" == sIndex)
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
    if ("arl" == sIndex)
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
    if ("fechaarl" == sIndex)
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
    if ("fpen" == sIndex)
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
    if ("fechapen" == sIndex)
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
    if ("fondocesan" == sIndex)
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
    if ("fechafondocesa" == sIndex)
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
    if ("caja" == sIndex)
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
    if ("fechacaja" == sIndex)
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
    if ("act_decreto_2090" == sIndex)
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
    if ("riesgo" == sIndex)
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
    if ("pratica_deporte" == sIndex)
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
    if ("cual_deporte" == sIndex)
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
    if ("alergico" == sIndex)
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
    if ("nombre_alergia" == sIndex)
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
    if ("personas_acargo" == sIndex)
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
    if ("num_hijos" == sIndex)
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
    if ("fexpcarnet" == sIndex)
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
    if ("nrocarnet" == sIndex)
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
    if ("fvencecarnet" == sIndex)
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
    if ("motivoret" == sIndex)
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
    if ("codvendedor" == sIndex)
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
    if ("firma_digital" == sIndex)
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
    if ("cap" == sIndex)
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
    if ("contract" == sIndex)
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
    if ("vacas" == sIndex)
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
    if ("nov_fija" == sIndex)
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
    if ("resultado_exam" == sIndex)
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

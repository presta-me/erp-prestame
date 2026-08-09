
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
        if ("geral_gs_form_examen_fisico_mob" == sTestField)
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
        sc_hide_gs_form_examen_fisico_mob_form();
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

  // ---------- Validate sv_presion_sistolica
  function do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica()
  {
    var nomeCampo_sv_presion_sistolica = "sv_presion_sistolica";
    var var_sv_presion_sistolica = scAjaxGetFieldText(nomeCampo_sv_presion_sistolica);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica(var_sv_presion_sistolica, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica

  function do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sv_presion_sistolica";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_sistolica_cb

  // ---------- Validate sv_presion_diastolica
  function do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica()
  {
    var nomeCampo_sv_presion_diastolica = "sv_presion_diastolica";
    var var_sv_presion_diastolica = scAjaxGetFieldText(nomeCampo_sv_presion_diastolica);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica(var_sv_presion_diastolica, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica

  function do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sv_presion_diastolica";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_presion_diastolica_cb

  // ---------- Validate sv_frec_respiratoria
  function do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria()
  {
    var nomeCampo_sv_frec_respiratoria = "sv_frec_respiratoria";
    var var_sv_frec_respiratoria = scAjaxGetFieldText(nomeCampo_sv_frec_respiratoria);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria(var_sv_frec_respiratoria, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria

  function do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sv_frec_respiratoria";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_respiratoria_cb

  // ---------- Validate sv_frec_cardiaca
  function do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca()
  {
    var nomeCampo_sv_frec_cardiaca = "sv_frec_cardiaca";
    var var_sv_frec_cardiaca = scAjaxGetFieldText(nomeCampo_sv_frec_cardiaca);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca(var_sv_frec_cardiaca, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca

  function do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sv_frec_cardiaca";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_frec_cardiaca_cb

  // ---------- Validate sv_temperatura
  function do_ajax_gs_form_examen_fisico_mob_validate_sv_temperatura()
  {
    var nomeCampo_sv_temperatura = "sv_temperatura";
    var var_sv_temperatura = scAjaxGetFieldText(nomeCampo_sv_temperatura);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_sv_temperatura(var_sv_temperatura, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_sv_temperatura_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_temperatura

  function do_ajax_gs_form_examen_fisico_mob_validate_sv_temperatura_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "sv_temperatura";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_sv_temperatura_cb

  // ---------- Validate id_examenfisico
  function do_ajax_gs_form_examen_fisico_mob_validate_id_examenfisico()
  {
    var nomeCampo_id_examenfisico = "id_examenfisico";
    var var_id_examenfisico = scAjaxGetFieldHidden(nomeCampo_id_examenfisico);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_id_examenfisico(var_id_examenfisico, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_id_examenfisico_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_id_examenfisico

  function do_ajax_gs_form_examen_fisico_mob_validate_id_examenfisico_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "id_examenfisico";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_id_examenfisico_cb

  // ---------- Validate typ_peso
  function do_ajax_gs_form_examen_fisico_mob_validate_typ_peso()
  {
    var nomeCampo_typ_peso = "typ_peso";
    var var_typ_peso = scAjaxGetFieldText(nomeCampo_typ_peso);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_typ_peso(var_typ_peso, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_typ_peso_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_peso

  function do_ajax_gs_form_examen_fisico_mob_validate_typ_peso_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "typ_peso";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_peso_cb

  // ---------- Validate typ_talla
  function do_ajax_gs_form_examen_fisico_mob_validate_typ_talla()
  {
    var nomeCampo_typ_talla = "typ_talla";
    var var_typ_talla = scAjaxGetFieldText(nomeCampo_typ_talla);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_typ_talla(var_typ_talla, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_typ_talla_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_talla

  function do_ajax_gs_form_examen_fisico_mob_validate_typ_talla_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "typ_talla";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_talla_cb

  // ---------- Validate typ_imc
  function do_ajax_gs_form_examen_fisico_mob_validate_typ_imc()
  {
    var nomeCampo_typ_imc = "typ_imc";
    var var_typ_imc = scAjaxGetFieldText(nomeCampo_typ_imc);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_typ_imc(var_typ_imc, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_typ_imc_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_imc

  function do_ajax_gs_form_examen_fisico_mob_validate_typ_imc_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "typ_imc";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_imc_cb

  // ---------- Validate typ_perimetro_abdominal
  function do_ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal()
  {
    var nomeCampo_typ_perimetro_abdominal = "typ_perimetro_abdominal";
    var var_typ_perimetro_abdominal = scAjaxGetFieldText(nomeCampo_typ_perimetro_abdominal);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal(var_typ_perimetro_abdominal, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal

  function do_ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "typ_perimetro_abdominal";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_perimetro_abdominal_cb

  // ---------- Validate typ_interpretacion
  function do_ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion()
  {
    var nomeCampo_typ_interpretacion = "typ_interpretacion";
    var var_typ_interpretacion = scAjaxGetFieldText(nomeCampo_typ_interpretacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion(var_typ_interpretacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion

  function do_ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "typ_interpretacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_interpretacion_cb

  // ---------- Validate typ_lateralidad_dominante
  function do_ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante()
  {
    var nomeCampo_typ_lateralidad_dominante = "typ_lateralidad_dominante";
    var var_typ_lateralidad_dominante = scAjaxGetFieldRadio(nomeCampo_typ_lateralidad_dominante);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante(var_typ_lateralidad_dominante, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante

  function do_ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "typ_lateralidad_dominante";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_typ_lateralidad_dominante_cb

  // ---------- Validate cabeza_cuero_cabelludo
  function do_ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo()
  {
    var nomeCampo_cabeza_cuero_cabelludo = "cabeza_cuero_cabelludo";
    var var_cabeza_cuero_cabelludo = scAjaxGetFieldText(nomeCampo_cabeza_cuero_cabelludo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo(var_cabeza_cuero_cabelludo, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo

  function do_ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cabeza_cuero_cabelludo";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cabeza_cuero_cabelludo_cb

  // ---------- Validate cabeza_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_cabeza_otro()
  {
    var nomeCampo_cabeza_otro = "cabeza_otro";
    var var_cabeza_otro = scAjaxGetFieldText(nomeCampo_cabeza_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cabeza_otro(var_cabeza_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cabeza_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cabeza_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_cabeza_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cabeza_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cabeza_otro_cb

  // ---------- Validate ojos_escleras
  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_escleras()
  {
    var nomeCampo_ojos_escleras = "ojos_escleras";
    var var_ojos_escleras = scAjaxGetFieldText(nomeCampo_ojos_escleras);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_ojos_escleras(var_ojos_escleras, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_ojos_escleras_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_escleras

  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_escleras_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ojos_escleras";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_escleras_cb

  // ---------- Validate ojos_estrabismo
  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo()
  {
    var nomeCampo_ojos_estrabismo = "ojos_estrabismo";
    var var_ojos_estrabismo = scAjaxGetFieldText(nomeCampo_ojos_estrabismo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo(var_ojos_estrabismo, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo

  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ojos_estrabismo";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_estrabismo_cb

  // ---------- Validate ojos_hiperemia
  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia()
  {
    var nomeCampo_ojos_hiperemia = "ojos_hiperemia";
    var var_ojos_hiperemia = scAjaxGetFieldText(nomeCampo_ojos_hiperemia);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia(var_ojos_hiperemia, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia

  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ojos_hiperemia";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_hiperemia_cb

  // ---------- Validate ojos_pupilas
  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas()
  {
    var nomeCampo_ojos_pupilas = "ojos_pupilas";
    var var_ojos_pupilas = scAjaxGetFieldText(nomeCampo_ojos_pupilas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas(var_ojos_pupilas, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas

  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ojos_pupilas";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_pupilas_cb

  // ---------- Validate ojos_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_otro()
  {
    var nomeCampo_ojos_otro = "ojos_otro";
    var var_ojos_otro = scAjaxGetFieldText(nomeCampo_ojos_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_ojos_otro(var_ojos_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_ojos_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_ojos_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "ojos_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_ojos_otro_cb

  // ---------- Validate oidos_exam_externo
  function do_ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo()
  {
    var nomeCampo_oidos_exam_externo = "oidos_exam_externo";
    var var_oidos_exam_externo = scAjaxGetFieldText(nomeCampo_oidos_exam_externo);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo(var_oidos_exam_externo, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo

  function do_ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "oidos_exam_externo";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_oidos_exam_externo_cb

  // ---------- Validate oidos_timpanos
  function do_ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos()
  {
    var nomeCampo_oidos_timpanos = "oidos_timpanos";
    var var_oidos_timpanos = scAjaxGetFieldText(nomeCampo_oidos_timpanos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos(var_oidos_timpanos, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos

  function do_ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "oidos_timpanos";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_oidos_timpanos_cb

  // ---------- Validate oidos_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_oidos_otro()
  {
    var nomeCampo_oidos_otro = "oidos_otro";
    var var_oidos_otro = scAjaxGetFieldText(nomeCampo_oidos_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_oidos_otro(var_oidos_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_oidos_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_oidos_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_oidos_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "oidos_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_oidos_otro_cb

  // ---------- Validate nariz_tabique
  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_tabique()
  {
    var nomeCampo_nariz_tabique = "nariz_tabique";
    var var_nariz_tabique = scAjaxGetFieldText(nomeCampo_nariz_tabique);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_nariz_tabique(var_nariz_tabique, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_nariz_tabique_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_tabique

  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_tabique_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nariz_tabique";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_tabique_cb

  // ---------- Validate nariz_rinorrea
  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea()
  {
    var nomeCampo_nariz_rinorrea = "nariz_rinorrea";
    var var_nariz_rinorrea = scAjaxGetFieldText(nomeCampo_nariz_rinorrea);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea(var_nariz_rinorrea, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea

  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nariz_rinorrea";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_rinorrea_cb

  // ---------- Validate nariz_sangrado
  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado()
  {
    var nomeCampo_nariz_sangrado = "nariz_sangrado";
    var var_nariz_sangrado = scAjaxGetFieldText(nomeCampo_nariz_sangrado);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado(var_nariz_sangrado, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado

  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nariz_sangrado";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_sangrado_cb

  // ---------- Validate nariz_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_otro()
  {
    var nomeCampo_nariz_otro = "nariz_otro";
    var var_nariz_otro = scAjaxGetFieldText(nomeCampo_nariz_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_nariz_otro(var_nariz_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_nariz_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_nariz_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "nariz_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_nariz_otro_cb

  // ---------- Validate boca_mucosa_oral
  function do_ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral()
  {
    var nomeCampo_boca_mucosa_oral = "boca_mucosa_oral";
    var var_boca_mucosa_oral = scAjaxGetFieldText(nomeCampo_boca_mucosa_oral);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral(var_boca_mucosa_oral, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral

  function do_ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "boca_mucosa_oral";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_boca_mucosa_oral_cb

  // ---------- Validate boca_dentadura
  function do_ajax_gs_form_examen_fisico_mob_validate_boca_dentadura()
  {
    var nomeCampo_boca_dentadura = "boca_dentadura";
    var var_boca_dentadura = scAjaxGetFieldText(nomeCampo_boca_dentadura);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_boca_dentadura(var_boca_dentadura, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_boca_dentadura_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_boca_dentadura

  function do_ajax_gs_form_examen_fisico_mob_validate_boca_dentadura_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "boca_dentadura";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_boca_dentadura_cb

  // ---------- Validate boca_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_boca_otro()
  {
    var nomeCampo_boca_otro = "boca_otro";
    var var_boca_otro = scAjaxGetFieldText(nomeCampo_boca_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_boca_otro(var_boca_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_boca_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_boca_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_boca_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "boca_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_boca_otro_cb

  // ---------- Validate cuello_movilidad
  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad()
  {
    var nomeCampo_cuello_movilidad = "cuello_movilidad";
    var var_cuello_movilidad = scAjaxGetFieldText(nomeCampo_cuello_movilidad);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad(var_cuello_movilidad, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad

  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cuello_movilidad";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_movilidad_cb

  // ---------- Validate cuello_masas
  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_masas()
  {
    var nomeCampo_cuello_masas = "cuello_masas";
    var var_cuello_masas = scAjaxGetFieldText(nomeCampo_cuello_masas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cuello_masas(var_cuello_masas, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cuello_masas_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_masas

  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_masas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cuello_masas";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_masas_cb

  // ---------- Validate cuello_adenopatias
  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias()
  {
    var nomeCampo_cuello_adenopatias = "cuello_adenopatias";
    var var_cuello_adenopatias = scAjaxGetFieldText(nomeCampo_cuello_adenopatias);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias(var_cuello_adenopatias, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias

  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cuello_adenopatias";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_adenopatias_cb

  // ---------- Validate cuello_ing_yugular
  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular()
  {
    var nomeCampo_cuello_ing_yugular = "cuello_ing_yugular";
    var var_cuello_ing_yugular = scAjaxGetFieldText(nomeCampo_cuello_ing_yugular);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular(var_cuello_ing_yugular, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular

  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cuello_ing_yugular";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_ing_yugular_cb

  // ---------- Validate cuello_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_otro()
  {
    var nomeCampo_cuello_otro = "cuello_otro";
    var var_cuello_otro = scAjaxGetFieldText(nomeCampo_cuello_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cuello_otro(var_cuello_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cuello_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_cuello_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cuello_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cuello_otro_cb

  // ---------- Validate torax_expansion
  function do_ajax_gs_form_examen_fisico_mob_validate_torax_expansion()
  {
    var nomeCampo_torax_expansion = "torax_expansion";
    var var_torax_expansion = scAjaxGetFieldText(nomeCampo_torax_expansion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_torax_expansion(var_torax_expansion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_torax_expansion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_expansion

  function do_ajax_gs_form_examen_fisico_mob_validate_torax_expansion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "torax_expansion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_expansion_cb

  // ---------- Validate torax_ganglios
  function do_ajax_gs_form_examen_fisico_mob_validate_torax_ganglios()
  {
    var nomeCampo_torax_ganglios = "torax_ganglios";
    var var_torax_ganglios = scAjaxGetFieldText(nomeCampo_torax_ganglios);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_torax_ganglios(var_torax_ganglios, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_torax_ganglios_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_ganglios

  function do_ajax_gs_form_examen_fisico_mob_validate_torax_ganglios_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "torax_ganglios";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_ganglios_cb

  // ---------- Validate torax_mamas
  function do_ajax_gs_form_examen_fisico_mob_validate_torax_mamas()
  {
    var nomeCampo_torax_mamas = "torax_mamas";
    var var_torax_mamas = scAjaxGetFieldText(nomeCampo_torax_mamas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_torax_mamas(var_torax_mamas, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_torax_mamas_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_mamas

  function do_ajax_gs_form_examen_fisico_mob_validate_torax_mamas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "torax_mamas";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_mamas_cb

  // ---------- Validate torax_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_torax_otro()
  {
    var nomeCampo_torax_otro = "torax_otro";
    var var_torax_otro = scAjaxGetFieldText(nomeCampo_torax_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_torax_otro(var_torax_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_torax_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_torax_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "torax_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_torax_otro_cb

  // ---------- Validate cardio_ruidos
  function do_ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos()
  {
    var nomeCampo_cardio_ruidos = "cardio_ruidos";
    var var_cardio_ruidos = scAjaxGetFieldText(nomeCampo_cardio_ruidos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos(var_cardio_ruidos, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos

  function do_ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cardio_ruidos";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cardio_ruidos_cb

  // ---------- Validate cardio_auscultacion
  function do_ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion()
  {
    var nomeCampo_cardio_auscultacion = "cardio_auscultacion";
    var var_cardio_auscultacion = scAjaxGetFieldText(nomeCampo_cardio_auscultacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion(var_cardio_auscultacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion

  function do_ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cardio_auscultacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cardio_auscultacion_cb

  // ---------- Validate cardio_otros
  function do_ajax_gs_form_examen_fisico_mob_validate_cardio_otros()
  {
    var nomeCampo_cardio_otros = "cardio_otros";
    var var_cardio_otros = scAjaxGetFieldText(nomeCampo_cardio_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_cardio_otros(var_cardio_otros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_cardio_otros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_cardio_otros

  function do_ajax_gs_form_examen_fisico_mob_validate_cardio_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "cardio_otros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_cardio_otros_cb

  // ---------- Validate abdomen_inspeccion
  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion()
  {
    var nomeCampo_abdomen_inspeccion = "abdomen_inspeccion";
    var var_abdomen_inspeccion = scAjaxGetFieldText(nomeCampo_abdomen_inspeccion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion(var_abdomen_inspeccion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion

  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "abdomen_inspeccion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_inspeccion_cb

  // ---------- Validate abdomen_palpacion
  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion()
  {
    var nomeCampo_abdomen_palpacion = "abdomen_palpacion";
    var var_abdomen_palpacion = scAjaxGetFieldText(nomeCampo_abdomen_palpacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion(var_abdomen_palpacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion

  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "abdomen_palpacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_palpacion_cb

  // ---------- Validate abdomen_auscultacion
  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion()
  {
    var nomeCampo_abdomen_auscultacion = "abdomen_auscultacion";
    var var_abdomen_auscultacion = scAjaxGetFieldText(nomeCampo_abdomen_auscultacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion(var_abdomen_auscultacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion

  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "abdomen_auscultacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_auscultacion_cb

  // ---------- Validate abdomen_otros
  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_otros()
  {
    var nomeCampo_abdomen_otros = "abdomen_otros";
    var var_abdomen_otros = scAjaxGetFieldText(nomeCampo_abdomen_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_abdomen_otros(var_abdomen_otros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_abdomen_otros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_otros

  function do_ajax_gs_form_examen_fisico_mob_validate_abdomen_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "abdomen_otros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_abdomen_otros_cb

  // ---------- Validate genitales_externos
  function do_ajax_gs_form_examen_fisico_mob_validate_genitales_externos()
  {
    var nomeCampo_genitales_externos = "genitales_externos";
    var var_genitales_externos = scAjaxGetFieldText(nomeCampo_genitales_externos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_genitales_externos(var_genitales_externos, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_genitales_externos_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_genitales_externos

  function do_ajax_gs_form_examen_fisico_mob_validate_genitales_externos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "genitales_externos";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_genitales_externos_cb

  // ---------- Validate genitales_tacto
  function do_ajax_gs_form_examen_fisico_mob_validate_genitales_tacto()
  {
    var nomeCampo_genitales_tacto = "genitales_tacto";
    var var_genitales_tacto = scAjaxGetFieldText(nomeCampo_genitales_tacto);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_genitales_tacto(var_genitales_tacto, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_genitales_tacto_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_genitales_tacto

  function do_ajax_gs_form_examen_fisico_mob_validate_genitales_tacto_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "genitales_tacto";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_genitales_tacto_cb

  // ---------- Validate genitales_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_genitales_otro()
  {
    var nomeCampo_genitales_otro = "genitales_otro";
    var var_genitales_otro = scAjaxGetFieldText(nomeCampo_genitales_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_genitales_otro(var_genitales_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_genitales_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_genitales_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_genitales_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "genitales_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_genitales_otro_cb

  // ---------- Validate osteomus_articulaciones
  function do_ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones()
  {
    var nomeCampo_osteomus_articulaciones = "osteomus_articulaciones";
    var var_osteomus_articulaciones = scAjaxGetFieldText(nomeCampo_osteomus_articulaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones(var_osteomus_articulaciones, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones

  function do_ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "osteomus_articulaciones";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_osteomus_articulaciones_cb

  // ---------- Validate osteomus_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_osteomus_otro()
  {
    var nomeCampo_osteomus_otro = "osteomus_otro";
    var var_osteomus_otro = scAjaxGetFieldText(nomeCampo_osteomus_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_osteomus_otro(var_osteomus_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_osteomus_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_osteomus_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_osteomus_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "osteomus_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_osteomus_otro_cb

  // ---------- Validate piel_faneras
  function do_ajax_gs_form_examen_fisico_mob_validate_piel_faneras()
  {
    var nomeCampo_piel_faneras = "piel_faneras";
    var var_piel_faneras = scAjaxGetFieldText(nomeCampo_piel_faneras);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_piel_faneras(var_piel_faneras, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_piel_faneras_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_piel_faneras

  function do_ajax_gs_form_examen_fisico_mob_validate_piel_faneras_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "piel_faneras";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_piel_faneras_cb

  // ---------- Validate piel_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_piel_otro()
  {
    var nomeCampo_piel_otro = "piel_otro";
    var var_piel_otro = scAjaxGetFieldText(nomeCampo_piel_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_piel_otro(var_piel_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_piel_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_piel_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_piel_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "piel_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_piel_otro_cb

  // ---------- Validate neuro_fuerza
  function do_ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza()
  {
    var nomeCampo_neuro_fuerza = "neuro_fuerza";
    var var_neuro_fuerza = scAjaxGetFieldText(nomeCampo_neuro_fuerza);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza(var_neuro_fuerza, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza

  function do_ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "neuro_fuerza";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_neuro_fuerza_cb

  // ---------- Validate neuro_sensibilidad
  function do_ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad()
  {
    var nomeCampo_neuro_sensibilidad = "neuro_sensibilidad";
    var var_neuro_sensibilidad = scAjaxGetFieldText(nomeCampo_neuro_sensibilidad);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad(var_neuro_sensibilidad, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad

  function do_ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "neuro_sensibilidad";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_neuro_sensibilidad_cb

  // ---------- Validate neuro_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_neuro_otro()
  {
    var nomeCampo_neuro_otro = "neuro_otro";
    var var_neuro_otro = scAjaxGetFieldText(nomeCampo_neuro_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_neuro_otro(var_neuro_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_neuro_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_neuro_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_neuro_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "neuro_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_neuro_otro_cb

  // ---------- Validate extrem_inspeccion
  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion()
  {
    var nomeCampo_extrem_inspeccion = "extrem_inspeccion";
    var var_extrem_inspeccion = scAjaxGetFieldText(nomeCampo_extrem_inspeccion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion(var_extrem_inspeccion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion

  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "extrem_inspeccion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_inspeccion_cb

  // ---------- Validate extrem_deformidad
  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad()
  {
    var nomeCampo_extrem_deformidad = "extrem_deformidad";
    var var_extrem_deformidad = scAjaxGetFieldText(nomeCampo_extrem_deformidad);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad(var_extrem_deformidad, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad

  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "extrem_deformidad";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_deformidad_cb

  // ---------- Validate extrem_edemas
  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_edemas()
  {
    var nomeCampo_extrem_edemas = "extrem_edemas";
    var var_extrem_edemas = scAjaxGetFieldText(nomeCampo_extrem_edemas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_extrem_edemas(var_extrem_edemas, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_extrem_edemas_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_edemas

  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_edemas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "extrem_edemas";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_edemas_cb

  // ---------- Validate extrem_otros
  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_otros()
  {
    var nomeCampo_extrem_otros = "extrem_otros";
    var var_extrem_otros = scAjaxGetFieldText(nomeCampo_extrem_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_extrem_otros(var_extrem_otros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_extrem_otros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_otros

  function do_ajax_gs_form_examen_fisico_mob_validate_extrem_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "extrem_otros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_extrem_otros_cb

  // ---------- Validate otros_hallazgos
  function do_ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos()
  {
    var nomeCampo_otros_hallazgos = "otros_hallazgos";
    var var_otros_hallazgos = scAjaxGetFieldText(nomeCampo_otros_hallazgos);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos(var_otros_hallazgos, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos

  function do_ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "otros_hallazgos";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_otros_hallazgos_cb

  // ---------- Validate consulta
  function do_ajax_gs_form_examen_fisico_mob_validate_consulta()
  {
    var nomeCampo_consulta = "consulta";
    var var_consulta = scAjaxGetFieldText(nomeCampo_consulta);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_consulta(var_consulta, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_consulta_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_consulta

  function do_ajax_gs_form_examen_fisico_mob_validate_consulta_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "consulta";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_consulta_cb

  // ---------- Validate control
  function do_ajax_gs_form_examen_fisico_mob_validate_control()
  {
    var nomeCampo_control = "control";
    var var_control = scAjaxGetFieldText(nomeCampo_control);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_control(var_control, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_control_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_control

  function do_ajax_gs_form_examen_fisico_mob_validate_control_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "control";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_control_cb

  // ---------- Validate alturas_romberg
  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_romberg()
  {
    var nomeCampo_alturas_romberg = "alturas_romberg";
    var var_alturas_romberg = scAjaxGetFieldRadio(nomeCampo_alturas_romberg);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_alturas_romberg(var_alturas_romberg, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_alturas_romberg_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_romberg

  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_romberg_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "alturas_romberg";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_romberg_cb

  // ---------- Validate alturas_dedonariz
  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz()
  {
    var nomeCampo_alturas_dedonariz = "alturas_dedonariz";
    var var_alturas_dedonariz = scAjaxGetFieldRadio(nomeCampo_alturas_dedonariz);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz(var_alturas_dedonariz, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz

  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "alturas_dedonariz";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_dedonariz_cb

  // ---------- Validate alturas_marchaciegas
  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas()
  {
    var nomeCampo_alturas_marchaciegas = "alturas_marchaciegas";
    var var_alturas_marchaciegas = scAjaxGetFieldRadio(nomeCampo_alturas_marchaciegas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas(var_alturas_marchaciegas, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas

  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "alturas_marchaciegas";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_marchaciegas_cb

  // ---------- Validate alturas_escalones
  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_escalones()
  {
    var nomeCampo_alturas_escalones = "alturas_escalones";
    var var_alturas_escalones = scAjaxGetFieldRadio(nomeCampo_alturas_escalones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_alturas_escalones(var_alturas_escalones, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_alturas_escalones_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_escalones

  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_escalones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "alturas_escalones";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_escalones_cb

  // ---------- Validate alturas_observaciones
  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones()
  {
    var nomeCampo_alturas_observaciones = "alturas_observaciones";
    var var_alturas_observaciones = scAjaxGetFieldText(nomeCampo_alturas_observaciones);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones(var_alturas_observaciones, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones

  function do_ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "alturas_observaciones";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_alturas_observaciones_cb

  // ---------- Validate postura_simetria_homb
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb()
  {
    var nomeCampo_postura_simetria_homb = "postura_simetria_homb";
    var var_postura_simetria_homb = scAjaxGetFieldText(nomeCampo_postura_simetria_homb);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb(var_postura_simetria_homb, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_simetria_homb";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_homb_cb

  // ---------- Validate postura_simetria_cadera
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera()
  {
    var nomeCampo_postura_simetria_cadera = "postura_simetria_cadera";
    var var_postura_simetria_cadera = scAjaxGetFieldText(nomeCampo_postura_simetria_cadera);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera(var_postura_simetria_cadera, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_simetria_cadera";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_simetria_cadera_cb

  // ---------- Validate postura_abdomen
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_abdomen()
  {
    var nomeCampo_postura_abdomen = "postura_abdomen";
    var var_postura_abdomen = scAjaxGetFieldText(nomeCampo_postura_abdomen);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_abdomen(var_postura_abdomen, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_abdomen_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_abdomen

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_abdomen_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_abdomen";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_abdomen_cb

  // ---------- Validate postura_cabeza
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_cabeza()
  {
    var nomeCampo_postura_cabeza = "postura_cabeza";
    var var_postura_cabeza = scAjaxGetFieldText(nomeCampo_postura_cabeza);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_cabeza(var_postura_cabeza, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_cabeza_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_cabeza

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_cabeza_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_cabeza";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_cabeza_cb

  // ---------- Validate postura_hombros
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_hombros()
  {
    var nomeCampo_postura_hombros = "postura_hombros";
    var var_postura_hombros = scAjaxGetFieldText(nomeCampo_postura_hombros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_hombros(var_postura_hombros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_hombros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_hombros

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_hombros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_hombros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_hombros_cb

  // ---------- Validate postura_miembrosinf
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf()
  {
    var nomeCampo_postura_miembrosinf = "postura_miembrosinf";
    var var_postura_miembrosinf = scAjaxGetFieldText(nomeCampo_postura_miembrosinf);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf(var_postura_miembrosinf, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_miembrosinf";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrosinf_cb

  // ---------- Validate postura_miembrossup
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup()
  {
    var nomeCampo_postura_miembrossup = "postura_miembrossup";
    var var_postura_miembrossup = scAjaxGetFieldText(nomeCampo_postura_miembrossup);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup(var_postura_miembrossup, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_miembrossup";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_miembrossup_cb

  // ---------- Validate postura_pelvis
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_pelvis()
  {
    var nomeCampo_postura_pelvis = "postura_pelvis";
    var var_postura_pelvis = scAjaxGetFieldText(nomeCampo_postura_pelvis);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_pelvis(var_postura_pelvis, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_pelvis_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_pelvis

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_pelvis_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_pelvis";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_pelvis_cb

  // ---------- Validate postura_tronco
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_tronco()
  {
    var nomeCampo_postura_tronco = "postura_tronco";
    var var_postura_tronco = scAjaxGetFieldText(nomeCampo_postura_tronco);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_tronco(var_postura_tronco, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_tronco_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_tronco

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_tronco_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_tronco";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_tronco_cb

  // ---------- Validate postura_otros
  function do_ajax_gs_form_examen_fisico_mob_validate_postura_otros()
  {
    var nomeCampo_postura_otros = "postura_otros";
    var var_postura_otros = scAjaxGetFieldText(nomeCampo_postura_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_postura_otros(var_postura_otros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_postura_otros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_otros

  function do_ajax_gs_form_examen_fisico_mob_validate_postura_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "postura_otros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_postura_otros_cb

  // ---------- Validate arcos_codo_ext_180
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180()
  {
    var nomeCampo_arcos_codo_ext_180 = "arcos_codo_ext_180";
    var var_arcos_codo_ext_180 = scAjaxGetFieldText(nomeCampo_arcos_codo_ext_180);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180(var_arcos_codo_ext_180, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_codo_ext_180";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_ext_180_cb

  // ---------- Validate arcos_codo_flex_145
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145()
  {
    var nomeCampo_arcos_codo_flex_145 = "arcos_codo_flex_145";
    var var_arcos_codo_flex_145 = scAjaxGetFieldText(nomeCampo_arcos_codo_flex_145);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145(var_arcos_codo_flex_145, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_codo_flex_145";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_flex_145_cb

  // ---------- Validate arcos_codo_prona_90
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90()
  {
    var nomeCampo_arcos_codo_prona_90 = "arcos_codo_prona_90";
    var var_arcos_codo_prona_90 = scAjaxGetFieldText(nomeCampo_arcos_codo_prona_90);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90(var_arcos_codo_prona_90, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_codo_prona_90";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_prona_90_cb

  // ---------- Validate arcos_codo_supina_90
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90()
  {
    var nomeCampo_arcos_codo_supina_90 = "arcos_codo_supina_90";
    var var_arcos_codo_supina_90 = scAjaxGetFieldText(nomeCampo_arcos_codo_supina_90);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90(var_arcos_codo_supina_90, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_codo_supina_90";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_codo_supina_90_cb

  // ---------- Validate arcos_cuello_cervical_ext30
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30()
  {
    var nomeCampo_arcos_cuello_cervical_ext30 = "arcos_cuello_cervical_ext30";
    var var_arcos_cuello_cervical_ext30 = scAjaxGetFieldText(nomeCampo_arcos_cuello_cervical_ext30);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30(var_arcos_cuello_cervical_ext30, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_cuello_cervical_ext30";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_ext30_cb

  // ---------- Validate arcos_cuello_cervical_inc30
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30()
  {
    var nomeCampo_arcos_cuello_cervical_inc30 = "arcos_cuello_cervical_inc30";
    var var_arcos_cuello_cervical_inc30 = scAjaxGetFieldText(nomeCampo_arcos_cuello_cervical_inc30);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30(var_arcos_cuello_cervical_inc30, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_cuello_cervical_inc30";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_inc30_cb

  // ---------- Validate arcos_cuello_cervical_rot30
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30()
  {
    var nomeCampo_arcos_cuello_cervical_rot30 = "arcos_cuello_cervical_rot30";
    var var_arcos_cuello_cervical_rot30 = scAjaxGetFieldText(nomeCampo_arcos_cuello_cervical_rot30);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30(var_arcos_cuello_cervical_rot30, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_cuello_cervical_rot30";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_cuello_cervical_rot30_cb

  // ---------- Validate arcos_dedos_mano_abduc_20
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20()
  {
    var nomeCampo_arcos_dedos_mano_abduc_20 = "arcos_dedos_mano_abduc_20";
    var var_arcos_dedos_mano_abduc_20 = scAjaxGetFieldText(nomeCampo_arcos_dedos_mano_abduc_20);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20(var_arcos_dedos_mano_abduc_20, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_dedos_mano_abduc_20";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_abduc_20_cb

  // ---------- Validate arcos_dedos_mano_ext40
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40()
  {
    var nomeCampo_arcos_dedos_mano_ext40 = "arcos_dedos_mano_ext40";
    var var_arcos_dedos_mano_ext40 = scAjaxGetFieldText(nomeCampo_arcos_dedos_mano_ext40);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40(var_arcos_dedos_mano_ext40, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_dedos_mano_ext40";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_ext40_cb

  // ---------- Validate arcos_dedos_mano_flex90
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90()
  {
    var nomeCampo_arcos_dedos_mano_flex90 = "arcos_dedos_mano_flex90";
    var var_arcos_dedos_mano_flex90 = scAjaxGetFieldText(nomeCampo_arcos_dedos_mano_flex90);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90(var_arcos_dedos_mano_flex90, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_dedos_mano_flex90";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_dedos_mano_flex90_cb

  // ---------- Validate arcos_hombro_abdu_180
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180()
  {
    var nomeCampo_arcos_hombro_abdu_180 = "arcos_hombro_abdu_180";
    var var_arcos_hombro_abdu_180 = scAjaxGetFieldText(nomeCampo_arcos_hombro_abdu_180);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180(var_arcos_hombro_abdu_180, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_abdu_180";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_180_cb

  // ---------- Validate arcos_hombro_abdu_3045
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045()
  {
    var nomeCampo_arcos_hombro_abdu_3045 = "arcos_hombro_abdu_3045";
    var var_arcos_hombro_abdu_3045 = scAjaxGetFieldText(nomeCampo_arcos_hombro_abdu_3045);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045(var_arcos_hombro_abdu_3045, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_abdu_3045";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_abdu_3045_cb

  // ---------- Validate arcos_hombro_circundiccion360
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360()
  {
    var nomeCampo_arcos_hombro_circundiccion360 = "arcos_hombro_circundiccion360";
    var var_arcos_hombro_circundiccion360 = scAjaxGetFieldText(nomeCampo_arcos_hombro_circundiccion360);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360(var_arcos_hombro_circundiccion360, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_circundiccion360";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_circundiccion360_cb

  // ---------- Validate arcos_hombro_ext30
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30()
  {
    var nomeCampo_arcos_hombro_ext30 = "arcos_hombro_ext30";
    var var_arcos_hombro_ext30 = scAjaxGetFieldText(nomeCampo_arcos_hombro_ext30);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30(var_arcos_hombro_ext30, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_ext30";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_ext30_cb

  // ---------- Validate arcos_hombro_flex180
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180()
  {
    var nomeCampo_arcos_hombro_flex180 = "arcos_hombro_flex180";
    var var_arcos_hombro_flex180 = scAjaxGetFieldText(nomeCampo_arcos_hombro_flex180);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180(var_arcos_hombro_flex180, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_flex180";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_flex180_cb

  // ---------- Validate arcos_hombro_rota_ext90
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90()
  {
    var nomeCampo_arcos_hombro_rota_ext90 = "arcos_hombro_rota_ext90";
    var var_arcos_hombro_rota_ext90 = scAjaxGetFieldText(nomeCampo_arcos_hombro_rota_ext90);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90(var_arcos_hombro_rota_ext90, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_rota_ext90";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_ext90_cb

  // ---------- Validate arcos_hombro_rota_int90
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90()
  {
    var nomeCampo_arcos_hombro_rota_int90 = "arcos_hombro_rota_int90";
    var var_arcos_hombro_rota_int90 = scAjaxGetFieldText(nomeCampo_arcos_hombro_rota_int90);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90(var_arcos_hombro_rota_int90, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_hombro_rota_int90";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_hombro_rota_int90_cb

  // ---------- Validate arcos_muneca_desv_ext45
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45()
  {
    var nomeCampo_arcos_muneca_desv_ext45 = "arcos_muneca_desv_ext45";
    var var_arcos_muneca_desv_ext45 = scAjaxGetFieldText(nomeCampo_arcos_muneca_desv_ext45);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45(var_arcos_muneca_desv_ext45, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_muneca_desv_ext45";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_ext45_cb

  // ---------- Validate arcos_muneca_desv_int15
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15()
  {
    var nomeCampo_arcos_muneca_desv_int15 = "arcos_muneca_desv_int15";
    var var_arcos_muneca_desv_int15 = scAjaxGetFieldText(nomeCampo_arcos_muneca_desv_int15);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15(var_arcos_muneca_desv_int15, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_muneca_desv_int15";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_desv_int15_cb

  // ---------- Validate arcos_muneca_flex_dors_80
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80()
  {
    var nomeCampo_arcos_muneca_flex_dors_80 = "arcos_muneca_flex_dors_80";
    var var_arcos_muneca_flex_dors_80 = scAjaxGetFieldText(nomeCampo_arcos_muneca_flex_dors_80);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80(var_arcos_muneca_flex_dors_80, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_muneca_flex_dors_80";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_dors_80_cb

  // ---------- Validate arcos_muneca_flex_pal_85
  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85()
  {
    var nomeCampo_arcos_muneca_flex_pal_85 = "arcos_muneca_flex_pal_85";
    var var_arcos_muneca_flex_pal_85 = scAjaxGetFieldText(nomeCampo_arcos_muneca_flex_pal_85);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85(var_arcos_muneca_flex_pal_85, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85

  function do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "arcos_muneca_flex_pal_85";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_arcos_muneca_flex_pal_85_cb

  // ---------- Validate miemsup_finkel_d
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d()
  {
    var nomeCampo_miemsup_finkel_d = "miemsup_finkel_d";
    var var_miemsup_finkel_d = scAjaxGetFieldText(nomeCampo_miemsup_finkel_d);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d(var_miemsup_finkel_d, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_finkel_d";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_d_cb

  // ---------- Validate miemsup_finkel_i
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i()
  {
    var nomeCampo_miemsup_finkel_i = "miemsup_finkel_i";
    var var_miemsup_finkel_i = scAjaxGetFieldText(nomeCampo_miemsup_finkel_i);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i(var_miemsup_finkel_i, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_finkel_i";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_finkel_i_cb

  // ---------- Validate miemsup_tinel_d
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d()
  {
    var nomeCampo_miemsup_tinel_d = "miemsup_tinel_d";
    var var_miemsup_tinel_d = scAjaxGetFieldText(nomeCampo_miemsup_tinel_d);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d(var_miemsup_tinel_d, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_tinel_d";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_tinel_d_cb

  // ---------- Validate miemsup__tinel_i
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i()
  {
    var nomeCampo_miemsup__tinel_i = "miemsup__tinel_i";
    var var_miemsup__tinel_i = scAjaxGetFieldText(nomeCampo_miemsup__tinel_i);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i(var_miemsup__tinel_i, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup__tinel_i";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup__tinel_i_cb

  // ---------- Validate miemsup_phalen_d
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d()
  {
    var nomeCampo_miemsup_phalen_d = "miemsup_phalen_d";
    var var_miemsup_phalen_d = scAjaxGetFieldText(nomeCampo_miemsup_phalen_d);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d(var_miemsup_phalen_d, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_phalen_d";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_d_cb

  // ---------- Validate miemsup_phalen_i
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i()
  {
    var nomeCampo_miemsup_phalen_i = "miemsup_phalen_i";
    var var_miemsup_phalen_i = scAjaxGetFieldText(nomeCampo_miemsup_phalen_i);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i(var_miemsup_phalen_i, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_phalen_i";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_phalen_i_cb

  // ---------- Validate miemsup_pinz_der
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der()
  {
    var nomeCampo_miemsup_pinz_der = "miemsup_pinz_der";
    var var_miemsup_pinz_der = scAjaxGetFieldText(nomeCampo_miemsup_pinz_der);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der(var_miemsup_pinz_der, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_pinz_der";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_der_cb

  // ---------- Validate miemsup_pinz_izq
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq()
  {
    var nomeCampo_miemsup_pinz_izq = "miemsup_pinz_izq";
    var var_miemsup_pinz_izq = scAjaxGetFieldText(nomeCampo_miemsup_pinz_izq);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq(var_miemsup_pinz_izq, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_pinz_izq";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pinz_izq_cb

  // ---------- Validate miemsup_epicon_d
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d()
  {
    var nomeCampo_miemsup_epicon_d = "miemsup_epicon_d";
    var var_miemsup_epicon_d = scAjaxGetFieldText(nomeCampo_miemsup_epicon_d);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d(var_miemsup_epicon_d, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_epicon_d";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_d_cb

  // ---------- Validate miemsup_epicon_i
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i()
  {
    var nomeCampo_miemsup_epicon_i = "miemsup_epicon_i";
    var var_miemsup_epicon_i = scAjaxGetFieldText(nomeCampo_miemsup_epicon_i);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i(var_miemsup_epicon_i, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_epicon_i";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_epicon_i_cb

  // ---------- Validate miemsup_otro
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otro()
  {
    var nomeCampo_miemsup_otro = "miemsup_otro";
    var var_miemsup_otro = scAjaxGetFieldText(nomeCampo_miemsup_otro);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_otro(var_miemsup_otro, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otro_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otro

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otro_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_otro";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otro_cb

  // ---------- Validate mieminf_lassegue_d
  function do_ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d()
  {
    var nomeCampo_mieminf_lassegue_d = "mieminf_lassegue_d";
    var var_mieminf_lassegue_d = scAjaxGetFieldText(nomeCampo_mieminf_lassegue_d);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d(var_mieminf_lassegue_d, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d

  function do_ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "mieminf_lassegue_d";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_mieminf_lassegue_d_cb

  // ---------- Validate miemsup_lassegue_i
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i()
  {
    var nomeCampo_miemsup_lassegue_i = "miemsup_lassegue_i";
    var var_miemsup_lassegue_i = scAjaxGetFieldText(nomeCampo_miemsup_lassegue_i);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i(var_miemsup_lassegue_i, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_lassegue_i";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_lassegue_i_cb

  // ---------- Validate miemsup_pulsos_per
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per()
  {
    var nomeCampo_miemsup_pulsos_per = "miemsup_pulsos_per";
    var var_miemsup_pulsos_per = scAjaxGetFieldText(nomeCampo_miemsup_pulsos_per);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per(var_miemsup_pulsos_per, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_pulsos_per";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_pulsos_per_cb

  // ---------- Validate miemsup_otros
  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otros()
  {
    var nomeCampo_miemsup_otros = "miemsup_otros";
    var var_miemsup_otros = scAjaxGetFieldText(nomeCampo_miemsup_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_miemsup_otros(var_miemsup_otros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otros

  function do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "miemsup_otros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_miemsup_otros_cb

  // ---------- Validate columna_cifosis_dorsal
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal()
  {
    var nomeCampo_columna_cifosis_dorsal = "columna_cifosis_dorsal";
    var var_columna_cifosis_dorsal = scAjaxGetFieldText(nomeCampo_columna_cifosis_dorsal);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal(var_columna_cifosis_dorsal, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_cifosis_dorsal";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_cifosis_dorsal_cb

  // ---------- Validate columna_espalda_plana
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana()
  {
    var nomeCampo_columna_espalda_plana = "columna_espalda_plana";
    var var_columna_espalda_plana = scAjaxGetFieldText(nomeCampo_columna_espalda_plana);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana(var_columna_espalda_plana, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_espalda_plana";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_espalda_plana_cb

  // ---------- Validate columna_lordosis_cervical
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical()
  {
    var nomeCampo_columna_lordosis_cervical = "columna_lordosis_cervical";
    var var_columna_lordosis_cervical = scAjaxGetFieldText(nomeCampo_columna_lordosis_cervical);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical(var_columna_lordosis_cervical, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_lordosis_cervical";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_cervical_cb

  // ---------- Validate columna_lordosis_lumbar
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar()
  {
    var nomeCampo_columna_lordosis_lumbar = "columna_lordosis_lumbar";
    var var_columna_lordosis_lumbar = scAjaxGetFieldText(nomeCampo_columna_lordosis_lumbar);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar(var_columna_lordosis_lumbar, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_lordosis_lumbar";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_lordosis_lumbar_cb

  // ---------- Validate columna_rectificacion
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion()
  {
    var nomeCampo_columna_rectificacion = "columna_rectificacion";
    var var_columna_rectificacion = scAjaxGetFieldText(nomeCampo_columna_rectificacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion(var_columna_rectificacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_rectificacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_rectificacion_cb

  // ---------- Validate columna_rotoescoliosis
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis()
  {
    var nomeCampo_columna_rotoescoliosis = "columna_rotoescoliosis";
    var var_columna_rotoescoliosis = scAjaxGetFieldText(nomeCampo_columna_rotoescoliosis);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis(var_columna_rotoescoliosis, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_rotoescoliosis";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_rotoescoliosis_cb

  // ---------- Validate columna_prueba_schrober
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober()
  {
    var nomeCampo_columna_prueba_schrober = "columna_prueba_schrober";
    var var_columna_prueba_schrober = scAjaxGetFieldText(nomeCampo_columna_prueba_schrober);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober(var_columna_prueba_schrober, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_prueba_schrober";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_prueba_schrober_cb

  // ---------- Validate columna_alineacion
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_alineacion()
  {
    var nomeCampo_columna_alineacion = "columna_alineacion";
    var var_columna_alineacion = scAjaxGetFieldText(nomeCampo_columna_alineacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_alineacion(var_columna_alineacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_alineacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_alineacion

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_alineacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_alineacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_alineacion_cb

  // ---------- Validate columna_testwells
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_testwells()
  {
    var nomeCampo_columna_testwells = "columna_testwells";
    var var_columna_testwells = scAjaxGetFieldText(nomeCampo_columna_testwells);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_testwells(var_columna_testwells, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_testwells_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_testwells

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_testwells_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_testwells";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_testwells_cb

  // ---------- Validate columna_flex_lateral
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral()
  {
    var nomeCampo_columna_flex_lateral = "columna_flex_lateral";
    var var_columna_flex_lateral = scAjaxGetFieldText(nomeCampo_columna_flex_lateral);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral(var_columna_flex_lateral, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_flex_lateral";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_flex_lateral_cb

  // ---------- Validate columna_rotacion
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_rotacion()
  {
    var nomeCampo_columna_rotacion = "columna_rotacion";
    var var_columna_rotacion = scAjaxGetFieldText(nomeCampo_columna_rotacion);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_rotacion(var_columna_rotacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_rotacion_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_rotacion

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_rotacion_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_rotacion";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_rotacion_cb

  // ---------- Validate columna_dolor
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_dolor()
  {
    var nomeCampo_columna_dolor = "columna_dolor";
    var var_columna_dolor = scAjaxGetFieldText(nomeCampo_columna_dolor);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_dolor(var_columna_dolor, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_dolor_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_dolor

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_dolor_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_dolor";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_dolor_cb

  // ---------- Validate columna_masas
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_masas()
  {
    var nomeCampo_columna_masas = "columna_masas";
    var var_columna_masas = scAjaxGetFieldText(nomeCampo_columna_masas);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_masas(var_columna_masas, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_masas_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_masas

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_masas_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_masas";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_masas_cb

  // ---------- Validate columna_otros
  function do_ajax_gs_form_examen_fisico_mob_validate_columna_otros()
  {
    var nomeCampo_columna_otros = "columna_otros";
    var var_columna_otros = scAjaxGetFieldText(nomeCampo_columna_otros);
    var var_script_case_init = document.F1.script_case_init.value;
    x_ajax_gs_form_examen_fisico_mob_validate_columna_otros(var_columna_otros, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_validate_columna_otros_cb);
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_otros

  function do_ajax_gs_form_examen_fisico_mob_validate_columna_otros_cb(sResp)
  {
    oResp = scAjaxResponse(sResp);
    scAjaxRedir();
    sFieldValid = "columna_otros";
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
  } // do_ajax_gs_form_examen_fisico_mob_validate_columna_otros_cb

  // ---------- Event onchange typ_peso
  function do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange()
  {
    var var_typ_talla = scAjaxGetFieldText("typ_talla");
    var var_typ_peso = scAjaxGetFieldText("typ_peso");
    var var_typ_imc = scAjaxGetFieldText("typ_imc");
    var var_typ_interpretacion = scAjaxGetFieldText("typ_interpretacion");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange(var_typ_talla, var_typ_peso, var_typ_imc, var_typ_interpretacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange_cb);
  } // do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange

  function do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "typ_peso";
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
    scAjaxAlert(do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange_cb_after_alert);
  } // do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange_cb
  function do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_examen_fisico_mob_event_typ_peso_onchange_cb_after_alert

  // ---------- Event onchange typ_talla
  function do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange()
  {
    var var_typ_talla = scAjaxGetFieldText("typ_talla");
    var var_typ_peso = scAjaxGetFieldText("typ_peso");
    var var_typ_imc = scAjaxGetFieldText("typ_imc");
    var var_typ_interpretacion = scAjaxGetFieldText("typ_interpretacion");
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn(true);
    x_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange(var_typ_talla, var_typ_peso, var_typ_imc, var_typ_interpretacion, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange_cb);
  } // do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange

  function do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange_cb(sResp)
  {
    scAjaxProcOff(true);
    oResp = scAjaxResponse(sResp);
    sFieldValid = "typ_talla";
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
    scAjaxAlert(do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange_cb_after_alert);
  } // do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange_cb
  function do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
  } // do_ajax_gs_form_examen_fisico_mob_event_typ_talla_onchange_cb_after_alert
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
  function do_ajax_gs_form_examen_fisico_mob_submit_form()
  {
    if (scEventControl_active("")) {
      setTimeout(function() { do_ajax_gs_form_examen_fisico_mob_submit_form(); }, 500);
      return;
    }
    scAjaxHideMessage();
    var var_sv_presion_sistolica = scAjaxGetFieldText("sv_presion_sistolica");
    var var_sv_presion_diastolica = scAjaxGetFieldText("sv_presion_diastolica");
    var var_sv_frec_respiratoria = scAjaxGetFieldText("sv_frec_respiratoria");
    var var_sv_frec_cardiaca = scAjaxGetFieldText("sv_frec_cardiaca");
    var var_sv_temperatura = scAjaxGetFieldText("sv_temperatura");
    var var_id_examenfisico = scAjaxGetFieldHidden("id_examenfisico");
    var var_typ_peso = scAjaxGetFieldText("typ_peso");
    var var_typ_talla = scAjaxGetFieldText("typ_talla");
    var var_typ_imc = scAjaxGetFieldText("typ_imc");
    var var_typ_perimetro_abdominal = scAjaxGetFieldText("typ_perimetro_abdominal");
    var var_typ_interpretacion = scAjaxGetFieldText("typ_interpretacion");
    var var_typ_lateralidad_dominante = scAjaxGetFieldRadio("typ_lateralidad_dominante");
    var var_cabeza_cuero_cabelludo = scAjaxGetFieldText("cabeza_cuero_cabelludo");
    var var_cabeza_otro = scAjaxGetFieldText("cabeza_otro");
    var var_ojos_escleras = scAjaxGetFieldText("ojos_escleras");
    var var_ojos_estrabismo = scAjaxGetFieldText("ojos_estrabismo");
    var var_ojos_hiperemia = scAjaxGetFieldText("ojos_hiperemia");
    var var_ojos_pupilas = scAjaxGetFieldText("ojos_pupilas");
    var var_ojos_otro = scAjaxGetFieldText("ojos_otro");
    var var_oidos_exam_externo = scAjaxGetFieldText("oidos_exam_externo");
    var var_oidos_timpanos = scAjaxGetFieldText("oidos_timpanos");
    var var_oidos_otro = scAjaxGetFieldText("oidos_otro");
    var var_nariz_tabique = scAjaxGetFieldText("nariz_tabique");
    var var_nariz_rinorrea = scAjaxGetFieldText("nariz_rinorrea");
    var var_nariz_sangrado = scAjaxGetFieldText("nariz_sangrado");
    var var_nariz_otro = scAjaxGetFieldText("nariz_otro");
    var var_boca_mucosa_oral = scAjaxGetFieldText("boca_mucosa_oral");
    var var_boca_dentadura = scAjaxGetFieldText("boca_dentadura");
    var var_boca_otro = scAjaxGetFieldText("boca_otro");
    var var_cuello_movilidad = scAjaxGetFieldText("cuello_movilidad");
    var var_cuello_masas = scAjaxGetFieldText("cuello_masas");
    var var_cuello_adenopatias = scAjaxGetFieldText("cuello_adenopatias");
    var var_cuello_ing_yugular = scAjaxGetFieldText("cuello_ing_yugular");
    var var_cuello_otro = scAjaxGetFieldText("cuello_otro");
    var var_torax_expansion = scAjaxGetFieldText("torax_expansion");
    var var_torax_ganglios = scAjaxGetFieldText("torax_ganglios");
    var var_torax_mamas = scAjaxGetFieldText("torax_mamas");
    var var_torax_otro = scAjaxGetFieldText("torax_otro");
    var var_cardio_ruidos = scAjaxGetFieldText("cardio_ruidos");
    var var_cardio_auscultacion = scAjaxGetFieldText("cardio_auscultacion");
    var var_cardio_otros = scAjaxGetFieldText("cardio_otros");
    var var_abdomen_inspeccion = scAjaxGetFieldText("abdomen_inspeccion");
    var var_abdomen_palpacion = scAjaxGetFieldText("abdomen_palpacion");
    var var_abdomen_auscultacion = scAjaxGetFieldText("abdomen_auscultacion");
    var var_abdomen_otros = scAjaxGetFieldText("abdomen_otros");
    var var_genitales_externos = scAjaxGetFieldText("genitales_externos");
    var var_genitales_tacto = scAjaxGetFieldText("genitales_tacto");
    var var_genitales_otro = scAjaxGetFieldText("genitales_otro");
    var var_osteomus_articulaciones = scAjaxGetFieldText("osteomus_articulaciones");
    var var_osteomus_otro = scAjaxGetFieldText("osteomus_otro");
    var var_piel_faneras = scAjaxGetFieldText("piel_faneras");
    var var_piel_otro = scAjaxGetFieldText("piel_otro");
    var var_neuro_fuerza = scAjaxGetFieldText("neuro_fuerza");
    var var_neuro_sensibilidad = scAjaxGetFieldText("neuro_sensibilidad");
    var var_neuro_otro = scAjaxGetFieldText("neuro_otro");
    var var_extrem_inspeccion = scAjaxGetFieldText("extrem_inspeccion");
    var var_extrem_deformidad = scAjaxGetFieldText("extrem_deformidad");
    var var_extrem_edemas = scAjaxGetFieldText("extrem_edemas");
    var var_extrem_otros = scAjaxGetFieldText("extrem_otros");
    var var_otros_hallazgos = scAjaxGetFieldText("otros_hallazgos");
    var var_consulta = scAjaxGetFieldText("consulta");
    var var_control = scAjaxGetFieldText("control");
    var var_alturas_romberg = scAjaxGetFieldRadio("alturas_romberg");
    var var_alturas_dedonariz = scAjaxGetFieldRadio("alturas_dedonariz");
    var var_alturas_marchaciegas = scAjaxGetFieldRadio("alturas_marchaciegas");
    var var_alturas_escalones = scAjaxGetFieldRadio("alturas_escalones");
    var var_alturas_observaciones = scAjaxGetFieldText("alturas_observaciones");
    var var_postura_simetria_homb = scAjaxGetFieldText("postura_simetria_homb");
    var var_postura_simetria_cadera = scAjaxGetFieldText("postura_simetria_cadera");
    var var_postura_abdomen = scAjaxGetFieldText("postura_abdomen");
    var var_postura_cabeza = scAjaxGetFieldText("postura_cabeza");
    var var_postura_hombros = scAjaxGetFieldText("postura_hombros");
    var var_postura_miembrosinf = scAjaxGetFieldText("postura_miembrosinf");
    var var_postura_miembrossup = scAjaxGetFieldText("postura_miembrossup");
    var var_postura_pelvis = scAjaxGetFieldText("postura_pelvis");
    var var_postura_tronco = scAjaxGetFieldText("postura_tronco");
    var var_postura_otros = scAjaxGetFieldText("postura_otros");
    var var_arcos_codo_ext_180 = scAjaxGetFieldText("arcos_codo_ext_180");
    var var_arcos_codo_flex_145 = scAjaxGetFieldText("arcos_codo_flex_145");
    var var_arcos_codo_prona_90 = scAjaxGetFieldText("arcos_codo_prona_90");
    var var_arcos_codo_supina_90 = scAjaxGetFieldText("arcos_codo_supina_90");
    var var_arcos_cuello_cervical_ext30 = scAjaxGetFieldText("arcos_cuello_cervical_ext30");
    var var_arcos_cuello_cervical_inc30 = scAjaxGetFieldText("arcos_cuello_cervical_inc30");
    var var_arcos_cuello_cervical_rot30 = scAjaxGetFieldText("arcos_cuello_cervical_rot30");
    var var_arcos_dedos_mano_abduc_20 = scAjaxGetFieldText("arcos_dedos_mano_abduc_20");
    var var_arcos_dedos_mano_ext40 = scAjaxGetFieldText("arcos_dedos_mano_ext40");
    var var_arcos_dedos_mano_flex90 = scAjaxGetFieldText("arcos_dedos_mano_flex90");
    var var_arcos_hombro_abdu_180 = scAjaxGetFieldText("arcos_hombro_abdu_180");
    var var_arcos_hombro_abdu_3045 = scAjaxGetFieldText("arcos_hombro_abdu_3045");
    var var_arcos_hombro_circundiccion360 = scAjaxGetFieldText("arcos_hombro_circundiccion360");
    var var_arcos_hombro_ext30 = scAjaxGetFieldText("arcos_hombro_ext30");
    var var_arcos_hombro_flex180 = scAjaxGetFieldText("arcos_hombro_flex180");
    var var_arcos_hombro_rota_ext90 = scAjaxGetFieldText("arcos_hombro_rota_ext90");
    var var_arcos_hombro_rota_int90 = scAjaxGetFieldText("arcos_hombro_rota_int90");
    var var_arcos_muneca_desv_ext45 = scAjaxGetFieldText("arcos_muneca_desv_ext45");
    var var_arcos_muneca_desv_int15 = scAjaxGetFieldText("arcos_muneca_desv_int15");
    var var_arcos_muneca_flex_dors_80 = scAjaxGetFieldText("arcos_muneca_flex_dors_80");
    var var_arcos_muneca_flex_pal_85 = scAjaxGetFieldText("arcos_muneca_flex_pal_85");
    var var_miemsup_finkel_d = scAjaxGetFieldText("miemsup_finkel_d");
    var var_miemsup_finkel_i = scAjaxGetFieldText("miemsup_finkel_i");
    var var_miemsup_tinel_d = scAjaxGetFieldText("miemsup_tinel_d");
    var var_miemsup__tinel_i = scAjaxGetFieldText("miemsup__tinel_i");
    var var_miemsup_phalen_d = scAjaxGetFieldText("miemsup_phalen_d");
    var var_miemsup_phalen_i = scAjaxGetFieldText("miemsup_phalen_i");
    var var_miemsup_pinz_der = scAjaxGetFieldText("miemsup_pinz_der");
    var var_miemsup_pinz_izq = scAjaxGetFieldText("miemsup_pinz_izq");
    var var_miemsup_epicon_d = scAjaxGetFieldText("miemsup_epicon_d");
    var var_miemsup_epicon_i = scAjaxGetFieldText("miemsup_epicon_i");
    var var_miemsup_otro = scAjaxGetFieldText("miemsup_otro");
    var var_mieminf_lassegue_d = scAjaxGetFieldText("mieminf_lassegue_d");
    var var_miemsup_lassegue_i = scAjaxGetFieldText("miemsup_lassegue_i");
    var var_miemsup_pulsos_per = scAjaxGetFieldText("miemsup_pulsos_per");
    var var_miemsup_otros = scAjaxGetFieldText("miemsup_otros");
    var var_columna_cifosis_dorsal = scAjaxGetFieldText("columna_cifosis_dorsal");
    var var_columna_espalda_plana = scAjaxGetFieldText("columna_espalda_plana");
    var var_columna_lordosis_cervical = scAjaxGetFieldText("columna_lordosis_cervical");
    var var_columna_lordosis_lumbar = scAjaxGetFieldText("columna_lordosis_lumbar");
    var var_columna_rectificacion = scAjaxGetFieldText("columna_rectificacion");
    var var_columna_rotoescoliosis = scAjaxGetFieldText("columna_rotoescoliosis");
    var var_columna_prueba_schrober = scAjaxGetFieldText("columna_prueba_schrober");
    var var_columna_alineacion = scAjaxGetFieldText("columna_alineacion");
    var var_columna_testwells = scAjaxGetFieldText("columna_testwells");
    var var_columna_flex_lateral = scAjaxGetFieldText("columna_flex_lateral");
    var var_columna_rotacion = scAjaxGetFieldText("columna_rotacion");
    var var_columna_dolor = scAjaxGetFieldText("columna_dolor");
    var var_columna_masas = scAjaxGetFieldText("columna_masas");
    var var_columna_otros = scAjaxGetFieldText("columna_otros");
    var var_nm_form_submit = document.F1.nm_form_submit.value;
    var var_nmgp_url_saida = document.F1.nmgp_url_saida.value;
    var var_nmgp_opcao = document.F1.nmgp_opcao.value;
    var var_nmgp_ancora = document.F1.nmgp_ancora.value;
    var var_nmgp_num_form = document.F1.nmgp_num_form.value;
    var var_nmgp_parms = document.F1.nmgp_parms.value;
    var var_script_case_init = document.F1.script_case_init.value;
    var var_csrf_token = scAjaxGetFieldText("csrf_token");
    scAjaxProcOn();
    x_ajax_gs_form_examen_fisico_mob_submit_form(var_sv_presion_sistolica, var_sv_presion_diastolica, var_sv_frec_respiratoria, var_sv_frec_cardiaca, var_sv_temperatura, var_id_examenfisico, var_typ_peso, var_typ_talla, var_typ_imc, var_typ_perimetro_abdominal, var_typ_interpretacion, var_typ_lateralidad_dominante, var_cabeza_cuero_cabelludo, var_cabeza_otro, var_ojos_escleras, var_ojos_estrabismo, var_ojos_hiperemia, var_ojos_pupilas, var_ojos_otro, var_oidos_exam_externo, var_oidos_timpanos, var_oidos_otro, var_nariz_tabique, var_nariz_rinorrea, var_nariz_sangrado, var_nariz_otro, var_boca_mucosa_oral, var_boca_dentadura, var_boca_otro, var_cuello_movilidad, var_cuello_masas, var_cuello_adenopatias, var_cuello_ing_yugular, var_cuello_otro, var_torax_expansion, var_torax_ganglios, var_torax_mamas, var_torax_otro, var_cardio_ruidos, var_cardio_auscultacion, var_cardio_otros, var_abdomen_inspeccion, var_abdomen_palpacion, var_abdomen_auscultacion, var_abdomen_otros, var_genitales_externos, var_genitales_tacto, var_genitales_otro, var_osteomus_articulaciones, var_osteomus_otro, var_piel_faneras, var_piel_otro, var_neuro_fuerza, var_neuro_sensibilidad, var_neuro_otro, var_extrem_inspeccion, var_extrem_deformidad, var_extrem_edemas, var_extrem_otros, var_otros_hallazgos, var_consulta, var_control, var_alturas_romberg, var_alturas_dedonariz, var_alturas_marchaciegas, var_alturas_escalones, var_alturas_observaciones, var_postura_simetria_homb, var_postura_simetria_cadera, var_postura_abdomen, var_postura_cabeza, var_postura_hombros, var_postura_miembrosinf, var_postura_miembrossup, var_postura_pelvis, var_postura_tronco, var_postura_otros, var_arcos_codo_ext_180, var_arcos_codo_flex_145, var_arcos_codo_prona_90, var_arcos_codo_supina_90, var_arcos_cuello_cervical_ext30, var_arcos_cuello_cervical_inc30, var_arcos_cuello_cervical_rot30, var_arcos_dedos_mano_abduc_20, var_arcos_dedos_mano_ext40, var_arcos_dedos_mano_flex90, var_arcos_hombro_abdu_180, var_arcos_hombro_abdu_3045, var_arcos_hombro_circundiccion360, var_arcos_hombro_ext30, var_arcos_hombro_flex180, var_arcos_hombro_rota_ext90, var_arcos_hombro_rota_int90, var_arcos_muneca_desv_ext45, var_arcos_muneca_desv_int15, var_arcos_muneca_flex_dors_80, var_arcos_muneca_flex_pal_85, var_miemsup_finkel_d, var_miemsup_finkel_i, var_miemsup_tinel_d, var_miemsup__tinel_i, var_miemsup_phalen_d, var_miemsup_phalen_i, var_miemsup_pinz_der, var_miemsup_pinz_izq, var_miemsup_epicon_d, var_miemsup_epicon_i, var_miemsup_otro, var_mieminf_lassegue_d, var_miemsup_lassegue_i, var_miemsup_pulsos_per, var_miemsup_otros, var_columna_cifosis_dorsal, var_columna_espalda_plana, var_columna_lordosis_cervical, var_columna_lordosis_lumbar, var_columna_rectificacion, var_columna_rotoescoliosis, var_columna_prueba_schrober, var_columna_alineacion, var_columna_testwells, var_columna_flex_lateral, var_columna_rotacion, var_columna_dolor, var_columna_masas, var_columna_otros, var_nm_form_submit, var_nmgp_url_saida, var_nmgp_opcao, var_nmgp_ancora, var_nmgp_num_form, var_nmgp_parms, var_script_case_init, var_csrf_token, do_ajax_gs_form_examen_fisico_mob_submit_form_cb);
  } // do_ajax_gs_form_examen_fisico_mob_submit_form

  function do_ajax_gs_form_examen_fisico_mob_submit_form_cb(sResp)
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
      scAjaxHideErrorDisplay("sv_presion_sistolica");
      scAjaxHideErrorDisplay("sv_presion_diastolica");
      scAjaxHideErrorDisplay("sv_frec_respiratoria");
      scAjaxHideErrorDisplay("sv_frec_cardiaca");
      scAjaxHideErrorDisplay("sv_temperatura");
      scAjaxHideErrorDisplay("id_examenfisico");
      scAjaxHideErrorDisplay("typ_peso");
      scAjaxHideErrorDisplay("typ_talla");
      scAjaxHideErrorDisplay("typ_imc");
      scAjaxHideErrorDisplay("typ_perimetro_abdominal");
      scAjaxHideErrorDisplay("typ_interpretacion");
      scAjaxHideErrorDisplay("typ_lateralidad_dominante");
      scAjaxHideErrorDisplay("cabeza_cuero_cabelludo");
      scAjaxHideErrorDisplay("cabeza_otro");
      scAjaxHideErrorDisplay("ojos_escleras");
      scAjaxHideErrorDisplay("ojos_estrabismo");
      scAjaxHideErrorDisplay("ojos_hiperemia");
      scAjaxHideErrorDisplay("ojos_pupilas");
      scAjaxHideErrorDisplay("ojos_otro");
      scAjaxHideErrorDisplay("oidos_exam_externo");
      scAjaxHideErrorDisplay("oidos_timpanos");
      scAjaxHideErrorDisplay("oidos_otro");
      scAjaxHideErrorDisplay("nariz_tabique");
      scAjaxHideErrorDisplay("nariz_rinorrea");
      scAjaxHideErrorDisplay("nariz_sangrado");
      scAjaxHideErrorDisplay("nariz_otro");
      scAjaxHideErrorDisplay("boca_mucosa_oral");
      scAjaxHideErrorDisplay("boca_dentadura");
      scAjaxHideErrorDisplay("boca_otro");
      scAjaxHideErrorDisplay("cuello_movilidad");
      scAjaxHideErrorDisplay("cuello_masas");
      scAjaxHideErrorDisplay("cuello_adenopatias");
      scAjaxHideErrorDisplay("cuello_ing_yugular");
      scAjaxHideErrorDisplay("cuello_otro");
      scAjaxHideErrorDisplay("torax_expansion");
      scAjaxHideErrorDisplay("torax_ganglios");
      scAjaxHideErrorDisplay("torax_mamas");
      scAjaxHideErrorDisplay("torax_otro");
      scAjaxHideErrorDisplay("cardio_ruidos");
      scAjaxHideErrorDisplay("cardio_auscultacion");
      scAjaxHideErrorDisplay("cardio_otros");
      scAjaxHideErrorDisplay("abdomen_inspeccion");
      scAjaxHideErrorDisplay("abdomen_palpacion");
      scAjaxHideErrorDisplay("abdomen_auscultacion");
      scAjaxHideErrorDisplay("abdomen_otros");
      scAjaxHideErrorDisplay("genitales_externos");
      scAjaxHideErrorDisplay("genitales_tacto");
      scAjaxHideErrorDisplay("genitales_otro");
      scAjaxHideErrorDisplay("osteomus_articulaciones");
      scAjaxHideErrorDisplay("osteomus_otro");
      scAjaxHideErrorDisplay("piel_faneras");
      scAjaxHideErrorDisplay("piel_otro");
      scAjaxHideErrorDisplay("neuro_fuerza");
      scAjaxHideErrorDisplay("neuro_sensibilidad");
      scAjaxHideErrorDisplay("neuro_otro");
      scAjaxHideErrorDisplay("extrem_inspeccion");
      scAjaxHideErrorDisplay("extrem_deformidad");
      scAjaxHideErrorDisplay("extrem_edemas");
      scAjaxHideErrorDisplay("extrem_otros");
      scAjaxHideErrorDisplay("otros_hallazgos");
      scAjaxHideErrorDisplay("consulta");
      scAjaxHideErrorDisplay("control");
      scAjaxHideErrorDisplay("alturas_romberg");
      scAjaxHideErrorDisplay("alturas_dedonariz");
      scAjaxHideErrorDisplay("alturas_marchaciegas");
      scAjaxHideErrorDisplay("alturas_escalones");
      scAjaxHideErrorDisplay("alturas_observaciones");
      scAjaxHideErrorDisplay("postura_simetria_homb");
      scAjaxHideErrorDisplay("postura_simetria_cadera");
      scAjaxHideErrorDisplay("postura_abdomen");
      scAjaxHideErrorDisplay("postura_cabeza");
      scAjaxHideErrorDisplay("postura_hombros");
      scAjaxHideErrorDisplay("postura_miembrosinf");
      scAjaxHideErrorDisplay("postura_miembrossup");
      scAjaxHideErrorDisplay("postura_pelvis");
      scAjaxHideErrorDisplay("postura_tronco");
      scAjaxHideErrorDisplay("postura_otros");
      scAjaxHideErrorDisplay("arcos_codo_ext_180");
      scAjaxHideErrorDisplay("arcos_codo_flex_145");
      scAjaxHideErrorDisplay("arcos_codo_prona_90");
      scAjaxHideErrorDisplay("arcos_codo_supina_90");
      scAjaxHideErrorDisplay("arcos_cuello_cervical_ext30");
      scAjaxHideErrorDisplay("arcos_cuello_cervical_inc30");
      scAjaxHideErrorDisplay("arcos_cuello_cervical_rot30");
      scAjaxHideErrorDisplay("arcos_dedos_mano_abduc_20");
      scAjaxHideErrorDisplay("arcos_dedos_mano_ext40");
      scAjaxHideErrorDisplay("arcos_dedos_mano_flex90");
      scAjaxHideErrorDisplay("arcos_hombro_abdu_180");
      scAjaxHideErrorDisplay("arcos_hombro_abdu_3045");
      scAjaxHideErrorDisplay("arcos_hombro_circundiccion360");
      scAjaxHideErrorDisplay("arcos_hombro_ext30");
      scAjaxHideErrorDisplay("arcos_hombro_flex180");
      scAjaxHideErrorDisplay("arcos_hombro_rota_ext90");
      scAjaxHideErrorDisplay("arcos_hombro_rota_int90");
      scAjaxHideErrorDisplay("arcos_muneca_desv_ext45");
      scAjaxHideErrorDisplay("arcos_muneca_desv_int15");
      scAjaxHideErrorDisplay("arcos_muneca_flex_dors_80");
      scAjaxHideErrorDisplay("arcos_muneca_flex_pal_85");
      scAjaxHideErrorDisplay("miemsup_finkel_d");
      scAjaxHideErrorDisplay("miemsup_finkel_i");
      scAjaxHideErrorDisplay("miemsup_tinel_d");
      scAjaxHideErrorDisplay("miemsup__tinel_i");
      scAjaxHideErrorDisplay("miemsup_phalen_d");
      scAjaxHideErrorDisplay("miemsup_phalen_i");
      scAjaxHideErrorDisplay("miemsup_pinz_der");
      scAjaxHideErrorDisplay("miemsup_pinz_izq");
      scAjaxHideErrorDisplay("miemsup_epicon_d");
      scAjaxHideErrorDisplay("miemsup_epicon_i");
      scAjaxHideErrorDisplay("miemsup_otro");
      scAjaxHideErrorDisplay("mieminf_lassegue_d");
      scAjaxHideErrorDisplay("miemsup_lassegue_i");
      scAjaxHideErrorDisplay("miemsup_pulsos_per");
      scAjaxHideErrorDisplay("miemsup_otros");
      scAjaxHideErrorDisplay("columna_cifosis_dorsal");
      scAjaxHideErrorDisplay("columna_espalda_plana");
      scAjaxHideErrorDisplay("columna_lordosis_cervical");
      scAjaxHideErrorDisplay("columna_lordosis_lumbar");
      scAjaxHideErrorDisplay("columna_rectificacion");
      scAjaxHideErrorDisplay("columna_rotoescoliosis");
      scAjaxHideErrorDisplay("columna_prueba_schrober");
      scAjaxHideErrorDisplay("columna_alineacion");
      scAjaxHideErrorDisplay("columna_testwells");
      scAjaxHideErrorDisplay("columna_flex_lateral");
      scAjaxHideErrorDisplay("columna_rotacion");
      scAjaxHideErrorDisplay("columna_dolor");
      scAjaxHideErrorDisplay("columna_masas");
      scAjaxHideErrorDisplay("columna_otros");
      scLigEditLookupCall();
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['under_dashboard']) {
?>
      var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['parent_widget']; ?>']");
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
    scAjaxAlert(do_ajax_gs_form_examen_fisico_mob_submit_form_cb_after_alert);
  } // do_ajax_gs_form_examen_fisico_mob_submit_form_cb
  function do_ajax_gs_form_examen_fisico_mob_submit_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
    scAjaxRedir();
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
  } // do_ajax_gs_form_examen_fisico_mob_submit_form_cb_after_alert

  var scStatusDetail = {};

  function do_ajax_gs_form_examen_fisico_mob_navigate_form()
  {
    perform_ajax_gs_form_examen_fisico_mob_navigate_form();
  }

  function perform_ajax_gs_form_examen_fisico_mob_navigate_form()
  {
    if (scRefreshTable())
    {
      return;
    }
    scAjaxHideMessage();
    scAjaxHideErrorDisplay("table");
    scAjaxHideErrorDisplay("sv_presion_sistolica");
    scAjaxHideErrorDisplay("sv_presion_diastolica");
    scAjaxHideErrorDisplay("sv_frec_respiratoria");
    scAjaxHideErrorDisplay("sv_frec_cardiaca");
    scAjaxHideErrorDisplay("sv_temperatura");
    scAjaxHideErrorDisplay("id_examenfisico");
    scAjaxHideErrorDisplay("typ_peso");
    scAjaxHideErrorDisplay("typ_talla");
    scAjaxHideErrorDisplay("typ_imc");
    scAjaxHideErrorDisplay("typ_perimetro_abdominal");
    scAjaxHideErrorDisplay("typ_interpretacion");
    scAjaxHideErrorDisplay("typ_lateralidad_dominante");
    scAjaxHideErrorDisplay("cabeza_cuero_cabelludo");
    scAjaxHideErrorDisplay("cabeza_otro");
    scAjaxHideErrorDisplay("ojos_escleras");
    scAjaxHideErrorDisplay("ojos_estrabismo");
    scAjaxHideErrorDisplay("ojos_hiperemia");
    scAjaxHideErrorDisplay("ojos_pupilas");
    scAjaxHideErrorDisplay("ojos_otro");
    scAjaxHideErrorDisplay("oidos_exam_externo");
    scAjaxHideErrorDisplay("oidos_timpanos");
    scAjaxHideErrorDisplay("oidos_otro");
    scAjaxHideErrorDisplay("nariz_tabique");
    scAjaxHideErrorDisplay("nariz_rinorrea");
    scAjaxHideErrorDisplay("nariz_sangrado");
    scAjaxHideErrorDisplay("nariz_otro");
    scAjaxHideErrorDisplay("boca_mucosa_oral");
    scAjaxHideErrorDisplay("boca_dentadura");
    scAjaxHideErrorDisplay("boca_otro");
    scAjaxHideErrorDisplay("cuello_movilidad");
    scAjaxHideErrorDisplay("cuello_masas");
    scAjaxHideErrorDisplay("cuello_adenopatias");
    scAjaxHideErrorDisplay("cuello_ing_yugular");
    scAjaxHideErrorDisplay("cuello_otro");
    scAjaxHideErrorDisplay("torax_expansion");
    scAjaxHideErrorDisplay("torax_ganglios");
    scAjaxHideErrorDisplay("torax_mamas");
    scAjaxHideErrorDisplay("torax_otro");
    scAjaxHideErrorDisplay("cardio_ruidos");
    scAjaxHideErrorDisplay("cardio_auscultacion");
    scAjaxHideErrorDisplay("cardio_otros");
    scAjaxHideErrorDisplay("abdomen_inspeccion");
    scAjaxHideErrorDisplay("abdomen_palpacion");
    scAjaxHideErrorDisplay("abdomen_auscultacion");
    scAjaxHideErrorDisplay("abdomen_otros");
    scAjaxHideErrorDisplay("genitales_externos");
    scAjaxHideErrorDisplay("genitales_tacto");
    scAjaxHideErrorDisplay("genitales_otro");
    scAjaxHideErrorDisplay("osteomus_articulaciones");
    scAjaxHideErrorDisplay("osteomus_otro");
    scAjaxHideErrorDisplay("piel_faneras");
    scAjaxHideErrorDisplay("piel_otro");
    scAjaxHideErrorDisplay("neuro_fuerza");
    scAjaxHideErrorDisplay("neuro_sensibilidad");
    scAjaxHideErrorDisplay("neuro_otro");
    scAjaxHideErrorDisplay("extrem_inspeccion");
    scAjaxHideErrorDisplay("extrem_deformidad");
    scAjaxHideErrorDisplay("extrem_edemas");
    scAjaxHideErrorDisplay("extrem_otros");
    scAjaxHideErrorDisplay("otros_hallazgos");
    scAjaxHideErrorDisplay("consulta");
    scAjaxHideErrorDisplay("control");
    scAjaxHideErrorDisplay("alturas_romberg");
    scAjaxHideErrorDisplay("alturas_dedonariz");
    scAjaxHideErrorDisplay("alturas_marchaciegas");
    scAjaxHideErrorDisplay("alturas_escalones");
    scAjaxHideErrorDisplay("alturas_observaciones");
    scAjaxHideErrorDisplay("postura_simetria_homb");
    scAjaxHideErrorDisplay("postura_simetria_cadera");
    scAjaxHideErrorDisplay("postura_abdomen");
    scAjaxHideErrorDisplay("postura_cabeza");
    scAjaxHideErrorDisplay("postura_hombros");
    scAjaxHideErrorDisplay("postura_miembrosinf");
    scAjaxHideErrorDisplay("postura_miembrossup");
    scAjaxHideErrorDisplay("postura_pelvis");
    scAjaxHideErrorDisplay("postura_tronco");
    scAjaxHideErrorDisplay("postura_otros");
    scAjaxHideErrorDisplay("arcos_codo_ext_180");
    scAjaxHideErrorDisplay("arcos_codo_flex_145");
    scAjaxHideErrorDisplay("arcos_codo_prona_90");
    scAjaxHideErrorDisplay("arcos_codo_supina_90");
    scAjaxHideErrorDisplay("arcos_cuello_cervical_ext30");
    scAjaxHideErrorDisplay("arcos_cuello_cervical_inc30");
    scAjaxHideErrorDisplay("arcos_cuello_cervical_rot30");
    scAjaxHideErrorDisplay("arcos_dedos_mano_abduc_20");
    scAjaxHideErrorDisplay("arcos_dedos_mano_ext40");
    scAjaxHideErrorDisplay("arcos_dedos_mano_flex90");
    scAjaxHideErrorDisplay("arcos_hombro_abdu_180");
    scAjaxHideErrorDisplay("arcos_hombro_abdu_3045");
    scAjaxHideErrorDisplay("arcos_hombro_circundiccion360");
    scAjaxHideErrorDisplay("arcos_hombro_ext30");
    scAjaxHideErrorDisplay("arcos_hombro_flex180");
    scAjaxHideErrorDisplay("arcos_hombro_rota_ext90");
    scAjaxHideErrorDisplay("arcos_hombro_rota_int90");
    scAjaxHideErrorDisplay("arcos_muneca_desv_ext45");
    scAjaxHideErrorDisplay("arcos_muneca_desv_int15");
    scAjaxHideErrorDisplay("arcos_muneca_flex_dors_80");
    scAjaxHideErrorDisplay("arcos_muneca_flex_pal_85");
    scAjaxHideErrorDisplay("miemsup_finkel_d");
    scAjaxHideErrorDisplay("miemsup_finkel_i");
    scAjaxHideErrorDisplay("miemsup_tinel_d");
    scAjaxHideErrorDisplay("miemsup__tinel_i");
    scAjaxHideErrorDisplay("miemsup_phalen_d");
    scAjaxHideErrorDisplay("miemsup_phalen_i");
    scAjaxHideErrorDisplay("miemsup_pinz_der");
    scAjaxHideErrorDisplay("miemsup_pinz_izq");
    scAjaxHideErrorDisplay("miemsup_epicon_d");
    scAjaxHideErrorDisplay("miemsup_epicon_i");
    scAjaxHideErrorDisplay("miemsup_otro");
    scAjaxHideErrorDisplay("mieminf_lassegue_d");
    scAjaxHideErrorDisplay("miemsup_lassegue_i");
    scAjaxHideErrorDisplay("miemsup_pulsos_per");
    scAjaxHideErrorDisplay("miemsup_otros");
    scAjaxHideErrorDisplay("columna_cifosis_dorsal");
    scAjaxHideErrorDisplay("columna_espalda_plana");
    scAjaxHideErrorDisplay("columna_lordosis_cervical");
    scAjaxHideErrorDisplay("columna_lordosis_lumbar");
    scAjaxHideErrorDisplay("columna_rectificacion");
    scAjaxHideErrorDisplay("columna_rotoescoliosis");
    scAjaxHideErrorDisplay("columna_prueba_schrober");
    scAjaxHideErrorDisplay("columna_alineacion");
    scAjaxHideErrorDisplay("columna_testwells");
    scAjaxHideErrorDisplay("columna_flex_lateral");
    scAjaxHideErrorDisplay("columna_rotacion");
    scAjaxHideErrorDisplay("columna_dolor");
    scAjaxHideErrorDisplay("columna_masas");
    scAjaxHideErrorDisplay("columna_otros");
    var var_id_examenfisico = document.F2.id_examenfisico.value;
    var var_nm_form_submit = document.F2.nm_form_submit.value;
    var var_nmgp_opcao = document.F2.nmgp_opcao.value;
    var var_nmgp_ordem = document.F2.nmgp_ordem.value;
    var var_nmgp_fast_search = document.F2.nmgp_fast_search.value;
    var var_nmgp_cond_fast_search = document.F2.nmgp_cond_fast_search.value;
    var var_nmgp_arg_fast_search = document.F2.nmgp_arg_fast_search.value;
    var var_nmgp_arg_dyn_search = document.F2.nmgp_arg_dyn_search.value;
    var var_script_case_init = document.F2.script_case_init.value;
    scAjaxProcOn();
    x_ajax_gs_form_examen_fisico_mob_navigate_form(var_id_examenfisico, var_nm_form_submit, var_nmgp_opcao, var_nmgp_ordem, var_nmgp_fast_search,  var_nmgp_cond_fast_search,  var_nmgp_arg_fast_search, var_nmgp_arg_dyn_search, var_script_case_init, do_ajax_gs_form_examen_fisico_mob_navigate_form_cb);
  } // do_ajax_gs_form_examen_fisico_mob_navigate_form

  var scMasterDetailParentIframe = "<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico_mob']['dashboard_info']['parent_widget'] ?>";
  var scMasterDetailIframe = {};
<?php
foreach ($this->Ini->sc_lig_iframe as $tmp_i => $tmp_v)
{
?>
  scMasterDetailIframe["<?php echo $tmp_i; ?>"] = "<?php echo $tmp_v; ?>";
<?php
}
?>
  function do_ajax_gs_form_examen_fisico_mob_navigate_form_cb(sResp)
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
    document.F2.id_examenfisico.value = scAjaxGetKeyValue("id_examenfisico");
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
    scAjaxAlert(do_ajax_gs_form_examen_fisico_mob_navigate_form_cb_after_alert);
  } // do_ajax_gs_form_examen_fisico_mob_navigate_form_cb
  function do_ajax_gs_form_examen_fisico_mob_navigate_form_cb_after_alert() {
    scAjaxMessage();
    scAjaxJavascript();
    scAjaxSetFocus();
<?php
if ($this->Embutida_form)
{
?>
    do_ajax_gs_form_examen_fisico_mob_restore_buttons();
<?php
}
?>
    if (hasJsFormOnload)
    {
      sc_form_onload();
    }
    SC_btn_grp_text();
  } // do_ajax_gs_form_examen_fisico_mob_navigate_form_cb_after_alert
  function sc_hide_gs_form_examen_fisico_mob_form()
  {
    for (var block_id in ajax_block_id) {
      $("#div_" + ajax_block_id[block_id]).hide();
    }
  } // sc_hide_gs_form_examen_fisico_mob_form


  function scAjaxDetailProc()
  {
    return true;
  } // scAjaxDetailProc


  var ajax_error_geral = "";

  var ajax_error_type = new Array("valid", "onblur", "onchange", "onclick", "onfocus");

  var ajax_field_list = new Array();
  var ajax_field_Dt_Hr = new Array();
  ajax_field_list[0] = "sv_presion_sistolica";
  ajax_field_list[1] = "sv_presion_diastolica";
  ajax_field_list[2] = "sv_frec_respiratoria";
  ajax_field_list[3] = "sv_frec_cardiaca";
  ajax_field_list[4] = "sv_temperatura";
  ajax_field_list[5] = "id_examenfisico";
  ajax_field_list[6] = "typ_peso";
  ajax_field_list[7] = "typ_talla";
  ajax_field_list[8] = "typ_imc";
  ajax_field_list[9] = "typ_perimetro_abdominal";
  ajax_field_list[10] = "typ_interpretacion";
  ajax_field_list[11] = "typ_lateralidad_dominante";
  ajax_field_list[12] = "cabeza_cuero_cabelludo";
  ajax_field_list[13] = "cabeza_otro";
  ajax_field_list[14] = "ojos_escleras";
  ajax_field_list[15] = "ojos_estrabismo";
  ajax_field_list[16] = "ojos_hiperemia";
  ajax_field_list[17] = "ojos_pupilas";
  ajax_field_list[18] = "ojos_otro";
  ajax_field_list[19] = "oidos_exam_externo";
  ajax_field_list[20] = "oidos_timpanos";
  ajax_field_list[21] = "oidos_otro";
  ajax_field_list[22] = "nariz_tabique";
  ajax_field_list[23] = "nariz_rinorrea";
  ajax_field_list[24] = "nariz_sangrado";
  ajax_field_list[25] = "nariz_otro";
  ajax_field_list[26] = "boca_mucosa_oral";
  ajax_field_list[27] = "boca_dentadura";
  ajax_field_list[28] = "boca_otro";
  ajax_field_list[29] = "cuello_movilidad";
  ajax_field_list[30] = "cuello_masas";
  ajax_field_list[31] = "cuello_adenopatias";
  ajax_field_list[32] = "cuello_ing_yugular";
  ajax_field_list[33] = "cuello_otro";
  ajax_field_list[34] = "torax_expansion";
  ajax_field_list[35] = "torax_ganglios";
  ajax_field_list[36] = "torax_mamas";
  ajax_field_list[37] = "torax_otro";
  ajax_field_list[38] = "cardio_ruidos";
  ajax_field_list[39] = "cardio_auscultacion";
  ajax_field_list[40] = "cardio_otros";
  ajax_field_list[41] = "abdomen_inspeccion";
  ajax_field_list[42] = "abdomen_palpacion";
  ajax_field_list[43] = "abdomen_auscultacion";
  ajax_field_list[44] = "abdomen_otros";
  ajax_field_list[45] = "genitales_externos";
  ajax_field_list[46] = "genitales_tacto";
  ajax_field_list[47] = "genitales_otro";
  ajax_field_list[48] = "osteomus_articulaciones";
  ajax_field_list[49] = "osteomus_otro";
  ajax_field_list[50] = "piel_faneras";
  ajax_field_list[51] = "piel_otro";
  ajax_field_list[52] = "neuro_fuerza";
  ajax_field_list[53] = "neuro_sensibilidad";
  ajax_field_list[54] = "neuro_otro";
  ajax_field_list[55] = "extrem_inspeccion";
  ajax_field_list[56] = "extrem_deformidad";
  ajax_field_list[57] = "extrem_edemas";
  ajax_field_list[58] = "extrem_otros";
  ajax_field_list[59] = "otros_hallazgos";
  ajax_field_list[60] = "consulta";
  ajax_field_list[61] = "control";
  ajax_field_list[62] = "alturas_romberg";
  ajax_field_list[63] = "alturas_dedonariz";
  ajax_field_list[64] = "alturas_marchaciegas";
  ajax_field_list[65] = "alturas_escalones";
  ajax_field_list[66] = "alturas_observaciones";
  ajax_field_list[67] = "postura_simetria_homb";
  ajax_field_list[68] = "postura_simetria_cadera";
  ajax_field_list[69] = "postura_abdomen";
  ajax_field_list[70] = "postura_cabeza";
  ajax_field_list[71] = "postura_hombros";
  ajax_field_list[72] = "postura_miembrosinf";
  ajax_field_list[73] = "postura_miembrossup";
  ajax_field_list[74] = "postura_pelvis";
  ajax_field_list[75] = "postura_tronco";
  ajax_field_list[76] = "postura_otros";
  ajax_field_list[77] = "arcos_codo_ext_180";
  ajax_field_list[78] = "arcos_codo_flex_145";
  ajax_field_list[79] = "arcos_codo_prona_90";
  ajax_field_list[80] = "arcos_codo_supina_90";
  ajax_field_list[81] = "arcos_cuello_cervical_ext30";
  ajax_field_list[82] = "arcos_cuello_cervical_inc30";
  ajax_field_list[83] = "arcos_cuello_cervical_rot30";
  ajax_field_list[84] = "arcos_dedos_mano_abduc_20";
  ajax_field_list[85] = "arcos_dedos_mano_ext40";
  ajax_field_list[86] = "arcos_dedos_mano_flex90";
  ajax_field_list[87] = "arcos_hombro_abdu_180";
  ajax_field_list[88] = "arcos_hombro_abdu_3045";
  ajax_field_list[89] = "arcos_hombro_circundiccion360";
  ajax_field_list[90] = "arcos_hombro_ext30";
  ajax_field_list[91] = "arcos_hombro_flex180";
  ajax_field_list[92] = "arcos_hombro_rota_ext90";
  ajax_field_list[93] = "arcos_hombro_rota_int90";
  ajax_field_list[94] = "arcos_muneca_desv_ext45";
  ajax_field_list[95] = "arcos_muneca_desv_int15";
  ajax_field_list[96] = "arcos_muneca_flex_dors_80";
  ajax_field_list[97] = "arcos_muneca_flex_pal_85";
  ajax_field_list[98] = "miemsup_finkel_d";
  ajax_field_list[99] = "miemsup_finkel_i";
  ajax_field_list[100] = "miemsup_tinel_d";
  ajax_field_list[101] = "miemsup__tinel_i";
  ajax_field_list[102] = "miemsup_phalen_d";
  ajax_field_list[103] = "miemsup_phalen_i";
  ajax_field_list[104] = "miemsup_pinz_der";
  ajax_field_list[105] = "miemsup_pinz_izq";
  ajax_field_list[106] = "miemsup_epicon_d";
  ajax_field_list[107] = "miemsup_epicon_i";
  ajax_field_list[108] = "miemsup_otro";
  ajax_field_list[109] = "mieminf_lassegue_d";
  ajax_field_list[110] = "miemsup_lassegue_i";
  ajax_field_list[111] = "miemsup_pulsos_per";
  ajax_field_list[112] = "miemsup_otros";
  ajax_field_list[113] = "columna_cifosis_dorsal";
  ajax_field_list[114] = "columna_espalda_plana";
  ajax_field_list[115] = "columna_lordosis_cervical";
  ajax_field_list[116] = "columna_lordosis_lumbar";
  ajax_field_list[117] = "columna_rectificacion";
  ajax_field_list[118] = "columna_rotoescoliosis";
  ajax_field_list[119] = "columna_prueba_schrober";
  ajax_field_list[120] = "columna_alineacion";
  ajax_field_list[121] = "columna_testwells";
  ajax_field_list[122] = "columna_flex_lateral";
  ajax_field_list[123] = "columna_rotacion";
  ajax_field_list[124] = "columna_dolor";
  ajax_field_list[125] = "columna_masas";
  ajax_field_list[126] = "columna_otros";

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
  ajax_block_list[16] = "16";
  ajax_block_list[17] = "17";
  ajax_block_list[18] = "18";
  ajax_block_list[19] = "19";
  ajax_block_list[20] = "20";
  ajax_block_list[21] = "21";
  ajax_block_list[22] = "22";

  var ajax_error_list = {
    "sv_presion_sistolica": {"label": "Presión sistólica (mm/Hg)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sv_presion_diastolica": {"label": "Presión diastólica (mm/Hg)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sv_frec_respiratoria": {"label": "Frecuencia respiratoria", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sv_frec_cardiaca": {"label": "Frecuencia cardiaca", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "sv_temperatura": {"label": "Temperatura  (ºC)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "id_examenfisico": {"label": "Id Examenfisico", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "typ_peso": {"label": "Peso (Kg)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "typ_talla": {"label": "Talla (cm)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "typ_imc": {"label": "IMC (Kg/m2)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "typ_perimetro_abdominal": {"label": "Perímetro abdominal", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "typ_interpretacion": {"label": "Interpretación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "typ_lateralidad_dominante": {"label": "Lateralidad dominante", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cabeza_cuero_cabelludo": {"label": "Cuero cabelludo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cabeza_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ojos_escleras": {"label": "Escleras color", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ojos_estrabismo": {"label": "Estrabismo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ojos_hiperemia": {"label": "Hiperemia conjuntival", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ojos_pupilas": {"label": "Pupilas - Normoreactivas a la luz", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "ojos_otro": {"label": " Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "oidos_exam_externo": {"label": "Examen externo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "oidos_timpanos": {"label": "Tímpanos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "oidos_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nariz_tabique": {"label": "Tabique", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nariz_rinorrea": {"label": "Rinorrea", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nariz_sangrado": {"label": "Sangrado (epistaxis)", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "nariz_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "boca_mucosa_oral": {"label": "Mucosa oral", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "boca_dentadura": {"label": "Dentadura", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "boca_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cuello_movilidad": {"label": "Movilidad", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cuello_masas": {"label": "Masas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cuello_adenopatias": {"label": "Adenopatias", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cuello_ing_yugular": {"label": "Ingurgitación yugular", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cuello_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "torax_expansion": {"label": "Expansión torácica", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "torax_ganglios": {"label": "Ganglios axilares", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "torax_mamas": {"label": "Mamas y pezón", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "torax_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cardio_ruidos": {"label": "Ruidos Cardiacos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cardio_auscultacion": {"label": "Auscultacion pulmonar", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "cardio_otros": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "abdomen_inspeccion": {"label": "Inspección", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "abdomen_palpacion": {"label": "Palpación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "abdomen_auscultacion": {"label": "Auscultación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "abdomen_otros": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "genitales_externos": {"label": "Genitales externos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "genitales_tacto": {"label": "Tacto vaginal", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "genitales_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "osteomus_articulaciones": {"label": "Articulaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "osteomus_otro": {"label": "Otro", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "piel_faneras": {"label": "Piel y faneras", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "piel_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "neuro_fuerza": {"label": "Fuerza muscular", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "neuro_sensibilidad": {"label": "Sensibilidad", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "neuro_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "extrem_inspeccion": {"label": "Inspección", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "extrem_deformidad": {"label": "Deformidad", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "extrem_edemas": {"label": " Edemas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "extrem_otros": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "otros_hallazgos": {"label": "Otros Hallazgos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "consulta": {"label": "Consulta", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "control": {"label": "Control", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "alturas_romberg": {"label": "Prueba de Romberg", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "alturas_dedonariz": {"label": "Prueba Dedo Nariz", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "alturas_marchaciegas": {"label": "Marcha a Ciegas", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "alturas_escalones": {"label": "Subida de Escalones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "alturas_observaciones": {"label": "Observaciones", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_simetria_homb": {"label": "Simetría de hombros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_simetria_cadera": {"label": "Simetría de cadera", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_abdomen": {"label": "Abdomen", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_cabeza": {"label": "Cabeza", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_hombros": {"label": "Hombros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_miembrosinf": {"label": "Miembros Inferiores", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_miembrossup": {"label": "Miembros Superiores", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_pelvis": {"label": "Pelvis", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_tronco": {"label": "Tronco", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "postura_otros": {"label": "Otros Hallazgos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_codo_ext_180": {"label": " Codo Extensión 180°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_codo_flex_145": {"label": " Codo Flexión 145°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_codo_prona_90": {"label": " Codo Pronación 90°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_codo_supina_90": {"label": "Codo Supina 90°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_cuello_cervical_ext30": {"label": "Cuello Región Cervical Extensión 30°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_cuello_cervical_inc30": {"label": " Cuello Región Cervical Inclinación 30°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_cuello_cervical_rot30": {"label": "Cuello Región Cervical Rotación 30°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_dedos_mano_abduc_20": {"label": "Dedos de la Mano Abducción 20°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_dedos_mano_ext40": {"label": " Dedos de la Mano Extensión 40°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_dedos_mano_flex90": {"label": "Dedos de la Mano Flexión 90°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_abdu_180": {"label": "Hombro Abducción 180°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_abdu_3045": {"label": " Hombro Abducción° 30° - 45°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_circundiccion360": {"label": "Hombro Circundicción 360°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_ext30": {"label": "Hombro Extensión 30°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_flex180": {"label": " Hombro Flexión 180°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_rota_ext90": {"label": "Hombro Rotación Externa 90°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_hombro_rota_int90": {"label": "Hombro Rotación Interna 90°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_muneca_desv_ext45": {"label": "Muñeca Desviación Exterena 45°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_muneca_desv_int15": {"label": " Muñeeca Desviación Interna 15°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_muneca_flex_dors_80": {"label": " Muñeca Flexión Dorsal 80°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "arcos_muneca_flex_pal_85": {"label": "Muñeca Flexión Palmar 85°", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_finkel_d": {"label": "Finkelstein derecho", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_finkel_i": {"label": "Finkelstein izquierdo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_tinel_d": {"label": "Tinel derecho", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup__tinel_i": {"label": "Tinel izquierdo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_phalen_d": {"label": "Phalen derecho", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_phalen_i": {"label": "Phalen izquierdo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_pinz_der": {"label": "Pinzamiento subacromial derecho", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_pinz_izq": {"label": "Pinzamiento subacromial izquierdo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_epicon_d": {"label": "Prueba para epicondilitis derecho", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_epicon_i": {"label": "Prueba para epicondilitis izquierda", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_otro": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "mieminf_lassegue_d": {"label": "Lassegue derecho", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_lassegue_i": {"label": "Lassegue izquierdo", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_pulsos_per": {"label": "Pulsos periféricos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "miemsup_otros": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_cifosis_dorsal": {"label": "Cifósis dorsal", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_espalda_plana": {"label": "Espalda plana", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_lordosis_cervical": {"label": "Lordósis cervical", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_lordosis_lumbar": {"label": "Lordósis lumbar", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_rectificacion": {"label": "Rectificación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_rotoescoliosis": {"label": "Rotoescoliosis", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_prueba_schrober": {"label": "Prueba Schrober", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_alineacion": {"label": "Alineación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_testwells": {"label": "Test de Wells", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_flex_lateral": {"label": "Flexión Lateral", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_rotacion": {"label": "Rotación", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_dolor": {"label": "Dolor", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_masas": {"label": "Masas o espasmos", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5},
    "columna_otros": {"label": "Otros", "valid": new Array(), "onblur": new Array(), "onchange": new Array(), "onclick": new Array(), "onfocus": new Array(), "timeout": 5}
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
    "15": "hidden_bloco_15",
    "16": "hidden_bloco_16",
    "17": "hidden_bloco_17",
    "18": "hidden_bloco_18",
    "19": "hidden_bloco_19",
    "20": "hidden_bloco_20",
    "21": "hidden_bloco_21",
    "22": "hidden_bloco_22"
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
    "hidden_bloco_15": "",
    "hidden_bloco_16": "",
    "hidden_bloco_17": "",
    "hidden_bloco_18": "",
    "hidden_bloco_19": "",
    "hidden_bloco_20": "",
    "hidden_bloco_21": "",
    "hidden_bloco_22": ""
  };

  var ajax_field_mult = {
    "sv_presion_sistolica": new Array(),
    "sv_presion_diastolica": new Array(),
    "sv_frec_respiratoria": new Array(),
    "sv_frec_cardiaca": new Array(),
    "sv_temperatura": new Array(),
    "id_examenfisico": new Array(),
    "typ_peso": new Array(),
    "typ_talla": new Array(),
    "typ_imc": new Array(),
    "typ_perimetro_abdominal": new Array(),
    "typ_interpretacion": new Array(),
    "typ_lateralidad_dominante": new Array(),
    "cabeza_cuero_cabelludo": new Array(),
    "cabeza_otro": new Array(),
    "ojos_escleras": new Array(),
    "ojos_estrabismo": new Array(),
    "ojos_hiperemia": new Array(),
    "ojos_pupilas": new Array(),
    "ojos_otro": new Array(),
    "oidos_exam_externo": new Array(),
    "oidos_timpanos": new Array(),
    "oidos_otro": new Array(),
    "nariz_tabique": new Array(),
    "nariz_rinorrea": new Array(),
    "nariz_sangrado": new Array(),
    "nariz_otro": new Array(),
    "boca_mucosa_oral": new Array(),
    "boca_dentadura": new Array(),
    "boca_otro": new Array(),
    "cuello_movilidad": new Array(),
    "cuello_masas": new Array(),
    "cuello_adenopatias": new Array(),
    "cuello_ing_yugular": new Array(),
    "cuello_otro": new Array(),
    "torax_expansion": new Array(),
    "torax_ganglios": new Array(),
    "torax_mamas": new Array(),
    "torax_otro": new Array(),
    "cardio_ruidos": new Array(),
    "cardio_auscultacion": new Array(),
    "cardio_otros": new Array(),
    "abdomen_inspeccion": new Array(),
    "abdomen_palpacion": new Array(),
    "abdomen_auscultacion": new Array(),
    "abdomen_otros": new Array(),
    "genitales_externos": new Array(),
    "genitales_tacto": new Array(),
    "genitales_otro": new Array(),
    "osteomus_articulaciones": new Array(),
    "osteomus_otro": new Array(),
    "piel_faneras": new Array(),
    "piel_otro": new Array(),
    "neuro_fuerza": new Array(),
    "neuro_sensibilidad": new Array(),
    "neuro_otro": new Array(),
    "extrem_inspeccion": new Array(),
    "extrem_deformidad": new Array(),
    "extrem_edemas": new Array(),
    "extrem_otros": new Array(),
    "otros_hallazgos": new Array(),
    "consulta": new Array(),
    "control": new Array(),
    "alturas_romberg": new Array(),
    "alturas_dedonariz": new Array(),
    "alturas_marchaciegas": new Array(),
    "alturas_escalones": new Array(),
    "alturas_observaciones": new Array(),
    "postura_simetria_homb": new Array(),
    "postura_simetria_cadera": new Array(),
    "postura_abdomen": new Array(),
    "postura_cabeza": new Array(),
    "postura_hombros": new Array(),
    "postura_miembrosinf": new Array(),
    "postura_miembrossup": new Array(),
    "postura_pelvis": new Array(),
    "postura_tronco": new Array(),
    "postura_otros": new Array(),
    "arcos_codo_ext_180": new Array(),
    "arcos_codo_flex_145": new Array(),
    "arcos_codo_prona_90": new Array(),
    "arcos_codo_supina_90": new Array(),
    "arcos_cuello_cervical_ext30": new Array(),
    "arcos_cuello_cervical_inc30": new Array(),
    "arcos_cuello_cervical_rot30": new Array(),
    "arcos_dedos_mano_abduc_20": new Array(),
    "arcos_dedos_mano_ext40": new Array(),
    "arcos_dedos_mano_flex90": new Array(),
    "arcos_hombro_abdu_180": new Array(),
    "arcos_hombro_abdu_3045": new Array(),
    "arcos_hombro_circundiccion360": new Array(),
    "arcos_hombro_ext30": new Array(),
    "arcos_hombro_flex180": new Array(),
    "arcos_hombro_rota_ext90": new Array(),
    "arcos_hombro_rota_int90": new Array(),
    "arcos_muneca_desv_ext45": new Array(),
    "arcos_muneca_desv_int15": new Array(),
    "arcos_muneca_flex_dors_80": new Array(),
    "arcos_muneca_flex_pal_85": new Array(),
    "miemsup_finkel_d": new Array(),
    "miemsup_finkel_i": new Array(),
    "miemsup_tinel_d": new Array(),
    "miemsup__tinel_i": new Array(),
    "miemsup_phalen_d": new Array(),
    "miemsup_phalen_i": new Array(),
    "miemsup_pinz_der": new Array(),
    "miemsup_pinz_izq": new Array(),
    "miemsup_epicon_d": new Array(),
    "miemsup_epicon_i": new Array(),
    "miemsup_otro": new Array(),
    "mieminf_lassegue_d": new Array(),
    "miemsup_lassegue_i": new Array(),
    "miemsup_pulsos_per": new Array(),
    "miemsup_otros": new Array(),
    "columna_cifosis_dorsal": new Array(),
    "columna_espalda_plana": new Array(),
    "columna_lordosis_cervical": new Array(),
    "columna_lordosis_lumbar": new Array(),
    "columna_rectificacion": new Array(),
    "columna_rotoescoliosis": new Array(),
    "columna_prueba_schrober": new Array(),
    "columna_alineacion": new Array(),
    "columna_testwells": new Array(),
    "columna_flex_lateral": new Array(),
    "columna_rotacion": new Array(),
    "columna_dolor": new Array(),
    "columna_masas": new Array(),
    "columna_otros": new Array()
  };
  ajax_field_mult["sv_presion_sistolica"][1] = "sv_presion_sistolica";
  ajax_field_mult["sv_presion_diastolica"][1] = "sv_presion_diastolica";
  ajax_field_mult["sv_frec_respiratoria"][1] = "sv_frec_respiratoria";
  ajax_field_mult["sv_frec_cardiaca"][1] = "sv_frec_cardiaca";
  ajax_field_mult["sv_temperatura"][1] = "sv_temperatura";
  ajax_field_mult["id_examenfisico"][1] = "id_examenfisico";
  ajax_field_mult["typ_peso"][1] = "typ_peso";
  ajax_field_mult["typ_talla"][1] = "typ_talla";
  ajax_field_mult["typ_imc"][1] = "typ_imc";
  ajax_field_mult["typ_perimetro_abdominal"][1] = "typ_perimetro_abdominal";
  ajax_field_mult["typ_interpretacion"][1] = "typ_interpretacion";
  ajax_field_mult["typ_lateralidad_dominante"][1] = "typ_lateralidad_dominante";
  ajax_field_mult["cabeza_cuero_cabelludo"][1] = "cabeza_cuero_cabelludo";
  ajax_field_mult["cabeza_otro"][1] = "cabeza_otro";
  ajax_field_mult["ojos_escleras"][1] = "ojos_escleras";
  ajax_field_mult["ojos_estrabismo"][1] = "ojos_estrabismo";
  ajax_field_mult["ojos_hiperemia"][1] = "ojos_hiperemia";
  ajax_field_mult["ojos_pupilas"][1] = "ojos_pupilas";
  ajax_field_mult["ojos_otro"][1] = "ojos_otro";
  ajax_field_mult["oidos_exam_externo"][1] = "oidos_exam_externo";
  ajax_field_mult["oidos_timpanos"][1] = "oidos_timpanos";
  ajax_field_mult["oidos_otro"][1] = "oidos_otro";
  ajax_field_mult["nariz_tabique"][1] = "nariz_tabique";
  ajax_field_mult["nariz_rinorrea"][1] = "nariz_rinorrea";
  ajax_field_mult["nariz_sangrado"][1] = "nariz_sangrado";
  ajax_field_mult["nariz_otro"][1] = "nariz_otro";
  ajax_field_mult["boca_mucosa_oral"][1] = "boca_mucosa_oral";
  ajax_field_mult["boca_dentadura"][1] = "boca_dentadura";
  ajax_field_mult["boca_otro"][1] = "boca_otro";
  ajax_field_mult["cuello_movilidad"][1] = "cuello_movilidad";
  ajax_field_mult["cuello_masas"][1] = "cuello_masas";
  ajax_field_mult["cuello_adenopatias"][1] = "cuello_adenopatias";
  ajax_field_mult["cuello_ing_yugular"][1] = "cuello_ing_yugular";
  ajax_field_mult["cuello_otro"][1] = "cuello_otro";
  ajax_field_mult["torax_expansion"][1] = "torax_expansion";
  ajax_field_mult["torax_ganglios"][1] = "torax_ganglios";
  ajax_field_mult["torax_mamas"][1] = "torax_mamas";
  ajax_field_mult["torax_otro"][1] = "torax_otro";
  ajax_field_mult["cardio_ruidos"][1] = "cardio_ruidos";
  ajax_field_mult["cardio_auscultacion"][1] = "cardio_auscultacion";
  ajax_field_mult["cardio_otros"][1] = "cardio_otros";
  ajax_field_mult["abdomen_inspeccion"][1] = "abdomen_inspeccion";
  ajax_field_mult["abdomen_palpacion"][1] = "abdomen_palpacion";
  ajax_field_mult["abdomen_auscultacion"][1] = "abdomen_auscultacion";
  ajax_field_mult["abdomen_otros"][1] = "abdomen_otros";
  ajax_field_mult["genitales_externos"][1] = "genitales_externos";
  ajax_field_mult["genitales_tacto"][1] = "genitales_tacto";
  ajax_field_mult["genitales_otro"][1] = "genitales_otro";
  ajax_field_mult["osteomus_articulaciones"][1] = "osteomus_articulaciones";
  ajax_field_mult["osteomus_otro"][1] = "osteomus_otro";
  ajax_field_mult["piel_faneras"][1] = "piel_faneras";
  ajax_field_mult["piel_otro"][1] = "piel_otro";
  ajax_field_mult["neuro_fuerza"][1] = "neuro_fuerza";
  ajax_field_mult["neuro_sensibilidad"][1] = "neuro_sensibilidad";
  ajax_field_mult["neuro_otro"][1] = "neuro_otro";
  ajax_field_mult["extrem_inspeccion"][1] = "extrem_inspeccion";
  ajax_field_mult["extrem_deformidad"][1] = "extrem_deformidad";
  ajax_field_mult["extrem_edemas"][1] = "extrem_edemas";
  ajax_field_mult["extrem_otros"][1] = "extrem_otros";
  ajax_field_mult["otros_hallazgos"][1] = "otros_hallazgos";
  ajax_field_mult["consulta"][1] = "consulta";
  ajax_field_mult["control"][1] = "control";
  ajax_field_mult["alturas_romberg"][1] = "alturas_romberg";
  ajax_field_mult["alturas_dedonariz"][1] = "alturas_dedonariz";
  ajax_field_mult["alturas_marchaciegas"][1] = "alturas_marchaciegas";
  ajax_field_mult["alturas_escalones"][1] = "alturas_escalones";
  ajax_field_mult["alturas_observaciones"][1] = "alturas_observaciones";
  ajax_field_mult["postura_simetria_homb"][1] = "postura_simetria_homb";
  ajax_field_mult["postura_simetria_cadera"][1] = "postura_simetria_cadera";
  ajax_field_mult["postura_abdomen"][1] = "postura_abdomen";
  ajax_field_mult["postura_cabeza"][1] = "postura_cabeza";
  ajax_field_mult["postura_hombros"][1] = "postura_hombros";
  ajax_field_mult["postura_miembrosinf"][1] = "postura_miembrosinf";
  ajax_field_mult["postura_miembrossup"][1] = "postura_miembrossup";
  ajax_field_mult["postura_pelvis"][1] = "postura_pelvis";
  ajax_field_mult["postura_tronco"][1] = "postura_tronco";
  ajax_field_mult["postura_otros"][1] = "postura_otros";
  ajax_field_mult["arcos_codo_ext_180"][1] = "arcos_codo_ext_180";
  ajax_field_mult["arcos_codo_flex_145"][1] = "arcos_codo_flex_145";
  ajax_field_mult["arcos_codo_prona_90"][1] = "arcos_codo_prona_90";
  ajax_field_mult["arcos_codo_supina_90"][1] = "arcos_codo_supina_90";
  ajax_field_mult["arcos_cuello_cervical_ext30"][1] = "arcos_cuello_cervical_ext30";
  ajax_field_mult["arcos_cuello_cervical_inc30"][1] = "arcos_cuello_cervical_inc30";
  ajax_field_mult["arcos_cuello_cervical_rot30"][1] = "arcos_cuello_cervical_rot30";
  ajax_field_mult["arcos_dedos_mano_abduc_20"][1] = "arcos_dedos_mano_abduc_20";
  ajax_field_mult["arcos_dedos_mano_ext40"][1] = "arcos_dedos_mano_ext40";
  ajax_field_mult["arcos_dedos_mano_flex90"][1] = "arcos_dedos_mano_flex90";
  ajax_field_mult["arcos_hombro_abdu_180"][1] = "arcos_hombro_abdu_180";
  ajax_field_mult["arcos_hombro_abdu_3045"][1] = "arcos_hombro_abdu_3045";
  ajax_field_mult["arcos_hombro_circundiccion360"][1] = "arcos_hombro_circundiccion360";
  ajax_field_mult["arcos_hombro_ext30"][1] = "arcos_hombro_ext30";
  ajax_field_mult["arcos_hombro_flex180"][1] = "arcos_hombro_flex180";
  ajax_field_mult["arcos_hombro_rota_ext90"][1] = "arcos_hombro_rota_ext90";
  ajax_field_mult["arcos_hombro_rota_int90"][1] = "arcos_hombro_rota_int90";
  ajax_field_mult["arcos_muneca_desv_ext45"][1] = "arcos_muneca_desv_ext45";
  ajax_field_mult["arcos_muneca_desv_int15"][1] = "arcos_muneca_desv_int15";
  ajax_field_mult["arcos_muneca_flex_dors_80"][1] = "arcos_muneca_flex_dors_80";
  ajax_field_mult["arcos_muneca_flex_pal_85"][1] = "arcos_muneca_flex_pal_85";
  ajax_field_mult["miemsup_finkel_d"][1] = "miemsup_finkel_d";
  ajax_field_mult["miemsup_finkel_i"][1] = "miemsup_finkel_i";
  ajax_field_mult["miemsup_tinel_d"][1] = "miemsup_tinel_d";
  ajax_field_mult["miemsup__tinel_i"][1] = "miemsup__tinel_i";
  ajax_field_mult["miemsup_phalen_d"][1] = "miemsup_phalen_d";
  ajax_field_mult["miemsup_phalen_i"][1] = "miemsup_phalen_i";
  ajax_field_mult["miemsup_pinz_der"][1] = "miemsup_pinz_der";
  ajax_field_mult["miemsup_pinz_izq"][1] = "miemsup_pinz_izq";
  ajax_field_mult["miemsup_epicon_d"][1] = "miemsup_epicon_d";
  ajax_field_mult["miemsup_epicon_i"][1] = "miemsup_epicon_i";
  ajax_field_mult["miemsup_otro"][1] = "miemsup_otro";
  ajax_field_mult["mieminf_lassegue_d"][1] = "mieminf_lassegue_d";
  ajax_field_mult["miemsup_lassegue_i"][1] = "miemsup_lassegue_i";
  ajax_field_mult["miemsup_pulsos_per"][1] = "miemsup_pulsos_per";
  ajax_field_mult["miemsup_otros"][1] = "miemsup_otros";
  ajax_field_mult["columna_cifosis_dorsal"][1] = "columna_cifosis_dorsal";
  ajax_field_mult["columna_espalda_plana"][1] = "columna_espalda_plana";
  ajax_field_mult["columna_lordosis_cervical"][1] = "columna_lordosis_cervical";
  ajax_field_mult["columna_lordosis_lumbar"][1] = "columna_lordosis_lumbar";
  ajax_field_mult["columna_rectificacion"][1] = "columna_rectificacion";
  ajax_field_mult["columna_rotoescoliosis"][1] = "columna_rotoescoliosis";
  ajax_field_mult["columna_prueba_schrober"][1] = "columna_prueba_schrober";
  ajax_field_mult["columna_alineacion"][1] = "columna_alineacion";
  ajax_field_mult["columna_testwells"][1] = "columna_testwells";
  ajax_field_mult["columna_flex_lateral"][1] = "columna_flex_lateral";
  ajax_field_mult["columna_rotacion"][1] = "columna_rotacion";
  ajax_field_mult["columna_dolor"][1] = "columna_dolor";
  ajax_field_mult["columna_masas"][1] = "columna_masas";
  ajax_field_mult["columna_otros"][1] = "columna_otros";

  var ajax_field_id = {
    "sv_presion_sistolica": new Array("hidden_field_label_sv_presion_sistolica", "hidden_field_data_sv_presion_sistolica"),
    "sv_presion_diastolica": new Array("hidden_field_label_sv_presion_diastolica", "hidden_field_data_sv_presion_diastolica"),
    "sv_frec_respiratoria": new Array("hidden_field_label_sv_frec_respiratoria", "hidden_field_data_sv_frec_respiratoria"),
    "sv_frec_cardiaca": new Array("hidden_field_label_sv_frec_cardiaca", "hidden_field_data_sv_frec_cardiaca"),
    "sv_temperatura": new Array("hidden_field_label_sv_temperatura", "hidden_field_data_sv_temperatura"),
    "typ_peso": new Array("hidden_field_label_typ_peso", "hidden_field_data_typ_peso"),
    "typ_talla": new Array("hidden_field_label_typ_talla", "hidden_field_data_typ_talla"),
    "typ_imc": new Array("hidden_field_label_typ_imc", "hidden_field_data_typ_imc"),
    "typ_perimetro_abdominal": new Array("hidden_field_label_typ_perimetro_abdominal", "hidden_field_data_typ_perimetro_abdominal"),
    "typ_interpretacion": new Array("hidden_field_label_typ_interpretacion", "hidden_field_data_typ_interpretacion"),
    "typ_lateralidad_dominante": new Array("hidden_field_label_typ_lateralidad_dominante", "hidden_field_data_typ_lateralidad_dominante"),
    "cabeza_cuero_cabelludo": new Array("hidden_field_label_cabeza_cuero_cabelludo", "hidden_field_data_cabeza_cuero_cabelludo"),
    "cabeza_otro": new Array("hidden_field_label_cabeza_otro", "hidden_field_data_cabeza_otro"),
    "ojos_escleras": new Array("hidden_field_label_ojos_escleras", "hidden_field_data_ojos_escleras"),
    "ojos_estrabismo": new Array("hidden_field_label_ojos_estrabismo", "hidden_field_data_ojos_estrabismo"),
    "ojos_hiperemia": new Array("hidden_field_label_ojos_hiperemia", "hidden_field_data_ojos_hiperemia"),
    "ojos_pupilas": new Array("hidden_field_label_ojos_pupilas", "hidden_field_data_ojos_pupilas"),
    "ojos_otro": new Array("hidden_field_label_ojos_otro", "hidden_field_data_ojos_otro"),
    "oidos_exam_externo": new Array("hidden_field_label_oidos_exam_externo", "hidden_field_data_oidos_exam_externo"),
    "oidos_timpanos": new Array("hidden_field_label_oidos_timpanos", "hidden_field_data_oidos_timpanos"),
    "oidos_otro": new Array("hidden_field_label_oidos_otro", "hidden_field_data_oidos_otro"),
    "nariz_tabique": new Array("hidden_field_label_nariz_tabique", "hidden_field_data_nariz_tabique"),
    "nariz_rinorrea": new Array("hidden_field_label_nariz_rinorrea", "hidden_field_data_nariz_rinorrea"),
    "nariz_sangrado": new Array("hidden_field_label_nariz_sangrado", "hidden_field_data_nariz_sangrado"),
    "nariz_otro": new Array("hidden_field_label_nariz_otro", "hidden_field_data_nariz_otro"),
    "boca_mucosa_oral": new Array("hidden_field_label_boca_mucosa_oral", "hidden_field_data_boca_mucosa_oral"),
    "boca_dentadura": new Array("hidden_field_label_boca_dentadura", "hidden_field_data_boca_dentadura"),
    "boca_otro": new Array("hidden_field_label_boca_otro", "hidden_field_data_boca_otro"),
    "cuello_movilidad": new Array("hidden_field_label_cuello_movilidad", "hidden_field_data_cuello_movilidad"),
    "cuello_masas": new Array("hidden_field_label_cuello_masas", "hidden_field_data_cuello_masas"),
    "cuello_adenopatias": new Array("hidden_field_label_cuello_adenopatias", "hidden_field_data_cuello_adenopatias"),
    "cuello_ing_yugular": new Array("hidden_field_label_cuello_ing_yugular", "hidden_field_data_cuello_ing_yugular"),
    "cuello_otro": new Array("hidden_field_label_cuello_otro", "hidden_field_data_cuello_otro"),
    "torax_expansion": new Array("hidden_field_label_torax_expansion", "hidden_field_data_torax_expansion"),
    "torax_ganglios": new Array("hidden_field_label_torax_ganglios", "hidden_field_data_torax_ganglios"),
    "torax_mamas": new Array("hidden_field_label_torax_mamas", "hidden_field_data_torax_mamas"),
    "torax_otro": new Array("hidden_field_label_torax_otro", "hidden_field_data_torax_otro"),
    "cardio_ruidos": new Array("hidden_field_label_cardio_ruidos", "hidden_field_data_cardio_ruidos"),
    "cardio_auscultacion": new Array("hidden_field_label_cardio_auscultacion", "hidden_field_data_cardio_auscultacion"),
    "cardio_otros": new Array("hidden_field_label_cardio_otros", "hidden_field_data_cardio_otros"),
    "abdomen_inspeccion": new Array("hidden_field_label_abdomen_inspeccion", "hidden_field_data_abdomen_inspeccion"),
    "abdomen_palpacion": new Array("hidden_field_label_abdomen_palpacion", "hidden_field_data_abdomen_palpacion"),
    "abdomen_auscultacion": new Array("hidden_field_label_abdomen_auscultacion", "hidden_field_data_abdomen_auscultacion"),
    "abdomen_otros": new Array("hidden_field_label_abdomen_otros", "hidden_field_data_abdomen_otros"),
    "genitales_externos": new Array("hidden_field_label_genitales_externos", "hidden_field_data_genitales_externos"),
    "genitales_tacto": new Array("hidden_field_label_genitales_tacto", "hidden_field_data_genitales_tacto"),
    "genitales_otro": new Array("hidden_field_label_genitales_otro", "hidden_field_data_genitales_otro"),
    "osteomus_articulaciones": new Array("hidden_field_label_osteomus_articulaciones", "hidden_field_data_osteomus_articulaciones"),
    "osteomus_otro": new Array("hidden_field_label_osteomus_otro", "hidden_field_data_osteomus_otro"),
    "piel_faneras": new Array("hidden_field_label_piel_faneras", "hidden_field_data_piel_faneras"),
    "piel_otro": new Array("hidden_field_label_piel_otro", "hidden_field_data_piel_otro"),
    "neuro_fuerza": new Array("hidden_field_label_neuro_fuerza", "hidden_field_data_neuro_fuerza"),
    "neuro_sensibilidad": new Array("hidden_field_label_neuro_sensibilidad", "hidden_field_data_neuro_sensibilidad"),
    "neuro_otro": new Array("hidden_field_label_neuro_otro", "hidden_field_data_neuro_otro"),
    "extrem_inspeccion": new Array("hidden_field_label_extrem_inspeccion", "hidden_field_data_extrem_inspeccion"),
    "extrem_deformidad": new Array("hidden_field_label_extrem_deformidad", "hidden_field_data_extrem_deformidad"),
    "extrem_edemas": new Array("hidden_field_label_extrem_edemas", "hidden_field_data_extrem_edemas"),
    "extrem_otros": new Array("hidden_field_label_extrem_otros", "hidden_field_data_extrem_otros"),
    "otros_hallazgos": new Array("hidden_field_label_otros_hallazgos", "hidden_field_data_otros_hallazgos"),
    "alturas_romberg": new Array("hidden_field_label_alturas_romberg", "hidden_field_data_alturas_romberg"),
    "alturas_dedonariz": new Array("hidden_field_label_alturas_dedonariz", "hidden_field_data_alturas_dedonariz"),
    "alturas_marchaciegas": new Array("hidden_field_label_alturas_marchaciegas", "hidden_field_data_alturas_marchaciegas"),
    "alturas_escalones": new Array("hidden_field_label_alturas_escalones", "hidden_field_data_alturas_escalones"),
    "alturas_observaciones": new Array("hidden_field_label_alturas_observaciones", "hidden_field_data_alturas_observaciones"),
    "postura_simetria_homb": new Array("hidden_field_label_postura_simetria_homb", "hidden_field_data_postura_simetria_homb"),
    "postura_simetria_cadera": new Array("hidden_field_label_postura_simetria_cadera", "hidden_field_data_postura_simetria_cadera"),
    "postura_abdomen": new Array("hidden_field_label_postura_abdomen", "hidden_field_data_postura_abdomen"),
    "postura_cabeza": new Array("hidden_field_label_postura_cabeza", "hidden_field_data_postura_cabeza"),
    "postura_hombros": new Array("hidden_field_label_postura_hombros", "hidden_field_data_postura_hombros"),
    "postura_miembrosinf": new Array("hidden_field_label_postura_miembrosinf", "hidden_field_data_postura_miembrosinf"),
    "postura_miembrossup": new Array("hidden_field_label_postura_miembrossup", "hidden_field_data_postura_miembrossup"),
    "postura_pelvis": new Array("hidden_field_label_postura_pelvis", "hidden_field_data_postura_pelvis"),
    "postura_tronco": new Array("hidden_field_label_postura_tronco", "hidden_field_data_postura_tronco"),
    "postura_otros": new Array("hidden_field_label_postura_otros", "hidden_field_data_postura_otros"),
    "arcos_codo_ext_180": new Array("hidden_field_label_arcos_codo_ext_180", "hidden_field_data_arcos_codo_ext_180"),
    "arcos_codo_flex_145": new Array("hidden_field_label_arcos_codo_flex_145", "hidden_field_data_arcos_codo_flex_145"),
    "arcos_codo_prona_90": new Array("hidden_field_label_arcos_codo_prona_90", "hidden_field_data_arcos_codo_prona_90"),
    "arcos_codo_supina_90": new Array("hidden_field_label_arcos_codo_supina_90", "hidden_field_data_arcos_codo_supina_90"),
    "arcos_cuello_cervical_ext30": new Array("hidden_field_label_arcos_cuello_cervical_ext30", "hidden_field_data_arcos_cuello_cervical_ext30"),
    "arcos_cuello_cervical_inc30": new Array("hidden_field_label_arcos_cuello_cervical_inc30", "hidden_field_data_arcos_cuello_cervical_inc30"),
    "arcos_cuello_cervical_rot30": new Array("hidden_field_label_arcos_cuello_cervical_rot30", "hidden_field_data_arcos_cuello_cervical_rot30"),
    "arcos_dedos_mano_abduc_20": new Array("hidden_field_label_arcos_dedos_mano_abduc_20", "hidden_field_data_arcos_dedos_mano_abduc_20"),
    "arcos_dedos_mano_ext40": new Array("hidden_field_label_arcos_dedos_mano_ext40", "hidden_field_data_arcos_dedos_mano_ext40"),
    "arcos_dedos_mano_flex90": new Array("hidden_field_label_arcos_dedos_mano_flex90", "hidden_field_data_arcos_dedos_mano_flex90"),
    "arcos_hombro_abdu_180": new Array("hidden_field_label_arcos_hombro_abdu_180", "hidden_field_data_arcos_hombro_abdu_180"),
    "arcos_hombro_abdu_3045": new Array("hidden_field_label_arcos_hombro_abdu_3045", "hidden_field_data_arcos_hombro_abdu_3045"),
    "arcos_hombro_circundiccion360": new Array("hidden_field_label_arcos_hombro_circundiccion360", "hidden_field_data_arcos_hombro_circundiccion360"),
    "arcos_hombro_ext30": new Array("hidden_field_label_arcos_hombro_ext30", "hidden_field_data_arcos_hombro_ext30"),
    "arcos_hombro_flex180": new Array("hidden_field_label_arcos_hombro_flex180", "hidden_field_data_arcos_hombro_flex180"),
    "arcos_hombro_rota_ext90": new Array("hidden_field_label_arcos_hombro_rota_ext90", "hidden_field_data_arcos_hombro_rota_ext90"),
    "arcos_hombro_rota_int90": new Array("hidden_field_label_arcos_hombro_rota_int90", "hidden_field_data_arcos_hombro_rota_int90"),
    "arcos_muneca_desv_ext45": new Array("hidden_field_label_arcos_muneca_desv_ext45", "hidden_field_data_arcos_muneca_desv_ext45"),
    "arcos_muneca_desv_int15": new Array("hidden_field_label_arcos_muneca_desv_int15", "hidden_field_data_arcos_muneca_desv_int15"),
    "arcos_muneca_flex_dors_80": new Array("hidden_field_label_arcos_muneca_flex_dors_80", "hidden_field_data_arcos_muneca_flex_dors_80"),
    "arcos_muneca_flex_pal_85": new Array("hidden_field_label_arcos_muneca_flex_pal_85", "hidden_field_data_arcos_muneca_flex_pal_85"),
    "miemsup_finkel_d": new Array("hidden_field_label_miemsup_finkel_d", "hidden_field_data_miemsup_finkel_d"),
    "miemsup_finkel_i": new Array("hidden_field_label_miemsup_finkel_i", "hidden_field_data_miemsup_finkel_i"),
    "miemsup_tinel_d": new Array("hidden_field_label_miemsup_tinel_d", "hidden_field_data_miemsup_tinel_d"),
    "miemsup__tinel_i": new Array("hidden_field_label_miemsup__tinel_i", "hidden_field_data_miemsup__tinel_i"),
    "miemsup_phalen_d": new Array("hidden_field_label_miemsup_phalen_d", "hidden_field_data_miemsup_phalen_d"),
    "miemsup_phalen_i": new Array("hidden_field_label_miemsup_phalen_i", "hidden_field_data_miemsup_phalen_i"),
    "miemsup_pinz_der": new Array("hidden_field_label_miemsup_pinz_der", "hidden_field_data_miemsup_pinz_der"),
    "miemsup_pinz_izq": new Array("hidden_field_label_miemsup_pinz_izq", "hidden_field_data_miemsup_pinz_izq"),
    "miemsup_epicon_d": new Array("hidden_field_label_miemsup_epicon_d", "hidden_field_data_miemsup_epicon_d"),
    "miemsup_epicon_i": new Array("hidden_field_label_miemsup_epicon_i", "hidden_field_data_miemsup_epicon_i"),
    "miemsup_otro": new Array("hidden_field_label_miemsup_otro", "hidden_field_data_miemsup_otro"),
    "mieminf_lassegue_d": new Array("hidden_field_label_mieminf_lassegue_d", "hidden_field_data_mieminf_lassegue_d"),
    "miemsup_lassegue_i": new Array("hidden_field_label_miemsup_lassegue_i", "hidden_field_data_miemsup_lassegue_i"),
    "miemsup_pulsos_per": new Array("hidden_field_label_miemsup_pulsos_per", "hidden_field_data_miemsup_pulsos_per"),
    "miemsup_otros": new Array("hidden_field_label_miemsup_otros", "hidden_field_data_miemsup_otros"),
    "columna_cifosis_dorsal": new Array("hidden_field_label_columna_cifosis_dorsal", "hidden_field_data_columna_cifosis_dorsal"),
    "columna_espalda_plana": new Array("hidden_field_label_columna_espalda_plana", "hidden_field_data_columna_espalda_plana"),
    "columna_lordosis_cervical": new Array("hidden_field_label_columna_lordosis_cervical", "hidden_field_data_columna_lordosis_cervical"),
    "columna_lordosis_lumbar": new Array("hidden_field_label_columna_lordosis_lumbar", "hidden_field_data_columna_lordosis_lumbar"),
    "columna_rectificacion": new Array("hidden_field_label_columna_rectificacion", "hidden_field_data_columna_rectificacion"),
    "columna_rotoescoliosis": new Array("hidden_field_label_columna_rotoescoliosis", "hidden_field_data_columna_rotoescoliosis"),
    "columna_prueba_schrober": new Array("hidden_field_label_columna_prueba_schrober", "hidden_field_data_columna_prueba_schrober"),
    "columna_alineacion": new Array("hidden_field_label_columna_alineacion", "hidden_field_data_columna_alineacion"),
    "columna_testwells": new Array("hidden_field_label_columna_testwells", "hidden_field_data_columna_testwells"),
    "columna_flex_lateral": new Array("hidden_field_label_columna_flex_lateral", "hidden_field_data_columna_flex_lateral"),
    "columna_rotacion": new Array("hidden_field_label_columna_rotacion", "hidden_field_data_columna_rotacion"),
    "columna_dolor": new Array("hidden_field_label_columna_dolor", "hidden_field_data_columna_dolor"),
    "columna_masas": new Array("hidden_field_label_columna_masas", "hidden_field_data_columna_masas"),
    "columna_otros": new Array("hidden_field_label_columna_otros", "hidden_field_data_columna_otros")
  };

  var ajax_read_only = {
    "sv_presion_sistolica": "off",
    "sv_presion_diastolica": "off",
    "sv_frec_respiratoria": "off",
    "sv_frec_cardiaca": "off",
    "sv_temperatura": "off",
    "id_examenfisico": "on",
    "typ_peso": "off",
    "typ_talla": "off",
    "typ_imc": "off",
    "typ_perimetro_abdominal": "off",
    "typ_interpretacion": "off",
    "typ_lateralidad_dominante": "off",
    "cabeza_cuero_cabelludo": "off",
    "cabeza_otro": "off",
    "ojos_escleras": "off",
    "ojos_estrabismo": "off",
    "ojos_hiperemia": "off",
    "ojos_pupilas": "off",
    "ojos_otro": "off",
    "oidos_exam_externo": "off",
    "oidos_timpanos": "off",
    "oidos_otro": "off",
    "nariz_tabique": "off",
    "nariz_rinorrea": "off",
    "nariz_sangrado": "off",
    "nariz_otro": "off",
    "boca_mucosa_oral": "off",
    "boca_dentadura": "off",
    "boca_otro": "off",
    "cuello_movilidad": "off",
    "cuello_masas": "off",
    "cuello_adenopatias": "off",
    "cuello_ing_yugular": "off",
    "cuello_otro": "off",
    "torax_expansion": "off",
    "torax_ganglios": "off",
    "torax_mamas": "off",
    "torax_otro": "off",
    "cardio_ruidos": "off",
    "cardio_auscultacion": "off",
    "cardio_otros": "off",
    "abdomen_inspeccion": "off",
    "abdomen_palpacion": "off",
    "abdomen_auscultacion": "off",
    "abdomen_otros": "off",
    "genitales_externos": "off",
    "genitales_tacto": "off",
    "genitales_otro": "off",
    "osteomus_articulaciones": "off",
    "osteomus_otro": "off",
    "piel_faneras": "off",
    "piel_otro": "off",
    "neuro_fuerza": "off",
    "neuro_sensibilidad": "off",
    "neuro_otro": "off",
    "extrem_inspeccion": "off",
    "extrem_deformidad": "off",
    "extrem_edemas": "off",
    "extrem_otros": "off",
    "otros_hallazgos": "off",
    "consulta": "off",
    "control": "off",
    "alturas_romberg": "off",
    "alturas_dedonariz": "off",
    "alturas_marchaciegas": "off",
    "alturas_escalones": "off",
    "alturas_observaciones": "off",
    "postura_simetria_homb": "off",
    "postura_simetria_cadera": "off",
    "postura_abdomen": "off",
    "postura_cabeza": "off",
    "postura_hombros": "off",
    "postura_miembrosinf": "off",
    "postura_miembrossup": "off",
    "postura_pelvis": "off",
    "postura_tronco": "off",
    "postura_otros": "off",
    "arcos_codo_ext_180": "off",
    "arcos_codo_flex_145": "off",
    "arcos_codo_prona_90": "off",
    "arcos_codo_supina_90": "off",
    "arcos_cuello_cervical_ext30": "off",
    "arcos_cuello_cervical_inc30": "off",
    "arcos_cuello_cervical_rot30": "off",
    "arcos_dedos_mano_abduc_20": "off",
    "arcos_dedos_mano_ext40": "off",
    "arcos_dedos_mano_flex90": "off",
    "arcos_hombro_abdu_180": "off",
    "arcos_hombro_abdu_3045": "off",
    "arcos_hombro_circundiccion360": "off",
    "arcos_hombro_ext30": "off",
    "arcos_hombro_flex180": "off",
    "arcos_hombro_rota_ext90": "off",
    "arcos_hombro_rota_int90": "off",
    "arcos_muneca_desv_ext45": "off",
    "arcos_muneca_desv_int15": "off",
    "arcos_muneca_flex_dors_80": "off",
    "arcos_muneca_flex_pal_85": "off",
    "miemsup_finkel_d": "off",
    "miemsup_finkel_i": "off",
    "miemsup_tinel_d": "off",
    "miemsup__tinel_i": "off",
    "miemsup_phalen_d": "off",
    "miemsup_phalen_i": "off",
    "miemsup_pinz_der": "off",
    "miemsup_pinz_izq": "off",
    "miemsup_epicon_d": "off",
    "miemsup_epicon_i": "off",
    "miemsup_otro": "off",
    "mieminf_lassegue_d": "off",
    "miemsup_lassegue_i": "off",
    "miemsup_pulsos_per": "off",
    "miemsup_otros": "off",
    "columna_cifosis_dorsal": "off",
    "columna_espalda_plana": "off",
    "columna_lordosis_cervical": "off",
    "columna_lordosis_lumbar": "off",
    "columna_rectificacion": "off",
    "columna_rotoescoliosis": "off",
    "columna_prueba_schrober": "off",
    "columna_alineacion": "off",
    "columna_testwells": "off",
    "columna_flex_lateral": "off",
    "columna_rotacion": "off",
    "columna_dolor": "off",
    "columna_masas": "off",
    "columna_otros": "off"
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
    if ("sv_presion_sistolica" == sIndex)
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
    if ("sv_presion_diastolica" == sIndex)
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
    if ("sv_frec_respiratoria" == sIndex)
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
    if ("sv_frec_cardiaca" == sIndex)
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
    if ("sv_temperatura" == sIndex)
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
    if ("id_examenfisico" == sIndex)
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
    if ("typ_peso" == sIndex)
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
    if ("typ_talla" == sIndex)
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
    if ("typ_imc" == sIndex)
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
    if ("typ_perimetro_abdominal" == sIndex)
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
    if ("typ_interpretacion" == sIndex)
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
    if ("typ_lateralidad_dominante" == sIndex)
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
    if ("cabeza_cuero_cabelludo" == sIndex)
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
    if ("cabeza_otro" == sIndex)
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
    if ("ojos_escleras" == sIndex)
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
    if ("ojos_estrabismo" == sIndex)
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
    if ("ojos_hiperemia" == sIndex)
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
    if ("ojos_pupilas" == sIndex)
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
    if ("ojos_otro" == sIndex)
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
    if ("oidos_exam_externo" == sIndex)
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
    if ("oidos_timpanos" == sIndex)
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
    if ("oidos_otro" == sIndex)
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
    if ("nariz_tabique" == sIndex)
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
    if ("nariz_rinorrea" == sIndex)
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
    if ("nariz_sangrado" == sIndex)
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
    if ("nariz_otro" == sIndex)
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
    if ("boca_mucosa_oral" == sIndex)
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
    if ("boca_dentadura" == sIndex)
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
    if ("boca_otro" == sIndex)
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
    if ("cuello_movilidad" == sIndex)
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
    if ("cuello_masas" == sIndex)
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
    if ("cuello_adenopatias" == sIndex)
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
    if ("cuello_ing_yugular" == sIndex)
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
    if ("cuello_otro" == sIndex)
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
    if ("torax_expansion" == sIndex)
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
    if ("torax_ganglios" == sIndex)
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
    if ("torax_mamas" == sIndex)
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
    if ("torax_otro" == sIndex)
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
    if ("cardio_ruidos" == sIndex)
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
    if ("cardio_auscultacion" == sIndex)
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
    if ("cardio_otros" == sIndex)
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
    if ("abdomen_inspeccion" == sIndex)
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
    if ("abdomen_palpacion" == sIndex)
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
    if ("abdomen_auscultacion" == sIndex)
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
    if ("abdomen_otros" == sIndex)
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
    if ("genitales_externos" == sIndex)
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
    if ("genitales_tacto" == sIndex)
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
    if ("genitales_otro" == sIndex)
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
    if ("osteomus_articulaciones" == sIndex)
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
    if ("osteomus_otro" == sIndex)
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
    if ("piel_faneras" == sIndex)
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
    if ("piel_otro" == sIndex)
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
    if ("neuro_fuerza" == sIndex)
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
    if ("neuro_sensibilidad" == sIndex)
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
    if ("neuro_otro" == sIndex)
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
    if ("extrem_inspeccion" == sIndex)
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
    if ("extrem_deformidad" == sIndex)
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
    if ("extrem_edemas" == sIndex)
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
    if ("extrem_otros" == sIndex)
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
    if ("otros_hallazgos" == sIndex)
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
    if ("consulta" == sIndex)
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
    if ("control" == sIndex)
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
    if ("alturas_romberg" == sIndex)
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
    if ("alturas_dedonariz" == sIndex)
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
    if ("alturas_marchaciegas" == sIndex)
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
    if ("alturas_escalones" == sIndex)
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
    if ("alturas_observaciones" == sIndex)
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
    if ("postura_simetria_homb" == sIndex)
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
    if ("postura_simetria_cadera" == sIndex)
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
    if ("postura_abdomen" == sIndex)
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
    if ("postura_cabeza" == sIndex)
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
    if ("postura_hombros" == sIndex)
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
    if ("postura_miembrosinf" == sIndex)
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
    if ("postura_miembrossup" == sIndex)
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
    if ("postura_pelvis" == sIndex)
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
    if ("postura_tronco" == sIndex)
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
    if ("postura_otros" == sIndex)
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
    if ("arcos_codo_ext_180" == sIndex)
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
    if ("arcos_codo_flex_145" == sIndex)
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
    if ("arcos_codo_prona_90" == sIndex)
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
    if ("arcos_codo_supina_90" == sIndex)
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
    if ("arcos_cuello_cervical_ext30" == sIndex)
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
    if ("arcos_cuello_cervical_inc30" == sIndex)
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
    if ("arcos_cuello_cervical_rot30" == sIndex)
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
    if ("arcos_dedos_mano_abduc_20" == sIndex)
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
    if ("arcos_dedos_mano_ext40" == sIndex)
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
    if ("arcos_dedos_mano_flex90" == sIndex)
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
    if ("arcos_hombro_abdu_180" == sIndex)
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
    if ("arcos_hombro_abdu_3045" == sIndex)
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
    if ("arcos_hombro_circundiccion360" == sIndex)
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
    if ("arcos_hombro_ext30" == sIndex)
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
    if ("arcos_hombro_flex180" == sIndex)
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
    if ("arcos_hombro_rota_ext90" == sIndex)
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
    if ("arcos_hombro_rota_int90" == sIndex)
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
    if ("arcos_muneca_desv_ext45" == sIndex)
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
    if ("arcos_muneca_desv_int15" == sIndex)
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
    if ("arcos_muneca_flex_dors_80" == sIndex)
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
    if ("arcos_muneca_flex_pal_85" == sIndex)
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
    if ("miemsup_finkel_d" == sIndex)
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
    if ("miemsup_finkel_i" == sIndex)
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
    if ("miemsup_tinel_d" == sIndex)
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
    if ("miemsup__tinel_i" == sIndex)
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
    if ("miemsup_phalen_d" == sIndex)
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
    if ("miemsup_phalen_i" == sIndex)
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
    if ("miemsup_pinz_der" == sIndex)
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
    if ("miemsup_pinz_izq" == sIndex)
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
    if ("miemsup_epicon_d" == sIndex)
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
    if ("miemsup_epicon_i" == sIndex)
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
    if ("miemsup_otro" == sIndex)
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
    if ("mieminf_lassegue_d" == sIndex)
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
    if ("miemsup_lassegue_i" == sIndex)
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
    if ("miemsup_pulsos_per" == sIndex)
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
    if ("miemsup_otros" == sIndex)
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
    if ("columna_cifosis_dorsal" == sIndex)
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
    if ("columna_espalda_plana" == sIndex)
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
    if ("columna_lordosis_cervical" == sIndex)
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
    if ("columna_lordosis_lumbar" == sIndex)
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
    if ("columna_rectificacion" == sIndex)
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
    if ("columna_rotoescoliosis" == sIndex)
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
    if ("columna_prueba_schrober" == sIndex)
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
    if ("columna_alineacion" == sIndex)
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
    if ("columna_testwells" == sIndex)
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
    if ("columna_flex_lateral" == sIndex)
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
    if ("columna_rotacion" == sIndex)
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
    if ("columna_dolor" == sIndex)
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
    if ("columna_masas" == sIndex)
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
    if ("columna_otros" == sIndex)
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

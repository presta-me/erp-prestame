<?php
 @session_start();
 $script_case_init = filter_input(INPUT_POST, 'script_case_init', FILTER_SANITIZE_NUMBER_INT);
 $path_botoes      = filter_input(INPUT_POST, 'path_botoes', FILTER_SANITIZE_STRING);
 $apl_dependente   = filter_input(INPUT_POST, 'apl_dependente', FILTER_SANITIZE_STRING);
 $apl_opcao        = (isset($_POST['opcao'])) ? filter_input(INPUT_POST, 'opcao', FILTER_SANITIZE_STRING) : "print";
 $apl_tipo_print   = (isset($_POST['tp_print']))         ? filter_input(INPUT_POST, 'tp_print', FILTER_SANITIZE_STRING)         : "PC";
 $apl_cor_print    = (isset($_POST['cor_print']))        ? filter_input(INPUT_POST, 'cor_print', FILTER_SANITIZE_STRING)        : "PB";
 $apl_saida        = filter_input(INPUT_POST, 'apl_saida', FILTER_SANITIZE_STRING);
?>
<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
  <title>grid_inconsistencias_detalles_remision :: PRINT</title>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
 if ($_SESSION['scriptcase']['proc_mobile'])
 {
?>
    <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
 }
?>
  <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT">
  <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?>" GMT">
  <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
  <META http-equiv="Cache-Control" content="post-check=0, pre-check=0">
  <META http-equiv="Pragma" content="no-cache">
  <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 </head>
 <body bgcolor="">
  <form name="Fini" method="post" 
        action="./" 
        target="_self"> 
    <input type="hidden" name="nmgp_opcao" value="<?php echo $apl_opcao;?>"/> 
    <input type="hidden" name="nmgp_tipo_print" value="<?php echo $apl_tipo_print;?>"/> 
    <input type="hidden" name="nmgp_cor_print" value="<?php echo $apl_cor_print;?>"/> 
    <input type="hidden" name="nmgp_navegator_print" value=""/> 
    <input type="hidden" name="script_case_init" value="<?php echo $script_case_init ?>"/> 
    <input type="hidden" name="script_case_session" value="<?php echo session_id() ?>"> 
  </form> 
 <script>
    document.Fini.nmgp_navegator_print.value = navigator.appName;
    document.Fini.submit();
 </script>
 </body>
</html>

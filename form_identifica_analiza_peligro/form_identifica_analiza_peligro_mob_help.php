<?php
include_once('form_identifica_analiza_peligro_mob_session.php');
@session_start() ;
class form_identifica_analiza_peligro_mob_help
{
    function __construct()
    {
        global $language, $nm_cod_campo;
        ini_set('default_charset', $_SESSION['scriptcase']['charset']);
        include($language . ".lang.php");
        if (!function_exists("NM_is_utf8"))
        {
             include_once("../_lib/lib/php/nm_utf8.php");
        }
        foreach ($this->Nm_lang as $ind => $dados)
        {
           if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($ind))
           {
               $ind = sc_convert_encoding($ind, $_SESSION['scriptcase']['charset'], "UTF-8");
               $this->Nm_lang[$ind] = $dados;
           }
           if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($dados))
           {
               $this->Nm_lang[$ind] = sc_convert_encoding($dados, $_SESSION['scriptcase']['charset'], "UTF-8");
           }
        }
        if ($nm_cod_campo ==  "probabilidad")
        {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

    if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
    {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
    }

?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $_GET['help_css'] ?>" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $_GET['help_css']) ?>" type="text/css" media="screen" />
</head>
<body class="scFormHelpPage">
<?php echo "<b>INTERPRETACION DEL NIVEL DE PROBABILIDAD</b><br>" . nl2br("<center><table border=\"1\">
<tr><th>NIVEL DE PROBABILIDAD</th><th>VALOR DE NP</th><th>SIGNIFICADO</th></tr>
<tr><td>Muy Alto (MA)</td><td>Entre 40 y 24</td><td>Situación deficiente con exposición continua o muy deficiente con exposición frecuente. normalmente la materialización del riesgo ocurre con frecuencia.</td></tr>
<tr><td>Alto (A)</td><td>Entre 20 y 10</td><td>Situación deficiente con exposición frecuente u ocasional, o bien situación muy deficiente con exposición ocasional o esporádica.  La materialización del riesgo es posible que suceda varias veces en la vida laboral.</td></tr>
<tr><td>Medio (M)</td><td>Entre 8 y 6</td><td>Situación deficiente con exposición esporádica o bien situación mejorada con exposición continuada o frecuente.  Es posible que suceda el daño alguna vez.</td></tr>
<tr><td>Bajo (B)</td><td>Entre 4 y 2</td><td>Situación mejorable con exposición ocasional o esporádica, o situación sin anomalía destacable con cualquier nivel de exposición.  No es esperable que se materialice el riesgo, aunque puede ser concebible.</td></tr>
</table>
</center>"); ?>
</body>
</html>
<?php
        }
        if ($nm_cod_campo ==  "valoracion_riesgo")
        {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

    if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
    {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
    }

?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $_GET['help_css'] ?>" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $_GET['help_css']) ?>" type="text/css" media="screen" />
</head>
<body class="scFormHelpPage">
<?php echo "<b>INTERPRETACION DEL NIVEL DEL RIESGO</b><br>" . nl2br("<center><table border=\"1\">
<tr><th>NIVEL DE RIESGO</th><th>VALOR NR</th><th>SIGNIFICADO</th></tr>
<tr><td>I</td><td>4000 - 600</td><td>Situación crítica. Suspender actividades hasta que el riesgo esté bajo control. Intervención urgente</td></tr>
<tr><td>II</td><td>500 - 150</td><td>Corregir y adoptar medidas de control de inmediato. Sin embargo, suspenda actividades si el nivel de riesgo está por encima o igual de 360.</td></tr>
<tr><td>III</td><td>120 - 40</td><td>Mejorar si es posible. Sería conveniente justificar la intervención y su rentabilidad.</td></tr>
<tr><td>IV</td><td>20</td><td>Mantener las medidas de control existentes, pero se deberían considerar soluciones o mejoras y se deben hacer comprobaciones periódicas para asegurar que el riesgo aún es aceptable.</td></tr>
</table>
</center>"); ?>
</body>
</html>
<?php
        }
        if ($nm_cod_campo ==  "clasificacion_tarea")
        {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

    if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
    {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
    }

?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $_GET['help_css'] ?>" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $_GET['help_css']) ?>" type="text/css" media="screen" />
</head>
<body class="scFormHelpPage">
<?php echo "<b>ACEPTABILIDAD DEL RIESGO</b><br>" . nl2br("<center><table border=\"1\">
<tr><th>NIVEL DE RIESGO</th><th>SIGNIFICADO</th></tr>
<tr><td>I</td><td>No aceptable.</td></tr>
<tr><td>II</td><td>No aceptable o aceptable con control especifico.</td></tr>
<tr><td>III</td><td>Aceptable.</td></tr>
<tr><td>IV</td><td>Aceptable.</td></tr>
</table>
</center>"); ?>
</body>
</html>
<?php
        }
        if ($nm_cod_campo ==  "nivel_deficiencia")
        {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

    if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
    {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
    }

?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $_GET['help_css'] ?>" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $_GET['help_css']) ?>" type="text/css" media="screen" />
</head>
<body class="scFormHelpPage">
<?php echo "<b>NIVEL DE DEFICENCIA</b><br>" . nl2br("<center><table border=\"1\">
<tr><th>VALOR DE DEFICIENCIA</th><th>VALOR DE ND</th><th>SIGNIFICADO</th></tr>
<tr><td>Muy Alto (MA)</td><td>10</td><td>Se ha (n) detectado peligro (s) que determina(n) como posible la generación de incidentes  o consecuencias muy significativas, o la eficacia del conjunto de medidas preventivas existentes respecto al riesgo es nula o no existe, o ambas.</td></tr>
<tr><td>Alto (A)</td><td>6</td><td>Se ha (n) detectada algún (os) peligro (s) que pueden dar lugar a consecuencias significativa (s), o la eficacia del conjunto de medidas preventivas existentes es baja, o ambas.</td></tr>
<tr><td>Medio (M)</td><td>2</td><td>Se han detectado peligros que pueden dar lugar a consecuencias poco significativas o de menor importancia, o la eficacia del conjunto de medidas preventivas existentes es moderada, o ambas.</td></tr>
<tr><td>Bajo (B)</td><td>No se asigna valor</td><td>No se ha detectado consecuencia alguna, o la eficacia del conjunto de medidas preventivas existentes es alta, o ambas. El riesgo está controlado.</td></tr>
</table>
</center>"); ?>
</body>
</html>
<?php
        }
        if ($nm_cod_campo ==  "nivel_exposicion")
        {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

    if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
    {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
    }

?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $_GET['help_css'] ?>" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $_GET['help_css']) ?>" type="text/css" media="screen" />
</head>
<body class="scFormHelpPage">
<?php echo "<b>NIVEL DE EXPOSICION</b><br>" . nl2br("<center><table border=\"1\">
<tr><th>NIVEL DE EXPOSICION</th><th>VALOR DE NE</th><th>SIGNIFICADO</th></tr>
<tr><td>Continua (EC)</td><td>4</td><td>La situación de exposición se presenta sin interrupción o varias veces con tiempo prolongado durante la jornada laboral.</td></tr>
<tr><td>Frecuente (EF)</td><td>3</td><td>La situación de exposición se presenta varias veces durante la jornada laboral por tiempos cortos.</td></tr>
<tr><td>Ocasional (EO)</td><td>2</td><td>La situación de exposición se presenta alguna vez durante la jornada laboral y por un período de tiempo corto.</td></tr>
<tr><td>Esporádica (EE)</td><td>1</td><td>La situación de exposición se presenta de manera eventual.</td></tr>
</table>
</center>"); ?>
</body>
</html>
<?php
        }
        if ($nm_cod_campo ==  "nivel_consecuencia")
        {
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

    if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
    {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
    }

?>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
 <link rel="stylesheet" href="<?php echo $_GET['help_css'] ?>" type="text/css" media="screen" />
 <link rel="stylesheet" href="<?php echo str_replace(".css", $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css", $_GET['help_css']) ?>" type="text/css" media="screen" />
</head>
<body class="scFormHelpPage">
<?php echo "<b>NIVEL DE CONSECUENCIA</b><br>" . nl2br("<center><table border=\"1\">
<tr><th>NIVEL DE CONSECUENCIA</th><th>VALOR NC</th><th>SIGNIFICADO -  DAÑOS PERSONALES</th></tr>
<tr><td>Mortal o Catastrófico (M)</td><td>100</td><td>Muerte (s)</td></tr>
<tr><td>Muy grave (MG)</td><td>60</td><td>Lesiones o enfermedades graves irreparables (incapacidad permanente parcial o invalidez).</td></tr>
<tr><td>Grave (G)</td><td>25</td><td>Lesiones o enfermedades con incapacidad laboral temporal (ILT).</td></tr>
<tr><td>Leve (L)</td><td>10</td><td>Lesiones o enfermedades que no requieren incapacidad.</td></tr>
</table>
</center>"); ?>
</body>
</html>
<?php
        }
    }
}
if (!empty($_GET))
{
    foreach ($_GET as $nmgp_var => $nmgp_val)
    {
        $$nmgp_var = $nmgp_val;
    }
}
$exec_help = new form_identifica_analiza_peligro_mob_help();
?>

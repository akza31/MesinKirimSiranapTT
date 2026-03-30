<?php
$id = "KDRSKEMKES"; 
//kode rs dari kemenkes
$pass = "PASSBRIDGING";
//Get Timestamp
$dt = new DateTime("now", new DateTimeZone("UTC"));
$timestamp = $dt->getTimestamp();
// update data tempat tidur
$url = "https://sirs.kemkes.go.id/fo/index.php/Fasyankes";
$method = "GET";
$curl = curl_init(); curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HEADER, false); 
curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
// curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_HTTPHEADER, array( "X-rs-id: ".$id, "X-Timestamp: ".$timestamp,"X-pass: ".$pass, "Content-type: application/json"
));
$result = curl_exec($curl);
curl_close($curl);
echo $result;

?>

<?php

$url = 'https://api.inventoryahead.com/users/authenticate';    
$content = '{"key": "xsUw9yoZT8rCcVMTmbPZZrlfKeU", "password": "F6TFDGcjlX3+PkSJ6YU0soAAXWLZMvPpb23Lfo5D/wU="}';

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER,
        array("Content-type: application/json"));
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

$token = curl_exec($curl);
$auth = "Authorization: Bearer $token";
curl_close($curl);
//echo $auth;


//this works // the one below doesnt work /// $ur2 = "https://app.inventoryahead.com/api/products/getListings?filters={}&page=1&pageSize=20&storesIds=1997&groupBy=Standard";
/*$ur2 = "https://app.inventoryahead.com/api/products/getproducts?filters={}&page=1&pageSize=20&sortField=fbaInventory&groupBy=Main&gridStateId=490";
$url2 = curl_init($ur2);
curl_setopt($url2, CURLOPT_CUSTOMREQUEST, 'GET');
curl_setopt($url2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($url2, CURLOPT_HTTPHEADER,
        array("Content-type: application/json", $auth));
curl_setopt($url2, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($url2, CURLOPT_SSL_VERIFYPEER, 0);



$total = curl_exec($url2);

$status = curl_getinfo($url2, CURLINFO_HTTP_CODE);

curl_close($url2);
echo $status;
echo json_encode(json_decode($total));*/

$curl2 = curl_init();

curl_setopt_array($curl2, array(
  CURLOPT_URL => 'https://app.inventoryahead.com/api/products/getproducts?filters=%7B%7D&page=1&pageSize=20&from=2023-02-12&to=2023-03-13&groupBy=Main',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_SSL_VERIFYHOST => 0,
  CURLOPT_SSL_VERIFYPEER => 0,
  CURLOPT_HTTPHEADER => array($auth),
));

$response = curl_exec($curl2);
curl_close($curl2);
echo json_encode(json_decode($response));


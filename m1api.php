<?php


//For PHP vardump
//print_r($orders);
//For JSON output
//echo json_encode($orders, JSON_PRETTY_PRINT);<?php
ini_set("display_errors", 1);
//ini_set("soap.wsdl_cache_enabled", 0);

//header("Content-type: text/plain");
// HAHA security check for vars in request
//if(!(isset($_REQUEST['passinvar']) && $_REQUEST['passinvar'] == '3.2')){
// die("!empty");
//}

$context = stream_context_create([
    'ssl' => [
        // set some SSL/TLS specific options
        'verify_peer' => false,
        'verify_peer_name' => false,
    ]
]);

$soapSettings =  array(
                //"soap_version" => SOAP_1_2,
                "trace"      => 1,      // enable trace to view what is happening
                "exceptions" => 0,      // disable exceptions
                "cache_wsdl" => 0,      // disable any caching on the wsdl, encase you alter the wsdl
                "stream_context" => $context
              );

$link = "https://www.ybmhome.com/api/v2_soap/?wsdl=1";
$apiUser = "iahead";
$apiKey = "inventoryahead845845";
$client = new SoapClient($link,$soapSettings);
$session = $client->login($apiUser, $apiKey);

var_dump ($session);

$filter = array('filter' => array(array('key' => 'status', 'value' => 'closed')));
//$result = $client->salesOrderList($session, $filter);

//var_dump ($result);


//$orderList = $client->salesOrderInfo($session, '100010361');
//print_r($orderList);
/*
$orders=array();
foreach($orderList as $key => $bareOrder ){
    $order = $client->salesOrderInfo($session, $bareOrder->increment_id);*/
    //foreach ($orderList->items as $lkey => $line) {
       // echo $line->sku."<br>";
        //echo $line->itemcomment."<br>";
        //print_r($line);
        /*if($line->product_type == 'configurable'){
            $atributs = unserialize($line->product_options);
            foreach($atributs['attributes_info'] as $ak => $val){
                echo $val['label'].': '.$val['value'];
            }
        }
        /*foreach($line as $lk => $lv){
            if(!is_array($lv)){
                echo $lk.': '.$lv."<br>";
            }
        }*/

        //print_r($opts['attributes_info']);
      //  echo "<br><br><br>";
        //print_r($opts)."<br><br>";
        //$line->full_retail_price = $line->getFullRetailPrice();
    //}
//$orders[] = $order;
   
//}

$client->endSession();
<?php

$auth = '12a34bcdef5g6789h012ij34567k890123lmn45o67p89q0rs1tuv23wxy456z78' ;
$sDate = '2020-09-29';
$truck_identifier = 'VE001';
$sPage = '5';
$sLimit = '10';
$order = 'ASC' ;
$sMinified = 'false';
$sURL = 'https://app.beetrack.com/api/external/v1/routes?date="{$sDate}"&truck_identifier="{$truck_identifier}"&page={$sPage}&limit={$sLimit}&order={$order}&minified={$sMinified}' ;

$client = new http\Client;
$request = new http\Client\Request;	
$request->setRequestUrl($sURL);
$request->setRequestMethod('GET');
$request->setOptions(array());
$request->setHeaders(array(
  'X-AUTH-TOKEN' => $auth
));

$client->enqueue($request)->send();
$response = $client->getResponse();
echo $response->getBody();

?>
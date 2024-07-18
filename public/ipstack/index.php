<h1>Resultados:  </h1>


<?php

	// set IP address and API access key
//$ip = '44.217.55.253';
$ip=getIp();
$access_key = '55178963d428d612498794c3a758af1c';

// Initialize CURL:
$ch = curl_init('http://api.ipstack.com/'.$ip.'?access_key='.$access_key.'');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Store the data:
$json = curl_exec($ch);
curl_close($ch);

// Decode JSON response:
$api_result = json_decode($json, true);

// Output the "capital" object inside "location"
echo "<table border='1'>
<tr>
<td>IP : </td><td>".$api_result['ip']."</td>
</tr>

<tr>
<td> Pais :</td><td>".$api_result['country_name']."</td>
</tr>

<tr>
<td> Ciudad :</td><td>".$api_result['city']
."</td>
</tr>

<tr>

</tr>

<tr>
<td> Continente: </td><td>".$api_result['continent_name']."</td>
</tr>
</table>";

if($api_result['country_name'] == "United States")
    echo "<p></p> Como su pais es ".$api_result['country_name']. ", Será redireccionado a : <h2>www.fertum.bio </h2> <a href='https://www.fertum.bio'> Ir a Fertum</a>";
else
    echo "<p></p> Como su pais es ".$api_result['country_name']. ", Será redireccionado a : <h2>www.patbio.com </h2> <a href='https://www.patbio.com'> Ir a PatBio</a>";

 function getIp()
{
   /* if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) { // Soporte de Cloudflare
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif (isset($_SERVER['DIRECCIÓN REMOTA']) === true) {
        $ip = $_SERVER['DIRECCIÓN REMOTA'];
        if (preg_match('/^(?:127|10)\.0\.0\.[12]?\d{1,2}$/', $ip)) {
            if (isset($_SERVER['HTTP_X_REAL_IP'])) {
                $ip = $_SERVER['HTTP_X_REAL_IP'];
            } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            }
        }
    } else {
        $ip = '44.217.55.253';
    }
    if (in_array($ip, ['::1', '0.0.0.0', 'localhost'], true)) {
        $ip = '127.0.0.1';
    }
    $filter = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
    if ($filter === false) {
        $ip = '127.0.0.1';
    }

    return $ip;*/

     if (!empty($_SERVER['HTTP_CLIENT_IP']))
    return $_SERVER['HTTP_CLIENT_IP'];
        
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
    return $_SERVER['HTTP_X_FORWARDED_FOR'];
    
    return $_SERVER['REMOTE_ADDR'];
}
	?>

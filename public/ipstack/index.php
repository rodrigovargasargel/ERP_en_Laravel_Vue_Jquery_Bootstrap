<h1>hola mundo</h1>


<?php

	// set IP address and API access key
$ip = 'http://44.217.55.253/';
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
</table>"


	?>

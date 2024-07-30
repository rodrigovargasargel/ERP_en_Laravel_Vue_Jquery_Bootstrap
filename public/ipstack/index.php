
<body>
    
    <div>
        
        <iframe src="https://patbio.com"></iframe>
    </div>
</body>

<?php

	// set IP address and API access key
$ip = '44.217.55.253';
//$ip=getIp();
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
<td> PAIS: </td><td>".$api_result['country_name']."</td>
</tr>
</table>";

sleep(5);

if($api_result['country_name'] == "United States"){
    /*header("Location: https://www.fertum.bio");

    echo"<script language='javascript'>window.location='https://www.fertum.bio'</script>;";

exit;*/
    echo "<p></p> Como su pais es ".$api_result['country_name']. ", Será redireccionado a : <h2>www.fertum.bio </h2> <a href='https://www.fertum.bio'> Ir a Fertum</a>";
}
else
{
    //echo "holaaa";
   /* header("Location: https://www.patbio.com");
    echo"<script language='javascript'>window.location='https://www.patbio.com'</script>;";
exit;*/
    echo "<p></p> Como su pais es ".$api_result['country_name']. ", Será redireccionado a : <h2>www.patbio.com </h2> <a href='https://www.patbio.com'> Ir a PatBio</a>";
}
 function getIp()
{
  

     if (!empty($_SERVER['HTTP_CLIENT_IP']))
    return $_SERVER['HTTP_CLIENT_IP'];
        
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
    return $_SERVER['HTTP_X_FORWARDED_FOR'];
    
    return $_SERVER['REMOTE_ADDR'];
}
	?>

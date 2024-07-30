<script src="https://cdnjs.cloudflare.com/ajax/libs/fetch/3.6.20/fetch.js" integrity="sha512-HcIFTco6s7ipvn1hPSsztqwgA0u1BlgMmFCUS1qCEyT76pSP1F5//mawE+95ZRQ3U1LxtyIMyT6+tyJg36UOew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script type="application/javascript">
  var ipecita;
  function getIP(json) {
   console.log("Tu ip es: ", json.ip);
    ipecita=json.ip;
  }
  
</script>
 <script type="application/javascript" src="https://api.ipify.org?format=jsonp&callback=getIP"></script>

  <script>
    const url = "https://api.ipstack.com/"+ipecita+"?access_key=45968cc952c5f091493aa373eac1c16f";
const options = {
    method: "GET",
};

async function myfunction() {
  console.log('Inside of myfunction');
  try {
    const response = await fetch(url, options);
    const result = await response.text();
    console.log( "Resultadoss: " + result);
} catch (error) {
    console.error(error);
}
}

// Here we wait for the myfunction to finish
// and then returns a promise that'll be waited for aswell
// It's useless to wait the myfunction to finish before to return
// we can simply returns a promise that will be resolved later

// Also point that we don't use async keyword on the function because
// we can simply returns the promise returned by myfunction
function start() {
  return myfunction();
}

// Call start
(async() => {
  console.log('before start');

  await start();
  
  
  console.log('after start');
})();


</script>
<body>
    
    <div>
        
        <iframe src="https://patbio.com"></iframe>
    </div>
</body>

<?php

	// set IP address and API access key
$ip = '44.217.55.253';
//$ip=getIp();
$access_key = '45968cc952c5f091493aa373eac1c16f';

// Initialize CURL:
$ch = curl_init('https://api.ipstack.com/'.$ip.'?access_key='.$access_key.'');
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

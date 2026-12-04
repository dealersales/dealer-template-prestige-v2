<?php


$_POST['did'] = CARRO_DEALER_ID;
$_POST['dealeremail']='{{EMAIL}}';
$_POST['clientip']=getClientIP9();
$_POST['soe']="{{DEALER_NAME}} Website";



$host   = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];
$_POST['host']=$host;



$sendenq=curlPOSTWS('https://app.carro.systems/carro/CarroApp/ExternalModules/leadtrak/add_enquiry.php', $_POST);
//echo "--".$sendenq['filecontent']."--";

//print_r($_POST);


function curlPOSTWS($urltorun, $postvars,$header = array()) {
	/* make a CURL call to an external service  */

		$returnresponse=array();
		$returnresponse['urltorun']=$urltorun;
		$returnresponse['postvars']=$postvars;

		$curl = curl_init();

		if(count($header) ==0){
			// no header set
				curl_setopt_array($curl, array(
				CURLOPT_URL => $urltorun,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => false,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => "POST",
				CURLOPT_POSTFIELDS => $postvars,
				));

		}
		else {
				// use header add
			curl_setopt_array($curl, array(
			CURLOPT_URL => $urltorun,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLINFO_HEADER_OUT => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => false,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $postvars,
			CURLOPT_HTTPHEADER => $header,
			));
		}

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);


		$returnresponse['filecontent']=$response;


		if ($err) {
				$returnresponse['err']=$err;
		} else {
				$returnresponse['err']='';
		}



		return $returnresponse;

}


function getClientIP9() {
	 /* Gets the clients IP address  */
	
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if (getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if (getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if (getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if (getenv('HTTP_FORWARDED'))
        $ipaddress = getenv('HTTP_FORWARDED');
    else if (getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';

    return $ipaddress;
}




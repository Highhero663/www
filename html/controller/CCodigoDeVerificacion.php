<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__.'/src/Exception.php';
require __DIR__.'/src/PHPMailer.php';
require __DIR__.'/src/SMTP.php';

class CCodigoDeVerificacion{
    public function create($datosForm){
        $dominio=substr(strrchr($datosForm["emisor"],"@"),1);
        if(checkdnsrr($dominio, "MX") && checkdnsrr($dominio, "A")){
	    $mail=new PHPMailer(true);
	    try{
		$mail->SMTPDebug=2;
		$mail->isSMTP();
		$mail->Host='gmail.com';
		$mail->SMTPAuth=true;
		$mail->Username='igorfernandez321@gmail.com';
		$mail->Password='hrpr pxmh sclj qnsx';
		$mail->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS;
		$mail->Port=587;
		$mail->setFrom($datosForm["emisor"]);
		$mail->addAddress("igorfernandez321@gmail.com");
		$mail->Subject=$datosForm["asunto"];
		$mail->Body=$datosForm["mensaje"];
		$mail->send();
		}catch(Exception $e){
}
		echo'<script>'.json_encode("Correo enviado correctamente, desde el gmail puede mirar si se envió").'</script>';

        }else{
            echo'<script>alert('.json_encode("dominio de correo electronico inexistente, pruebe de nuevo").')</script>';
        }
    }
}
?>

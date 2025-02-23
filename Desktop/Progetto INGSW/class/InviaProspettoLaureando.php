<?php 
require '../lib/PHPMailer/src/Exception.php';
require '../lib/PHPMailer/src/PHPMailer.php';
require '../lib/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require_once './Configurazione.php';
require_once './CarrieraLaureando.php';

class InviaProspettoLaureando{
    
    public function __construct(){
        $this->messaggio = new PHPMailer();
        $this->messaggio->isSMTP();
        $this->messaggio->Host = "mixer.unipi.it";
        $this->messaggio->SMTPSecure = "tls";
        $this->messaggio->SMTPAuth = false;
        $this->messaggio->Port = 25;
    }

    public function InviaProspetto(string $matricola,string $cdl) : bool {
        $info = Configurazione::ottieniIstanza($cdl);
        $shortname = $info->getInfoCdl()['cdlShort'];
        $infocdl = $info->getInfoCdl();

        $this->messaggio->From='no-reply-laureandosi@ing.unipi.it';

//     $email = CarrieraLaureando::ottieniEmail($matricola);
//     $this->messaggio->AddAdress($email);
        $this->messaggio->AddAddress("l.cossu4@studenti.unipi.it");

        $this->messaggio->Subject = $infocdl['oggetto'];
        $this->messaggio->Body = stripslashes($infocdl['testoMail']);
        $attachmentPath = '../ProspettiLaureando/' . $shortname . "/" . "_output.pdf";

        $this->messaggio->addAttachment($attachmentPath, 'Prospetto PDF.pdf');
        $ret = $this->messaggio->Send();
        $this->messaggio->SmtpClose();
        unset($this->messaggio);
        return $ret;
    }
}

$mail_manager = new InviaProspettoLaureando();
$mail_sent = $mail_manager->InviaProspetto($_POST['matricola'], $_POST['cdl']);
$mail_sent = $mail_sent ? 'true' : 'false';
echo json_encode(($mail_sent));
?>
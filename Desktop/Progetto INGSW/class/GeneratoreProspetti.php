<?php
require_once "./ProspettoPDFCommission.php";
require_once "./ProspettoPDFLaureando.php";
require_once "./Configurazione.php";

class GeneratoreProspetti{

    public function __construct(string $cdl, string $data , array $matricole){

        //Creazione cartella con nome corto
        $conf = Configurazione::ottieniIstanza($cdl);
        $infocdl = $conf->getInfoCdl();
        $shortname = $infocdl['cdlShort'];
        $directory_path = "ProspettiLaureando/" . $shortname;

        if(!file_exists($directory_path)) {
            mkdir($directory_path, 0777, true);
        } else {
            $files = glob($directory_path . '/*');
            
            foreach ($files as $file) {
                unlink($file);
            }
        }
        
        //eliminazione prospetti commissione precedenti
        $old_file = "ProspettiCommisione/" . $cdl . ".pdf";
        if (file_exists($old_file)) {
            unlink($old_file);
        }

        $this->generaProspetti($cdl, $data, $matricole);
        } 

    public function generaProspetti(string $cdl, string $data, array $matricole) :void{
        $comm = new ProspettoPDFCommission();
        $comm->creaPDFCommissione ($cdl);

        $conf = Configurazione::ottieniIstanza($cdl);
        $infoCdl = $conf->getInfoCdl();

        foreach ($matricole as $matricola) {
            $laureando = new ProspettoPDFLaureando();
            $returnLau = $laureando->creaPDFLaureando($cdl,$data,$matricola);

            $laureando->inserisciAPDFCommissione($returnLau['prospetto'],$returnLau['nome'],$returnLau['cognome'],$returnLau['media'],$infoCdl,$comm);

        }

    $returnComm = $comm->getAttributes();
    $returnComm['PDF']->WriteHTML($returnComm['elenco']);
    $returnComm['PDF']->WriteHTML($returnComm['prospettiLaureandi']);
    $path = 'ProspettiCommissione/' . $cdl . '.pdf';
    $returnComm['PDF']->Output($path, 'F');    
    }
}

?>
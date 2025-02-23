<?php
use Mpdf\Mpdf;

require_once "./lib/Mpdf/autoload.php";
require_once "./lib/Mpdf/mpdf/mpdf/src/Mpdf.php";

require_once "CarrieraLaureando.php";
require_once "LaureandoInformatica.php";
require_once "Configurazione.php";
require_once "ProspettoPDFCommission.php";


class ProspettoPDFLaureando {

    public function creaPDFLaureando(string $cdl, string $data, string $matricola) : array {
        //Raccolta dati

        if($cdl != 'T. Ing. Informatica')  {
            $laureando = new CarrieraLaureando($matricola,$data,$cdl);
        } else {
            $laureando = new LaureandoInformatica($matricola,$data,$cdl);
        }
        $dati = $laureando->getAttributi();

        $prospetto = new Mpdf();

        $html_initializzation = '
                                <!DOCTYPE html>
                                <html lang="en">
                                <head>
                                    <meta charset="UTF-8">
                                    <link rel="stylesheet" href="stile/stileProspettiLaureando.css">
                                    </head>
                                    <body>';
        $titolo = '<p class = "titolo"> .$cdl . </p>';
        $titolo .= '<p class = "titolo"> CARRIERA E SIMULAZIONE DEL VOTO DI LAUREA </p>';


        // Anagrafica 
        $anagrafica = '<table id="intestazione">';
        $anagrafica .= '<tr><td>Matricola:</td><td>' . $dati['matricola']. '</td></tr>';
        $anagrafica .= '<tr><td>Nome:</td><td>' . $dati['nome']. '</td></tr>';
        $anagrafica .= '<tr><td>Cognome:</td><td>' . $dati['cognome']. '</td></tr>';
        $anagrafica .= '<tr><td>Email:</td><td>' . $dati['email']. '</td></tr>';
        $anagrafica .= '<tr><td>Data:</td><td>' . $dati['dataLaurea']. '</td></tr>';

        if($cdl == 'T. Ing. Informatica') {
            $anagrafica .= '<tr><td>Bonus:</td><td>' . $laureando->getBonus() . '</td></tr>';
        }
        $anagrafica .= '</table>';

        //CARRIERA
        $carriera = '<table id = "carriera">';
        $carriera .= '<tr>
                        <th>ESAME</th>
                        <th>CFU</th>
                        <th>VOTO</th>
                        <th>MED</th>
                        ';
        if($cdl == 'T. Ing. Informatica') {
            $carriera .= '<th>INF</th>';
        }                
        $carriera .= '</tr>';

        foreach($dati['esami'] as $esame) {
            $carriera .= '<tr>';
            $carriera .= '<td>' . $esame['Esame'] . '</td>';
            $carriera .= '<td>' . $esame['CFU'] . '</td>';
            $carriera .= '<td>' . $esame['Voto'] . '</td>';
            $carriera .= '<td>' . ($esame['Media'] ? 'X' : ' ') . '</td>';

            if($cdl == 'T. Ing. Informatica') {
                $carriera .= '<td>' . ($esame["INF"] ? 'X' : ' ') . '</td>';
            }
            $carriera .= '</tr>';
        }

        $carriera .= '</table>';

        // REPORT 
        $info = Configurazione::ottieniIstanza($cdl); 
        $infoCdl = $info->getinfoCdl();

        $report = '<table id="report">';

        $report .= '<t><td>Media Pesata (M): </td><td>' . $laureando->calcolaMediaPesata() . '</td></tr>';
        $report .= '<t><td>Crediti che fanno media (CFU): </td><td>' . $laureando->calcolaCreditiMedia() . '</td></tr>';
        $report .= '<t><td>Crediti curriculari conseguiti </td><td>' . 
                $laureando->calcolaCreditiConseguiti() . '/' . 
                $infoCdl['cfuRichiesti'] . 
                '</td></tr>';
        
        $parametri_tesi = $infoCdl['parametriTesi'];
        if(strpos($infoCdl['fomulaVoto'], 'T') && $parametri_tesi['min'] == 0 
            && $parametri_tesi['max'] == 0 && $parametri_tesi['step'] == 0){
                $report .= '<tr><td>Voto Commissione (C):</td><td> 0 </td></tr>';
            }

        $report .= '<tr><td>Formula calcolo voto di laurea:</td><td>' . $infoCdl['formulaVoto'] . '</td></tr>';
        
        if($cdl == 'T. Ing Informatica') {
            $report .= '<tr><td>Media pesata esami INF</td><td>' . $infoCdl['formulaVoto'] . '</td></tr>';
        }
        $report  .= '</table>';

        $html = implode(" ", array($html_initializzation, $titolo, $anagrafica, $carriera, $report));


        $prospetto->WriteHTML($html . '</body></html>');
        $path = 'ProspettiLaureando/' . $infoCdl['cdlShort'] . '/' . $matricola . '_output.pdf';
        $prospetto->Output($path, 'F');

        return [
            'nome' => $dati['nome'],
            'cognome' => $dati['cognome'],
            'media' => $laureando->calcolaMediaPesata(),
            'prospetto' => $html
        ];

    }

    public function inserisciAPDFCommissione(string $prospetto, string $nome, string $cognome, float $media,  array $cdl, ProspettoPDFCommission $comm): array
    {
        $ret = $comm->aggiungiSimulazione($prospetto,$cdl,$media);
        $comm->aggiungiPdfLaureando($nome, $cognome, $prospetto);
        return $ret;            //Utile per test Simulazione
    }
}
?>
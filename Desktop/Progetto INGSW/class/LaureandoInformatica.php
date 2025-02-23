<?php

use PhpParser\JsonDecoder;

require_once "./CarrieraLaureando.php";

class LaureandoInformatica extends CarrieraLaureando {
    private bool $bonus;
    private static array $esamiInformatica = [];

    public function __construct (string $matricola, string $dataLaurea, string $cdl) {
        parent::__construct($matricola,$dataLaurea,$cdl);

        //Controllo Bonus 
        $laurea = strtotime($dataLaurea);

        $immatr = strtotime($this->annoImmatr . "-05-31");

        $limite = strtotime("+4 years",$immatr);

        $this->bonus = ($laurea <= $limite);

        // Scelta esame da togliere dalla media

        if($this->bonus) {
            usort($this->esami, function($a,$b) {
                if($a['Voto'] == $b['Voto']) {
                    if($a['CFU'] == $b['CFU']) {
                        $dataA = $a['Data']->getTimestamp();
                        $dataB = $b['Data']->getTimestamp();
                        return ($dataA - $dataB);
                    }
                    return $b['CFU'] - $a['CFU'];
                }
                return $a['Voto'] - $b['Voto'];
            });
        
        foreach ($this->esami as &$esame) {
            if ($esame['Media']) {
                $esame['Media'] = false;
                break;
            }
        }
    }

    //Aggiungo il flag agli esami informatici

    if(empty(self::$esamiInformatica)) {
        $dati = file_get_contents(__DIR__ . "./../configurazione/esami_informatici.json");
        self::$esamiInformatica = json_decode($dati,true)['esami_informatici'];
    }

    foreach ($this->esami as &$esame) {
        if (in_array($esame['Esame'], self::$esamiInformatica)) {
            $esame['INF'] = true;
        } else {
            $esame['INF'] = false;
        }
    }
}

public function calcolaMediaPesata(): float
{
    $num = 0;
    $den = 0;

    foreach ($this->esami as $esame){
        if($esame['INF']) {
            $num += $esame['Voto'] * $esame['CFU'];
            $den += $esame['CFU'];
        }
    }

    $mediapesata = $num/$den;

    return round($mediapesata,3);
}

public function getBonus() : string {
    return ($this->bonus) ? 'SI' : 'NO';
}

}
?>
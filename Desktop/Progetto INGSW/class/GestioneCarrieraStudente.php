<?php
class GestioneCarrieraStudente{
    public function restituisciAnagraficaStudente($matricola): string{
        $path = __DIR__ . '/../data/' . $matricola . '_anagrafica.json';
            if(!file_exists($path)){
                echo "Matricola non esistente";
                return false;
            }

        return file_get_contents($path);    
    }

    public function restituisciCarrieraStudente($matricola): string{
        $path = __DIR__ . '/../data/' . $matricola . '_esami.json';
            if(!file_exists($path)){
                echo "Matricola non esistente";
                return false;
            }

        return file_get_contents($path);    
    }
}
?>
<?php
function aprekinatSummu($cena, $skaits){
    $starpsumma = $cena * $skaits;
    $atlaide = 0;
    if ($skaits >= 3 && $skaits <=5) {
 $atlaide = $starpsumma *0.10 ;
    }
 $kopa = $starpsumma - $atlaide;
 return [
 'starpsumma' => $starpsumma,
    'atlaide' => $atlaide,
    'kopa' => $kopa
 ] ;
}
function formatetNaudu($summa){
    return number_format($summa, 2, '.', ' ') . ' €';
}

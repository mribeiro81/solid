<?php

require './vendor/autoload.php';

use src\Leitor;


//------------------------------TXT
$leitor = new Leitor();
$leitor->setDiretorio(__DIR__.'/arquivos');
$leitor->setArquivo('dados.txt');
$arrTxt = $leitor->lerArquivo();
echo '<pre>';
print_r($arrTxt);


//------------------------------CSV
$leitor = new Leitor();
$leitor->setDiretorio(__DIR__.'/arquivos');
$leitor->setArquivo('dados.csv');
$arrCsv = $leitor->lerArquivo();
echo '<pre>';
print_r($arrCsv);

//------------------------------MERGE ENTRE TXT COM CSV
$arrMesclado = array_merge($arrTxt, $arrCsv);
echo '<pre>';
print_r($arrMesclado);

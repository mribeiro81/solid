<?php

namespace src\extrator;

class Csv extends Arquivo{

    public function lerArquivo(string $caminho): array
    {
        $handle = fopen($caminho, 'r');

        while(($linha = fgetcsv($handle, 1000, ';')) !== false){
            $this->setDados(trim($linha[0]), trim($linha[1]), trim($linha[2]));
        }

        fclose($handle);

        return $this->getDados();
    }

}
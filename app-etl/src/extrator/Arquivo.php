<?php

namespace src\extrator;

abstract class Arquivo{

    private array $dados = [];

    public function setDados(string $nome, string $cpf, string $email): void
    {
        array_push($this->dados ,[
            'nome' => utf8_encode($nome),
            'cpf'  => $cpf,
            'email'=> $email     
        ]);     

    }

    public function getDados(): array
    {
        return $this->dados;
    } 
    

}
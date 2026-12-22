<?php

namespace src;

use src\IMensagemToken;

class Mensageiro{
    private $canal;

    public function __construct(IMensagemToken $canal)
    {
        $this->setCanal($canal);
    }

    public function setCanal(IMensagemToken $canal):void
    {
        $this->canal = $canal;
    }

    public function getCanal():ImensagemToken
    {
        return $this->canal;
    }

    public function enviarToken(): void
    {
        $this->getCanal()->enviar();
    }
}
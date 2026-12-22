<?php

namespace src;

class Whatsapp implements IMensagemToken{

    public function enviar(): void
    {
        echo 'Enviando token via Whatsapp';
    }
}
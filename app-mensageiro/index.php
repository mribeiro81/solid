<?php

require_once __DIR__ . '/vendor/autoload.php';

use src\Mensageiro;
use src\Email;
use src\SMS;
use src\Whatsapp;

$msg = new Mensageiro(new Email());
$msg->enviarToken();
echo '<br>';

$msg = new Mensageiro(new SMS());
$msg->enviarToken();
echo '<br>';

$msg = new Mensageiro(new Whatsapp());
$msg->enviarToken();
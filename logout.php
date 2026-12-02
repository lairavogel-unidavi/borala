<?php

require_once __DIR__ . '/Configuracao/configuracao.php';

session_unset();
session_destroy();
redirecionar('login.php');

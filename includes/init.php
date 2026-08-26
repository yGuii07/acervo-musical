<?php
// Define o fuso horário para evitar warnings em versões antigas do PHP.
date_default_timezone_set('America/Sao_Paulo');

if (session_id() === '') session_start();
require_once __DIR__.'/compat.php';
require_once dirname(__DIR__).'/config/database.php';
require_once __DIR__.'/functions.php';
set_exception_handler('handle_uncaught_exception');
require_once __DIR__.'/auth.php';

<?php
require_once __DIR__ . '/../src/config/app.php';

session_destroy();
redirect('index.php');
<?php

require_once "Chien.php";
require_once "Chat.php";

$chien = new Chien("momo");
$chat = new Chat("couco");

$chien->emettreSon();
$chat->emettreSon();

?>
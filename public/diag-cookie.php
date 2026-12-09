<?php

header('Content-Type: text/plain');
header('X-SIGAE-DIRECTO: correcto');
header('Set-Cookie: prueba_directa=funciona; Path=/; Secure; HttpOnly');

echo "PHP DIRECTO FUNCIONA";
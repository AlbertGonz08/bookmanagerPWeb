<?php
// Ruta base: en local el proyecto vive en /bookmanager/, en el servidor en la raíz
define('BASE_URL', ($_SERVER['HTTP_HOST'] ?? '') === 'localhost' ? '/bookmanager/' : '/');
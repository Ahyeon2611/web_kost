
<?php

define('BASE_URL', 'http://localhost/web_kost');

function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

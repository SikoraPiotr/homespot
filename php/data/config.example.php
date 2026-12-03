<?php

// Live salt and hash stay in config.php on the server. That file is not in git.
return [
    'user' => 'admin',
    'password' => [
        'iterations' => 200000,
        'salt' => '',
        'hash' => '',
    ],
];

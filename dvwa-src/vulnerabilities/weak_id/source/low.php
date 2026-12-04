<?php

 = '';

if( [ 'REQUEST_METHOD' ] == 'POST' ) {
     = bin2hex( random_bytes( 16 ) );
    setcookie( 'dvwaSession', , [
        'expires'  => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ] );
}

?>

<?php

header ( "X-XSS-Protection: 0" );

 = '';

if( array_key_exists( "name",  ) && [ 'name' ] != NULL ) {
     = htmlspecialchars( [ 'name' ], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
     .= '<pre>Hello ' .  . '</pre>';
}

?>

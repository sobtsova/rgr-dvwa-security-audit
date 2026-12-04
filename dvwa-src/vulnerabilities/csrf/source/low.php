<?php

if( isset( [ 'Change' ] ) ) {
    checkToken( [ 'user_token' ], [ 'session_token' ], 'index.php' );

      = [ 'password_new' ];
     = [ 'password_conf' ];

    if(  ==  && !empty(  ) ) {
         = md5(  );
         = ->prepare( 'UPDATE users SET password = (:password) WHERE user = "admin";' );
        ->bindParam( ':password', , PDO::PARAM_STR );
        ->execute();

         .= "<pre><br />Password Changed.</pre>";
    } else {
         .= "<pre><br />Passwords did not match or were empty.</pre>";
    }
}

generateSessionToken();

?>

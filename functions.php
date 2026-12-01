<?php
// Escape user input to prevent XSS when outputting to the browser
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>

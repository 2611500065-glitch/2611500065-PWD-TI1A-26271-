<?php

function bersihkan($value) {
    return htmlspecialchars(
        is_array($value) ? implode(", ", $value) : $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function tebal($value) {
    return "<strong>" . bersihkan($value) . "</strong>";
}

?>
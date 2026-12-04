<?php
// Helpers de la aplicacion.

if (!function_exists('e')) {
    /**
     * Escapa un valor para imprimirlo de forma segura dentro del HTML (previene XSS).
     * ENT_QUOTES escapa comillas dobles Y simples; el charset se fija en UTF-8.
     */
    function e($valor)
    {
        return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
    }
}

<?php

if (!function_exists('format_currency')) {
    /**
     * Format number to FCFA currency
     */
    function format_currency($amount)
    {
        return number_format($amount, 0, ',', ' ') . ' FCFA';
    }
}

if (!function_exists('currency_symbol')) {
    /**
     * Get currency symbol
     */
    function currency_symbol()
    {
        return 'FCFA';
    }
}
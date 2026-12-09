<?php
function storePrice($value): string
{
    $amount = round((float) $value, 2);
    return number_format($amount, floor($amount) == $amount ? 0 : 2, ',', '.') . ' ₫';
}

<!-- <?php

function validateNumber($number)
{
    return filter_var($number, FILTER_VALIDATE_INT);
}

function validateText($text)
{
    $text = trim($text);

    if(strlen($text) < 2 || strlen($text) > 50){
        return false;
    }

    return htmlspecialchars($text);
} -->
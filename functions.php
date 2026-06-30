<?php

if (!function_exists('display')) {
    function display($data)
    {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

?>
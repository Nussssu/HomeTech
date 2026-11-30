<?php

// Residences and neighbourhoods carried over from the original config/hometech.php.
$c = require base_path('config/hometech.php');

return ['residences' => $c['residences'], 'addresses' => $c['addresses']];

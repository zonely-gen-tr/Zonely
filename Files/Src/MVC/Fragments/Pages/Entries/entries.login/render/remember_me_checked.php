<?php




$rmRaw = $_POST['rememberMe'] ?? '';
                if (in_array(strtolower($rmRaw), ['1', 'true', 'on', 'yes'], true)) echo 'checked';

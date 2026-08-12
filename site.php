<?php
    $GLOBALS['modules'] = 'modules';
    function loadHeader(){
        require_once($GLOBALS['modules'].'/header.php');
    }

    function loadMenu() {
        require_once($GLOBALS['modules'].'/menu.php');
    }

    function loadFooter() {
        include_once($GLOBALS['modules'].'/footer.php');
    }

    function loadAssets($styles = array(), $scripts = array()) {
        foreach ((array) $styles as $style) {
            echo '<link rel="stylesheet" href="style/'.$style.'.css">';
        }
        foreach ((array) $scripts as $script) {
            echo '<script defer src="js/'.$script.'.js"></script>';
        }
    }
?>

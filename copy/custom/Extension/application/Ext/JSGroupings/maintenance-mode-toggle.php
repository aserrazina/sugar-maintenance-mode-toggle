<?php

foreach ($js_groupings as $key => $groupings) {
    foreach ($groupings as $file => $target) {
        if ($target == "include/javascript/sugar_grp7.min.js") {
            $js_groupings[$key]["custom/include/javascript/maintenance-mode-toggle/maintenance-mode-toggle.js"] = $target;
        }

        break;
    }
}

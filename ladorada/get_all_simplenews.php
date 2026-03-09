<?php
$plugin_manager = \Drupal::service('plugin.manager.block');
$blocks = $plugin_manager->getDefinitions();
foreach ($blocks as $id => $def) {
    if (strpos($id, 'simplenews') !== false) {
        echo "ID: " . $id . " | Class: " . $def['class'] . "\n";
    }
}

<?php
$plugin = \Drupal::service('plugin.manager.block')->getDefinition('simplenews_subscription_block:default', FALSE);
if ($plugin) {
    print("Class: " . $plugin['class'] . "\n");
}
else {
    print("Plugin not found.\n");
}

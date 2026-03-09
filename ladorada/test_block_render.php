<?php
$plugin_manager = \Drupal::service('plugin.manager.block');
$blocks = $plugin_manager->getDefinitions();
foreach ($blocks as $id => $def) {
    if (strpos($id, 'simplenews') !== false) {
        echo "Plugin found: " . $id . "\n";
    }
}
try {
    $block_manager = \Drupal::service('plugin.manager.block');
    $config = [];
    $plugin_block = $block_manager->createInstance('simplenews_subscription_block:default', $config);
    $render = $plugin_block->build();
    $html = \Drupal::service('renderer')->renderPlain($render);
    echo "Rendered HTML length: " . strlen($html) . "\n";
}
catch (\Exception $e) {
    echo "Error rendering block: " . $e->getMessage() . "\n";
}

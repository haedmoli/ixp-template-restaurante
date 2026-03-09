<?php
$blocks = \Drupal::entityTypeManager()->getStorage('block')->loadByProperties(['theme' => 'ladorada', 'region' => 'footer_bottom']);
foreach ($blocks as $block) {
    echo $block->id() . "\n";
}

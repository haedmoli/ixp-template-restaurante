<?php
$sub_storage = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber');

$subscribers = $sub_storage->loadByProperties(['mail' => 'sfarfan@seedem.co']);
$sfarfan = reset($subscribers);
echo "--- sfarfan@seedem.co ---\n";
print_r($sfarfan->toArray());

$subscribers2 = $sub_storage->loadByProperties(['mail' => 'santyfr8@gmail.com']);
$santy = reset($subscribers2);
echo "\n--- santyfr8@gmail.com ---\n";
print_r($santy->toArray());

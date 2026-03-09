<?php
$sub_storage = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber');
$subscribers = $sub_storage->loadMultiple();
foreach ($subscribers as $sub) {
    echo "Email: " . $sub->getMail() . "\n";
    $subscriptions = $sub->get('subscriptions')->getValue();
    foreach ($subscriptions as $item) {
        echo "  -> Newsletter: " . $item['target_id'] . " | Status code: " . $item['status'] . "\n";
    }
}
$config = \Drupal::config('simplenews.settings');
echo "\nOpt-in Strategy for lists:\n";
$newsletters = \Drupal::entityTypeManager()->getStorage('simplenews_newsletter')->loadMultiple();
foreach ($newsletters as $id => $nl) {
    echo "- $id: " . $nl->opt_inout . "\n";
}

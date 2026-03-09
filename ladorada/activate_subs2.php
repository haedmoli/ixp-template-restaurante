<?php
$sub_storage = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber');
$subscribers = $sub_storage->loadMultiple();
$count = 0;

foreach ($subscribers as $sub) {
    if ($sub->status->value == 2) { // 2 = UNCONFIRMED
        echo "Activating unconfirmed subscriber: " . $sub->getMail() . "\n";
        $sub->set('status', 1); // 1 = ACTIVE
        $sub->save();
        $count++;
    }
}

echo "Fixed $count subscribers.\n";

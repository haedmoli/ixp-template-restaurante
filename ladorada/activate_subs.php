<?php
$sub_storage = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber');
$subscribers = $sub_storage->loadMultiple();
$count = 0;

foreach ($subscribers as $sub) {
    $changed = FALSE;
    $subscriptions = $sub->get('subscriptions');

    foreach ($subscriptions as $delta => $item) {
        if ($item->status == 2) { // UNCONFIRMED
            echo "Fixing unconfirmed subscription for " . $sub->getMail() . " (Newsletter: " . $item->target_id . ")\n";
            $sub->get('subscriptions')->get($delta)->setValue([
                'target_id' => $item->target_id,
                'status' => 1, // SUBSCRIBED
            ]);
            $changed = TRUE;
        }
    }

    if ($changed) {
        if ($sub->status->value == 2) {
            $sub->set('status', 1); // Also ensure the entity status itself is active
        }
        $sub->save();
        $count++;
    }
}

echo "Fixed $count subscribers.\n";

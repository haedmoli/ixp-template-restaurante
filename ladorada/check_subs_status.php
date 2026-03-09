<?php
$subscribers = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber')->loadMultiple();
foreach ($subscribers as $sub) {
    echo "Email: " . $sub->getMail() . "\n";
    $subscriptions = $sub->get('subscriptions');
    foreach ($subscriptions as $item) {
        // 0 = unsubscribed, 1 = subscribed, 2 = unconfirmed
        $status_code = $item->status;
        $status_label = 'Unknown (' . $status_code . ')';
        if ($status_code == 0)
            $status_label = 'Unsubscribed';
        if ($status_code == 1)
            $status_label = 'Subscribed';
        if ($status_code == 2)
            $status_label = 'Unconfirmed';

        echo "  -> Newsletter: " . $item->target_id . " | Status: " . $status_label . "\n";
    }
}

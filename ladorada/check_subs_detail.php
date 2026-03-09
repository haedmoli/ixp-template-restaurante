<?php
$subscribers = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber')->loadMultiple();
echo "Found " . count($subscribers) . " subscribers:\n\n";

foreach ($subscribers as $sub) {
    $status = $sub->getStatus() ? 'Active' : 'Unconfirmed / Inactive';
    echo "Email: " . $sub->getMail() . " (" . $status . ")\n";

    $subscriptions = $sub->get('subscriptions')->getValue();
    if (empty($subscriptions)) {
        echo "  -> NO SUBSCRIPTIONS ATTACHED\n";
    }
    else {
        foreach ($subscriptions as $item) {
            echo "  -> Subscribed to Newsletter ID: " . $item['target_id'] . "\n";
        }
    }
    echo "-------------------------\n";
}

<?php
$subscribers = \Drupal::entityTypeManager()->getStorage('simplenews_subscriber')->loadMultiple();
if (empty($subscribers)) {
    echo "No subscribers found.\n";
}
else {
    echo "Found " . count($subscribers) . " subscribers:\n";
    foreach ($subscribers as $sub) {
        $status = $sub->getStatus() ? 'Active' : 'Unconfirmed / Inactive';
        echo "- " . $sub->getMail() . " (" . $status . ")\n";
    }
}

<?php
$form = \Drupal::formBuilder()->getForm('Drupal\simplenews\Form\SubscriptionsBlockForm', 'default');
$html = \Drupal::service('renderer')->renderPlain($form);
echo "HTML output length: " . strlen($html) . "\n";
echo substr($html, 0, 500);

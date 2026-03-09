<?php
$connection = \Drupal::database();
$query = $connection->select('watchdog', 'w')
    ->fields('w', ['message', 'variables', 'timestamp'])
    ->condition('type', 'php')
    ->orderBy('timestamp', 'DESC')
    ->range(0, 10);
$result = $query->execute();
foreach ($result as $row) {
    $vars = unserialize($row->variables);
    $message = htmlspecialchars_decode(strip_tags(strtr($row->message, $vars)));
    echo "Error at " . date('Y-m-d H:i:s', $row->timestamp) . ":\n";
    echo substr($message, 0, 800) . "\n\n";
}

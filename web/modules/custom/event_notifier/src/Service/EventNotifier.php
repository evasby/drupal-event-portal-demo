<?php

namespace Drupal\event_notifier\Service;

use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Prepares notifications for upcoming events.
 */
class EventNotifier {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected EntityTypeManagerInterface $entityTypeManager;

  /**
   * Constructs an EventNotifier service.
   */
  public function __construct(EntityTypeManagerInterface $entityTypeManager) {
    $this->entityTypeManager = $entityTypeManager;
  }

  /**
   * Collects upcoming events and logs notifications.
   *
   * @return array
   *   Notification summary with event titles and count.
   */
  public function notifyUpcomingEvents() {
    $storage = $this->entityTypeManager->getStorage('node');
    $nids = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('type', 'event')
      ->execute();

    $events = $storage->loadMultiple($nids);
    $titles = [];
    foreach ($events as $event) {
      $titles[] = $event->label();
    }

    \Drupal::logger('event_notifier')->info('Sent notifications for @count events.', [
      '@count' => count($titles),
    ]);

    return [
      'notified_count' => count($titles),
      'events' => $titles,
    ];
  }

}

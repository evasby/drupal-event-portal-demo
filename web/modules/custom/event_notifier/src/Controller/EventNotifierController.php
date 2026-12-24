<?php

declare(strict_types=1);

namespace Drupal\event_notifier\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\event_notifier\Service\EventNotifier;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Controller for triggering upcoming event notifications.
 */
class EventNotifierController extends ControllerBase {

  /**
   * Constructs the controller.
   */
  public function __construct(
    protected readonly EventNotifier $notifier,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('event_notifier.notifier'),
    );
  }

  /**
   * Triggers notifications and returns a JSON summary.
   */
  public function notify(): JsonResponse {
    $result = $this->notifier->notifyUpcomingEvents();
    return new JsonResponse($result);
  }

}

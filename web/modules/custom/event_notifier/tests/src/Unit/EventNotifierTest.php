<?php

declare(strict_types=1);

namespace Drupal\Tests\event_notifier\Unit;

use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\Query\QueryInterface;
use Drupal\event_notifier\Service\EventNotifier;
use Drupal\node\NodeInterface;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for EventNotifier.
 *
 * @group event_notifier
 */
class EventNotifierTest extends TestCase {

  /**
   * Tests notifying when events exist.
   */
  public function testNotifyUpcomingEventsReturnsTitlesAndCount(): void {
    $query = $this->createMock(QueryInterface::class);
    $query->method('accessCheck')->willReturnSelf();
    $query->method('condition')->willReturnSelf();
    $query->method('execute')->willReturn([1, 2]);

    $event1 = $this->createMock(NodeInterface::class);
    $event1->method('label')->willReturn('Tech Talk');
    $event2 = $this->createMock(NodeInterface::class);
    $event2->method('label')->willReturn('Sprint Demo');

    $storage = $this->createMock(EntityStorageInterface::class);
    $storage->method('getQuery')->willReturn($query);
    $storage->method('loadMultiple')->with([1, 2])->willReturn([$event1, $event2]);

    $entityTypeManager = $this->createMock(EntityTypeManagerInterface::class);
    $entityTypeManager->method('getStorage')->with('node')->willReturn($storage);

    $notifier = new EventNotifier($entityTypeManager);
    $result = $notifier->notifyUpcomingEvents();

    $this->assertSame(2, $result['notified_count']);
    $this->assertSame(['Tech Talk', 'Sprint Demo'], $result['events']);
  }

}

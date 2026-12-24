<?php

declare(strict_types=1);

namespace Drupal\Tests\event_portal\Unit;

use Drupal\event_portal\Service\EventDateValidator;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for EventDateValidator.
 *
 * @group event_portal
 */
class EventDateValidatorTest extends TestCase {

  /**
   * Tests valid multi-day event range.
   */
  public function testValidMultiDayRange(): void {
    $validator = new EventDateValidator();
    $this->assertTrue($validator->isValidRange('2026-05-10', '2026-05-12'));
  }

  /**
   * Tests invalid reversed date range.
   */
  public function testReversedDateRangeIsInvalid(): void {
    $validator = new EventDateValidator();
    $this->assertFalse($validator->isValidRange('2026-05-12', '2026-05-10'));
  }

}

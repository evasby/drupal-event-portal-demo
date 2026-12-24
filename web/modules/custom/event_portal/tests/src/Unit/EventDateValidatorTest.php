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
   * Tests valid single-day event where start equals end.
   */
  public function testSingleDayEventIsValid(): void {
    $validator = new EventDateValidator();
    $this->assertTrue($validator->isValidRange('2026-05-10', '2026-05-10'));
  }

  /**
   * Tests invalid reversed date range.
   */
  public function testReversedDateRangeIsInvalid(): void {
    $validator = new EventDateValidator();
    $this->assertFalse($validator->isValidRange('2026-05-12', '2026-05-10'));
  }

  /**
   * Tests empty and malformed date strings.
   */
  public function testInvalidDateFormatReturnsFalse(): void {
    $validator = new EventDateValidator();
    $this->assertFalse($validator->isValidRange('', '2026-05-10'));
    $this->assertFalse($validator->isValidRange('2026-02-30', '2026-03-01'));
    $this->assertFalse($validator->isValidRange('not-a-date', '2026-05-10'));
  }

}

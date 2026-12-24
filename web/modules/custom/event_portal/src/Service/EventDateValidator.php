<?php

declare(strict_types=1);

namespace Drupal\event_portal\Service;

/**
 * Validates event start and end dates.
 */
class EventDateValidator {

  /**
   * Checks whether an event date range is valid.
   *
   * @param string $startDate
   *   Start date in Y-m-d format.
   * @param string $endDate
   *   End date in Y-m-d format.
   *
   * @return bool
   *   TRUE if the range is valid, FALSE otherwise.
   */
  public function isValidRange(string $startDate, string $endDate): bool {
    $start = new \DateTimeImmutable($startDate);
    $end = new \DateTimeImmutable($endDate);

    return $end > $start;
  }

}

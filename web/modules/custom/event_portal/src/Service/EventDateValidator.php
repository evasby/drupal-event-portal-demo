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
   * Single-day events (start date equal to end date) are allowed.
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
    if (trim($startDate) === '' || trim($endDate) === '') {
      return FALSE;
    }

    $start = \DateTimeImmutable::createFromFormat('!Y-m-d', $startDate);
    $end = \DateTimeImmutable::createFromFormat('!Y-m-d', $endDate);

    if ($start === FALSE || $end === FALSE) {
      return FALSE;
    }

    if ($start->format('Y-m-d') !== $startDate || $end->format('Y-m-d') !== $endDate) {
      return FALSE;
    }

    return $end >= $start;
  }

}

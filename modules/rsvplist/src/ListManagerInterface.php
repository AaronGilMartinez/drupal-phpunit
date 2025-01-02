<?php

declare(strict_types=1);

namespace Drupal\rsvplist;

/**
 * Defines RSVP list storage operations.
 */
interface ListManagerInterface {

  /**
   * Adds an RSVP entry to storage.
   *
   * @param string $nid
   *   The node ID.
   * @param string $uid
   *   The user ID.
   * @param string $mail
   *   The RSVP email address.
   */
  public function add(string $nid, string $uid, string $mail): void;

}

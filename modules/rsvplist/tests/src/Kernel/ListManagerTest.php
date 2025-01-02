<?php

declare(strict_types=1);

namespace Drupal\Tests\rsvplist\Kernel;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Database\Connection;
use Drupal\rsvplist\Exception\RsvpListException;
use Drupal\rsvplist\ListManager;

/**
 * Tests the RSVP list manager.
 */
class ListManagerTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'rsvplist',
  ];

  /**
   * Workshop exercise: tests that a list entry is stored.
   */
  public function testListManager(): void {
    $time = $this->createMock(TimeInterface::class);
    $time->method('getCurrentTime')->willReturn(1234567890);
    $this->container->set('datetime.time', $time);

    // Check that the list is empty.
    $list = \Drupal::database()->select('rsvplist', 'l')->fields('l')->execute()->fetchAll();
    $this->assertCount(0, $list);

    // TODO Workshop:
    // 1. Load the list manager service from the container.
    // 2. Insert one RSVP entry.
    // 3. Query the rsvplist table again.
    // 4. Assert that the inserted row matches the expected values.
    $this->markTestIncomplete('Complete the kernel storage exercise.');
  }

  /**
   * Tests that storage exceptions are rethrown as RSVP exceptions.
   */
  public function testDatabaseNotAvailable(): void {
    $connection = $this->createMock(Connection::class);
    $connection->method('insert')->with('rsvplist')->willThrowException(new \Exception('Database error'));

    $time = $this->createMock(TimeInterface::class);
    $list_manager = new ListManager($connection, $time);

    $this->expectException(RsvpListException::class);
    $this->expectExceptionMessage('Element could not be added to the list.');
    $list_manager->add('123', '456', 'asd');
  }

}

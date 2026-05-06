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

    /** @var \Drupal\rsvplist\ListManagerInterface $list_manager */
    $list_manager = $this->container->get('rsvplist.list_manager');
    $list_manager->add('42', '7', 'test@example.com');

    $list = \Drupal::database()->select('rsvplist', 'l')->fields('l')->execute()->fetchAll();
    $this->assertCount(1, $list);
    $row = reset($list);
    $this->assertEquals('42', $row->nid);
    $this->assertEquals('7', $row->uid);
    $this->assertEquals('test@example.com', $row->mail);
    $this->assertEquals(1234567890, $row->created);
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

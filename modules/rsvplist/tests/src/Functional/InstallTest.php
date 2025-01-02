<?php

namespace Drupal\rsvplist\tests\Functional;

use Drupal\Tests\BrowserTestBase;

/**
 * Tests module installation.
 */
class InstallTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'rsvplist',
  ];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * Tests module installation.
   */
  public function testInstall(): void {
    $this->drupalGet('<front>');
    $this->assertSession()->statusCodeEquals(200);
  }

}

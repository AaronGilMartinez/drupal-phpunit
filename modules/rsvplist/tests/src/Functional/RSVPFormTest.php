<?php

namespace Drupal\rsvplist\tests\Functional;

use Drupal\Tests\BrowserTestBase;

/**
 * Tests the RSVP form.
 */
class RSVPFormTest extends BrowserTestBase {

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
   * Tests module RSVP form access.
   */
  public function testAccess(): void {
    $this->drupalGet('/rsvplist/add');

    $this->assertSession()->pageTextContains('Access Denied');
    $this->assertSession()->statusCodeEquals(403);

    $this->drupalLogin($this->createUser(['view rsvplist']));
    $this->drupalGet('/rsvplist/add');
    $this->assertSession()->pageTextContains('RSVP to this Event (Add)');
    $this->assertSession()->statusCodeEquals(200);
  }

  /**
   * Workshop exercise: tests module RSVP form submission and validation.
   */
  public function testForm(): void {
    $node = $this->drupalCreateNode();
    $user = $this->createUser(['view rsvplist']);
    $this->drupalLogin($user);

    $this->drupalGet('/rsvplist/add');
    $assert_session = $this->assertSession();

    // TODO Workshop:
    // 1. Assert the form page is visible.
    // 2. Fill in the email and node fields.
    // 3. Submit the form.
    // 4. Assert the success message.
    // 5. Check the record saved in the rsvplist table.
    // 6. Submit an invalid email and assert the validation error.
    // 7. Assert no extra row was inserted after the invalid submission.
    $this->markTestIncomplete(sprintf(
      'Complete the RSVP form exercise for node %s and user %s.',
      $node->id(),
      $user->id(),
    ));
  }

}

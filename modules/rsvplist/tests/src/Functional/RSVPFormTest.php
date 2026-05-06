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

    // 1. Assert the form page is visible.
    $assert_session->statusCodeEquals(200);
    $assert_session->pageTextContains('RSVP to this Event (Add)');

    // 2–3. Fill in the fields and submit.
    $this->submitForm([
      'email' => 'test@example.com',
      'nid' => $node->label() . ' (' . $node->id() . ')',
    ], 'RSVP');

    // 4. Assert the success message (shown after redirect to front page).
    $assert_session->statusMessageContains('Thank you for your RSVP, you are on the list for the event!', 'status');

    // 5. Check the record saved in the rsvplist table.
    $records = \Drupal::database()->select('rsvplist', 'l')->fields('l')->execute()->fetchAll();
    $this->assertCount(1, $records);
    $record = reset($records);
    $this->assertEquals($node->id(), $record->nid);
    $this->assertEquals($user->id(), $record->uid);
    $this->assertEquals('test@example.com', $record->mail);

    // 6. Submit an invalid email and assert the validation error.
    $this->drupalGet('/rsvplist/add');
    $this->submitForm([
      'email' => 'not-an-email',
      'nid' => $node->label() . ' (' . $node->id() . ')',
    ], 'RSVP');
    $assert_session->pageTextContains('not a valid email');

    // 7. Assert no extra row was inserted after the invalid submission.
    $records = \Drupal::database()->select('rsvplist', 'l')->fields('l')->execute()->fetchAll();
    $this->assertCount(1, $records);
  }

}

<?php

namespace Drupal\rsvplist\tests\FunctionalJavascript;

use Drupal\FunctionalJavascriptTests\WebDriverTestBase;

/**
 * Tests the RSVP form block Javascript behavior.
 */
class RSVPFormBlockTest extends WebDriverTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'rsvplist',
    'block',
  ];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * Workshop exercise: tests the block with AJAX link to the form.
   */
  public function testForm(): void {
    // Enable page title to check current node page title.
    $this->drupalPlaceBlock('page_title_block');
    $this->drupalPlaceBlock('rsvplist_rsvp_form');

    $this->createContentType([
      'type' => 'page',
      'name' => 'Page',
    ]);
    $node = $this->createNode(['type' => 'page']);

    $this->drupalLogin($this->createUser(['view rsvplist']));
    /** @var \Drupal\FunctionalJavascriptTests\WebDriverWebAssert $assert_session */
    $assert_session = $this->assertSession();

    $this->drupalGet($node->toUrl());
    $assert_session->pageTextContains($node->getTitle());

    $page = $this->getSession()->getPage();

    // 1. Click the block link and wait for the AJAX request.
    $page->clickLink('Add node to RSVP list.');
    $assert_session->assertWaitOnAjaxRequest();

    // 2. Assert the RSVP form is shown.
    $assert_session->fieldExists('email');

    // 3. Submit a valid email and assert the success message.
    $page->fillField('email', 'test@example.com');
    $page->fillField('nid', $node->label() . ' (' . $node->id() . ')');
    $page->pressButton('RSVP');
    $assert_session->statusMessageContains('Thank you for your RSVP, you are on the list for the event!', 'status');

    // 4. Reload the node page, submit an invalid email, and assert the error.
    $this->drupalGet($node->toUrl());
    $page->clickLink('Add node to RSVP list.');
    $assert_session->assertWaitOnAjaxRequest();
    $page->fillField('email', 'not-an-email');
    $page->fillField('nid', $node->label() . ' (' . $node->id() . ')');
    $page->pressButton('RSVP');
    $assert_session->pageTextContains('not a valid email');
  }

}

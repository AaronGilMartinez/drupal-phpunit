# Drupal PHPUnit Workshop

Support repository for a Drupal PHPUnit workshop.

The intended structure is:

- The repository is the workshop environment.
- `modules/rsvplist` is the custom module students work on.
- The main exercises focus on 3 test types:
  - Functional
  - Functional Javascript
  - Kernel

## Structure

- `modules/rsvplist`: custom module with the example functionality.
- `modules/rsvplist/tests`: location for tests.

## Requirements

- `ddev`

## Installation

1. `ddev start`
2. `ddev poser`
3. `ddev symlink-project`
4. `ddev drush site-install -y`
5. `ddev drush en rsvplist`

## Running PHPUnit

Run all module tests:

```bash
ddev phpunit
```

The default PHPUnit configuration in this repository runs the `RSVP` suite from `modules/rsvplist`.

You can run the same suite directly with the PHPUnit binary:

```bash
ddev exec ./vendor/bin/phpunit
```

Run only one test file:

```bash
ddev phpunit <testFile>
```

Run one test method with a filter:

```bash
ddev phpunit <testFile> --filter=<methodName>
```

Run the same commands with the PHPUnit binary:

```bash
ddev exec ./vendor/bin/phpunit <testFile>
ddev exec ./vendor/bin/phpunit <testFile> --filter <methodName>
```

## Workshop Exercises

This branch is the starter version for the workshop.

Some tests are complete examples and some are intentionally incomplete exercises.

Complete examples:

- Functional: `modules/rsvplist/tests/src/Functional/RSVPFormTest.php::testAccess`
- Kernel: `modules/rsvplist/tests/src/Kernel/ListManagerTest.php::testDatabaseNotAvailable`

Exercises to complete:

- Functional: `modules/rsvplist/tests/src/Functional/RSVPFormTest.php::testForm`
- Functional Javascript: `modules/rsvplist/tests/src/FunctionalJavascript/RSVPFormBlockTest.php::testForm`
- Kernel: `modules/rsvplist/tests/src/Kernel/ListManagerTest.php::testListManager`

When an exercise is unfinished, PHPUnit will report it as incomplete. That is expected in the starter branch.

Suggested commands:

```bash
ddev phpunit modules/rsvplist/tests/src/Functional/RSVPFormTest.php
ddev phpunit modules/rsvplist/tests/src/Kernel/ListManagerTest.php
ddev phpunit modules/rsvplist/tests/src/FunctionalJavascript/RSVPFormBlockTest.php
```

Run a single exercise method:

```bash
ddev phpunit modules/rsvplist/tests/src/Functional/RSVPFormTest.php --filter testForm
ddev phpunit modules/rsvplist/tests/src/Kernel/ListManagerTest.php --filter testListManager
ddev phpunit modules/rsvplist/tests/src/FunctionalJavascript/RSVPFormBlockTest.php --filter testForm
```

## Basic Knowledge

- What do tests look like? Tests are classes with the `Test` suffix and public methods with the `test` prefix.
  - Example: `SettingsFormTest.php` and `testForm()`
- Location in this module:
  - `modules/rsvplist/tests/src/Functional`
  - `modules/rsvplist/tests/src/FunctionalJavascript`
  - `modules/rsvplist/tests/src/Kernel`
- How do we verify our code? With assertions. An assertion throws an exception if the expectation is not met and produces a failing result.
  - Example: `$this->assertEquals(1, $node->id());`

## Functional Tests

Parent class: `BrowserTestBase`

Minimum elements of a functional test:

- Modules to install: class property `$modules`
- Theme to use: class property `$defaultTheme`
- One test
- One assertion: at least one call to an `assert*()` method

Use `$this->assertSession()` to verify page elements.

## Functional Javascript Tests

Parent class: `WebDriverTestBase`

Minimum elements of a functional Javascript test:

- Modules to install: class property `$modules`
- Theme to use: class property `$defaultTheme`
- One test
- One assertion: at least one call to an `assert*()` method

Be careful with elements that must be visible or that do not appear or disappear immediately.

## Kernel Tests

Parent class: `KernelTestBase`

Minimum elements of a kernel test:

- One test
- One assertion: at least one call to an `assert*()` method

Using some functionality may require manually installing modules, entities, schemas, and configuration.

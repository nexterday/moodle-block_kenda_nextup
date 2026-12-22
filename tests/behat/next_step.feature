@block @block_kenda_nextup
Feature: See the next step in a block
  In order to go on where I stopped
  As a person who learns
  I need a block with my next step

  Background:
    Given the following "users" exist:
      | username | firstname | lastname |
      | student1 | Sam       | Student  |
      | teacher1 | Terry     | Teacher  |
    And the following "courses" exist:
      | fullname | shortname | enablecompletion |
      | Biology  | BIO       | 1                |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | student1 | BIO    | student        |
      | teacher1 | BIO    | editingteacher |
    And the following "activities" exist:
      | activity | name            | course | section | completion |
      | page     | What is a cell? | BIO    | 1       | 1          |
      | page     | Draw a cell     | BIO    | 2       | 1          |
    And the following "blocks" exist:
      | blockname    | contextlevel | reference | pagetypepattern | defaultregion |
      | kenda_nextup | Course       | BIO       | course-view-*   | side-pre      |

  @javascript
  Scenario Outline: The block follows the completion of the activities
    Given the following config values are set as admin:
      | theme | <theme> |
    When I am on the "Biology" course page logged in as "student1"
    Then I should see "What is a cell?" in the "Next step" "block"
    And I should see "0 of 2 steps done" in the "Next step" "block"
    And I click on "Continue: What is a cell?" "link" in the "Next step" "block"
    And I press "Mark as done"
    And I am on "Biology" course homepage
    And I should see "Draw a cell" in the "Next step" "block"
    And I should see "1 of 2 steps done" in the "Next step" "block"

    Examples:
      | theme |
      | kenda |
      | boost |

  Scenario: Teachers see what the block is for while they edit
    Given I am on the "Biology" course page logged in as "teacher1"
    And "Next step" "block" should not exist
    When I turn editing mode on
    Then I should see "People who learn here see their next step" in the "Next step" "block"

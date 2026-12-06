@qtype @qtype_shelllab
Feature: Preview a ShellLab terminal question
  As a teacher
  In order to verify my ShellLab questions work for students
  I need to preview them

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |
    And the following "question categories" exist:
      | contextlevel | reference | name           |
      | Course       | C1        | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype    | name         | template |
      | Test questions   | shelllab | shelllab-001 | logs     |

  Scenario: Preview a ShellLab question renders its text and container
    When I am on the "shelllab-001" "core_question > preview" page logged in as teacher
    Then I should see "Save the 404 lines of logs/access.log to errors.txt"
    And ".qtype-shelllab-mount" "css_element" should exist

  @javascript
  Scenario: Preview a ShellLab question renders the terminal
    When I am on the "shelllab-001" "core_question > preview" page logged in as teacher
    Then I should see "Save the 404 lines of logs/access.log to errors.txt"
    And "[data-region='shelllab']" "css_element" should exist
    And "[data-region='input']" "css_element" should exist

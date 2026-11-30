# SchoolGrade — Assessment and Grading System

A Laravel application focused on classroom assessments, grade entry, student performance, and grading records. It is tailored to the CS06 OOP Final Project Assignment's **School Grading** topic.

## Main features

- Administrator and teacher authentication with server-side role/assignment authorization
- Student, subject, class-section, user-account, and teaching-assignment management
- Student enrollment eligibility checks
- Assessment creation and draft → open → closed workflow
- Gradebook with score-range and active-enrollment validation
- Atomic grade-batch saving and audit logging
- Student weighted-performance and class-performance reports
- Search, filters, pagination, and printable report views
- Application-specific examples of encapsulation, inheritance, polymorphism, and abstraction

## Setup

Requirements: PHP 8.3+, Composer, Node.js/npm, and MySQL or MariaDB.

1. Create a MySQL database named `school_grading`.
2. Copy `.env.example` to `.env` and configure your local database credentials.
3. Run `composer install`.
4. Run `php artisan key:generate`.
5. Run `php artisan migrate --seed`.
6. Run `npm install` and `npm run build` if you need to rebuild frontend assets.
7. Run `php artisan serve` and visit `http://127.0.0.1:8000`.

Seeded local demo accounts:

- Administrator: `admin@school.test` / `password`
- Teacher: `teacher@school.test` / `password`

Change these credentials before deployment or public sharing.

## Assessment workflow

An administrator prepares students, subjects, class sections, enrollments, and teacher assignments. An administrator or the assigned teacher creates an assessment as a draft, opens it for grading, records scores for active students in the assigned section, and closes the assessment when grade entry is complete. Each score must be between zero and the assessment maximum. All grades in a submitted batch and the audit event are committed together or rolled back together.

The student report calculates weighted averages from recorded assessments. The default passing threshold is 75% in `app/Domain/Grading/GradePolicy.php`; confirm this against the school's official grading policy.

## Tests

Run `php artisan test`. PHPUnit requires the PHP extensions listed by your local PHPUnit installation. Record real test results before final submission.

## Project documentation

See [`docs/project-design.md`](docs/project-design.md) for the scope, requirements, module/role matrix, business rules, transaction flow, ERD, class diagram, and OOP mapping. The [`docs/user-manual.md`](docs/user-manual.md), [`docs/test-plan.md`](docs/test-plan.md), and [`docs/project-report-outline.md`](docs/project-report-outline.md) provide the user guide, test cases, and report/submission scaffold.

## Important handoff notes

- This is a student project codebase that the group must run, review, test, and understand.
- Add real screenshots, a test plan/results, title page, problem statement, objectives, user manual, GitHub URL, and individual contribution evidence.
- Confirm school-specific grading rules before defense.
- Follow the instructor's AI-assistance disclosure policy.
- `.env` and real credentials are intentionally excluded from this archive.


Quarterly grading uses quarter and component fields on assessments. Review `config/grading.php` and confirm subject-category weights with your school before using real grades. A unit test for the quarterly calculation is in `tests/Unit/QuarterlyGradeCalculatorTest.php`.

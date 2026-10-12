<?php
declare(strict_types=1);

namespace App\Test\TestCase\Support;

trait CertificateTestDataTrait
{
    private function seedCompletedEnrolments(): void
    {
        $this->connection->insert('users', [
            'id' => self::LEARNER_ID,
            'first_name' => 'Margaret',
            'last_name' => 'Wilson',
            'email' => 'margaret@example.com',
            'password' => 'not-used-in-this-test',
            'role' => 'learner',
            'created' => '2026-01-01 09:00:00',
            'modified' => '2026-01-01 09:00:00',
        ]);

        $this->connection->insert('course_categories', [
            'id' => 1,
            'name' => 'Money foundations',
            'slug' => 'money-foundations',
            'display_order' => 1,
            'is_active' => true,
            'created' => '2026-01-01 09:00:00',
            'modified' => '2026-01-01 09:00:00',
        ]);

        $courses = [
            [
                'id' => 1,
                'title' => 'Budgeting basics',
                'slug' => 'budgeting-basics',
                'display_order' => 1,
            ],
            [
                'id' => 2,
                'title' => 'Saving smarter',
                'slug' => 'saving-smarter',
                'display_order' => 2,
            ],
        ];

        foreach ($courses as $course) {
            $this->connection->insert('courses', [
                ...$course,
                'category_id' => 1,
                'short_description' => 'A practical money course.',
                'difficulty' => 'beginner',
                'is_free' => true,
                'status' => 'published',
                'created' => '2026-01-01 09:00:00',
                'modified' => '2026-01-01 09:00:00',
            ]);
        }

        foreach ([1, 2] as $enrolmentId) {
            $this->connection->insert('enrolments', [
                'id' => $enrolmentId,
                'user_id' => self::LEARNER_ID,
                'course_id' => $enrolmentId,
                'status' => 'completed',
                'enrolled_at' => '2026-07-01 10:00:00',
                'started_at' => '2026-07-02 10:00:00',
                'last_accessed_at' => '2026-08-01 10:00:00',
                'completed_at' => '2026-08-01 10:00:00',
                'created' => '2026-07-01 10:00:00',
                'modified' => '2026-08-01 10:00:00',
            ]);
        }
        foreach ([1, 2] as $id) {
            $this->connection->insert('lessons', ['id' => $id, 'course_id' => $id, 'title' => 'Required lesson', 'slug' => 'required-lesson-' . $id, 'status' => 'published', 'display_order' => 1]);
            $this->connection->insert('lesson_progress', ['enrolment_id' => $id, 'course_id' => $id, 'lesson_id' => $id, 'status' => 'completed', 'completed_at' => '2026-08-01 10:00:00']);
            $this->connection->insert('quizzes', ['id' => $id, 'course_id' => $id, 'title' => 'Final quiz', 'slug' => 'final-quiz-' . $id, 'quiz_type' => 'course_final', 'status' => 'published', 'pass_percentage' => 80]);
            $this->connection->insert('quiz_attempts', ['id' => $id, 'quiz_id' => $id, 'course_id' => $id, 'enrolment_id' => $id, 'attempt_number' => 1, 'quiz_title_snapshot' => 'Final quiz', 'pass_percentage_snapshot' => 80, 'status' => 'submitted', 'question_count' => 1, 'correct_count' => 1, 'possible_points' => 1, 'earned_points' => 1, 'score_percentage' => 100, 'passed' => true, 'submitted_at' => '2026-08-01 10:00:00']);
        }

        foreach (['lessons', 'quizzes', 'lesson_progress'] as $table) {
            $this->connection->update($table, ['created' => '2026-08-01 10:00:00', 'modified' => '2026-08-01 10:00:00'], []);
        }
        $this->connection->update('quiz_attempts', ['started_at' => '2026-08-01 09:00:00', 'modified' => '2026-08-01 10:00:00'], []);
    }
}

<?php
declare(strict_types=1);

namespace App\Controller\Admin;

/**
 * Read-only learner course feedback for administrators.
 */
class FeedbackController extends AppController
{
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        $courseQuery = $this->request->getQuery('course');
        $courseId = is_string($courseQuery) && ctype_digit($courseQuery) && (int)$courseQuery > 0
            ? (int)$courseQuery
            : null;
        $ratingQuery = $this->request->getQuery('rating');
        $rating = is_string($ratingQuery) && preg_match('/^[1-5]$/', $ratingQuery)
            ? (int)$ratingQuery
            : null;

        $query = $this->fetchTable('CourseReviews')->find()
            ->contain(['Courses', 'Users'])
            ->orderBy([
                'CourseReviews.created' => 'DESC',
                'CourseReviews.id' => 'DESC',
            ]);
        if ($courseId !== null) {
            $query->where(['CourseReviews.course_id' => $courseId]);
        }
        if ($rating !== null) {
            $query->where(['CourseReviews.rating' => $rating]);
        }

        $feedback = $query->toArray();
        $courses = $this->fetchTable('Courses')->find()
            ->select(['id', 'title'])
            ->orderBy(['Courses.title' => 'ASC'])
            ->toArray();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'feedback',
            'feedback' => $feedback,
            'courses' => $courses,
            'selectedCourseId' => $courseId,
            'selectedRating' => $rating,
        ]);
    }
}

<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\NotificationRateLimiter;
use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Learner course feedback and private administrator replies.
 */
class FeedbackController extends AppController
{
    /** Reply privately to the learner who submitted this feedback. */
    public function reply(int $id): Response
    {
        $this->request->allowMethod(['post']);
        $table = $this->fetchTable('CourseReviews');
        $review = $table->get($id);
        $message = $this->request->getData('admin_reply');
        if (!is_string($message) || trim($message) === '' || mb_strlen($message) > 10000) {
            $this->Flash->error('Enter a reply of up to 10,000 characters.');
        } elseif (!(new NotificationRateLimiter())->take('feedback:' . $this->request->getAttribute('identity')->getIdentifier(), 5, 60)) {
            $this->Flash->error('Reply limit reached. Please wait a minute before replying again.');
        } else {
            $review->set('admin_reply', trim($message));
            $review->set('replied_at', new DateTime());
            $table->saveOrFail($review);
            $this->Flash->success('Reply sent to the learner’s notifications.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /** List feedback with course and rating filters. */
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

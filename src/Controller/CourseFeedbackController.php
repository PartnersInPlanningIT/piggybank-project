<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enrolment;
use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;

/**
 * Private learner feedback for completed courses.
 */
class CourseFeedbackController extends AppController
{
    /**
     * Create or update the current learner's single review for a course.
     */
    public function edit(string $courseSlug): ?Response
    {
        $this->request->allowMethod(['get', 'post', 'put', 'patch']);

        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(__('Feedback is available to learners only.'));
        }

        $userId = (string)$identity->getIdentifier();
        $course = $this->fetchTable('Courses')->find()
            ->where(['Courses.slug' => $courseSlug])
            ->first();
        if ($course === null) {
            throw new NotFoundException(__('Course not found.'));
        }

        $hasCompleted = $this->fetchTable('Enrolments')->exists([
            'user_id' => $userId,
            'course_id' => $course->id,
            'status' => Enrolment::STATUS_COMPLETED,
        ]);
        if (!$hasCompleted) {
            throw new ForbiddenException(__('Complete this course before giving feedback.'));
        }

        $reviews = $this->fetchTable('CourseReviews');
        $review = $reviews->find()->where([
            'user_id' => $userId,
            'course_id' => $course->id,
        ])->first() ?? $reviews->newEmptyEntity();

        if ($this->request->is(['post', 'put', 'patch'])) {
            $rating = $this->request->getData('rating');
            $comment = $this->request->getData('review_text');
            $review = $reviews->patchEntity($review, [
                'rating' => is_scalar($rating) ? (string)$rating : '',
                'review_text' => is_string($comment) ? trim($comment) : '',
            ], ['fields' => ['rating', 'review_text']]);

            if (!$review->hasErrors()) {
                $review->user_id = $userId;
                $review->course_id = $course->id;
                $review->status = 'pending';

                if ($reviews->save($review)) {
                    $this->Flash->success(__('Your feedback has been saved.'));

                    return $this->redirect(['action' => 'edit', $courseSlug]);
                }
            }

            $this->Flash->error(__('Please correct the highlighted fields.'));
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'dashboard');
        $this->set(compact('course', 'review'));

        return null;
    }
}

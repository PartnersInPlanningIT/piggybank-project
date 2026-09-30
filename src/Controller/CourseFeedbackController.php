<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enrolment;
use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;

/**
 * Private learner feedback for completed courses.
 */
class CourseFeedbackController extends AppController
{
    /**
     * List completed courses and the current learner's feedback status.
     */
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(__('Feedback is available to learners only.'));
        }

        $userId = (string)$identity->getIdentifier();
        $completedFeedbackCourses = $this->fetchTable('Enrolments')
            ->find()
            ->where([
                'Enrolments.user_id' => $userId,
                'Enrolments.status' => Enrolment::STATUS_COMPLETED,
            ])
            ->contain(['Courses'])
            ->orderBy(['Enrolments.completed_at' => 'DESC'])
            ->toArray();

        $reviews = $this->fetchTable('CourseReviews')->find()
            ->where(['CourseReviews.user_id' => $userId])
            ->toArray();
        $feedbackByCourseId = [];
        foreach ($reviews as $review) {
            $feedbackByCourseId[(int)$review->course_id] = $review;
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'feedback');
        $this->set(compact('completedFeedbackCourses', 'feedbackByCourseId'));
    }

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
            $this->Flash->error(__('This course could not be found.'));
            return $this->redirect('/dashboard#feedback-given');
        }

        $completedEnrolment = $this->fetchTable('Enrolments')->find()
            ->where([
                'Enrolments.user_id' => $userId,
                'Enrolments.course_id' => $course->id,
                'Enrolments.status' => Enrolment::STATUS_COMPLETED,
            ])
            ->contain(['Certificates'])
            ->first();
        if ($completedEnrolment === null) {
            $this->Flash->error(__('Complete this course before giving feedback.'));
            return $this->redirect('/dashboard#feedback-given');
        }
        $certificate = $completedEnrolment->certificate;
        if ($certificate?->revoked_at !== null) {
            $certificate = null;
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

                try {
                    $saved = $reviews->save($review);
                } catch (\Throwable $exception) {
                    $this->log($exception->getMessage(), 'error');
                    $saved = false;
                }

                if ($saved) {
                    $this->Flash->success(__('Your feedback has been saved.'));

                    return $this->redirect('/feedback');
                }
            }

            $this->Flash->error($review->hasErrors()
                ? __('Please correct the highlighted fields.')
                : __('Your feedback could not be saved. Please try again.'));
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'feedback');
        $this->set(compact('course', 'review', 'certificate'));

        return null;
    }

    /**
     * Delete only the signed-in learner's feedback for a course.
     */
    public function delete(string $courseSlug): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(__('Feedback is available to learners only.'));
        }

        $course = $this->fetchTable('Courses')->find()
            ->where(['Courses.slug' => $courseSlug])
            ->first();
        if ($course === null) {
            $this->Flash->error(__('This course could not be found.'));
            return $this->redirect('/dashboard#feedback-given');
        }

        $reviews = $this->fetchTable('CourseReviews');
        $review = $reviews->find()->where([
            'user_id' => (string)$identity->getIdentifier(),
            'course_id' => $course->id,
        ])->first();

        if ($review === null) {
            $this->Flash->error(__('No feedback was found for this course.'));
            return $this->redirect('/dashboard#feedback-given');
        }

        try {
            $deleted = $reviews->delete($review);
        } catch (\Throwable $exception) {
            $this->log($exception->getMessage(), 'error');
            $deleted = false;
        }

        $this->Flash->{$deleted ? 'success' : 'error'}($deleted
            ? __('Your feedback has been deleted.')
            : __('Your feedback could not be deleted. Please try again.'));

        return $this->redirect('/dashboard#feedback-given');
    }
}

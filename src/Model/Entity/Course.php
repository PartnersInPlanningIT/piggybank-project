<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Course Entity
 *
 * @property int $id
 * @property int $category_id
 * @property string $title
 * @property string $slug
 * @property string $short_description
 * @property string|null $description
 * @property string $difficulty
 * @property bool $is_free
 * @property string $status
 * @property string|null $thumbnail_path
 * @property string|null $icon_name
 * @property string|null $theme_colour
 * @property int $display_order
 * @property \Cake\I18n\DateTime|null $published_at
 * @property string|null $created_by
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\CourseCategory $category
 * @property \App\Model\Entity\User|null $creator
 * @property \App\Model\Entity\Quiz $quiz
 * @property \App\Model\Entity\CourseBookmark[] $course_bookmarks
 * @property \App\Model\Entity\CourseCatalogueSummary[] $course_catalogue_summary
 * @property \App\Model\Entity\CourseRecommendation[] $course_recommendations
 * @property \App\Model\Entity\CourseReview[] $course_reviews
 * @property \App\Model\Entity\EnrolmentProgressSummary[] $enrolment_progress_summary
 * @property \App\Model\Entity\Enrolment[] $enrolments
 * @property \App\Model\Entity\LessonProgress[] $lesson_progress
 * @property \App\Model\Entity\Lesson[] $lessons
 * @property \App\Model\Entity\QuizAttempt[] $quiz_attempts
 * @property \App\Model\Entity\RecommendationOptionCourse[] $recommendation_option_courses
 * @property \App\Model\Entity\Audience[] $audiences
 * @property \App\Model\Entity\Tag[] $tags
 */
class Course extends Entity
{
    public const DIFFICULTY_BEGINNER = 'beginner';

    public const DIFFICULTY_INTERMEDIATE = 'intermediate';

    public const DIFFICULTY_ADVANCED = 'advanced';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'category_id' => true,
        'title' => true,
        'slug' => true,
        'short_description' => true,
        'description' => true,
        'difficulty' => true,
        'is_free' => true,
        'status' => true,
        'thumbnail_path' => true,
        'icon_name' => true,
        'theme_colour' => true,
        'display_order' => true,
        'published_at' => true,
        'created_by' => true,
        'created' => true,
        'modified' => true,
        'category' => true,
        'creator' => true,
        'quiz' => true,
        'course_bookmarks' => true,
        'course_catalogue_summary' => true,
        'course_recommendations' => true,
        'course_reviews' => true,
        'enrolment_progress_summary' => true,
        'enrolments' => true,
        'lesson_progress' => true,
        'lessons' => true,
        'quiz_attempts' => true,
        'recommendation_option_courses' => true,
        'audiences' => true,
        'tags' => true,
    ];
}

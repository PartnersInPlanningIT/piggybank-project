<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\Course;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Courses Model
 *
 * @property \App\Model\Table\CourseCategoriesTable&\Cake\ORM\Association\BelongsTo $Categories
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Creators
 * @property \App\Model\Table\QuizzesTable&\Cake\ORM\Association\HasOne $Quizzes
 * @property \App\Model\Table\CourseBookmarksTable&\Cake\ORM\Association\HasMany $CourseBookmarks
 * @property \App\Model\Table\CourseCatalogueSummaryTable&\Cake\ORM\Association\HasMany $CourseCatalogueSummary
 * @property \App\Model\Table\CourseRecommendationsTable&\Cake\ORM\Association\HasMany $CourseRecommendations
 * @property \App\Model\Table\CourseReviewsTable&\Cake\ORM\Association\HasMany $CourseReviews
 * @property \App\Model\Table\EnrolmentProgressSummaryTable&\Cake\ORM\Association\HasMany $EnrolmentProgressSummary
 * @property \App\Model\Table\EnrolmentsTable&\Cake\ORM\Association\HasMany $Enrolments
 * @property \App\Model\Table\LessonProgressTable&\Cake\ORM\Association\HasMany $LessonProgress
 * @property \App\Model\Table\LessonsTable&\Cake\ORM\Association\HasMany $Lessons
 * @property \App\Model\Table\QuizAttemptsTable&\Cake\ORM\Association\HasMany $QuizAttempts
 * @property \App\Model\Table\RecommendationOptionCoursesTable&\Cake\ORM\Association\HasMany $RecommendationOptionCourses
 * @property \App\Model\Table\AudiencesTable&\Cake\ORM\Association\BelongsToMany $Audiences
 * @property \App\Model\Table\TagsTable&\Cake\ORM\Association\BelongsToMany $Tags
 * @method \App\Model\Entity\Course newEmptyEntity()
 * @method \App\Model\Entity\Course newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Course> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Course get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Course findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Course patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Course> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Course|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Course saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CoursesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('courses');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('LearningNotifications');

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'className' => 'CourseCategories',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Creators', [
            'className' => 'Users',
            'foreignKey' => 'created_by',
            'joinType' => 'LEFT',
        ]);
        $this->hasOne('Quizzes', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('CourseBookmarks', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('CourseCatalogueSummary', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('CourseRecommendations', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('CourseReviews', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('EnrolmentProgressSummary', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('Enrolments', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('LessonProgress', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('Lessons', [
            'dependent' => true,
            'foreignKey' => 'course_id',
            'sort' => [
                'Lessons.display_order' => 'ASC',
                'Lessons.id' => 'ASC',
            ],
        ]);
        $this->hasMany('QuizAttempts', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('RecommendationOptionCourses', [
            'foreignKey' => 'course_id',
        ]);
        $this->belongsToMany('Audiences', [
            'foreignKey' => 'course_id',
            'targetForeignKey' => 'audience_id',
            'joinTable' => 'courses_audiences',
        ]);
        $this->belongsToMany('Tags', [
            'foreignKey' => 'course_id',
            'targetForeignKey' => 'tag_id',
            'joinTable' => 'courses_tags',
        ]);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery $query
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findPublished(SelectQuery $query): SelectQuery
    {
        return $query->where(['Courses.status' => Course::STATUS_PUBLISHED]);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery $query
     * @param array<string, mixed> $options
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findFiltered(SelectQuery $query, array $options): SelectQuery
    {
        $query = $this->findPublished($query);

        if (!empty($options['tag'])) {
            $query->innerJoinWith('Tags')
                ->where([
                    'Tags.slug' => $options['tag'],
                ]);
        }

        if (!empty($options['search'])) {
            $search = trim((string)$options['search']);

            if ($search !== '') {
                $query->where([
                    'OR' => [
                        'Courses.title LIKE' => '%' . $search . '%',
                        'Courses.short_description LIKE' => '%' . $search . '%',
                        'Courses.description LIKE' => '%' . $search . '%',
                    ],
                ]);
            }
        }

        return $query;
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('category_id')
            ->requirePresence('category_id', 'create')
            ->notEmptyString('category_id');

        $validator
            ->scalar('title')
            ->maxLength('title', 180)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 191)
            ->requirePresence('slug', 'create')
            ->notEmptyString('slug')
            ->add('slug', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('short_description')
            ->maxLength('short_description', 100)
            ->requirePresence('short_description', 'create')
            ->notEmptyString('short_description');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('difficulty')
            ->maxLength('difficulty', 20)
            ->inList('difficulty', [
                Course::DIFFICULTY_BEGINNER,
                Course::DIFFICULTY_INTERMEDIATE,
                Course::DIFFICULTY_ADVANCED,
            ])
            ->requirePresence('difficulty', 'create')
            ->notEmptyString('difficulty');

        $validator
            ->boolean('is_free')
            ->notEmptyString('is_free');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->inList('status', [
                Course::STATUS_DRAFT,
                Course::STATUS_PUBLISHED,
                Course::STATUS_ARCHIVED,
            ])
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->scalar('thumbnail_path')
            ->maxLength('thumbnail_path', 255)
            ->allowEmptyString('thumbnail_path');

        $validator
            ->scalar('icon_name')
            ->maxLength('icon_name', 100)
            ->allowEmptyString('icon_name');

        $validator
            ->scalar('theme_colour')
            ->maxLength('theme_colour', 20)
            ->allowEmptyString('theme_colour');

        $validator
            ->integer(
                'display_order',
                'Course position must be a whole number'
            )
            ->requirePresence('display_order', 'create')
            ->notEmptyString(
                'display_order',
                'Course position is required'
            )
            ->range(
                'display_order',
                [1, 65535],
                'Course position is outside the supported range'
            );

        $validator
            ->dateTime('published_at')
            ->allowEmptyDateTime('published_at');

        $validator
            ->uuid('created_by')
            ->allowEmptyString('created_by');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['slug']), ['errorField' => 'slug']);
        $rules->add($rules->existsIn(['category_id'], 'Categories'), ['errorField' => 'category_id']);
        $rules->add($rules->existsInNullable(['created_by'], 'Creators'), [
            'errorField' => 'created_by',
        ]);

        return $rules;
    }
}

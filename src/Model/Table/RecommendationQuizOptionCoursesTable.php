<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecommendationQuizOptionCourses Model
 *
 * @property \App\Model\Table\RecommendationQuizQuestionOptionsTable&\Cake\ORM\Association\BelongsTo $Options
 * @property \App\Model\Table\RecommendationQuizQuestionOptionsTable&\Cake\ORM\Association\BelongsTo $Questions
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 *
 * @method \App\Model\Entity\RecommendationQuizOptionCourse newEmptyEntity()
 * @method \App\Model\Entity\RecommendationQuizOptionCourse newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuizOptionCourse> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizOptionCourse get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RecommendationQuizOptionCourse findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizOptionCourse patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuizOptionCourse> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizOptionCourse|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizOptionCourse saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizOptionCourse>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizOptionCourse>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizOptionCourse>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizOptionCourse> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizOptionCourse>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizOptionCourse>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizOptionCourse>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizOptionCourse> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RecommendationQuizOptionCoursesTable extends Table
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

        $this->setTable('recommendation_quiz_option_courses');
        $this->setDisplayField(['option_id', 'question_id', 'course_id']);
        $this->setPrimaryKey(['option_id', 'question_id', 'course_id']);

        $this->belongsTo('Options', [
            'foreignKey' => 'option_id',
            'className' => 'RecommendationQuizQuestionOptions',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Questions', [
            'foreignKey' => 'question_id',
            'className' => 'RecommendationQuizQuestionOptions',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
            'joinType' => 'INNER',
        ]);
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
        $rules->add($rules->existsIn(['option_id'], 'Options'), ['errorField' => 'option_id']);
        $rules->add($rules->existsIn(['question_id'], 'Questions'), ['errorField' => 'question_id']);
        $rules->add($rules->existsIn(['course_id'], 'Courses'), ['errorField' => 'course_id']);

        return $rules;
    }
}

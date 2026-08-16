<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Courses Controller
 *
 * @property \App\Model\Table\CoursesTable $Courses
 */
class CoursesController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['index']);
    }


/**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $search = $this->request->getQuery('search');
        $tag = $this->request->getQuery('tag');

        $options = [];
        if ($search) {
            $options['search'] = $search;
        }
        if ($tag) {
            $options['tag'] = $tag;
        }

        $query = $this->Courses->find('filtered', $options)
            ->contain(['Categories', 'Tags', 'Lessons']);

        $courses = $this->paginate($query);

        $tags = $this->Courses->Tags->find()
            ->matching('Courses', function ($query) {
                return $query->where([
                    'Courses.status' => 'published'
                ]);
            })
            ->distinct(['Tags.id'])
            ->orderBy(['Tags.name' => 'ASC'])
            ->all();

        $this->set(compact('courses', 'tags', 'search', 'tag'));
    }

    /**
     * View method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $course = $this->Courses->get($id, contain: ['Categories', 'Audiences', 'Tags', 'Quizzes', 'CourseBookmarks', 'CourseCatalogueSummary', 'CourseRecommendations', 'CourseReviews', 'EnrolmentProgressSummary', 'Enrolments', 'LessonProgress', 'Lessons', 'QuizAttempts', 'RecommendationOptionCourses']);
        $this->set(compact('course'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $course = $this->Courses->newEmptyEntity();
        if ($this->request->is('post')) {
            $course = $this->Courses->patchEntity($course, $this->request->getData());
            if ($this->Courses->save($course)) {
                $this->Flash->success(__('The course has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The course could not be saved. Please, try again.'));
        }
        $categories = $this->Courses->Categories->find('list', limit: 200)->all();
        $audiences = $this->Courses->Audiences->find('list', limit: 200)->all();
        $tags = $this->Courses->Tags->find('list', limit: 200)->all();
        $this->set(compact('course', 'categories', 'audiences', 'tags'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $course = $this->Courses->get($id, contain: ['Audiences', 'Tags']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $course = $this->Courses->patchEntity($course, $this->request->getData());
            if ($this->Courses->save($course)) {
                $this->Flash->success(__('The course has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The course could not be saved. Please, try again.'));
        }
        $categories = $this->Courses->Categories->find('list', limit: 200)->all();
        $audiences = $this->Courses->Audiences->find('list', limit: 200)->all();
        $tags = $this->Courses->Tags->find('list', limit: 200)->all();
        $this->set(compact('course', 'categories', 'audiences', 'tags'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $course = $this->Courses->get($id);
        if ($this->Courses->delete($course)) {
            $this->Flash->success(__('The course has been deleted.'));
        } else {
            $this->Flash->error(__('The course could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}

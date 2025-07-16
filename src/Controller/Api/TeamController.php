<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController; 
use Cake\Http\Response;
use App\Model\Table\TeamsTable;
use Cake\Datasource\Exception\RecordNotFoundException;

/**
 * Team Controller
 *
 */
class TeamController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    
    protected TeamsTable $Teams;
    public function initialize(): void
    {
        parent::initialize();

         $this->Teams = $this->fetchTable('Teams');
         $this->loadComponent('Flash');
    }
    public function index()
    {
        $query = $this->Teams->find()->where(['is_deleted' => false]);
        $team = $this->paginate($query);

        $this->set(compact('team'));
    }
    private function jsonResponse(array $data, int $status = 200): Response
    {
        return $this->response
            ->withStatus($status)
            ->withType('application/json')
            ->withStringBody(json_encode($data));
    }

    /**
     * View method
     *
     * @param string|null $id Team id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $team = $this->Teams->get($id, contain: []);

        if ($team->is_deleted) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Team has been deleted.'
            ], 410);
        }

        return $this->jsonResponse([
            'status' => true,
            'data' => $team
        ]);
    }
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->autoRender = false;
        $team = $this->Team->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['is_active'] = true;

            $team = $this->Team->patchEntity($team, $data);

            if ($this->Team->save($team)) {
                return $this->jsonResponse([
                    'status'=> true,
                    'message'=> 'The team has been created.',
                    'team_id' => $team->id
                ]);
            }
            return $this->jsonResponse([
                'status'=> false,
                'message'=> 'Failed to create team.',
                'errors'=>$team->getErrors()
            ], 400);
        }
        return $this->jsonResponse([
            'status'=> false,
            'message'=> 'Method not allowd',
        ], 405);
    }

    /**
     * Edit method
     *
     * @param string|null $id Team id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->autoRender = false;
        $team = $this->Team->get($id,['contain' => []]);

        if ($team->is_deleted) {
            return $this->jsonResponse([
                'status'=> false,
                'message'=> 'Cannot edit a deleted team.',
                
            ], 410);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $team = $this->Team->patchEntity($team, $this->request->getData());

            if ($this->Team->save($team)) {
                return $this->jsonResponse([
                    'status' => true,
                    'message' => 'The team has been updated.',
                    'team_id' => $team->id
                ]);
            }
           return $this->jsonResponse([
            'status'=> false,
            'message'=> 'Failed to update team',
            'errors'=>$team->getErrors()
           ],400);
        }
        return $this->jsonResponse([
            'status'=> false,
            'message'=> 'Method not allowed',
        ], 405);
    }

    /**
     * Delete method
     *
     * @param string|null $id Team id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->autoRender = false;
        $this->request->allowMethod(['post', 'delete']);
        try{
            $team = $this->Team->get($id);

            $team->is_deleted = true;
            $team->deleted_on = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Manila'));


            if($this->Team->save($team)){
                return $this->jsonResponse([
                    'status'=> true,
                    'message'=> 'The team has been deleted.'
                ]);
            }
            return $this->jsonResponse([
                'status'=> false,
                'message'=> 'Failed to delete the team'
            ], 400);

        
        } catch (RecordNotFoundException $error){
            return $this->jsonResponse([
                'status'=> false,
                'message'=> $error->getMessage()
            ], 404);
        }
       
    }
}

<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController; 
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\I18n\FrozenTime;
use App\Model\Table\RidersTable;
<<<<<<< HEAD
=======
use Cake\Http\Response;
>>>>>>> 23c30ee (Added: DockerFile)
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\BadRequestException;

/**
 * Rider Controller
 *
 */
class RiderController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    protected RidersTable $Riders;
    public function initialize(): void
<<<<<<< HEAD
    {
        parent::initialize();

         $this->Riders = $this->fetchTable('Riders');
         $this->loadComponent('Flash');
    }

     public function index()
    {
=======
    {
        parent::initialize();

         $this->Riders = $this->fetchTable('Riders');
         $this->loadComponent('Flash');
    }

    public function index()
    {
>>>>>>> 23c30ee (Added: DockerFile)
        $query = $this->Riders->find()->where(['is_deleted' => false]);
        $rider = $this->paginate($query);

        $this->set(compact('rider'));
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
     * @param string|null $id Rider id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->disableAutoRender();

        if (!$id) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Rider ID is required.'
            ], 400);
        }

        try {
            $rider = $this->Riders->get($id, ['contain' => []]);

            if ($rider->is_deleted) {
                return $this->jsonResponse([
                    'status' => false,
                    'message' => 'Rider has been deleted.'
                ], 410);
            }

            return $this->jsonResponse([
                'status' => true,
                'data' => $rider
            ]);

        } catch (RecordNotFoundException $e) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Rider not found.'
            ], 404);
        }
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->disableAutoRender();
        $rider = $this->Riders->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['is_active'] = true;

            $rider = $this->Riders->patchEntity($rider, $data);  

            if ($this->Riders->save($rider)) {
                return $this->jsonResponse([
                    'status' => true,
                    'message' => 'The rider has been saved.',
                    'rider_id' => $rider->id
                ]);
            }
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Failed to save rider.',
                'errors' => $rider->getErrors()
            ], 400);

        }
        return $this->jsonResponse([
                'status' => false,
                'message' => 'Method not allowed',
            ], 405);
    }

    /**
     * Edit method
     *
     * @param string|null $id Rider id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->disableAutoRender();

        if (!$id) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Rider ID is required.'
            ], 400);
        }

        try {
            $rider = $this->Riders->get($id, ['contain' => []]);

            if ($rider->is_deleted) {
                return $this->jsonResponse([
                    'status' => false,
                    'message' => 'Cannot edit a deleted rider.'
                ], 410);
            }

            if ($this->request->is(['patch', 'post', 'put'])) {
                $rider = $this->Riders->patchEntity($rider, $this->request->getData());

                if ($this->Riders->save($rider)) {
                    return $this->jsonResponse([
                        'status' => true,
                        'message' => 'The rider has been updated.',
                        'rider_id' => $rider->id
                    ]);
                }

                return $this->jsonResponse([
                    'status' => false,
                    'message' => 'Failed to update rider.',
                    'errors' => $rider->getErrors()
                ], 400);
            }

            return $this->jsonResponse([
                'status' => false,
                'message' => 'Method not allowed'
            ], 405);
        } catch (RecordNotFoundException $e) {
            return $this->jsonResponse([
                'status' => false,
<<<<<<< HEAD
                'message' => 'Rider not found.'
=======
                'message' => 'Rider not found.',
                'errors' => $e->getMessage(),
>>>>>>> 23c30ee (Added: DockerFile)
            ], 404);
        }
    }

    /**
     * Delete method
     *
     * @param string|null $id Rider id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->disableAutoRender(); 
        $this->request->allowMethod(['post', 'delete']);

        if (!$id) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Rider ID is required.'
            ], 400);
        }

        try {
            $rider = $this->Riders->get($id);

            if ($rider->is_deleted) {
                return $this->jsonResponse([
                    'status' => false,
                    'message' => 'Rider already deleted.'
                ], 410);
            }

            $rider->is_deleted = true;
            $rider->deleted_on = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Manila'));

<<<<<<< HEAD
=======

>>>>>>> 23c30ee (Added: DockerFile)
            if ($this->Riders->save($rider)) {
                return $this->jsonResponse([
                'status' => true,
                'message' => 'The rider has been deleted.',
                ]);
                
            }
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Failed to delete the rider.'
            ], 400);

        } catch (RecordNotFoundException $e) {
             return $this->jsonResponse([
                'status' => false,
                'message' => 'Rider not found'
            ], 404);
        }
    }

}

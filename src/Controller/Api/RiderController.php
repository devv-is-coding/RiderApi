<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController; 
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\I18n\FrozenTime;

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
    public function index()
    {
        $query = $this->Rider->find()->where(['is_deleted' => false]);
        $rider = $this->paginate($query);

        $this->set(compact('rider'));
    }

    private function jsonResponse(array $data, int $status = 200): \Cake\Http\Response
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
        $rider = $this->Rider->get($id, contain: []);

        if ($rider->is_deleted) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Rider has been deleted.'
            ], 410);
        }

        $this->set(compact('rider'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->disableAutoRender();
        $rider = $this->Rider->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['is_active'] = true;

            $rider = $this->Rider->patchEntity($rider, $data);  

            if ($this->Rider->save($rider)) {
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
        $this->viewBuilder()->disableAutoRender();
        $rider = $this->Rider->get($id, ['contain' => []]);

        if ($rider->is_deleted) {
            return $this->jsonResponse([
            'status' => false,
            'message' => 'Cannot edit a deleted rider.'
            ], 410); // 410 Gone
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $rider = $this->Rider->patchEntity($rider, $this->request->getData());

            if ($this->Rider->save($rider)) {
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
                'message' => 'Method not allowed',
            ], 405);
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
        $this->viewBuilder()->disableAutoRender();
        $this->request->allowMethod(['post', 'delete']);

        try {
            $rider = $this->Rider->get($id);

            $rider->is_deleted = true;
            $rider->deleted_on = FrozenTime::now();

            if ($this->Rider->save($rider)) {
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

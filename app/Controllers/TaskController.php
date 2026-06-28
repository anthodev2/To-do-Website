<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TaskModel;
use App\Entities\Task;

class TaskController extends BaseController
{
    public function __construct(){
        $this->helpers = ['form', 'url'];
        $this->taskModel = new TaskModel();
    }

    public function index()
    {
        $tasks = $this->taskModel->orderBy('order')->findAll();
        $data['tasks']=$tasks;
        $data['titre']="Tâches";
        return view('Task-index.php', $data);
    }

    public function create(){
        $data['titre'] = 'Nouvelle Tâche';
        return view('Task-form.php', $data);
    }

    public function delete(int $id){
        $this->taskModel->where(['id' => $id])->delete();
        return redirect()->to('/')->with('message', 'Tâche supprimée');
    }

    public function save(int $id = null){
        $validation = \Config\Services::validation();
        $validation->setRule('text', 'texte', 'required|string|max_length[100]');
        if(!$validation->withRequest($this->request)->run()){
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }else {
            $form_data = [
                'idUser' => session()->get('user')['id'],
                'text' => $this->request->getPost('text'),
                'order' => $this->request->getPost('order') ?? 1,
            ];

            if(!is_null($id)){
                $form_data['id']=$id;
            }

            $task = new Task($form_data);

            $this->taskModel->save($task);
            return redirect()->to('/')->with('message', "Tâche sauvegardée");
        }
    }

    public function edit(int $id){
        $data['titre'] = "Modifier tâche";

        $data['task'] = $this->taskModel->find($id);

        return view('Task-form', $data);
    }

    public function done(int $id){
        $isDone = $this->taskModel->where(['id' => $id])->first()->done;
        if($isDone == 1){
            $this->taskModel->update($id,['done' => '0']);
            return redirect()->to('/')->with('message', 'Tâche à faire');
        }
        else {
            $this->taskModel->update($id,['done' => '1']);
            return redirect()->to('/')->with('message', 'Tâche faite');
        }
        
    }

    public function indexReorder(){
        $tasks = $this->taskModel->orderBy('order')->findAll();
        $index = 10;

        foreach($tasks as $task){
            if($task->idUser == session()->get('user')['id']){
                $task->order=$index;
            $index+=10;
            }
        }
        $data['tasks'] = $tasks;
        $data['titre'] = "Réordonner les tâches";
        return view('Task-indexReorder.php', $data);
    }

    public function saveReorder(){
        $validation = \Config\Services::validation();
        $validation->setRule('order.*', 'ordre', 'required|numeric');
        if(!$validation->withRequest($this->request)->run()){
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        } else {
            $orders = $this->request->getPost('order[]');
            $ids = $this->request->getPost('id[]');
            $index = 0;
            foreach($ids as $id) {
                $form_data = [
                    'order' => $orders[$index],
                    'id' => $ids[$index],
                ];
                $task = new Task($form_data);
                $this->taskModel->save($task);
                $index++;
            }
            return redirect()->to('/')->with('message', "Tâches réorganisées");
        }
    }

    public function clear(){
        $idUser = session()->get('user')['id'];
        $this->taskModel->where(['idUser' => $idUser])->delete();
        return redirect()->to('/')->with('message', 'Tâche supprimée');
    }
}

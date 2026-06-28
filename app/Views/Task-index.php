<?php use CodeIgniter\View\View; ?>

<?= $this->extend ('page.php') ?>
<?= $this->section('body') ?>
<div class="card" >
    <div class="card-header">
        Les tâches
    </div>
    <div class="card-body" >
        <table class="table table-hover table-striped">
            </thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tâche</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task) : ?>
                    <?php if($task->idUser == session()->get('user')['id']) :?>
                        <tr>
                            <th scope="row"><?= $task->id ?></th>
                            <?php if ($task->done) : ?>
                                <td><s><?= $task->text ?></s></td>
                            <?php else : ?>
                                <td><?= $task->text ?></td>
                            <?php endif ?>
                            <td>
                                <a href="<?= '/modifier/' . $task->id ?>" class="btn btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= '/done/' . $task->id ?>" class="btn btn-secondary" role="button">
                                    <i class = "fa fa-check-square"></i>
                                </a>
                                <a href="<?= '/supprimer/' . $task->id ?>" class="btn btn-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endif ?>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <!-- <a class="btn btn-primary" href="/creer"><i class="fas fa-plus"></i></a> -->
    <div class="card-footer d-flex justify-content-between align-items-center">
        <div class="d-flex">
            <a class="btn btn-primary" href="/creer">
                <i class="fas fa-plus"></i> Ajouter
            </a>
            <a href="/reorder" class="btn btn-secondary active" role="button">
                <i class="fa fa-sort-numeric-asc" aria-hidden="true"></i> Réordonner
            </a>
        </div>
        <div>
            <a href="/clear/" class="btn btn-danger">
                Supprimer toutes les tâches
                <i class="fa fa-trash"></i>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

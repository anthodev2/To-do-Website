<?= $this->extend('page.php') ?>
<?= $this->section('body') ?>
<div class="card">
    <form class="form-horizontal" action="/reorder/save" method="post">
        <div class="card-header">
            Réordonner les tâches
        </div>
        <div class="card-body">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">ordre</th>
                        <th scope="col" >Tâche</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task) : ?>
                        <?php if($task->idUser == session()->get('user')['id']) :?>
                            <tr>
                                <td>
                                    <input type="text" name="id" value="<?= $task->id ?? '0' ?>" disabled>
                                </td>
                                <td>
                                    <input type="hidden" name="id[]" value="<?= $task->id ?? '' ?>">
                                    <input type="text" name="order[]"
                                        value="<?= old('order[]', $task->order ?? '0', false) ?>"
                                        id="" class="form-control">
                                </td>
                                <td>
                                    <div class=form-control>
                                        <?php if ($task->done) : ?>
                                            <s><?= $task->text ?></s>
                                        <?php else : ?>
                                            <?= $task->text ?>
                                        <?php endif ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif ?>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class=card-footer>
            <div class=col-12>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-plus"></i>
                    <i class="fa fa-sort-numeric-asc" aria-hidden="true"> Réordonner</i>
                </button>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
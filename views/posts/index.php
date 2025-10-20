<?php
use yii\widgets\LinkPager;
use yii\widgets\Pjax;

/** @var yii\data\ArrayDataProvider $dataProvider */

$this->title = 'Posts';
$this->registerCssFile('@web/css/posts.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::class]]);
?>

<div class="container my-5">
    <h1 class="text-center mb-4 fw-bold">Posts</h1>

    <?php Pjax::begin(); ?>
    <div class="row g-4">
        <?php foreach ($dataProvider->getModels() as $post): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0 post-card">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-semibold"><?= htmlspecialchars($post['title']) ?></h5>
                        <p class="card-text text-muted"><?= nl2br(htmlspecialchars($post['body'])) ?></p>
                    </div>
                    <div class="card-footer bg-white border-0 text-end">
                        <small class="text-secondary">User ID: <?= $post['userId'] ?></small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->getPagination(),
            'options' => ['class' => 'pagination pagination-lg'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['class' => 'page-link'],
            'activePageCssClass' => 'active',
        ]) ?>
    </div>
    <?php Pjax::end(); ?>
</div>

<?php

/** @var yii\web\View $this */

/** @var array $data */
/** @var string|null $error */
use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Posts — JSONPlaceholder';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php if($error): ?>
    <div class="alert alert-danger">
        <?= Html::encode($error) ?>
    </div>
<?php endif; ?>

<?php if($data): ?>
    <div class="posts">
        <h1>Posts</h1>
    </div>
<?php endif; ?>

<?php foreach($data as $post): ?>
    <article class="post">
        <h2 class="post-title"><?= Html::encode($post['title']) ?></h2>
        <p class="post-body"><?= Html::encode($post['body']) ?></p>
    </article>
<?php endforeach; ?>

<?php if($totalPages > 1): ?>
    <div class="pagination">
        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <a href="<?= Url::to(['site/posts', 'page' => $i]) ?>" class="pagination-link <?= $currentPage == $i ? 'active' : '' ?>" aria-label="Page <?= $i ?>" title="Page <?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>
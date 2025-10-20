<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Post — ooptimo';
?>
<div class="site-post">
    <div class="body-content">
		<a href="<?=Url::to(['site/test1', 'page' => $page])?>" class="btn btn-primary btn-sm mb-3">Back to posts list</a>
		<div class="row mt-3">
			<?php if ($post): ?>
				<img src="https://placehold.co/800x400" alt="Placeholder image" class="img-fluid mb-4">
				<h2><?= htmlspecialchars($post['title']) ?></h2>
				<p><?= htmlspecialchars($post['body']) ?></p>
			<?php else: ?>
				<p>Post not found.</p>
			<?php endif; ?>
		</div>	
	</div>
</div>

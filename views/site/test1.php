<?php

/** @var yii\web\View $this */

$this->title = 'Test 1 — ooptimo';
?>
<div class="site-test1">
    <div class="body-content">
        <div class="row mt-5">
            <div class="col-md-12">
                <h2>Test 1 — Consume API</h2>
	            <p>The goal is to load data from an external API and display it on screen.</p>
		    <p>We will use the "Fake API" <a href="https://jsonplaceholder.typicode.com/" target="_blank">JSONPlaceholder</a> to load data.<br>Use this endpoint: <code>https://jsonplaceholder.typicode.com/posts</code>, and display a list on this same page with the data retrieved.</p>
	            
	            <h5>Help</h5>
	            <ul>
		            <li>We are using the Yii v2 MVC framework: <a href="https://www.yiiframework.com/doc/guide/2.0/en" target="_blank">Guide</a>.</li>
		            <li>The external API is JSONPlaceholder: <a href="https://jsonplaceholder.typicode.com/guide/" target="_blank">Guide</a>.</li>
		            <li>Relevant files are located in <code>/controllers</code>, <code>/models</code>, and <code>/views</code>.</li>
		            <li>For styles, you can edit the <code>/web/css/site.css</code> file directly.</li>
	            </ul>
            </div>
        </div>
    </div>

	<hr>
	
	<div class="posts-list">
		<div class="row mt-4">
			<div class="col-md-12">
				<h2>Posts</h2>
				
				<?php if (isset($error) && $error): ?>
					<div class="alert alert-danger" role="alert">
						<?= $error ?>
					</div>
				<?php endif; ?>
				
				<?php if (!empty($posts)): ?>
					<div class="row">
						<?php foreach ($posts as $post): ?>
							<div class="col-md-6 col-lg-4 mb-4">
								<div class="card h-100">
									<div class="card-body">
										<h5 class="card-title"><?= $post->title ?></h5>
										<p class="card-text"><?= $post->body ?></p>
									</div>
									<div class="card-footer">
										<small class="text-muted">
											Post ID: <?= $post->id ?> | User ID: <?= $post->userId ?>
										</small>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					
					<?php if ($pagination && $pagination->pageCount > 1): ?>
						<div class="row mt-4">
							<div class="col-md-12">
								<nav aria-label="Posts pagination">
									<?= \yii\widgets\LinkPager::widget([
										'pagination' => $pagination,
										'options' => ['class' => 'pagination justify-content-center'],
										'linkOptions' => ['class' => 'page-link'],
										'pageCssClass' => 'page-item',
										'activePageCssClass' => 'active',
										'disabledPageCssClass' => 'disabled',
										'prevPageLabel' => '&laquo; Previous',
										'nextPageLabel' => 'Next &raquo;',
										'firstPageLabel' => '&laquo;&laquo; First',
										'lastPageLabel' => 'Last &raquo;&raquo;',
									]) ?>
								</nav>
								
								<div class="pagination-info text-center mt-3">
									<small class="text-muted">
										Showing <?= $pagination->offset + 1 ?> - <?= min($pagination->offset + $pagination->limit, $pagination->totalCount) ?> 
										of <?= $pagination->totalCount ?> posts
									</small>
								</div>
							</div>
						</div>
					<?php endif; ?>
				<?php else: ?>
					<div class="alert alert-info" role="alert">
						No posts available.
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

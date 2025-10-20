<?php

/** @var yii\web\View $this */

use yii\helpers\Url;
use yii\widgets\LinkPager;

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
			<h2>Posts</h2>
		</div>
		<div class="row mt-3">
			<?php if(empty($data)): ?>
				<p>No posts found.</p>
				<?php else: ?>
				<?php foreach($data as $post): ?>
					<div class="col-md-4 post-item mb-3">
						<a href="<?=Url::to(['site/post', 'postId' => $post['id'], 'page' => isset($_GET['page']) ? $_GET['page'] : 1])?>"><img src="https://placehold.co/600x400" alt="Placeholder image" class="img-fluid mb-2"></a>
						<a href="<?=Url::to(['site/post', 'postId' => $post['id'], 'page' => isset($_GET['page']) ? $_GET['page'] : 1])?>" class="post-title"><h4><?= htmlspecialchars($post['title']) ?></h4></a>
						<a href="<?=Url::to(['site/post', 'postId' => $post['id'], 'page' => isset($_GET['page']) ? $_GET['page'] : 1])?>" class="btn btn-primary btn-sm mb-3">See post</a>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
			
			<div class="mt-4 d-flex justify-content-center">
				<?php echo LinkPager::widget([
					'pagination' => $pagination,
				]); ?>
			</div>
		</div>
	</div>
</div>

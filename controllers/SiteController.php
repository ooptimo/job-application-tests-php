<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Post;

class SiteController extends Controller{
    /**
     * {@inheritdoc}
     */
    public function actions(){
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(){
        return $this->render('index');
    }
	
	/**
	 * Displays test 1.
	 *
	 * @return string
	 */
	public function actionTest1(){
		$result = Post::getPaginatedPosts(6);
		$error = null;
		$posts = [];
		$pagination = null;
		
		if ($result === false) {
			$error = 'Error loading posts from API. Please try again later.';
		} else {
			$posts = $result['posts'];
			$pagination = $result['pagination'];
		}
		
		return $this->render('test1', [
			'posts' => $posts,
			'pagination' => $pagination,
			'error' => $error
		]);
	}
}

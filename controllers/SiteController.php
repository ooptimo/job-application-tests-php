<?php

namespace app\controllers;

use yii\web\Controller;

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
		return $this->render('test1');
	}

    /**
     * Displays Test Posts Francisco Girona
     * @return array $posts
     */
    public function actionPosts(){

        $url = 'https://jsonplaceholder.typicode.com/posts';

        $context = stream_context_create([
            'http' => [
                'method'  => 'GET',
                'timeout' => 5,
                'header'  => "Accept: application/json\r\n",
            ],
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
            ],
        ]);

        $raw = @file_get_contents($url, false, $context);

        if($raw === false){
            return $this->render('posts', [
                'data' =>  [], 'error' => 'Failed to fetch data from the API'
            ]);
        }

        $posts = json_decode($raw, true);

        if(!is_array($posts)){
            return $this->render('posts', [
                'data' =>  [], 'error' => 'Invalid data format'
            ]);
        }
    
        // Pagination
        $totalPosts = count($posts);
        $postsPerPage = 10;
        $totalPages = ceil($totalPosts / $postsPerPage);
        $currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;

        // Control Get Parameters page is not valid
        if($currentPage < 1 || $currentPage > $totalPages){
            return $this->render('posts', ['data' => [], 'error' => 'Invalid page number', 'totalPages' => $totalPages, 'currentPage' => $currentPage]);
        }

        $offset = ($currentPage - 1) * $postsPerPage;
        $posts = array_slice($posts, $offset, $postsPerPage);

        return $this->render('posts', ['data' => $posts, 'error' => '', 'totalPages' => $totalPages, 'currentPage' => $currentPage]);
    }
}

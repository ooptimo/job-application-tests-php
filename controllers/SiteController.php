<?php

namespace app\controllers;

use yii\web\Controller;

use yii\httpclient\Client;

use yii\data\Pagination;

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

        /**
        * For a simple retrieve case like this, we could use file_get_contents to fetch the data
        * but since this is a Yii2 test, let's use Yii2's HTTP Client component to demonstrate best practices and
        * proper usage of the framework, while avoiding possible allow_url_fopen exploits errors.
        *
        * Also let's try Yii2's pagination just to learn how it works, even if it's not required in the task.
        */

        $client = new Client();
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl("https://jsonplaceholder.typicode.com/posts")
            ->send();
        if ($response->isOk) {
            $data = $response->data;
        } else {
            $data = [];
        }

        $count = count($data);
        $pagination = new Pagination(['totalCount' => $count, 'pageSize' => 6]);
        $articles = array_slice($data, $pagination->offset, $pagination->limit);

		return $this->render('test1', [
            'data' => $articles,
            'pagination' => $pagination
        ]);
	}

	/**
	 * Displays single post.
	 *
	 * @return string
	 */
	public function actionPost($postId = null, $page = 0){

        /**
         * Since we have some time left, let's add a simple post view page with a simple "post not found" handling.
         * (you can test it by changing the postId parameter to a non-existing one in the URL)
         */
        print_r($page);

        if(empty($postId)) {
            return $this->redirect(['site/test1']);
        } else {
            $client = new Client();
            $response = $client->createRequest()
                ->setMethod('GET')
                ->setUrl("https://jsonplaceholder.typicode.com/posts/{$postId}")
                ->send();

            if ($response->isOk) {
                $post = $response->data;

            } else {
                $post = [];
            }
        }

		return $this->render('post', [
            'post' => $post,
            'page' => $page
        ]);
    }
}

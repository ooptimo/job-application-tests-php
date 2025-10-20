<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Post;
use yii\data\ArrayDataProvider;

class PostsController extends Controller
{
    public function actionIndex()
    {
        $posts = Post::fetchAll();

        $dataProvider = new ArrayDataProvider([
            'allModels' => $posts,
            'pagination' => [
                'pageSize' => 9,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
}

<?php

namespace app\models;

use yii\base\Model;
use yii\data\Pagination;

class Post extends Model
{
    public $id;
    public $userId;
    public $title;
    public $body;

    /**
     * Fetch posts from JSONPlaceholder API
     * @return array|false
     */
    public static function fetchPosts()
    {
        $url = 'https://jsonplaceholder.typicode.com/posts';
        
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'method' => 'GET',
                'header' => 'Content-Type: application/json'
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            return false;
        }
        
        $data = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }
        
        $posts = [];
        foreach ($data as $item) {
            $post = new self();
            $post->id = $item['id'];
            $post->userId = $item['userId'];
            $post->title = $item['title'];
            $post->body = $item['body'];
            $posts[] = $post;
        }
        
        return $posts;
    }

    /**
     * Get paginated posts
     * @param int $pageSize
     * @return array|false
     */
    public static function getPaginatedPosts($pageSize = 6)
    {
        $allPosts = self::fetchPosts();
        
        if ($allPosts === false) {
            return false;
        }
        
        $pagination = new Pagination([
            'totalCount' => count($allPosts),
            'pageSize' => $pageSize,
            'pageSizeParam' => false,
            'forcePageParam' => false,
        ]);
        
        $offset = $pagination->offset;
        $limit = $pagination->limit;
        $posts = array_slice($allPosts, $offset, $limit);
        
        return [
            'posts' => $posts,
            'pagination' => $pagination
        ];
    }
}

<?php

namespace app\models;

class Post
{
    public static function fetchAll(): array
    {
        $url = 'https://jsonplaceholder.typicode.com/posts';
        $json = @file_get_contents($url);

        if ($json === false) {
            return [];
        }

        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }
}

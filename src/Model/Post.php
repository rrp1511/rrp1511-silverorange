<?php

namespace silverorange\DevTest\Model;

use \PDO;

class Post
{
    public string $id;
    public string $title;
    public string $body;
    public string $created_at;
    public string $modified_at;
    public string $author;

    public static function importPost(PDO $db,array $content)
    {
        $stmt = $db->prepare('
        INSERT INTO posts (id, title, body, created_at, modified_at, author)
        VALUES (:id, :title, :body, :created_at, :modified_at, :author)
        ON DUPLICATE KEY UPDATE
            title = VALUES(title),
            body = VALUES(body),
            modified_at = VALUES(modified_at),
            author = VALUES(author)
        ');
        $stmt->execute([
            ':id' => $content['id'],
            ':title' => $content['title'] ?? 'Untitled',
            ':body' => $content['body'] ?? '',
            ':created_at' => $content['created_at'] ?? date('Y-m-d H:i:s'),
            ':modified_at' => $content['modified_at'] ?? date('Y-m-d H:i:s'),
            ':author' => $content['author'],
        ]);
        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public static function loadById(PDO $db, string $id): ?self
    {
        $stmt = $db->prepare(
            "SELECT posts.id, posts.title, posts.body, posts.created_at, posts.modified_at, authors.full_name AS author
             FROM posts
             JOIN authors ON posts.author = authors.id
             WHERE posts.id = :id"
        );

        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        $post = new self();
        $post->id = $row['id'];
        $post->title = $row['title'];
        $post->body = $row['body'];
        $post->created_at = $row['created_at'];
        $post->modified_at = $row['modified_at'];
        $post->author = $row['author'];

        return $post;
    }

    public static function loadAll(PDO $db): array
    {
        $stmt = $db->query(
            "SELECT posts.id, posts.title, authors.full_name AS author
             FROM posts
             JOIN authors ON posts.author = authors.id
             ORDER BY posts.created_at DESC"
        );
        $posts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $post = new self();
            $post->id = $row['id'];
            $post->title = $row['title'];           
            $post->author = $row['author'];
            $posts[] = $post;
        }
        return $posts;
    }
}

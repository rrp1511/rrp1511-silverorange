<?php

namespace silverorange\DevTest\Template;

use silverorange\DevTest\Context;

class PostIndex extends Layout
{
    protected function renderPage(Context $context): string
    {
        $posts = $context->posts ?? [];

        $html = <<<HTML
        <div class="container">
            <h1>All Posts</h1>
            <ul class="post-list">
        HTML;
        foreach ($posts as $post) {
            $id = htmlspecialchars($post->id);
            $title = htmlspecialchars($post->title);
            $author = htmlspecialchars($post->author);
            $html .= <<<HTML
                <li>
                    <a href="/posts/{$id}">{$title}</a>
                    <span class="author">by {$author}</span>
                </li>
            HTML;
        }   
        $html .= <<<HTML
            </ul>
        </div>
        HTML;
        return $html;
    }
}
<?php

namespace silverorange\DevTest\Template;

use silverorange\DevTest\Context;
use Parsedown;

class PostDetails extends Layout
{
    protected function renderPage(Context $context): string
    {
        $parsedown = new Parsedown();

        $title = htmlspecialchars($context->title);
        $author = htmlspecialchars($context->author);
        $bodyHtml = $parsedown->text($context->content);

        return <<<HTML
            <div class="container">
                <h1>{$title}</h1>
                <p class="post-author">by {$author}</p>
                <div class="post-content">
                    {$bodyHtml}
                </div>
                <a href="/posts" class="back-link">← Back to all posts</a>
            </div>
        HTML;
    }
}

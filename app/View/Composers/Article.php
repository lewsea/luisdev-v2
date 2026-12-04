<?php

namespace App\View\Composers;

use App\Support\Blog;
use Roots\Acorn\View\Composer;

class Article extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'partials.content-single',
    ];

    public function article(): array
    {
        return Blog::article();
    }
}

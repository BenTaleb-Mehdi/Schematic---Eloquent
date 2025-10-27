<?php

namespace App\Http\Controllers;

Class ControllerTesting{
    public function testEagerLoading()
    {
    // Bla eager loading
    $articles = \App\Models\Article::all();

    foreach ($articles as $article) {
        $user = $article->user;
        $tags = $article->tags;
    }

    return "Check Laravel log for queries!";
    }

}

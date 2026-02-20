<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class NewsController extends Controller
{
    /**
     * Listado de noticias.
     */
    public function index()
    {
        $news = News::latest('published_at')->get();
        return view('news.index', compact('news'));
    }

    /**
     * Detalle de una noticia.
     */
    public function show(News $news)
    {
        return view('news.show', compact('news'));
    }

    /**
     * Cambiar el idioma de la aplicación.
     */
    public function setLanguage($locale)
    {
        if (in_array($locale, ['es', 'en', 'pt'])) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }

        return redirect()->back();
    }
}

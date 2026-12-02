<?php

namespace App\Controllers;

use App\Libraries\Posters;
use App\Models\FilmModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Catalog extends BaseController
{
    public function home()
    {
        $films = (new FilmModel())->orderBy('title')->findAll(3);

        return view('home', ['films' => $films]);
    }

    public function index()
    {
        $input = $this->request->getGet('q');
        $genreInput = $this->request->getGet('genre');
        $query = is_string($input) ? mb_substr(trim($input), 0, 100) : '';
        $genre = is_string($genreInput) ? mb_substr(trim($genreInput), 0, 60) : '';

        $genres = (new FilmModel())->select('genre')->distinct()->orderBy('genre')->findColumn('genre') ?? [];

        $model = new FilmModel();
        if ($query !== '') {
            $model->groupStart()->like('title', $query)->orLike('director', $query)->groupEnd();
        }
        if ($genre !== '') {
            $model->where('genre', $genre);
        }
        $films = $model->orderBy('title')->orderBy('id')->paginate(9);

        return view('catalog', [
            'films' => $films,
            'query' => $query,
            'genre' => $genre,
            'genres' => $genres,
            'pager' => $model->pager,
        ]);
    }

    public function detail(string $id)
    {
        return view('film', ['film' => $this->findFilm($id)]);
    }

    public function poster(string $id)
    {
        $film = $this->findFilm($id);
        [$path, $mime] = (new Posters())->resolve($film['poster_image']) ?? [FCPATH . 'assets/img/poster-placeholder.png', 'image/png'];
        $bytes = @file_get_contents($path);
        if ($bytes === false) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response->setHeader('Content-Type', $mime)->setHeader('X-Content-Type-Options', 'nosniff')->noCache()->setBody($bytes);
    }

    private function findFilm(string $id): array
    {
        return (new FilmModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}

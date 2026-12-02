<?php

namespace App\Controllers;

use App\Libraries\FilmWrites;
use App\Libraries\Posters;
use App\Models\FilmModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use RuntimeException;

class AdminFilms extends BaseController
{
    private const FIELDS = ['title', 'director', 'genre', 'release_year', 'duration_minutes', 'synopsis'];

    public function dashboard()
    {
        $films = new FilmModel();

        return view('admin/dashboard', [
            'total'  => $films->countAllResults(),
            'recent' => $films->orderBy('id', 'DESC')->findAll(4),
        ]);
    }

    public function index()
    {
        $model = new FilmModel();
        $films = $model->orderBy('title')->orderBy('id')->paginate(10);

        return view('admin/films', ['films' => $films, 'pager' => $model->pager]);
    }

    public function create()
    {
        return view('admin/form', ['film' => null]);
    }

    public function edit(string $id)
    {
        return view('admin/form', ['film' => $this->findFilm($id)]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(string $id)
    {
        return $this->save($this->findFilm($id));
    }

    public function delete(string $id)
    {
        try {
            $this->writer()->delete($id);
        } catch (PageNotFoundException $error) {
            throw $error;
        } catch (RuntimeException $error) {
            log_message('error', 'Penghapusan film gagal: {message}', ['message' => $error->getMessage()]);
            return redirect()->route('admin.films', [], 303)->with('error', 'Film belum dapat dihapus.');
        }

        return redirect()->route('admin.films', [], 303)->with('notice', 'Film berhasil dihapus.');
    }

    private function save(?array $film)
    {
        $data = [];
        foreach (self::FIELDS as $name) {
            $input = $this->request->getPost($name);
            $data[$name] = is_string($input) ? trim($input) : '';
        }
        $validator = service('validation')->reset()->setRules([
            'title' => ['label' => 'Judul', 'rules' => 'required|max_length[150]'],
            'director' => ['label' => 'Sutradara', 'rules' => 'required|max_length[100]'],
            'genre' => ['label' => 'Genre', 'rules' => 'required|max_length[60]'],
            'release_year' => [
                'label' => 'Tahun rilis',
                'rules' => 'required|integer|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']',
                'errors' => [
                    'integer' => 'Tahun rilis harus berupa bilangan bulat.',
                    'greater_than_equal_to' => 'Tahun rilis minimal 1900.',
                    'less_than_equal_to' => 'Tahun rilis tidak boleh melebihi tahun berjalan.',
                ],
            ],
            'duration_minutes' => [
                'label' => 'Durasi (menit)',
                'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[600]',
                'errors' => [
                    'integer' => 'Durasi harus berupa bilangan bulat.',
                    'greater_than_equal_to' => 'Durasi minimal 1 menit.',
                    'less_than_equal_to' => 'Durasi maksimal 600 menit.',
                ],
            ],
            'synopsis' => ['label' => 'Sinopsis', 'rules' => 'required|max_length[2000]'],
        ]);
        if (! $validator->run($data)) {
            return $this->formError($film, $data, $validator->getErrors(), 422);
        }

        try {
            if (is_array($this->request->getFiles()['poster'] ?? null)) {
                throw new DomainException('Pilih satu file poster.');
            }
            $this->writer()->save($film === null ? null : (string) $film['id'], $data, $this->request->getFile('poster'));
        } catch (PageNotFoundException $error) {
            throw $error;
        } catch (DomainException $error) {
            return $this->formError($film, $data, ['poster' => $error->getMessage()], 422);
        } catch (RuntimeException $error) {
            log_message('error', 'Penyimpanan film gagal: {message}', ['message' => $error->getMessage()]);
            return $this->formError($film, $data, ['form' => 'Film belum dapat disimpan. Coba kembali.'], 503);
        }

        return redirect()->route('admin.films', [], 303)->with('notice', $film === null ? 'Film berhasil ditambahkan.' : 'Film berhasil diperbarui.');
    }

    private function formError(?array $film, array $values, array $errors, int $status)
    {
        return $this->response->setStatusCode($status)->setBody(view('admin/form', compact('film', 'values', 'errors')));
    }

    private function findFilm(string $id): array
    {
        return (new FilmModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function writer(): FilmWrites
    {
        return new FilmWrites(db_connect(null, false), new Posters());
    }
}

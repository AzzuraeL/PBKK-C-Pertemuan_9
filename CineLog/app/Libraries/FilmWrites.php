<?php

namespace App\Libraries;

use App\Models\FilmModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;
use Throwable;

class FilmWrites
{
    public function __construct(private readonly BaseConnection $db, private readonly Posters $posters)
    {
    }

    public function save(?string $id, array $data, ?UploadedFile $file): void
    {
        $new = $this->posters->store($file);
        if ($new !== null) {
            $data['poster_image'] = $new;
        }
        try {
            $old = $this->transaction(function (FilmModel $films) use ($id, $data): ?string {
                $previous = $id === null ? null : $this->locked($id)['poster_image'];
                $saved = $id === null ? $films->insert($data) : $films->update($id, $data);
                if ($saved === false) {
                    throw new RuntimeException('Film belum dapat disimpan.');
                }

                return $previous;
            });
        } catch (Throwable $error) {
            $this->posters->remove($new);
            throw $error;
        }
        if ($new !== null) {
            $this->posters->remove($old);
        }
    }

    public function delete(string $id): void
    {
        $old = $this->transaction(function (FilmModel $films) use ($id): ?string {
            $film = $this->locked($id);
            if (! $films->delete($id)) {
                throw new RuntimeException('Film belum dapat dihapus.');
            }

            return $film['poster_image'];
        });
        $this->posters->remove($old);
    }

    private function transaction(callable $operation): ?string
    {
        $this->db->transException(true);
        if (! $this->db->transBegin()) {
            throw new RuntimeException('Transaksi film tidak dapat dimulai.');
        }
        try {
            $result = $operation(new FilmModel($this->db));
            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                throw new RuntimeException('Transaksi film belum selesai.');
            }

            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }

    private function locked(string $id): array
    {
        $query = $this->db->table('films')->where('id', $id)->getCompiledSelect();
        if ($this->db->DBDriver === 'MySQLi') {
            $query .= ' FOR UPDATE';
        }

        return $this->db->query($query)->getRowArray() ?? throw PageNotFoundException::forPageNotFound();
    }
}

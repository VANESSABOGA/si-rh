<?php

namespace App\Services;

use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stocke et relit les réponses du baromètre dans un fichier JSON Lines
 * (une réponse = une ligne JSON). Les écritures sont protégées par un
 * verrou exclusif (flock) pour éviter toute corruption en cas de
 * soumissions concurrentes ; les lectures utilisent un verrou partagé.
 */
class BarometreStorage
{
    protected string $path;

    public function __construct()
    {
        $this->path = config('barometre.storage_file');

        $dir = dirname($this->path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        if (! file_exists($this->path)) {
            touch($this->path);
        }
    }

    /**
     * Ajoute une réponse au fichier. Retourne l'enregistrement complet
     * (avec id et date) tel qu'il a été persisté.
     */
    public function store(array $answers): array
    {
        $record = [
            'id' => (string) Str::uuid(),
            'submitted_at' => now()->toIso8601String(),
            'answers' => $answers,
        ];

        $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($line === false) {
            throw new RuntimeException('Impossible d\'encoder la réponse en JSON.');
        }

        $fp = fopen($this->path, 'ab');
        if ($fp === false) {
            throw new RuntimeException('Impossible d\'ouvrir le fichier de stockage du baromètre.');
        }

        try {
            if (! flock($fp, LOCK_EX)) {
                throw new RuntimeException('Impossible de verrouiller le fichier de stockage du baromètre.');
            }

            fwrite($fp, $line . PHP_EOL);
            fflush($fp);

            flock($fp, LOCK_UN);
        } finally {
            fclose($fp);
        }

        return $record;
    }

    /**
     * Retourne toutes les réponses enregistrées, les plus récentes en premier.
     */
    public function all(): array
    {
        if (! file_exists($this->path)) {
            return [];
        }

        $fp = fopen($this->path, 'rb');
        if ($fp === false) {
            return [];
        }

        $results = [];

        try {
            if (flock($fp, LOCK_SH)) {
                while (($line = fgets($fp)) !== false) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }
                    $decoded = json_decode($line, true);
                    if (is_array($decoded)) {
                        $results[] = $decoded;
                    }
                }
                flock($fp, LOCK_UN);
            }
        } finally {
            fclose($fp);
        }

        usort($results, fn ($a, $b) => strcmp($b['submitted_at'] ?? '', $a['submitted_at'] ?? ''));

        return $results;
    }

    public function count(): int
    {
        return count($this->all());
    }
}

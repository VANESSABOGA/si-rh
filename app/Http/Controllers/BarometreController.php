<?php

namespace App\Http\Controllers;

use App\Services\BarometreStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BarometreController extends Controller
{
    public function index()
    {
        return view('barometre.index');
    }

    public function questionnaire()
    {
        return view('barometre.questionnaire', [
            'steps' => config('barometre.steps'),
        ]);
    }

    public function store(Request $request, BarometreStorage $storage): JsonResponse
    {
        $answers = $request->input('answers');

        if (! is_array($answers)) {
            return response()->json(['message' => 'Format de réponses invalide.'], 422);
        }

        $errors = $this->validateAnswers($answers);
        if (! empty($errors)) {
            return response()->json([
                'message' => 'Certaines questions obligatoires sont manquantes ou invalides.',
                'errors' => $errors,
            ], 422);
        }

        $record = $storage->store($this->sanitizeAnswers($answers));

        return response()->json([
            'message' => 'Merci, vos réponses ont été enregistrées.',
            'id' => $record['id'],
        ]);
    }

    /**
     * Index id => définition de question, à partir de la config centralisée.
     */
    protected function allQuestions(): array
    {
        $questions = [];

        foreach (config('barometre.steps') as $step) {
            foreach ($step['questions'] ?? [] as $question) {
                $questions[$question['id']] = $question;
            }
        }

        return $questions;
    }

    /**
     * Une question conditionnelle (dependsOn) n'est exigible/valide que si
     * la réponse dont elle dépend a l'une des valeurs attendues.
     */
    protected function isVisible(array $question, array $answers): bool
    {
        if (empty($question['dependsOn'])) {
            return true;
        }

        $target = $answers[$question['dependsOn']['qid']] ?? null;

        return in_array($target, $question['dependsOn']['values'], true);
    }

    protected function validateAnswers(array $answers): array
    {
        $errors = [];

        foreach ($this->allQuestions() as $id => $question) {
            if (! $this->isVisible($question, $answers)) {
                continue;
            }

            $value = $answers[$id] ?? null;
            if (is_string($value)) {
                $value = trim($value);
            }

            if (($question['required'] ?? false) && ($value === null || $value === '')) {
                $errors[$id] = 'Cette question est obligatoire.';
                continue;
            }

            if ($question['type'] === 'radio' && $value !== null && $value !== '' && ! in_array($value, $question['options'], true)) {
                $errors[$id] = 'Réponse invalide.';
            }

            if ($question['type'] === 'text' && $value !== null && ! is_string($value)) {
                $errors[$id] = 'Réponse invalide.';
            }
        }

        return $errors;
    }

    /**
     * Ne conserve que les réponses correspondant à des questions connues,
     * visibles, et dont la valeur est valide pour le type de question.
     */
    protected function sanitizeAnswers(array $answers): array
    {
        $clean = [];

        foreach ($this->allQuestions() as $id => $question) {
            if (! array_key_exists($id, $answers) || ! $this->isVisible($question, $answers)) {
                continue;
            }

            $value = $answers[$id];

            if ($question['type'] === 'radio') {
                if (in_array($value, $question['options'], true)) {
                    $clean[$id] = $value;
                }
            } else {
                if (is_string($value) && trim($value) !== '') {
                    $clean[$id] = trim(strip_tags($value));
                }
            }
        }

        return $clean;
    }
}

<?php

namespace App\Support\Theory;

class OfficialQuestionParser
{
    /**
     * @return list<array{
     *     official_number: int,
     *     type: string,
     *     prompt: string,
     *     image_source: ?string,
     *     category_tags: list<string>,
     *     points: int,
     *     allows_multiple: bool,
     *     correct_text: ?string,
     *     options: list<array<string, mixed>>
     * }>
     */
    public function parse(string $html): array
    {
        $parts = preg_split('/lblQuestionNumber">(\d+)<\/span>/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false || count($parts) < 3) {
            return [];
        }

        $questions = [];

        for ($index = 1; $index < count($parts); $index += 2) {
            $number = (int) $parts[$index];
            $body = $this->trimQuestionBody($parts[$index + 1] ?? '');
            $parsed = $this->parseQuestion($number, $body);

            if ($parsed !== null) {
                $questions[] = $parsed;
            }
        }

        return $questions;
    }

    private function trimQuestionBody(string $body): string
    {
        if (preg_match('/lblPointText.*?<\/table>\s*<\/td>\s*<\/tr>\s*<\/tbody><\/table>/s', $body, $match, PREG_OFFSET_CAPTURE) === 1) {
            return substr($body, 0, $match[0][1] + strlen($match[0][0]));
        }

        return $body;
    }

    /**
     * @return array{
     *     official_number: int,
     *     type: string,
     *     prompt: string,
     *     image_source: ?string,
     *     category_tags: list<string>,
     *     points: int,
     *     allows_multiple: bool,
     *     correct_text: ?string,
     *     options: list<array<string, mixed>>
     * }|null
     */
    private function parseQuestion(int $number, string $body): ?array
    {
        $prompt = $this->plainText($this->firstMatch('/lblQuestionDescription">(.*?)<\/span>/s', $body) ?? '');
        $categories = $this->firstMatch('/lblCategories[^>]*>([^<]+)/', $body) ?? '';
        $points = (int) ($this->firstMatch('/lblPointValue">(\d+)/', $body) ?? 0);
        $imageSource = $this->firstMatch('/imgQuestion"[^>]*src="([^"]+)"/', $body);

        if ($prompt === '' || $categories === '' || $points < 1) {
            return null;
        }

        $tags = array_values(array_filter(array_map('trim', explode(',', $categories))));

        if (str_contains($body, 'ucMatchingAnswers')) {
            return $this->parseMatching($number, $prompt, $imageSource, $tags, $points, $body);
        }

        if (str_contains($body, 'ucEmbeddedAnswer')) {
            return $this->parseSequence($number, $prompt, $imageSource, $tags, $points, $body);
        }

        if (str_contains($body, 'ucMultyAnswers') || str_contains($body, 'ucLargeImageQuestion')) {
            return $this->parseChoice($number, $prompt, $imageSource, $tags, $points, $body);
        }

        return null;
    }

    /**
     * @param  list<string>  $tags
     * @return array<string, mixed>|null
     */
    private function parseChoice(int $number, string $prompt, ?string $imageSource, array $tags, int $points, string $body): ?array
    {
        $correctIds = array_map('intval', $this->hashIds($this->firstMatch('/hfCorrectAnswer"[^>]*value="([^"]*)"/', $body) ?? ''));
        preg_match_all('/rpAnswers\$ctl\d+\$hfAnswerID"[^>]*value="(\d+)"(.*?)(?=rpAnswers\$ctl\d+\$hfAnswerID"|lblPointValue)/s', $body, $matches, PREG_SET_ORDER);

        $options = [];
        $sort = 0;

        foreach ($matches as $match) {
            $officialId = (int) $match[1];
            $chunk = $match[2] ?? '';
            $label = $this->plainText($this->firstMatch('/lblAnswer">(.*?)<\/span>/s', $chunk) ?? '');
            $optionImage = $this->firstMatch('/imgAnswer"[^>]*src="([^"]+)"/', $chunk);

            if ($label === '' && $optionImage === null) {
                continue;
            }

            $options[] = [
                'kind' => 'choice',
                'official_answer_id' => $officialId,
                'label' => $label !== '' ? $label : null,
                'image_source' => $optionImage !== '' ? $optionImage : null,
                'sort_order' => $sort,
                'is_correct' => in_array($officialId, $correctIds, true),
                'correct_match_official_id' => null,
            ];
            $sort++;
        }

        if ($options === [] || $correctIds === []) {
            return null;
        }

        return [
            'official_number' => $number,
            'type' => 'choice',
            'prompt' => $prompt,
            'image_source' => $imageSource,
            'category_tags' => $tags,
            'points' => $points,
            'allows_multiple' => count($correctIds) > 1,
            'correct_text' => null,
            'options' => $options,
        ];
    }

    /**
     * @param  list<string>  $tags
     * @return array<string, mixed>|null
     */
    private function parseMatching(int $number, string $prompt, ?string $imageSource, array $tags, int $points, string $body): ?array
    {
        $pairs = [];
        preg_match_all('/#(\d+)\^(\d+)#/', $this->firstMatch('/hfCorrectAnswer"[^>]*value="([^"]*)"/', $body) ?? '', $pairMatches, PREG_SET_ORDER);

        foreach ($pairMatches as $pair) {
            $pairs[(int) $pair[1]] = (int) $pair[2];
        }

        preg_match_all('/ucMatchingAnswers_rpQuestions_ctl\d+_hfAnswerID"[^>]*value="(\d+)".*?imgAnswer"[^>]*src="([^"]+)"/s', $body, $promptMatches, PREG_SET_ORDER);
        preg_match_all('/ucMatchingAnswers_rpAnswers_ctl\d+_hfAnswerID"[^>]*value="(\d+)".*?lblAnswer">(.*?)<\/span>/s', $body, $choiceMatches, PREG_SET_ORDER);

        $options = [];
        $sort = 0;

        foreach ($promptMatches as $match) {
            $officialId = (int) $match[1];
            $options[] = [
                'kind' => 'match_prompt',
                'official_answer_id' => $officialId,
                'label' => null,
                'image_source' => $match[2],
                'sort_order' => $sort,
                'is_correct' => false,
                'correct_match_official_id' => $pairs[$officialId] ?? null,
            ];
            $sort++;
        }

        $sort = 0;

        foreach ($choiceMatches as $match) {
            $options[] = [
                'kind' => 'match_choice',
                'official_answer_id' => (int) $match[1],
                'label' => $this->plainText($match[2]),
                'image_source' => null,
                'sort_order' => $sort,
                'is_correct' => false,
                'correct_match_official_id' => null,
            ];
            $sort++;
        }

        if ($pairs === [] || $promptMatches === [] || $choiceMatches === []) {
            return null;
        }

        return [
            'official_number' => $number,
            'type' => 'matching',
            'prompt' => $prompt,
            'image_source' => $imageSource,
            'category_tags' => $tags,
            'points' => $points,
            'allows_multiple' => true,
            'correct_text' => null,
            'options' => $options,
        ];
    }

    /**
     * @param  list<string>  $tags
     * @return array<string, mixed>|null
     */
    private function parseSequence(int $number, string $prompt, ?string $imageSource, array $tags, int $points, string $body): ?array
    {
        $correct = $this->plainText($this->firstMatch('/Точниот одговор е\s*([^<]+)/u', $body) ?? '');

        if ($correct === '') {
            return null;
        }

        return [
            'official_number' => $number,
            'type' => 'sequence',
            'prompt' => $prompt,
            'image_source' => $imageSource,
            'category_tags' => $tags,
            'points' => $points,
            'allows_multiple' => false,
            'correct_text' => $correct,
            'options' => [],
        ];
    }

    /**
     * @return list<string>
     */
    private function hashIds(string $value): array
    {
        preg_match_all('/#(\d+)#/', $value, $matches);

        return $matches[1] ?? [];
    }

    private function firstMatch(string $pattern, string $body): ?string
    {
        if (preg_match($pattern, $body, $match) !== 1) {
            return null;
        }

        return $match[1];
    }

    private function plainText(string $value): string
    {
        $value = str_ireplace(['<br>', '<br/>', '<br />'], "\n", $value);
        $value = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace("/[ \t]+/u", ' ', $value) ?? $value);
    }
}

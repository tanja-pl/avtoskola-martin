<?php

namespace Tests\Unit;

use App\Support\Theory\OfficialQuestionParser;
use PHPUnit\Framework\TestCase;

class OfficialQuestionParserTest extends TestCase
{
    public function test_parses_an_official_choice_question_with_image_and_correct_answer(): void
    {
        $html = file_get_contents(dirname(__DIR__).'/Fixtures/theory/choice.html');
        $questions = (new OfficialQuestionParser)->parse((string) $html);

        $this->assertCount(1, $questions);
        $this->assertSame(26, $questions[0]['official_number']);
        $this->assertSame('choice', $questions[0]['type']);
        $this->assertSame(['А', 'A1', 'Б'], $questions[0]['category_tags']);
        $this->assertSame(2, $questions[0]['points']);
        $this->assertFalse($questions[0]['allows_multiple']);
        $this->assertSame('./allquestions-mk.aspx_files/16072012 134451 11c95504-d6a6-4071-9993-f8028e5ec864.jpg', $questions[0]['image_source']);
        $this->assertCount(2, $questions[0]['options']);
        $this->assertFalse($questions[0]['options'][0]['is_correct']);
        $this->assertTrue($questions[0]['options'][1]['is_correct']);
        $this->assertSame('Место на кое паркирањето е наменето само за инвалидизирани лица', $questions[0]['options'][1]['label']);
    }

    public function test_parses_an_official_matching_question(): void
    {
        $html = file_get_contents(dirname(__DIR__).'/Fixtures/theory/matching.html');
        $questions = (new OfficialQuestionParser)->parse((string) $html);

        $this->assertCount(1, $questions);
        $this->assertSame('matching', $questions[0]['type']);
        $this->assertSame(8, $questions[0]['points']);
        $this->assertSame(5978, $questions[0]['options'][0]['correct_match_official_id']);
        $this->assertSame('Задолжително запирање', $questions[0]['options'][2]['label']);
    }

    public function test_parses_an_official_sequence_question(): void
    {
        $html = file_get_contents(dirname(__DIR__).'/Fixtures/theory/sequence.html');
        $questions = (new OfficialQuestionParser)->parse((string) $html);

        $this->assertCount(1, $questions);
        $this->assertSame('sequence', $questions[0]['type']);
        $this->assertSame('312', $questions[0]['correct_text']);
        $this->assertSame(6, $questions[0]['points']);
    }
}

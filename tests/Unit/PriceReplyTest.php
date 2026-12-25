<?php

namespace Tests\Unit;

use Tests\TestCase;

use function App\Support\Chat\directMedicalCertificateReply;
use function App\Support\Chat\directPriceReply;

class PriceReplyTest extends TestCase
{
    public function test_a_vague_price_question_lists_driving_school_prices(): void
    {
        foreach ([
            'kolku pari',
            'колку пари',
            'cena',
            'цени',
            'ги знаеш цените?',
            'gi znaes cenite',
            'kolku e cenata vo avtoskola',
        ] as $question) {
            $reply = directPriceReply($question, []);

            $this->assertNotNull($reply, $question);
            $this->assertStringContainsString('32000 денари', (string) $reply, $question);
            $this->assertStringContainsString('6000 денари', (string) $reply, $question);
            $this->assertStringContainsString('38000 денари', (string) $reply, $question);
            $this->assertStringNotContainsString('Не ја знам цената', (string) $reply, $question);
            $this->assertStringNotContainsString('или ви треба цена', (string) $reply, $question);
        }
    }

    public function test_medical_certificate_is_not_included_in_the_school_price(): void
    {
        foreach ([
            'Dali vo cenata sto se plaka vo avtoskola e vkluceno i lekarskoto uverenie',
            'Дали во цената што се плаќа во автошкола е вклучено и лекарското уверение?',
            'dali lekarskoto e vkluceno vo cenata',
        ] as $question) {
            $reply = directMedicalCertificateReply($question);

            $this->assertNotNull($reply, $question);
            $this->assertStringContainsString('не е вклучено', (string) $reply, $question);
            $this->assertStringContainsString('дополнително', (string) $reply, $question);
            $this->assertNull(directPriceReply($question, []), $question);
        }

        $this->assertNull(directMedicalCertificateReply('dali mi treba lekarsko uverenie'));
    }

    public function test_a_school_and_exam_center_price_gives_only_the_school_figure(): void
    {
        $reply = directPriceReply('kolku e cenata za kola vo avtoskola i vo ispitniot centar', []);

        $this->assertStringContainsString('32000 денари', (string) $reply);
        $this->assertStringContainsString('Не ја знам цената за испитниот центар', (string) $reply);
        $this->assertStringNotContainsString('30000', (string) $reply);
    }

    public function test_an_exam_center_price_has_no_figure(): void
    {
        foreach ([
            'kolku pari za ispitniot centar',
            'цена за испитниот центар',
            'kolku e cenata za polaganje',
        ] as $question) {
            $reply = directPriceReply($question, []);

            $this->assertStringContainsString('Не ја знам цената за испитниот центар', (string) $reply, $question);
            $this->assertStringContainsString('Зависи од категоријата', (string) $reply, $question);
            $this->assertStringNotContainsString('денари', (string) $reply, $question);
        }
    }

    public function test_a_named_category_gets_only_that_training_price(): void
    {
        $car = directPriceReply('kolku cini kola', []);
        $this->assertStringContainsString('32000 денари', (string) $car);
        $this->assertStringContainsString('три месечни рати', (string) $car);
        $this->assertStringNotContainsString('30000', (string) $car);
        $this->assertStringNotContainsString('38000', (string) $car);

        $truck = directPriceReply('колку пари за камион', []);
        $this->assertStringContainsString('30000 денари', (string) $truck);
        $this->assertStringNotContainsString('32000', (string) $truck);

        $bus = directPriceReply('cena za avtobus', []);
        $this->assertStringContainsString('38000 денари', (string) $bus);

        $motor = directPriceReply('kolku pari za motor', []);
        $this->assertStringContainsString('24.000 денари', (string) $motor);
        $this->assertStringContainsString('26.000 денари', (string) $motor);
    }

    public function test_follow_up_chooses_exam_center_or_a_category(): void
    {
        $history = [[
            'role' => 'assistant',
            'content' => 'Дали прашувате за цена на некоја категорија, или ви треба цена за испитниот центар?',
        ]];

        $exam = directPriceReply('испитниот центар', $history);
        $this->assertStringContainsString('Не ја знам цената за испитниот центар', (string) $exam);
        $this->assertStringNotContainsString('денари', (string) $exam);

        $car = directPriceReply('кола', $history);
        $this->assertStringContainsString('32000 денари', (string) $car);

        $which = directPriceReply('за категорија', $history);
        $this->assertStringContainsString('За која категорија ви треба цената?', (string) $which);
    }

    public function test_one_hour_costs_200_and_is_driven_hour_by_hour(): void
    {
        foreach ([
            'Kolku pari e eden chas',
            'kolku e eden cas',
            'Колку е еден час',
            'колку чини еден час',
            'cena po cas',
        ] as $question) {
            $reply = directPriceReply($question, []);

            $this->assertStringContainsString('200 денари', (string) $reply, $question);
            $this->assertStringContainsString('саат и пој', (string) $reply, $question);
            $this->assertStringNotContainsString('32000', (string) $reply, $question);
        }

        $this->assertNull(directPriceReply('kolku casovi se vozi za kola', []));
    }

    public function test_automatic_transmission_gets_the_b_automatic_price(): void
    {
        foreach ([
            'Здраво колку пари чини за полагање со автоматски менувач',
            'kolku pari za polaganje so avtomatski menuvac',
            'cena za automatic',
            'колку чини б категорија со автоматски менувач',
        ] as $question) {
            $reply = directPriceReply($question, []);

            $this->assertStringContainsString('36000 денари', (string) $reply, $question);
            $this->assertStringContainsString('Б автоматик', (string) $reply, $question);
            $this->assertStringNotContainsString('Не ја знам цената', (string) $reply, $question);
            $this->assertStringNotContainsString('32000', (string) $reply, $question);
        }

        $history = [[
            'role' => 'assistant',
            'content' => 'Не ја знам цената за испитниот центар. Зависи од категоријата што треба да се положи.',
        ]];
        $followUp = directPriceReply('за б категорија со автоматски менувач', $history);

        $this->assertStringContainsString('36000 денари', (string) $followUp);
        $this->assertStringNotContainsString('Не ја знам цената', (string) $followUp);
    }

    public function test_a_category_after_the_exam_answer_still_has_no_exam_price(): void
    {
        $history = [[
            'role' => 'assistant',
            'content' => 'Не ја знам цената за испитниот центар. Зависи од категоријата што треба да се положи.',
        ]];

        $reply = directPriceReply('за Б', $history);

        $this->assertStringContainsString('Не ја знам цената за испитниот центар', (string) $reply);
        $this->assertStringNotContainsString('32000', (string) $reply);
    }
}

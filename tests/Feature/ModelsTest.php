<?php

namespace Tests\Feature;

use App\Enums\ReportType;
use App\Models\CaseCodeSequence;
use App\Models\Report;
use App\Models\User;
use App\Support\ArabicText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelsTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        $user = new User(['name' => 'Test', 'email' => 'a@b.com', 'password' => 'secret123']);
        $user->setNationalId('12345678901234');
        $user->save();

        return $user;
    }

    public function test_new_report_is_draft_in_memory(): void
    {
        $report = $this->makeUser()->reports()->create([
            'type' => 'missing',
            'short_name' => 'أحمد',
        ]);

        $this->assertTrue($report->isDraft());
    }

    public function test_search_text_is_normalized(): void
    {
        $report = $this->makeUser()->reports()->create([
            'type' => 'missing',
            'short_name' => 'أحمد',
            'governorate' => 'القاهرة',
        ]);

        $this->assertSame('احمد القاهره', $report->search_text);
        $this->assertCount(1, Report::search('احمد')->get());
    }

    public function test_case_codes_increment_without_duplicates(): void
    {
        $a = CaseCodeSequence::nextCode(ReportType::Missing, 2026);
        $b = CaseCodeSequence::nextCode(ReportType::Missing, 2026);
        $c = CaseCodeSequence::nextCode(ReportType::Found, 2026);

        $this->assertSame('AwD-M-2026-0001', $a);
        $this->assertSame('AwD-M-2026-0002', $b);
        $this->assertSame('AwD-F-2026-0001', $c);
    }

    public function test_arabic_normalize(): void
    {
        $this->assertSame('القاهره', ArabicText::normalize('القاهرة'));
        $this->assertSame('احمد 123', ArabicText::normalize('أَحْمَد ١٢٣'));
    }
}

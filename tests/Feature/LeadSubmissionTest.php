<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_lead_form(): void
    {
        $response = $this->post('/leads', [
            'name' => 'Иван Петров',
            'company' => 'ООО Тест',
            'phone' => '+7 (999) 111-22-33',
            'email' => 'ivan@test.local',
            'message' => 'Интересуют объемы на март.',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseCount('leads', 1);
        $this->assertSame('new', Lead::query()->first()?->status);
    }
}

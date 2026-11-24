<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class ContactLimitTest extends TestCase
{
    public function test_each_visitor_has_a_separate_submission_limit(): void
    {
        // Validation responses exercise the real limiter without storing messages.
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1']);
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/messages')->assertUnprocessable();
        }
        $this->postJson('/api/messages')->assertTooManyRequests();
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.2']);
        $this->postJson('/api/messages')->assertUnprocessable();
    }
}

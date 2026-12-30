<?php

namespace Tests\Feature;

use App\Conversation;
use App\Mailbox;
use App\Module;
use App\Thread;
use App\User;
use Tests\TestCase;

/** Runs inside FreeScout (copied to tests/Feature) against Tests/fake-api.mjs. */
class AutomatioResearchTest extends TestCase
{
    private $user;
    private $stranger;
    private $conversation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = factory(User::class)->create(['role' => User::ROLE_USER]);
        $this->stranger = factory(User::class)->create(['role' => User::ROLE_USER]);
        $mailbox = factory(Mailbox::class)->create();
        $mailbox->users()->sync([$this->user->id]);
        $this->conversation = factory(Conversation::class)->create([
            'mailbox_id'         => $mailbox->id,
            'state'              => Conversation::STATE_PUBLISHED,
            'created_by_user_id' => $this->user->id,
            'has_attachments'    => true,
        ]);
        $this->key('test-key');
    }

    private function key($key)
    {
        config(['automatioresearch.api_key' => $key === '' ? '' : encrypt($key)]);
    }

    private function desk(array $fields, $user = null)
    {
        return $this->actingAs($user ?: $this->user)
            ->withSession(['_token' => 'token'])
            ->post(route('automatioresearch.desk', ['conversation_id' => $this->conversation->id]), $fields + ['_token' => 'token']);
    }

    private function ask()
    {
        return $this->desk(['do' => 'ask', 'kind' => 'research', 'text' => 'How does a heat pump work?', 'intent' => bin2hex(random_bytes(16))])->json();
    }

    private function answered()
    {
        $ref = $this->ask()['ref'];
        for ($i = 0; $i < 3; $i++) {
            $answer = $this->desk(['do' => 'look', 'ref' => $ref])->json();
        }
        $this->assertEquals('completed', $answer['status']);

        return $ref;
    }

    public function testAnAnswerBecomesAnInternalNoteOfThePerson()
    {
        $saved = $this->desk(['do' => 'draft', 'ref' => $this->answered()])->json();
        $this->assertTrue($saved['ok'], json_encode($saved));

        $note = Thread::where('conversation_id', $this->conversation->id)->orderBy('id', 'desc')->first();
        $this->assertEquals(Thread::TYPE_NOTE, $note->type);
        $this->assertEquals($this->user->id, $note->created_by_user_id);
        $this->assertStringContainsString('moves heat instead of making it', $note->body);
        $this->assertStringContainsString('https://example.com/one', $note->body);
        $this->assertStringContainsString('Written by an AI agent', $note->body);

        // A note changes nothing else about the conversation.
        $now = Conversation::find($this->conversation->id);
        $this->assertEquals(Conversation::STATUS_ACTIVE, $now->status);
        $this->assertTrue((bool) $now->has_attachments);
    }

    public function testNobodyElseReadsOrSavesTheAnswer()
    {
        $ref = $this->answered();
        $this->assertEquals(403, $this->desk(['do' => 'look', 'ref' => $ref], $this->stranger)->getStatusCode());

        // A colleague with access to the mailbox did not start this task.
        $this->conversation->mailbox->users()->sync([$this->user->id, $this->stranger->id]);
        $answer = $this->desk(['do' => 'look', 'ref' => $ref], $this->stranger->fresh())->json();
        $this->assertFalse($answer['ok']);
        $this->assertArrayNotHasKey('html', $answer);
    }

    public function testAWrongKeyIsExplained()
    {
        $this->key('wrong');
        $answer = $this->ask();
        $this->assertFalse($answer['ok']);
        $this->assertStringContainsString('API key is not valid', $answer['message']);

        $this->key('');
        $this->assertStringContainsString('An administrator has to enter', $this->ask()['message']);
    }
}

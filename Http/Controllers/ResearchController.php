<?php

namespace Modules\AutomatioResearch\Http\Controllers;

use App\Conversation;
use App\Thread;
use Automatio\Desk;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AutomatioResearch\Providers\AutomatioResearchServiceProvider as Module;

class ResearchController extends Controller
{
    /**
     * Everything the panel asks for: start a question, look at it, read a page, keep the answer as a note.
     * The panel calls again every few seconds, so no call waits for a task.
     */
    public function desk(Request $request, $conversation_id)
    {
        $user = auth()->user();
        $conversation = Conversation::findOrFail($conversation_id);

        if (!$user->can('update', $conversation)) {
            abort(403);
        }
        if (Module::key() === '') {
            return response()->json(['ok' => false, 'message' => __('An administrator has to enter the Automatio API key first.')]);
        }

        $desk = new Desk(Module::client(), Module::key(), $user->id . '|' . $conversation->id, function ($title, $html) use ($conversation, $user) {
            $body = ($title === 'Research notes' ? '' : '<h3>' . e($title) . '</h3>') . $html
                . '<p><em>' . e(__('Written by an AI agent (Automatio). Check the sources before you use it.')) . '</em></p>';
            $conversation->createUserThread($user, $body, ['type' => Thread::TYPE_NOTE]);
            $note = $conversation->threads()->where('type', Thread::TYPE_NOTE)->orderBy('id', 'desc')->first();

            return [
                'url'     => $conversation->url(null, $note->id, ['note' => $note->id]),
                'message' => __('Saved as a note. The customer does not see it.'),
            ];
        });

        return response()->json($desk->handle($request->only(['do', 'kind', 'text', 'intent', 'ref'])));
    }
}

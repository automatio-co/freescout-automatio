<div class="conv-sidebar-block">
    <div class="panel-group accordion accordion-empty">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" href=".collapse-automatio-research">{{ __('Web Research') }} <b class="caret"></b></a>
                </h4>
            </div>
            <div class="collapse-automatio-research panel-collapse collapse in">
                <div class="panel-body">
                    <div class="sidebar-block-header2"><strong>{{ __('Web Research') }}</strong> (<a data-toggle="collapse" href=".collapse-automatio-research">{{ __('close') }}</a>)</div>
                    @if ($message !== '')
                        <button type="button" class="btn btn-link automatio-research-take" data-text="{{ $message }}">{{ __("Add the customer's message") }}</button>
                    @endif
                    <div data-automatio-desk
                         data-url="{{ route('automatioresearch.desk', ['conversation_id' => $conversation->id]) }}"
                         data-draft="1"
                         data-headers="{{ json_encode(['X-CSRF-TOKEN' => csrf_token()]) }}"
                         data-labels="{{ json_encode([
                            'research'     => __('Ask a question'),
                            'read'         => __('Read a page'),
                            'researchHint' => __('What do you want to know? The agent sees only what you write here.'),
                            'save'         => __('Save as a note'),
                            'open'         => __('Show the note'),
                            'note'         => __('An AI wrote this. Check the sources before you use it.'),
                         ]) }}"></div>
                </div>
            </div>
        </div>
    </div>
</div>

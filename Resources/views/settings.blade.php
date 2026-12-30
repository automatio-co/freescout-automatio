<form class="form-horizontal margin-top margin-bottom" method="POST" action="">
    {{ csrf_field() }}

    <div class="form-group">
        <label for="automatioresearch_api_key" class="col-sm-2 control-label">{{ __('API Key') }}</label>
        <div class="col-sm-6">
            <input id="automatioresearch_api_key" type="password" autocomplete="new-password" class="form-control input-sized-lg" name="settings[automatioresearch.api_key]" value="{{ \Helper::safePassword($settings['automatioresearch.api_key']) }}">
            <p class="form-help">
                {{ __('Make a key in Automatio under Integrations, API keys. Tick "Agent runs", limit the key to "Web & SEO" and "Browser", and set a spend budget.') }}
                <a href="https://automatio.ai/integrations?tab=api-keys" target="_blank" rel="noopener">automatio.ai</a>
            </p>
            <p class="form-help">{{ __('Everyone who works in this FreeScout uses this key. A question goes to Automatio, an outside service, with the text that is written in the box and nothing else.') }}</p>
        </div>
    </div>

    <div class="form-group margin-top margin-bottom">
        <div class="col-sm-6 col-sm-offset-2">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
        </div>
    </div>
</form>

<?php

namespace Modules\AutomatioResearch\Providers;

use App\Thread;
use Automatio\AutomatioException;
use Automatio\Client;
use Illuminate\Support\ServiceProvider;

class AutomatioResearchServiceProvider extends ServiceProvider
{
    const ALIAS = 'automatioresearch';
    const SECTION = 'automatio-research';
    const SETTING = 'automatioresearch.api_key';

    /** The customer's words can be long. More than this does not help a research question. */
    const MAX_MESSAGE = 4000;

    protected $defer = false;

    public function boot()
    {
        $this->mergeConfigFrom(__DIR__ . '/../Config/config.php', self::ALIAS);
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', self::ALIAS);
        $this->panel();
        $this->settings();
    }

    public function register()
    {
    }

    public static function key()
    {
        $saved = (string) config(self::SETTING);

        return $saved === '' ? '' : trim((string) \Helper::decrypt($saved));
    }

    public static function client($key = null)
    {
        return new Client($key === null ? self::key() : $key, null, 'freescout');
    }

    private function panel()
    {
        \Eventy::addFilter('stylesheets', function ($styles) {
            $styles[] = \Module::getPublicPath(self::ALIAS) . '/css/module.css';

            return $styles;
        });
        \Eventy::addFilter('javascripts', function ($scripts) {
            $scripts[] = \Module::getPublicPath(self::ALIAS) . '/js/desk.js';
            $scripts[] = \Module::getPublicPath(self::ALIAS) . '/js/module.js';

            return $scripts;
        });
        \Eventy::addAction('conversation.after_customer_sidebar', function ($conversation) {
            $user = auth()->user();
            if (self::key() === '' || !$conversation->id || !$user || !$user->can('update', $conversation)) {
                return;
            }
            echo view(self::ALIAS . '::panel', [
                'conversation' => $conversation,
                'message'      => self::customerMessage($conversation),
            ])->render();
        });
    }

    private function settings()
    {
        \Eventy::addFilter('settings.sections', function ($sections) {
            $sections[self::SECTION] = ['title' => 'Automatio Research', 'icon' => 'search', 'order' => 260];

            return $sections;
        }, 45);
        \Eventy::addFilter('settings.section_settings', function ($settings, $section) {
            return $section === self::SECTION ? [self::SETTING => self::key()] : $settings;
        }, 20, 2);
        \Eventy::addFilter('settings.section_params', function ($params, $section) {
            return $section === self::SECTION
                ? ['settings' => [self::SETTING => ['env' => 'AUTOMATIORESEARCH_API_KEY', 'encrypt' => true, 'safe_password' => true]]]
                : $params;
        }, 20, 2);
        \Eventy::addFilter('settings.view', function ($view, $section) {
            return $section === self::SECTION ? self::ALIAS . '::settings' : $view;
        }, 20, 2);
        \Eventy::addFilter('settings.after_save', function ($response, $request, $section) {
            // The new key is not in the configuration yet while this request runs. Stars mean: not changed.
            $key = trim((string) ($request->settings[self::SETTING] ?? ''));
            if ($section === self::SECTION && $key !== '' && !preg_match('/^\*+$/', $key)) {
                self::checkKey($key, $request);
            }

            return $response;
        }, 20, 3);
    }

    /** Asks Automatio whether the saved key works. This costs nothing. */
    private static function checkKey($key, $request)
    {
        try {
            self::client($key)->key();
        } catch (AutomatioException $e) {
            // Not \Session::flash(): the cache was cleared in this request, and that message would be lost.
            $request->session()->flash('flash_error_floating', e($e->getMessage()));
        }
    }

    /** The newest words of the customer. They leave this server only when a person puts them into the question. */
    private static function customerMessage($conversation)
    {
        $thread = $conversation->threads()
            ->where('type', Thread::TYPE_CUSTOMER)
            ->where('state', Thread::STATE_PUBLISHED)
            ->orderBy('created_at', 'desc')
            ->first();

        return $thread ? mb_substr(trim($thread->getBodyAsText()), 0, self::MAX_MESSAGE) : '';
    }
}

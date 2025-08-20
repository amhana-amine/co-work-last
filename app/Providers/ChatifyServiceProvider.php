<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;
use Chatify\ChatifyMessenger;

class ChatifyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Override Chatify's Pusher configuration for development
        if (!config('chatify.pusher.enabled', false)) {
            $this->app->singleton(ChatifyMessenger::class, function ($app) {
                return new class extends ChatifyMessenger {
                    public function __construct()
                    {
                        // Create a mock Pusher instance to avoid errors
                        $this->pusher = new class {
                            public function trigger($channel, $event, $data) {
                                // Log the event instead of sending to Pusher
                                Log::info('Chatify Event (Mock)', [
                                    'channel' => $channel,
                                    'event' => $event,
                                    'data' => $data
                                ]);
                                return true;
                            }

                            public function __call($method, $args) {
                                // Handle any other Pusher method calls
                                return true;
                            }
                        };
                    }
                };
            });
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

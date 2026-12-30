<?php

// Run in "php artisan tinker" style: php Tests/demo.php, inside FreeScout. Fills it for the check in a real browser.
require getcwd() . '/vendor/autoload.php';
$app = require getcwd() . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

App\Module::setActive('automatioresearch', true);
$user = new App\User();
$user->first_name = 'Ana';
$user->last_name = 'Support';
$user->email = 'ana@example.com';
$user->password = Hash::make('password1');
$user->role = App\User::ROLE_ADMIN;
$user->save();
$mailbox = new App\Mailbox();
$mailbox->name = 'Support';
$mailbox->email = 'help@example.com';
$mailbox->save();
$mailbox->users()->sync([$user->id]);
$customer = App\Customer::create('mia@example.org', ['first_name' => 'Mia', 'last_name' => 'Berg']);
$data = App\Conversation::create([
    'type'       => App\Conversation::TYPE_EMAIL,
    'subject'    => 'Does your thermostat work with a heat pump?',
    'mailbox_id' => $mailbox->id,
    'source_via' => App\Conversation::PERSON_CUSTOMER,
    'source_type' => App\Conversation::SOURCE_TYPE_EMAIL,
], [[
    'type'        => App\Thread::TYPE_CUSTOMER,
    'body'        => 'Hello, we get a heat pump next month. Does it work in winter too, and what does that mean for your thermostat? Thank you, Mia',
    'customer_id' => $customer->id,
]], $customer);
echo 'CONVERSATION ' . $data['conversation']->id . PHP_EOL;

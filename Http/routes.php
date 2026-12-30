<?php

Route::group([
    'middleware' => ['web', 'auth', 'roles'],
    'roles'      => ['user', 'admin'],
    'prefix'     => \Helper::getSubdirectory(),
    'namespace'  => 'Modules\AutomatioResearch\Http\Controllers',
], function () {
    Route::post('/automatio-research/{conversation_id}', 'ResearchController@desk')->name('automatioresearch.desk');
});

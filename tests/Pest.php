<?php
// This makes all tests in Feature & Unit use Laravel's TestCase,
// which boots the application and the DB connection resolver.
uses(Tests\TestCase::class)->in('Feature', 'Unit');

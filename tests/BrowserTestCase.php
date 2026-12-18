<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Base class for browser tests. Unlike TestCase, it keeps Vite enabled so
 * pages load the real built CSS and JavaScript (run `npm run build` first).
 */
abstract class BrowserTestCase extends BaseTestCase
{
    //
}

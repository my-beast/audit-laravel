<?php

declare(strict_types=1);

namespace MyBeast\Audit\Laravel\Transport;

use RuntimeException;

/** Reported to the app, never thrown: events have waited in the outbox for an hour or more, and why. None is lost. */
final class EventsWait extends RuntimeException {}

<?php

namespace Akaunting\Version\Console;

use Akaunting\Version\Version;
use Illuminate\Console\Command;

class VersionCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'version {--format=long : The output format (name, code, major, minor, patch, build, status, date, time, zone, release, short, full or long)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display the application version';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $format = (string) $this->option('format');

        if (! in_array($format, Version::$methods, true)) {
            $this->error(sprintf('Invalid format [%s]. Allowed formats: %s.', $format, implode(', ', Version::$methods)));

            return 1;
        }

        $this->line((string) call_user_func([Version::class, $format]));

        return 0;
    }

    /**
     * Execute the console command (Laravel < 5.5).
     *
     * @return int
     */
    public function fire()
    {
        return $this->handle();
    }
}

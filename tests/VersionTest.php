<?php

namespace Akaunting\Version\Tests;

use Akaunting\Version\Facade;
use Akaunting\Version\Provider;
use Akaunting\Version\Version;
use InvalidArgumentException;
use Orchestra\Testbench\TestCase;

class VersionTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [Provider::class];
    }

    protected function getPackageAliases($app)
    {
        return ['Version' => Facade::class];
    }

    protected function defineEnvironment($app)
    {
        $app['config']->set('version', [
            'name' => 'App',
            'code' => 'Nova',
            'major' => '2',
            'minor' => '3',
            'patch' => '4',
            'build' => '567',
            'status' => 'Stable',
            'date' => '04-December-2026',
            'time' => '10:00',
            'zone' => 'GMT +3',
        ]);
    }

    public function test_singleton_is_registered()
    {
        $this->assertInstanceOf(Version::class, app('version'));
        $this->assertSame(app('version'), app(Version::class));
    }

    public function test_helper_returns_instance_and_values()
    {
        $this->assertInstanceOf(Version::class, version());
        $this->assertSame('2.3', version('release'));
        $this->assertSame('2.3.4', version('short'));
        $this->assertSame('2.3.4', version()->short());
        $this->assertSame('App 2.3.4 Stable [ Nova ] 04-December-2026 10:00 GMT +3', version('long'));
    }

    public function test_full_appends_build_metadata()
    {
        $this->assertSame('2.3.4+567', version('full'));
        $this->assertSame('2.3.4+567', version()->full());
    }

    public function test_full_without_build_equals_short()
    {
        config(['version.build' => '']);
        $this->assertSame('2.3.4', version('full'));

        config(['version.build' => null]);
        $this->assertSame('2.3.4', version('full'));
    }

    public function test_facade_works()
    {
        $this->assertSame('2.3.4', Facade::short());
        $this->assertSame('567', Facade::build());
    }

    public function test_helper_rejects_unknown_methods()
    {
        $this->expectException(InvalidArgumentException::class);

        version('__construct');
    }

    public function test_about_command_shows_version_section()
    {
        $this->artisan('about', ['--only' => 'version'])
            ->expectsOutputToContain('2.3.4+567')
            ->expectsOutputToContain('Nova')
            ->assertExitCode(0);
    }

    public function test_version_command_prints_long_version_by_default()
    {
        $this->artisan('version')
            ->expectsOutput('App 2.3.4 Stable [ Nova ] 04-December-2026 10:00 GMT +3')
            ->assertExitCode(0);
    }

    public function test_version_command_accepts_format_option()
    {
        $this->artisan('version', ['--format' => 'full'])
            ->expectsOutput('2.3.4+567')
            ->assertExitCode(0);
    }

    public function test_version_command_rejects_invalid_format()
    {
        $this->artisan('version', ['--format' => 'foo'])
            ->assertExitCode(1);
    }

    public function test_default_config_is_merged()
    {
        $this->assertNotNull(config('version.major'));
    }
}

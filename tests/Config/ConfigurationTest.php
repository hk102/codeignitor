<?php

namespace Tests\Config;

use Tests\TestCase;

class ConfigurationTest extends TestCase
{
    /** @test */
    public function app_config_values_are_set_correctly()
    {
        // Arrange & Act
        $appName = config('app.name');
        $timezone = config('app.timezone');
        $env = config('app.env');

        // Assert
        $this->assertNotEmpty($appName);
        $this->assertNotEmpty($timezone);
        $this->assertNotEmpty($env);
    }

    /** @test */
    public function database_config_values_are_set_correctly()
    {
        // Arrange & Act
        $default = config('database.default');
        $connections = config('database.connections');

        // Assert
        $this->assertNotEmpty($default);
        $this->assertIsArray($connections);
        $this->assertArrayHasKey($default, $connections);
    }

    /** @test */
    public function session_config_is_secure()
    {
        // Arrange & Act
        $secure = config('session.secure');
        $httpOnly = config('session.http_only');

        // Assert
        $this->assertTrue($secure);
        $this->assertTrue($httpOnly);
    }
}

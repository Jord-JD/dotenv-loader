<?php

namespace JordJD\DotEnvLoader\Tests;

use PHPUnit\Framework\TestCase;

class DotEnvLoaderTest extends TestCase
{
    public function testLoadsEnvironmentFileFromExplicitPath()
    {
        $directory = sys_get_temp_dir().'/dotenv-loader-'.uniqid('', true);
        mkdir($directory);
        file_put_contents($directory.'/.env', "DOTENV_LOADER_TEST_VALUE=loaded\n");

        putenv('DOTENV_LOADER_TEST_VALUE');
        unset($_ENV['DOTENV_LOADER_TEST_VALUE'], $_SERVER['DOTENV_LOADER_TEST_VALUE']);

        dotEnvLoader($directory);

        $this->assertSame('loaded', getenv('DOTENV_LOADER_TEST_VALUE'));

        putenv('DOTENV_LOADER_TEST_VALUE');
        unset($_ENV['DOTENV_LOADER_TEST_VALUE'], $_SERVER['DOTENV_LOADER_TEST_VALUE']);
        unlink($directory.'/.env');
        rmdir($directory);
    }

    public function testMissingPathIsIgnored()
    {
        $this->assertNull(dotEnvLoader(sys_get_temp_dir().'/missing-dotenv-loader-path'));
    }
}

<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Migrations\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Migrations\Migrator;
use WPZylos\Framework\Migrations\MigrationRepository;
use WPZylos\Framework\Migrations\MigrationsServiceProvider;

/**
 * Tests for migration infrastructure classes.
 *
 * Note: Full functional tests require WordPress runtime (get_option, wpdb).
 */
class MigrationInfrastructureTest extends TestCase
{
    public function testMigratorClassExists(): void
    {
        $this->assertTrue(class_exists(Migrator::class));
    }

    public function testMigratorHasRunMethod(): void
    {
        $this->assertTrue(method_exists(Migrator::class, 'run'));
    }

    public function testMigratorHasRollbackMethod(): void
    {
        $this->assertTrue(method_exists(Migrator::class, 'rollback'));
    }

    public function testMigratorHasStatusMethod(): void
    {
        $this->assertTrue(method_exists(Migrator::class, 'status'));
    }

    public function testMigrationRepositoryClassExists(): void
    {
        $this->assertTrue(class_exists(MigrationRepository::class));
    }

    public function testMigrationRepositoryHasGetRanMethod(): void
    {
        $this->assertTrue(method_exists(MigrationRepository::class, 'getRan'));
    }

    public function testMigrationRepositoryHasLogMethod(): void
    {
        $this->assertTrue(method_exists(MigrationRepository::class, 'log'));
    }

    public function testMigrationRepositoryHasRemoveMethod(): void
    {
        $this->assertTrue(method_exists(MigrationRepository::class, 'remove'));
    }

    public function testMigrationRepositoryHasClearMethod(): void
    {
        $this->assertTrue(method_exists(MigrationRepository::class, 'clear'));
    }

    public function testMigrationsServiceProviderIsInstantiable(): void
    {
        $provider = new MigrationsServiceProvider();
        $this->assertInstanceOf(MigrationsServiceProvider::class, $provider);
    }
}

# WPZylos Migrations

[![PHP Version](https://img.shields.io/badge/php-%5E8.0-blue)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![GitHub](https://img.shields.io/badge/GitHub-KYNetCode-181717?logo=github)](https://github.com/KYNetCode/wpzylos-migrations)

dbDelta-based migration runner for WPZylos framework.

📖 **[Full Documentation](https://wpzylos.com)** | 🐛 **[Report Issues](https://github.com/KYNetCode/wpzylos-migrations/issues)**

---

## ✨ Features

- **dbDelta Integration** — Uses WordPress dbDelta for safe schema changes
- **Batch Tracking** — Tracks migration history with batch numbers
- **Up/Down Methods** — Reversible migrations
- **CLI Support** — Run migrations via WP-CLI
- **Helper Methods** — `create()`, `drop()`, `charsetCollate()`, `runDbDelta()`

---

## 📋 Requirements

| Requirement | Version |
| ----------- | ------- |
| PHP         | ^8.0    |
| WordPress   | 6.0+    |

---

## 🚀 Installation

```bash
composer require KYNetCode/wpzylos-migrations
```

---

## 📖 Quick Start

### Register ServiceProvider

```php
$app->register(new \WPZylos\Framework\Migrations\MigrationsServiceProvider());
```

### Write a Migration

```php
<?php

namespace MyPlugin\Database\Migrations;

use WPZylos\Framework\Migrations\Migration;

class CreateProductsTable extends Migration
{
    public function up(): void
    {
        $this->create('myplugin_products', [
            'id'         => 'bigint(20) unsigned NOT NULL AUTO_INCREMENT',
            'name'       => 'varchar(255) NOT NULL',
            'price'      => 'decimal(10,2) NOT NULL DEFAULT 0.00',
            'created_at' => 'datetime DEFAULT CURRENT_TIMESTAMP',
        ], [
            'PRIMARY KEY (id)',
        ]);
    }

    public function down(): void
    {
        $this->drop('myplugin_products');
    }
}
```

---

## 🏗️ Core Features

### Migration Helpers

```php
// Create table (auto-prefixed, uses dbDelta)
$this->create('table_name', $columns, $keys);

// Drop table
$this->drop('table_name');

// Raw SQL via dbDelta
$this->runDbDelta($sql);

// Charset collation
$charset = $this->charsetCollate();

// Access database connection
$this->db->query('ALTER TABLE ...');
```

### Running Migrations

```php
$migrator = $app->make(Migrator::class);
$migrator->run();           // Run pending migrations
$migrator->rollback();      // Rollback last batch
$migrator->rollback(2);     // Rollback last 2 migrations
$status = $migrator->status(); // Get migration status
```

### MigrationRepository

The `MigrationRepository` class tracks migration history in the database — which migrations have been run, their batch numbers, and ordering. It is used internally by the `Migrator`.

```php
$repository = $app->make(MigrationRepository::class);
$repository->getRan();        // Get all ran migration names
$repository->getLastBatch();  // Get migrations from last batch
$repository->log($file, $batch); // Record a migration as run
$repository->delete($migration); // Remove a migration record
```

---

## 📦 Related Packages

| Package                                                                | Description            |
| ---------------------------------------------------------------------- | ---------------------- |
| [wpzylos-core](https://github.com/KYNetCode/wpzylos-core)         | Application foundation |
| [wpzylos-database](https://github.com/KYNetCode/wpzylos-database) | Query builder          |
| [wpzylos-scaffold](https://github.com/KYNetCode/wpzylos-scaffold) | Plugin template        |

---

## 📖 Documentation

For comprehensive documentation, tutorials, and API reference, visit **[wpzylos.com](https://wpzylos.com)**.

---

## Support the Project

- [GitHub Sponsors](https://github.com/sponsors/KYNetCode)
- [PayPal Donate](https://www.paypal.com/donate/?hosted_button_id=66U4L3HG4TLCC)

---

## 📄 License

MIT License. See [LICENSE](LICENSE) for details.

---

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

---

**Made with ❤️ by [KYNetCode](https://github.com/KYNetCode)**

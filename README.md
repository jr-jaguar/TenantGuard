# TenantGuard

[![PHP Version](https://img.shields.io/badge/php-8.2%20%7C%208.5-8892bf.svg?style=flat-square)](https://php.net)
[![PHPUnit](https://img.shields.io/badge/tests-passed-44cc11.svg?style=flat-square)](https://phpunit.de)
[![Architecture](https://img.shields.io/badge/architecture-SOLID%20%7C%20Strategy-orange.svg?style=flat-square)]()

---

## Design Reasoning

The core architecture is built around the **Strategy Pattern**. Each validation rule lives in its own isolated class and shares a unified `ValidationRuleInterface`. This keeps the main engine (`DocumentValidator`) completely separate from specific business logic, directly satisfying the **Open/Closed Principle**. If new validation requirements emerge later—such as file format restrictions or spam detection—they can be dropped in as new rule classes without modifying or risking the core system. To handle large data streams efficiently, the validator works with `iterable` collections. This allows the system to resolve configurations lazily using PHP Generators (`yield`), keeping memory usage flat and minimal even when looping through massive document queues or complex rule chains.

To ensure long-term codebase stability, strict typing is applied globally. As a result, any type mismatches are caught immediately during development, guaranteeing rock-solid **Type Safety** and eliminating unexpected runtime failures in production.

The architecture also features an intentional rejection of standard exceptions (Exceptions) when a validation check fails. A document failing a rule is a standard business outcome, not an application crash. Instead, all violations are gracefully aggregated into a single `ValidationResult` object (**Notification Pattern**). This approach delivers a much better user experience, providing a complete list of issues in one go rather than forcing a fail-fast, one-by-one loop. Finally, the engine includes a built-in safety net via `\Throwable` catching: if a specific rule runs into an unexpected internal crash, the validator isolates the failure, logs it into the report, and safely keeps moving through the rest of the pipeline.

---

## Prerequisites

Before running the project, ensure you have the following installed:
* **Docker & Docker Compose**
* **Make** utility (optional, but highly recommended)

---

## Getting Started & Commands

An automated `Makefile` is provided to manage the environment seamlessly. Run the commands from the root directory of the project.

### View Available Commands
To see the quick helper menu, run:
```bash
make help
```

### 1. Build the Environment
Build the isolated environment running PHP 8.5 (Alpine CLI) and install development dependencies (PHPUnit 10):
```bash
make build
```

### 2. Run the Integration Demo
Execute the integrated scenario simulating different validation outcomes for tenant_alpha and tenant_beta:
```bash
make demo
```

### 3. Run Unit Tests
Execute the comprehensive test suite verifying rule logic, edge cases, data providers, and graceful crash isolation:

```bash
make test
```

### 4. Interactive Shell
   If you need to execute internal commands or manually manage packages via Composer inside the container:
```bash
make shell
```

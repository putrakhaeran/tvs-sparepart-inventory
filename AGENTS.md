# AGENTS.md

# TVS_STOK_SPAREPART - Repository Instructions

## 1. Project Overview

This repository contains TVS_STOK_SPAREPART, an integrated spare-part inventory management system for PT TVS Company Indonesia.

The repository contains three main components:

- `backend/` — Laravel web application and REST API.
- `mobile/` — Flutter Android application.
- `machine-learning/` — Python machine learning service.

Project documentation is maintained in `docs/`.

Before implementing any feature, inspect the existing code and read the relevant project documentation.

## 2. Repository Structure

Follow the existing repository structure:

```text
tvs-sparepart-inventory/
│
├── backend/
├── mobile/
├── machine-learning/
├── docs/
│
├── AGENTS.md
├── CLAUDE.md
├── README.md
└── .gitignore
```

Rules:

- Keep each application component inside its designated directory.
- Do not create duplicate application directories.
- Do not move or rename existing directories without permission.
- Do not place generated dependencies or build artifacts in the repository unless required.
- Preserve existing project configuration.

## 3. General Development Rules

Before making changes:

1. Inspect the current repository structure.
2. Check the Git status.
3. Read relevant documentation.
4. Inspect existing source code.
5. Identify the files affected by the requested task.

During implementation:

- Make changes only within the requested scope.
- Follow the existing coding conventions.
- Prefer simple and maintainable solutions.
- Reuse existing components and logic where appropriate.
- Avoid unnecessary dependencies.
- Avoid duplicating existing functionality.
- Do not overwrite existing work without checking it first.

After implementation:

1. Run relevant tests or validation commands.
2. Check for errors.
3. Verify that the requested functionality works.
4. Review the final changes.
5. Update relevant documentation when necessary.
6. Report the files changed and the verification performed.

## 4. Architecture Rules

Maintain the separation between the three application components.

### Backend

Laravel is the central backend and is responsible for:

- Web application functionality.
- REST API endpoints.
- Business logic.
- Authentication and authorization.
- MySQL database access.
- Stock transaction processing.
- Communication with the machine learning service.

### Mobile

Flutter is responsible for the Android application.

- Communicate with Laravel through REST API.
- Do not connect directly to MySQL.
- Do not duplicate backend business rules unnecessarily.
- Follow the existing API response structure.

### Machine Learning

Python and FastAPI are responsible for image classification.

- Communicate with Laravel through the defined service interface.
- Return classification results to Laravel.
- Do not connect directly to the production database.
- Do not modify stock quantities.
- Do not bypass Laravel business logic.

## 5. Business and Data Integrity Rules

Follow the approved project requirements and documentation.

Important rules:

- Suppliers are managed by the warehouse admin.
- Departments are managed by the warehouse admin.
- Departments include Produksi, QC, and Painting.
- Spare-part categories include Ban, Rantai, Kampas Rem, Filter Udara, and Busi.
- Spare parts may be compatible with multiple motorcycle models.
- Stock must be managed centrally by Laravel.

Stock rules:

- Incoming goods increase stock only after receipt is confirmed.
- Outgoing goods decrease stock only after dispatch or completion.
- Request approval alone must not change stock.
- Every stock change must be recorded.
- Prevent negative stock.
- Use database transactions for stock updates.
- Prevent duplicate transaction processing.

Never bypass these rules when implementing features.

## 6. Security and Configuration

- Never expose `.env` contents.
- Never commit credentials, passwords, tokens, or API keys.
- Do not modify environment configuration without a clear reason.
- Validate user input on the backend.
- Protect API endpoints with appropriate authentication and authorization.
- Do not trust external service responses without validation.
- Do not disable security protections to bypass errors.

## 7. Component-Specific Instructions

Before working on a component, inspect its local configuration and documentation.

### Laravel Backend

The Laravel application is located in `backend/`.

- Run Composer and Artisan commands from `backend/`.
- Check whether Laravel Boost is already installed before installing it.
- Follow Laravel conventions and existing project patterns.
- Use migrations for database schema changes.
- Use seeders for development or initial data when appropriate.
- Test relevant routes, controllers, models, and business logic.

### Flutter Mobile

The Flutter application is located in `mobile/`.

- Run Flutter commands from `mobile/`.
- Follow the existing `lib/` structure.
- Keep API communication separate from UI code where the current architecture supports it.
- Handle loading, success, empty, and error states.
- Test relevant screens and application behavior.

### Machine Learning

The machine learning service is located in `machine-learning/`.

- Use the existing Python environment and dependency configuration.
- Keep model training, inference, and API responsibilities organized.
- Validate image input and model output.
- Return structured prediction results.
- Do not modify Laravel database records directly.

## 8. Testing Requirements

Testing must match the component being modified.

Examples:

- Laravel: run relevant PHPUnit or Pest tests.
- Flutter: run relevant Flutter tests and static analysis.
- Python: run relevant unit tests and validate the API.

Do not claim that a feature has been tested if no test or verification was performed.

If testing cannot be completed, explain why.

## 9. Git Collaboration Rules

This project uses GitHub for team collaboration.

- Do not make changes directly on `main` unless explicitly requested.
- Use a suitable feature branch for each task.
- Keep commits focused and descriptive.
- Do not commit `.env`, `vendor/`, `node_modules/`, `.venv/`, or generated cache files.
- Do not push, merge, or overwrite remote work without the user's instruction.
- Do not discard uncommitted changes belonging to another contributor.
- Review the Git diff before finishing.

The project lead reviews Pull Requests before merging changes into `main`.

## 10. Laravel Boost Guidelines

\<laravel-boost-guidelines> ### Laravel Application

The Laravel application is located in `backend/`.

#### Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites using the appropriate command.

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

#### Agent Setup

Before making Laravel application changes:

1. Enter the `backend/` directory.
2. Check whether Laravel Boost is already installed.
3. If it is not installed, run:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

4. After installation, read `AGENTS.md` again and follow the generated Laravel Boost guidelines.

Do not install Laravel Boost repeatedly if it is already configured.
\</laravel-boost-guidelines>

## 11. Documentation and Task Tracking

- Keep project documentation inside `docs/` unless a document has a designated location.
- Follow the approved PRD, SRS, and SDD.
- Update documentation when implementation changes affect system behavior or architecture.
- Do not mark tasks as completed before implementation and verification.
- Do not invent requirements that have not been approved.
- Report unclear or conflicting requirements before making major changes.

## 12. Final Instructions

Prioritize:

1. Correctness.
2. Consistency with project requirements.
3. Data integrity.
4. Security.
5. Maintainability.
6. Clear documentation.

Make only the changes needed to fulfill the requested task.

When a task is complete, provide a concise summary of the implementation, changed files, and verification results.

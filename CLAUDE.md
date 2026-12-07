# CLAUDE.md

# TVS_STOK_SPAREPART - Project Development Guidelines

## 1. Project Identity

This repository contains the TVS_STOK_SPAREPART project, a spare-part inventory management system for PT TVS Company Indonesia.

The system consists of three main components:

- **Web Application:** Laravel.
- **Mobile Application:** Flutter and Dart.
- **Machine Learning Service:** Python and FastAPI.

The main purpose of this project is to manage spare-part inventory, incoming goods, outgoing goods, suppliers, and stock monitoring.

Always understand the existing project structure and requirements before making changes.

## 2. Documentation References

Before implementing a feature, read and follow the relevant project documentation:

- `README.md` — General project information and setup instructions.
- `AGENTS.md` — General repository and development instructions.
- `docs/` — Project documentation, including PRD, SRS, SDD, and other technical documents.
- `TODO.md` or the project's current task checklist — Development progress and pending tasks, if available.

Important rules:

- Follow the approved project requirements.
- Do not create features that conflict with the existing requirements.
- Keep the implementation consistent with the SRS and SDD.
- If documentation conflicts with the actual implementation, identify the conflict before making major changes.
- Do not assume that an undocumented feature is required.

## 3. Repository Structure

The repository uses a single Git repository containing multiple application components.

Expected structure:

```text
tvs-sparepart-inventory/
│
├── backend/              # Laravel web application and REST API
├── mobile/               # Flutter mobile application
├── machine-learning/     # Python machine learning service
├── docs/                 # Project documentation
│
├── AGENTS.md
├── CLAUDE.md
├── README.md
└── .gitignore
```

Important:

- Keep each component inside its designated directory.
- Do not move or rename existing directories without a clear reason.
- Do not create another Laravel project at the repository root.
- Do not put Flutter source code inside `backend/`.
- Do not put Python machine learning source code inside `backend/` or `mobile/`.
- Respect the existing structure if additional files or directories have already been created.

## 4. Laravel Boost Guidelines

\<laravel-boost-guidelines> ### Laravel Application

The Laravel application is located inside the `backend/` directory.

Before working on Laravel-related tasks, complete the following setup.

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

All Composer and Artisan commands must be executed from the `backend/` directory.

Before making Laravel application changes, check whether Laravel Boost is already installed.

If it is not installed, run:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

After installation, read the repository's `AGENTS.md` again and follow the generated Laravel Boost guidelines.

Do not install Laravel Boost repeatedly if it is already configured.
\</laravel-boost-guidelines>

## 5. System Architecture

The system uses the following architecture:

```text
Web Application (Laravel)
          |
          v
    Laravel Backend
          |
          +---------- MySQL Database
          |
          +---------- Python FastAPI
          |
          v
    Flutter Mobile App
       (REST API)
```

Main responsibilities:

### Backend - Laravel

- Handles business logic.
- Manages authentication.
- Provides the web application.
- Provides REST API endpoints for mobile.
- Connects to the MySQL database.
- Communicates with the machine learning service.
- Manages all stock transactions.

### Mobile - Flutter

- Provides the Android application.
- Communicates with Laravel through REST API.
- Displays and manages system data.
- Must not connect directly to the MySQL database.

### Machine Learning - Python

- Provides spare-part image classification.
- Uses FastAPI to communicate with Laravel.
- Returns the predicted spare-part category and confidence score.
- Must not directly modify the MySQL database or stock quantities.

## 6. Business Rules

Always follow these business rules:

### User and Access

- The warehouse admin is the main system user.
- Suppliers do not have their own login accounts.
- Departments do not have their own login accounts.
- The admin manages supplier and department-related activities.

### Departments

The system recognizes these departments:

- Produksi
- QC
- Painting

### Spare-Part Categories

The initial spare-part categories are:

- Ban
- Rantai
- Kampas Rem
- Filter Udara
- Busi

### Motorcycle Categories

The initial motorcycle categories are:

- TVS Ntorq 125
- TVS Apache RTR 160
- TVS Apache RTR 200 4V
- TVS Raider 125
- TVS Dazz

A spare part may be compatible with more than one motorcycle model. Use an appropriate relationship in the database instead of duplicating stock records.

### Machine Learning

- Machine Learning classifies spare-part images into the supported categories.
- The result must include a predicted category and confidence score.
- Classification results must be checked by the admin before being accepted.
- Machine Learning does not automatically determine a unique spare-part SKU or code.
- Do not assume that image classification can determine motorcycle compatibility.

## 7. Stock Management Rules

Stock calculations must follow:

```text
Ending Stock = Starting Stock + Incoming Goods - Outgoing Goods
```

Important rules:

- Stock increases only after incoming goods are confirmed as received.
- Stock decreases only after outgoing goods are actually dispatched or completed.
- Approving a request alone must not change stock.
- Every stock change must be recorded in stock transaction history.
- Prevent negative stock quantities.
- Use database transactions when processing stock changes.
- Prevent duplicate processing of the same incoming or outgoing transaction.
- Validate stock availability before completing outgoing transactions.

Never modify stock quantities without following these rules.

## 8. API Integration Rules

Laravel is the central backend for both the web and mobile applications.

Follow these rules:

- Flutter communicates with Laravel through REST API.
- Do not create a separate database for the mobile application.
- Use the same backend business logic for web and mobile.
- Keep API routes organized.
- Validate incoming API requests.
- Return consistent JSON responses.
- Handle authentication and authorization properly.
- Do not expose sensitive information in API responses.

The Python machine learning service communicates with Laravel through its API.

## 9. Development Rules

Before changing any code:

1. Inspect the existing project structure.
2. Read the relevant source code.
3. Understand the current implementation.
4. Check the relevant project documentation.
5. Identify the files that need to be changed.

During implementation:

- Follow the existing coding style.
- Reuse existing components and functions when appropriate.
- Avoid unnecessary duplication.
- Keep code readable and maintainable.
- Use clear and consistent naming.
- Do not modify unrelated files.
- Do not remove existing functionality without permission.
- Do not install unnecessary dependencies.
- Do not introduce a new architecture without explaining its purpose.

After implementation:

- Run relevant tests.
- Check for errors.
- Verify that existing functionality still works.
- Update documentation when necessary.
- Explain which files were changed and why.

## 10. Security Rules

- Never expose `.env` contents.
- Never commit passwords, API keys, tokens, or other secrets.
- Validate and sanitize user input.
- Use Laravel authentication and authorization mechanisms appropriately.
- Protect sensitive API endpoints.
- Do not trust data received from the mobile application or machine learning service without validation.
- Do not disable security features just to make an implementation work.

## 11. Git and Collaboration Workflow

This project uses GitHub for team collaboration.

Follow these rules:

- Do not work directly on `main` unless explicitly requested.
- Create or use an appropriate feature branch for each task.
- Keep commits focused on specific changes.
- Use clear commit messages.
- Do not commit `.env`, `vendor/`, `node_modules/`, or Python virtual environments.
- Do not automatically merge or push changes without the user's instruction.
- Do not overwrite another contributor's work.
- Before modifying files, check the current Git status when possible.

The project lead reviews changes through Pull Requests before they are merged into `main`.

## 12. Task and TODO Management

When working on a task:

- Identify the relevant task in the project checklist.
- Work only on the requested task unless additional changes are necessary.
- Do not mark a task as completed before implementation and verification.
- Update the checklist only when the task has actually been completed.
- Do not mark another contributor's work as completed without verification.

If a task depends on another unfinished task, explain the dependency before proceeding.

## 13. Important Restrictions

Do not:

- Change the main project architecture without approval.
- Delete existing project files without a clear reason.
- Replace existing implementations without inspecting them first.
- Change database structures without considering their effects on existing features.
- Modify stock quantities directly from the machine learning service.
- Make Flutter communicate directly with MySQL.
- Create duplicate functionality that already exists.
- Assume that a feature is finished without testing it.
- Modify unrelated modules when working on a specific task.

If a requirement is unclear, ask the user before making a major architectural or business-rule decision.

## 14. Final Development Principle

The main priority is to build a system that is:

- Consistent with the approved requirements.
- Properly integrated between web, mobile, and machine learning.
- Secure and reliable.
- Easy to maintain.
- Well documented.
- Suitable for team collaboration.

Always prioritize correctness, consistency, and maintainability over making changes quickly.

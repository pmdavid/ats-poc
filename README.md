# ATS-PoC: Job Application System

This project is a Proof of Concept of a Job Application Tracking System (ATS). The system is designed to manage job applications, and get application insights through LLM AI analysis (Interaction with external LLM API is simulated/mocked).
The system has been built based on Laravel 10, using DDD, Hexagonal architecture, asynchronous processing of CV enrichment, testing, and a frontend built with Livewire.

## Architecture and system explanation

* **Domain Driven Design**: Business rules and core logic are encapsultaed in the Domain layer, ensuring isolation from infrastructure and external dependencies.
* **Hexagonal Architecture**: The core logic (Domain) interacts with 'external world' via interfaces, allowing components to be swapped without affecting the domain.
* **Interaction Frontend <-> Backend**: Frontend has been built with Livewire, it interacts with the backend via Livewire components, ahd these components interact with the Domain layer via Application layer (UseCase)
* **Asynchronous CV enrichment**: Enrichment process is decoupled from the main 'execution/thread' using EVENTS and QUEUE.

NOTE: In this PoC, I haven’t added custom Domain, Application, or Infrastructure **exceptions**. However, if needed, I would create them in the Exceptions folder and handle using try-catch blocks or centrally in Exception/Handler.php.

## AI Enrichment Simulation

- The AI enrichment process is simulated to avoid a real implementation of an external LLM API. In a real environment, this would involve a real integration with a third-party API like OpenAPI
- The result of this analysis/enrichment process updateS the application data in the background (listener process the events) with hardcoded enrichment data.

## 🛠️ Previous Requirements

* **PHP 8.1+**
* **Node.js 18+** (Required for Livewire and frontend asset management)
* **Composer**
* **SQLite**

## ⚙️ Local Setup

To initialize the environment and prepare the system for use, execute the following command in your terminal:

```bash
   make init
```

## 🚀 Launching the Application

1. Start the development server:

```bash
   php artisan serve
```

2. Start the queue worker to process asynchronous tasks:

```bash
   php artisan queue:work
```

3. Start the Livewire development server for frontend assets:

```bash
   npm run dev
```

## Test application

To run the tests (PhpUnit), execute the following command in your terminal:

```bash
   php artisan test
```

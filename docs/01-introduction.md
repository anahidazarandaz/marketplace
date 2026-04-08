# Introduction

## What is Avapardaz Software Lab?

**Avapardaz Software Lab** is a backend development laboratory designed to simulate a real-world software engineering environment.  
The project provides a structured platform where interns and junior developers can gain practical experience by working on real backend modules within a shared system.

Instead of building isolated practice projects, contributors develop features inside a **modular backend platform**. Each feature is implemented as a separate submodule while still being integrated into the main system.

This approach allows participants to experience how real production systems evolve, how multiple components interact with each other, and how collaborative development works in a professional team.

The project repository is hosted on GitLab:

https://git.abrsa.ir/AHSH/avapardaz-lab

---

## Educational Purpose of the Project

The primary goal of this project is **learning through practical development**.

Interns are expected to:

- Understand how a real backend project is structured
- Work with a professional Git workflow
- Implement features using a modular architecture
- Learn database design and migrations
- Follow coding standards and best practices
- Collaborate with other developers through pull requests and code reviews

By contributing to this project, developers gain experience with the same tools, workflows, and architectural patterns commonly used in professional backend teams.

---

## Why Modular Architecture?

Modern backend systems often grow into large and complex codebases.  
To keep the system maintainable and scalable, this project uses a **modular architecture**.

In this architecture:

- Each feature is developed as an independent **submodule**
- Modules have their own models, controllers, services, migrations, and views
- Modules interact with the main system through clearly defined structures
- Developers can work on different modules without interfering with each other

Advantages of this approach include:

- Better separation of concerns
- Easier maintenance
- Improved scalability
- Independent development of features
- Clearer code organization

Within this project, most business features are implemented as modules located inside the `subModules` directory.

---

## Development Structure for Interns

Interns and contributors participate in the project through a **structured development workflow**.

The general process is:

1. Clone the main repository
2. Create a development branch (usually using your name or the module name)
3. Implement the assigned feature or module
4. Commit changes following the project commit conventions
5. Push the branch to GitLab
6. Submit the work for review

Work is typically organized around **submodules**, meaning each intern may be responsible for developing a specific module or extending an existing one.

This structure encourages:

- independent development
- clean modular design
- collaborative development practices

---

## Project Management and Communication

Development tasks and team coordination are managed through **Mizito**, the internal project management system.

Mizito is used for:

- assigning tasks
- tracking progress
- managing development activities
- coordinating between team members

Mizito access:

https://office.mizito.ir

Interns should regularly check Mizito to stay updated on their assigned tasks and project requirements.

---

## Prerequisites

Before contributing to this project, developers should be familiar with some fundamental technologies and tools.

### PHP

Basic knowledge of PHP is required, including:

- variables and arrays
- functions
- classes and object‑oriented programming
- namespaces

### SQL and Databases

Developers should understand:

- relational databases
- basic SQL queries
- table relationships
- database normalization concepts

### Git

Basic Git knowledge is necessary, including:

- cloning repositories
- creating branches
- committing changes
- pushing code to remote repositories

### Yii2 Basics

Since the project is built on the **Yii2 framework**, contributors should understand basic concepts such as:

- MVC architecture
- controllers
- models
- views
- routing
- migrations

A quick reference for these topics is available in:

`docs/quick-references`

---

## Next Step

To understand how the system is designed internally, continue with:

**02-architecture-overview.md**

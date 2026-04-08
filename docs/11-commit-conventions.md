# Commit Conventions

## Overview

In the **Avapardaz Software Lab** project, all commits must follow a **clear and consistent format**.  
A standardized commit style helps developers understand project history, track changes, and review code more efficiently.

All contributors are required to follow the commit rules defined in the project file:

```
COMMIT_CONVENTIONS.md
```

This document defines the structure, prefixes, and guidelines for writing commit messages.

Using consistent commit conventions improves:

- readability of the Git history
- traceability of changes
- collaboration between developers
- automation of release notes and changelogs

---

# Commit Message Structure

Commit messages should follow this general structure:

```
type(scope): short description
```

Where:

- **type** → the category of the change
- **scope** → the module or component affected (optional but recommended)
- **description** → a concise explanation of the change

Example:

```
feat(product): add product create API
```

This message indicates that a **new feature** related to the **product module** has been added.

---

# Common Commit Types

The following commit types are commonly used in this project.

### feat

Used when introducing a **new feature**.

Example:

```
feat(product): add product create API
```

---

### fix

Used when fixing a **bug or incorrect behavior**.

Example:

```
fix(inventory): correct inventory calculation
```

---

### docs

Used when updating **documentation**.

Example:

```
docs: update module documentation
```

---

### refactor

Used when improving internal code structure without changing functionality.

Example:

```
refactor(product): simplify product service logic
```

---

### style

Used for formatting or stylistic changes that do not affect logic.

Example:

```
style: fix code formatting
```

---

### chore

Used for maintenance tasks such as configuration updates or dependency changes.

Example:

```
chore: update composer dependencies
```

---

# Writing Good Commit Messages

A good commit message should be:

• clear and concise  
• written in the **imperative form**  
• focused on a single logical change

Examples of good commit messages:

```
feat(inventory): add inventory service
fix(product): correct product validation
docs(database): document inventory table
```

Avoid vague commit messages such as:

```
update
fix stuff
changes
```

These messages do not provide useful information about what changed.

---

# Commit Workflow

Typical workflow when committing code:

Stage your changes:

```
git add .
```

Create a commit:

```
git commit -m "feat(product): add product repository"
```

Push your branch:

```
git push origin feature/product-module
```

Following this workflow ensures that all project changes remain organized and traceable.

---

# Relationship with Project Documentation

The commit rules described here are summarized from the project's main convention file:

```
COMMIT_CONVENTIONS.md
```

Developers should review that file for the full set of rules and examples.

Adhering to these conventions ensures that all contributors maintain a **clean and understandable commit history**.

---

# Summary

Commit conventions are an essential part of maintaining a healthy codebase.

Key principles:

• all commits must follow the defined structure  
• commit messages should clearly describe the change  
• standard commit types such as `feat`, `fix`, and `docs` should be used  
• contributors must follow the rules defined in `COMMIT_CONVENTIONS.md`

By following these conventions, the project maintains a **clear and maintainable development history** that benefits both current and future developers.

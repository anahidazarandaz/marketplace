# Git Workflow

## Overview

In the **Avapardaz Software Lab** project, all development is managed using **Git version control**.  
A structured Git workflow ensures that multiple developers can work on the project simultaneously without conflicts or instability.

Every change in the project must follow a clear development process:

1. Clone the repository
2. Create a development branch
3. Implement changes and commit them
4. Push the branch to the remote repository
5. Submit the work for review

This workflow helps maintain a **clean history, controlled collaboration, and high code quality**.

---

# Repository Location

The main project repository is hosted on the internal Git server.

Example repository URL:

```
https://git.abrsa.ir/AHSH/avapardaz-lab
```

All contributors must work with this repository when developing features, fixing bugs, or improving documentation.

---

# Step 1 — Clone the Repository

Before starting development, the repository must be cloned to the local machine.

Example:

```
git clone https://git.abrsa.ir/AHSH/avapardaz-lab.git
```

After cloning, enter the project directory:

```
cd avapardaz-lab
```

At this stage, the full project structure becomes available locally.

Developers should **not make changes directly on the main branch**.

---

# Step 2 — Create a Development Branch

All development must occur inside a **separate branch**.

Branching allows developers to work independently without affecting the main codebase.

Typical naming conventions:

```
feature/module-name
```

Example:

```
feature/inventory-management
```

For training tasks or exercises, interns may also use their own names as branch names:

```
zahra
```

To create a branch:

```
git checkout -b feature/your-module-name
```

This command creates a new branch and switches to it.

All new code changes should be committed within this branch.

---

# Step 3 — Commit Your Changes

After implementing changes, developers must create commits that clearly describe what was done.

Typical commit workflow:

```
git add .
git commit -m "feat(inventory): add inventory module structure"
```

Commit messages should be **clear, descriptive, and meaningful**.

Example commit messages:

```
feat(product): add product controller
fix(inventory): correct quantity calculation
docs(database): add product table documentation
```

Good commit messages make the project history easier to understand.

---

# Step 4 — Push the Branch

After committing changes locally, the branch must be pushed to the remote repository.

Example:

```
git push origin feature/your-module-name
```

Once pushed, the branch will appear in the remote repository.

Example:

```
https://git.abrsa.ir/AHSH/avapardaz-lab/-/tree/feature/inventory-management
```

At this stage, other developers and reviewers can access the branch.

---

# Step 5 — Code Review

After pushing your branch, your work must be reviewed before being merged into the main codebase.

The review process usually includes:

- checking code quality
- verifying adherence to project structure
- confirming correct module implementation
- validating migrations and documentation

Reviewers may request improvements or corrections before approving the changes.

Code review is essential for maintaining **high-quality and maintainable code**.

---

# Task Management with Mizito

Development tasks and assignments are managed using **Mizito**.

Project members receive tasks, report progress, and coordinate development through the Mizito system.

Access Mizito here:

```
https://office.mizito.ir
```

Typical workflow using Mizito:

1. Receive a task or issue
2. Create a Git branch related to the task
3. Implement the required feature or fix
4. push the branch to the repository
5. report completion in Mizito for review

This ensures that development activities remain organized and traceable.

---

# Best Practices

When working with Git in this project, developers should follow these best practices:

• never commit directly to the main branch  
• keep commits small and focused  
• write clear commit messages  
• push branches regularly  
• keep your branch updated with the latest changes

Example command to update your branch:

```
git pull origin main
```

This helps reduce merge conflicts and ensures compatibility with the latest codebase.

---

# Summary

The Git workflow in this project follows a structured development process:

1. Clone the repository
2. Create a development branch
3. Implement changes and commit them
4. Push the branch to the remote repository
5. Submit the work for review

Task coordination and assignment are managed through **Mizito**:

```
https://office.mizito.ir
```

Following this workflow ensures that development remains **organized, collaborative, and maintainable** across the entire project.
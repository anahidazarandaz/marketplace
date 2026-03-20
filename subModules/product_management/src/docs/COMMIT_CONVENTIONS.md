# Engineering Standards: Git Commit Conventions

## 1. Purpose & Philosophy
This document establishes the standard for writing Git commit messages across all engineering projects within our organization. We strictly adhere to the **Conventional Commits** specification.

**Why is this critical?**
*   **Automation:** Enables automatic generation of `CHANGELOG.md` and semantic versioning (SemVer).
*   **Traceability:** Creates a direct link between code changes, issue trackers, and release notes.
*   **Efficiency:** Drastically reduces the time required for code reviews and debugging.
*   **Consistency:** Ensures a clean, readable, and searchable `git log` history for all contributors.

---

## 2. Specification Structure

A commit message must consist of a **Header**, an optional **Body**, and an optional **Footer**.

```text
<type>[optional scope]: <description>

[optional body]

[optional footer(s)]
```

---

## 3. Detailed Breakdown

### 3.1. The Header (Mandatory)
The header is a single line summary of the change. It follows the format:
`type(scope): subject`

#### A. Type
The `type` categorizes the nature of the change. You **MUST** use one of the following:

| Type | Intent | Examples |
| :--- | :--- | :--- |
| **`feat`** | Introduces a new feature for the end-user. | Adding a new API endpoint, a UI component, or a database table. |
| **`fix`** | Patches a bug in the existing codebase. | Fixing a calculation error, a memory leak, or a UI glitch. |
| **`docs`** | Changes documentation only. | Updating README, adding JSDoc, or changing inline comments. |
| **`style`** | Changes code style/formatting without affecting logic. | Fixing linting errors, indentation, or missing semi-colons. |
| **`refactor`** | Code restructuring that neither fixes a bug nor adds a feature. | Renaming a variable, extracting a method, or simplifying logic. |
| **`perf`** | Code change that improves performance. | Optimizing a SQL query, implementing caching, or reducing bundle size. |
| **`test`** | Adding or updating tests. | Writing unit tests, integration tests, or fixing broken test cases. |
| **`build`** | Changes that affect the build system or external dependencies. | Updating npm packages, changing webpack config, or modifying Dockerfile. |
| **`ci`** | Changes to CI configuration files and scripts. | Updating GitHub Actions, GitLab CI, or Jenkins pipelines. |
| **`chore`** | Other changes that don't modify src or test files. | Updating .gitignore, changing config files, or utility scripts. |
| **`revert`** | Reverts a previous commit. | `revert: feat(api): add user login` |

#### B. Scope
The `scope` defines the section of the codebase affected by the commit.
*   **Convention:** Use lowercase.
*   **Examples:** `api`, `ui`, `auth`, `database`, `core`, `inventory`.
*   **Rule:** If the change spans multiple scopes or is too generic, omit the scope.

#### C. Subject
The `subject` is a succinct description of the change.
*   **Imperative Mood:** Use "add" not "added" nor "adds". (Think: "If applied, this commit will...")
*   **Lowercase:** Do not start with a capital letter (except for proper nouns like API).
*   **No Period:** Do not end the subject with a dot (`.`).
*   **Length:** Strictly limit to **72 characters**.

---

### 3.2. The Body (Optional)
The **body** is used to explain the **"What"** and **"Why"** of the change, not the **"How"**.
*   **Motivation:** Explain the context and problem being solved.
*   **Contrast:** Describe how this differs from the previous implementation.
*   **Formatting:** Wrap lines at **72 characters**.
*   **Bullets:** Use hyphens (`-`) or asterisks (`*`) for lists.

**Example Body:**
```text
The previous implementation relied on synchronous database calls which
blocked the event loop. This commit refactors the service layer to use
async/await patterns to improve throughput.

- Updated `UserService` to utilize promises.
- Implemented connection pooling for better resource management.
- Added unit tests for the new async methods.
```

---

### 3.3. The Footer (Optional)
The **footer** contains metadata about the commit, primarily **Breaking Changes** and **Issue References**.

#### A. Breaking Changes
A breaking change is a commit that introduces a breaking change to the public API or contract (e.g., removing a method, changing a function signature).
*   **Format:** Must start with `BREAKING CHANGE: ` followed by a space and the description.
*   **Shorthand:** You can append `!` after the type/scope (e.g., `feat(api)!: ...`) to denote a breaking change.

**Example Footer:**
```text
BREAKING CHANGE: The `userId` parameter in `getUserProfile` has been
renamed to `id`. This is a breaking change for all clients consuming
the v1 API.
```

#### B. Referencing Issues
Link the commit to issue tracking systems (Jira, GitHub, GitLab).
*   **Keywords:** `Closes`, `Fixes`, `Resolves`, `Refs`.
*   **Format:** `Closes #123` or `Refs JIRA-456`.

---

## 4. Usage Examples

### Example 1: Simple Feature
```bash
git commit -m "feat(auth): add two-factor authentication support"
```

### Example 2: Bug Fix
```bash
git commit -m "fix(api): resolve memory leak in data stream handler"
```

### Example 3: Complex Commit (Header + Body + Footer)
```bash
git commit -m "refactor(core): optimize data processing pipeline

The legacy pipeline processed records sequentially, causing high
latency. This update introduces a parallel processing strategy using
worker threads to reduce execution time by approximately 40%.

- Replaced synchronous loops with `Promise.all`.
- Added error boundaries to prevent worker crashes.
- Updated benchmarks in `docs/performance.md`.

Closes #452
```

### Example 4: Breaking Change
```bash
git commit -m "feat(api)!: remove legacy XML support

BREAKING CHANGE: JSON is now the only supported format for the
/data endpoint. XML support has been completely removed.
```

---

## 5. Anti-Patterns (What NOT to do)

Avoid these common mistakes to maintain code quality.

❌ **Too Vague:**
`git commit -m "update code"`
`git commit -m "fix stuff"`

❌ **Wrong Tense:**
`git commit -m "Added new feature"` (Should be "add")

❌ **Work In Progress (WIP):**
`git commit -m "wip"`
`git commit -m "doing things"`

❌ **Mixed Changes:**
Committing a feature fix and a style change in one commit. Split them.

✅ **Correct:**
`git commit -m "feat(database): add indexing to user table for faster lookups"`

---

## 6. Pre-Commit Checklist

Before pushing your code to the remote repository, verify the following:

1.  [ ] **Format:** Does the message follow `type(scope): subject`?
2.  [ ] **Tone:** Is the subject in the imperative mood?
3.  [ ] **Length:** Is the subject under 72 characters?
4.  [ ] **Clarity:** Does the body explain the "why" (if complex)?
5.  [ ] **References:** Are relevant issue IDs linked (e.g., `Closes #123`)?
6.  [ ] **Scope:** Is the scope accurate and lowercase?

---
<div dir="rtl">

## ۷. خلاصه و راهنمای سریع (فارسی)

این بخش به زبان فارسی و به صورت خلاصه برای درک سریع‌تر قوانین بالا آماده شده است.

### ساختار کلی
پیام کامیت باید دقیقاً از این فرم پیروی کند:  
`type(scope): subject`

*   **type**: نوع تغییر (مثلاً `feat` یا `fix`)
*   **scope**: دامنه یا بخشی از پروژه که تغییر کرده (مثلاً `api` یا `inventory`)
*   **subject**: توضیح کوتاه درباره تغییر

### انواع تغییرات (Type)
شما باید یکی از کلمات زیر را استفاده کنید:

*   **`feat`**: برای اضافه کردن قابلیت جدید (Feature).
*   **`fix`**: برای رفع باگ (Bug Fix).
*   **`docs`**: برای تغییرات در مستندات.
*   **`style`**: برای تغییرات ظاهری کد (فرمت‌بندی).
*   **`refactor`**: برای بازنویسی و بهینه‌سازی کد (بدون اضافه کردن قابلیت یا رفع باگ).
*   **`perf`**: برای بهبود عملکرد (Performance).
*   **`test`**: برای اضافه کردن یا تغییر تست‌ها.
*   **`build`**: برای تغییرات در سیستم بیلد (Build System).
*   **`ci`**: برای تغییرات در اسکریپت‌های یکپارچه‌سازی مداوم (CI/CD).
*   **`chore`**: برای سایر تغییرات عمومی و روتین.

### نکات مهم در نوشتن موضوع (Subject)
۱. با **حرف کوچک** شروع شود.  
۲. با **فعل امری** نوشته شود (مثلاً `add` نه `added` یا `adds`).  
۳. در انتهای آن **نقطه** گذاشته نشود.  
۴. کمتر از **۷۲ کاراکتر** باشد.

### مثال‌های صحیح
*   `feat(inventory): add bulk upload functionality`
*   `fix(api): resolve timeout error`
*   `refactor(core): simplify auth logic`

### مثال‌های غلط (نباید استفاده کنید)
*   `update code` (بسیار مبهم و کلی)
*   `Added new feature` (حرف بزرگ و فعل اشتباه)
*   `fix bug` (بدون توضیح کافی)
*   `hi there` (غیرحرفه‌ای)

### تغییرات ناسازگار (Breaking Change)
اگر تغییری ایجاد می‌کنید که در نسخه‌های قبلی یا کدهای دیگران اختلال ایجاد می‌کند و سازگاری را از بین می‌برد (مثلاً حذف یک تابع یا تغییر نام آن)، باید در انتهای پیام بنویسید:

`BREAKING CHANGE: توضیحات تغییر...`

این کار به تیم هشدار می‌دهد که در به‌روزرسانی به این نسخه باید دقت کنند زیرا ممکن است کدهای آن‌ها دیگر کار نکند.

</div>
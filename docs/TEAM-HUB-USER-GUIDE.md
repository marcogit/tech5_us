# Tech5 Team Hub — User Guide

**Tech5 Team Hub** is an internal collaboration workspace built directly into the WordPress dashboard (`wp-admin > Team Hub`). It brings together team chat, page-linked editorial/development tasks, and a shared project resource board in one place—without needing external tools.

---

## 1. Accessing Team Hub

1. Log in to the WordPress Admin dashboard (`/wp-admin`).
2. Click **Team Hub** in the left-hand navigation menu (near the top, with a chat bubble icon).
3. Any registered user with editing permissions (`Editor`, `Author`, `Administrator`) can access Team Hub and collaborate.

---

## 2. Top Bar: Team Presence & Quick Links

At the top of Team Hub you will see:

* **Pinned Board Chips (Left):** Quick-access links pinned from the **Board** tab (for example, *Git Repository*, *Staging URL*, or *Figma*). Clicking any chip opens the resource in a new tab.
* **Team Members (Right):** Shows all team members with an active/inactive status dot:
  * **Green dot:** Currently active in Team Hub.
  * **Gray dot:** Offline.

---

## 3. Team Chat (Left Column)

The left column is a minimal real-time team chat:

* **Send a message:** Type your message in the box at the bottom and press `Enter` (or click **Send**). Use `Shift + Enter` to add a new line.
* **Mention a teammate (`@`):** Type `@` followed by a name to open a dropdown of team members. Select a person with the arrow keys + `Enter` or by clicking to tag them in your message.
* **Reference a task (`/`):** Type `/` to open a searchable list of existing tasks. Selecting a task inserts a clickable tag (e.g. `#T-12`) into your message. Clicking that tag in the chat highlights and scrolls directly to the task in the right-hand panel.
* **Search history:** Use the **Search keyword...** box at the top right of the chat to filter past messages by keyword.

---

## 4. Tasks Panel (Right Column — `Tasks` Tab)

The **Tasks** tab centralizes all work items across the site:

### Automatic Capture from Page Editor Notes
* Whenever someone leaves a **Block Note** while editing a page in the WordPress Block Editor (Gutenberg), Team Hub automatically imports it as a task.
* These tasks display a **`💬 Note`** badge and a clickable **`📄 Page Name`** link that takes you straight to that page's editor.

### Creating Tasks Manually
* Click **`+ New`** in the Tasks toolbar to create a task that isn't tied to a specific block comment (or link it to any page from the dropdown, or leave it as **General**).
* You can also add tasks directly while editing a page in Gutenberg using the **Team Hub: Notes & Tasks** panel in the right-hand Document sidebar.

### Managing Status, Area & Filtering
* **Traffic-light Status:** Change any task's status directly on its card:
  * 🔴 **Open** (Red border) — Pending / needs attention.
  * 🟡 **In progress** (Amber border) — Currently being worked on.
  * 🟢 **Closed** (Green border) — Completed / resolved.
* **Area / Category:** Reassign a task between **Editing**, **Development**, and **Admin** directly from its card dropdown.
* **Filters:** Use the top dropdowns to filter by **Status**, **Area**, or **Source Page** (`All sources`, `General (No page)`, or a specific page).
* **Quick Mention:** Click the **`#T-ID`** badge on any task card to insert its reference directly into the chat input.

---

## 5. Project Board (Right Column — `Board` Tab)

The **Board** tab is a shared noticeboard for key project links and notes (such as Git repositories, Figma files, staging/production URLs, or deployment reminders):

1. Switch to the **Board** tab and click **`+ Add`**.
2. Enter a **Title**, optional **URL**, **Group** (`Repository`, `Environments`, `Resources`, `General`), and **Notes**.
3. Check **Pin to top** to display the link as a quick-access chip in the top bar of Team Hub.
4. You can pin/unpin or delete items at any time from their cards.

> **Note:** Never store plaintext passwords, API keys, or sensitive credentials on the Board—use links and references only.

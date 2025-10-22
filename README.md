# Silverorange PHP Dev Test

## Overview
This project was developed as part of the **PHP-focused Web Developer hiring exercise** for silverorange.  
It demonstrates practical use of PHP for data modeling, templating, database access, and Markdown rendering.  
The project includes functionality for listing and viewing published posts, along with a script to import data into the database.

---

## Features Implemented

### Update an Existing Page Using HTML & CSS
Using the provided basic web framework, make the following changes to the /checkout page

### 📰 Post Index Page
- Loads all **published posts** from the database in **reverse chronological order**.  
- Displays each post’s **title** and **author** in a styled list view.  
- Each post title links to its **Post Details** page.

### 📄 Post Details Page
- Loads a **published post by ID** from the database.  
- Displays the post **title**, **author**, and **body content**.  
- The body is parsed from **Markdown** into HTML using [Parsedown](https://parsedown.org).  
- Includes basic CSS styling for a clean, readable layout.

### 🧩 Data Importer
- A custom PHP script to import post data from a JSON file into the database.
- Automatically creates authors and associates posts with the correct author.
- Update existing records to prevent duplicate entries.
- scripts > import-posts.php

### 💾 Database Access
- Uses **PDO** for secure database interaction.
- Models are defined as PHP classes (`Post`, `Author`) for structured data handling.
- Follows object-oriented principles for maintainability and clarity.
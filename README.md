# 📁 File Upload System

A simple and secure File Upload System built using Core PHP and MySQL. This project allows users to upload files (images, PDFs), store them on the server, and view uploaded files.

---

## 🚀 Features

- Upload images and documents
- File validation (type & size)
- Store files on server
- Save file details in MySQL database
- Display uploaded files
- Basic security implementation

---

## 🛠️ Tech Stack

- PHP (Core PHP)
- MySQL
- HTML/CSS
- Apache (XAMPP / WAMP / LAMP)

---

## 📂 Project Structure

```
file-upload/
│── index.php # Upload form
│── upload.php # File upload logic
│── files.php # Display uploaded files
│── db.php # Database connection
│── uploads/ # Uploaded files storage
```

---

## ⚙️ Installation & Setup

1. Clone the repository:
```bash
git clone https://github.com/your-username/file-upload.git
```
2. Move project to server directory:
```   
XAMPP → htdocs/
WAMP → www/
```
3. Create Database:
```sql
CREATE DATABASE file_upload;

USE file_upload;

CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
4. Configure Database in db.php:
```php
$conn = new mysqli("localhost", "root", "", "file_upload");
```
5. Start server and open:
```
http://localhost/file-upload/
```
---

## 📤 How It Works

1. User selects a file from the upload form
2. File is validated (type & size)
3. File is renamed using uniqid()
4. File is stored in uploads/ folder
5. File name is saved in database
6. Files are displayed on the UI

---

## 🔐 Security Features

- File type restriction (jpg, png, pdf)
- File size limit (2MB)
- Unique file naming
- Prepared statements (SQL Injection prevention)

---

## 📸 Supported File Types

- Images: JPG, JPEG, PNG
- Documents: PDF

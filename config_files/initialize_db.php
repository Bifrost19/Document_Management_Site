<?php
require_once '../config_files/config.php';

try {
    // Свързване към MySQL сървъра
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD);
    if ($conn->connect_error) {
        throw new Exception("Unable to connect to MySQL: " . $conn->connect_error);
    }
    echo "SQL connection established successfully!";

    // Създаване на базата данни
    $create_db_query = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if (!$conn->query($create_db_query)) {
        throw new Exception("Error creating database: " . $conn->error);
    }
    echo "Database '" . DB_NAME . "' created successfully!";

    // Избиране на базата данни
    $conn->select_db(DB_NAME);

    // Създаване на таблиците една по една
    $tables = [
        "CREATE TABLE IF NOT EXISTS documents (
            reference_number VARCHAR(10) UNIQUE PRIMARY KEY,
            document_name VARCHAR(255) NOT NULL,
            category VARCHAR(100),
            upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            access_code VARCHAR(10) UNIQUE,
            file_data LONGBLOB,
            size FLOAT DEFAULT 0,
            preview_count INT DEFAULT 0,
            download_count INT DEFAULT 0,
            edit_count INT DEFAULT 0,
            last_edit_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            isPaused BOOLEAN DEFAULT FALSE,
            isArchived BOOLEAN DEFAULT FALSE,
            description VARCHAR(1000),
            last_edit_user VARCHAR(100) NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS users (
            name VARCHAR(100) NOT NULL PRIMARY KEY,
            password VARCHAR(255) NOT NULL,
            category VARCHAR(50) NOT NULL,
            isAdmin BOOLEAN DEFAULT FALSE
        )",
        "CREATE TABLE IF NOT EXISTS file_access (
            id INT AUTO_INCREMENT PRIMARY KEY,
            file_ref_number VARCHAR(10) NOT NULL,
            user_name VARCHAR(100) NOT NULL,
            may_edit BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (file_ref_number) REFERENCES documents(reference_number) ON DELETE CASCADE,
            FOREIGN KEY (user_name) REFERENCES users(name) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS user_category_queries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_name VARCHAR(100) NOT NULL,
            category VARCHAR(50) NOT NULL,
            FOREIGN KEY (user_name) REFERENCES users(name) ON DELETE CASCADE
        )"
    ];

    foreach ($tables as $query) {
        if (!$conn->query($query)) {
            throw new Exception("Error creating table: " . $conn->error);
        }
    }
    echo "All tables created successfully!";

    // Вмъкване на начални записи в таблицата "users"
    $insert_users_query = "INSERT INTO users (name, password, category, isAdmin) VALUES
        ('SuperAdmin', '\$2y\$10\$EH.6flFBCCVUF0GEOZfUaO4qJJJS3E2jAZumqVd6QCkK.r/VV6o6.', 'Main admin', TRUE),
        ('StudentsAdmin', '\$2y\$10\$EH.6flFBCCVUF0GEOZfUaO4qJJJS3E2jAZumqVd6QCkK.r/VV6o6.', 'students', TRUE),
        ('CandidateStudentsAdmin', '\$2y\$10\$EH.6flFBCCVUF0GEOZfUaO4qJJJS3E2jAZumqVd6QCkK.r/VV6o6.', 'candidates', TRUE),
        ('MastersAdmin', '\$2y\$10\$EH.6flFBCCVUF0GEOZfUaO4qJJJS3E2jAZumqVd6QCkK.r/VV6o6.', 'masters', TRUE),
        ('SessionsAdmin', '\$2y\$10\$EH.6flFBCCVUF0GEOZfUaO4qJJJS3E2jAZumqVd6QCkK.r/VV6o6.', 'sessions', TRUE),
        ('NoCategoryAdmin', '\$2y\$10\$EH.6flFBCCVUF0GEOZfUaO4qJJJS3E2jAZumqVd6QCkK.r/VV6o6.', 'no category', TRUE)";
    if (!$conn->query($insert_users_query)) {
        throw new Exception("Error inserting initial data: " . $conn->error);
    }
    echo "Initial data inserted successfully!<br>";

    // Затваряне на връзката
    $conn->close();
    echo "Database initialization complete!";
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>

<?php
require_once '../config_files/config.php';
$temp_folder_name = "tmp";

$referenceNumber = $_GET['referenceNumber'] ?? null;
$fileType = $_GET['file_type'] ?? null;

if (!$referenceNumber) {
    die("Reference number is required.");
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed.");
}


$query = "SELECT file_data, document_name FROM documents WHERE reference_number = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $referenceNumber);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    die("File not found.");
}

$stmt->bind_result($fileData, $fileName);
$stmt->fetch();
$stmt->close();
$conn->close();

if($fileType === "pdf")
{
    header("Content-Type: application/pdf");
    echo $fileData;
    exit;
}

$tempBaseDir = $temp_folder_name . '/zip_preview';
$tempDir = $tempBaseDir . '/preview_' . md5($referenceNumber);
$realPath = substr(ini_get('sys_temp_dir'), 0, -strlen($temp_folder_name)) . $tempDir;

if (!is_dir($realPath)) {
    if (!mkdir($realPath, 0777, true)) {
        die("Failed to create or access the temporary directory: $tempDir");
    }
} else {
    deleteDirectory($realPath);
    mkdir($realPath, 0777, true);
}

$zipFilePath = $realPath . '/' . $fileName;
file_put_contents($zipFilePath, $fileData);

$zip = new ZipArchive();
if ($zip->open($zipFilePath) !== true) {
    die("Failed to open ZIP file.");
}

$zip->extractTo($realPath);
$zip->close();

$htmlFile = null;
foreach (scandir($realPath) as $file) {
    if (preg_match('/\.html?$/i', $file)) {
        $htmlFile = $file;
        break;
    }
}

if (!$htmlFile) {
    deleteDirectory(substr(ini_get('sys_temp_dir'), 0, -strlen($temp_folder_name)) . $tempDir);
    die("No HTML file found in the ZIP archive.");
}

$htmlContent = file_get_contents($realPath . '/' . $htmlFile);

$baseURL = $tempDir . '/';
$htmlContent = preg_replace_callback(
    '/(src|href|srcset)="((?!#)[^"]*\.(css|js|mp3|mp4|webp|jpg|jpeg|png|avif)([^"]*))"/i',
    function ($matches) use ($baseURL) {
        $attribute = $matches[1];
        $path = $matches[2];
        
        if ($attribute === 'srcset') {
            $paths = explode(',', $path);
            $paths = array_map(function ($p) use ($baseURL) {
                if (preg_match('/([^ ]+)( .*)?/', trim($p), $subMatches)) {
                    $url = $subMatches[1];
                    $size = $subMatches[2] ?? '';
                    return 'http://localhost/' . $baseURL . $url . $size;
                }
                return $p;
            }, $paths);
            $path = implode(', ', $paths);
        } else {
            $path = 'http://localhost/' . $baseURL . $path;
        }

        return $attribute . '="' . $path . '"';
    },
    $htmlContent
);

header("Content-Type: text/html");
echo $htmlContent;

function deleteDirectory($dir) {
    if (!is_dir($dir)) {
        return;
    }

    $items = array_diff(scandir($dir), ['.', '..']);
    foreach ($items as $item) {
        $itemPath = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($itemPath)) {
            deleteDirectory($itemPath);
        } else {
            unlink($itemPath);
        }
    }
    rmdir($dir);
}
?>

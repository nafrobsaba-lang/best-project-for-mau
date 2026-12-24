
<?php
require_once '../../../config/db.php';
require_once '../../../includes/functions.php';
require_once '../../../includes/languages.php';

require_login();
require_role(['Administrator', 'administrator']);

$language = get_current_language();

$translations = [
    'en' => [
        'title'=>'Announcement Management',
        'subtitle'=>'Create and manage university announcements.',
        'new'=>'Create Announcement',
        'edit'=>'Edit Announcement',
        'title_en'=>'Title (English)',
        'title_or'=>'Title (Afaan Oromoo)',
        'title_am'=>'Title (Amharic)',
        'title_ti'=>'Title (Tigrigna)',
        'content_en'=>'Description (English)',
        'content_or'=>'Description (Afaan Oromoo)',
        'content_am'=>'Description (Amharic)',
        'content_ti'=>'Description (Tigrigna)',
        'category'=>'Category',
        'image'=>'Announcement Image',
        'document'=>'Attach Document',
        'save'=>'Save Announcement',
        'update'=>'Update Announcement',
        'cancel'=>'Cancel',
        'existing'=>'Existing Announcements',
        'published'=>'Published',
        'draft'=>'Draft',
        'publish'=>'Publish',
        'unpublish'=>'Unpublish',
        'delete'=>'Delete',
        'edit_btn'=>'Edit',
        'date'=>'Date',
        'actions'=>'Actions',
        'no_data'=>'No announcements found.',
        'success'=>'Announcement saved successfully.',
        'deleted'=>'Announcement deleted successfully.',
        'status'=>'Announcement status updated.',
        'error'=>'Something went wrong. Please check your input and try again.',
        'image_current'=>'Current image',
        'document_current'=>'Current document',
        'home'=>'Main Dashboard',
        'logout'=>'Logout',
        'choose'=>'Choose a category',
        'confirm'=>'Are you sure you want to delete this announcement?',
        'required'=>'English title and description are required.',
        'upload_error'=>'File upload failed. Please try again.',
        'large_image'=>'Image must not exceed 5 MB.',
        'large_document'=>'Document must not exceed 10 MB.',
        'invalid_image'=>'Please select a valid JPG, PNG, GIF or WEBP image.',
        'invalid_document'=>'Please select a valid PDF, DOC or DOCX document.',
        'saved'=>'File uploaded successfully.',
        'no_file'=>'No file selected.'
    ],
    'or' => [
        'title'=>'Bulchiinsa Beeksisaa',
        'subtitle'=>'Beeksisa yunivarsiitii uumi fi bulchi.',
        'new'=>'Beeksisa Haaraa Uumi',
        'edit'=>'Beeksisa Gulaali',
        'title_en'=>'Mata-duree (English)',
        'title_or'=>'Mata-duree (Afaan Oromoo)',
        'title_am'=>'Mata-duree (Afaan Amaaraa)',
        'title_ti'=>'Mata-duree (Tigrigna)',
        'content_en'=>'Ibsa (English)',
        'content_or'=>'Ibsa (Afaan Oromoo)',
        'content_am'=>'Ibsa (Afaan Amaaraa)',
        'content_ti'=>'Ibsa (Tigrigna)',
        'category'=>'Ramaddii',
        'image'=>'Suuraa Beeksisaa',
        'document'=>'Galmee maxxansi',
        'save'=>'Beeksisa Olkaa\'i',
        'update'=>'Beeksisa Haaromsi',
        'cancel'=>'Dhiisi',
        'existing'=>'Beeksisota Jiran',
        'published'=>'Maxxanfame',
        'draft'=>'Qophaa\'aa',
        'publish'=>'Maxxansi',
        'unpublish'=>'Maxxansa Dhaabi',
        'delete'=>'Haqi',
        'edit_btn'=>'Gulaali',
        'date'=>'Guyyaa',
        'actions'=>'Hojiiwwan',
        'no_data'=>'Beeksisni hin jiru.',
        'success'=>'Beeksisni milkaa\'inaan olkaa\'ame.',
        'deleted'=>'Beeksisni haqameera.',
        'status'=>'Haalli beeksisaa jijjiirameera.',
        'error'=>'Rakkoon uumameera. Odeeffannoo galchite ilaaliitii irra deebi\'i.',
        'image_current'=>'Suuraa amma jiru',
        'document_current'=>'Galmee amma jiru',
        'home'=>'Main Dashboard',
        'logout'=>'Ba\'i',
        'choose'=>'Ramaddii filadhu',
        'confirm'=>'Beeksisa kana haquu barbaaddaa?',
        'required'=>'Mata-duree fi ibsi English dirqama guutamuu qabu.',
        'upload_error'=>'Faayiliin upload gochuun hin milkoofne.',
        'large_image'=>'Suuraan 5 MB caaluu hin qabu.',
        'large_document'=>'Galmeen 10 MB caaluu hin qabu.',
        'invalid_image'=>'Suuraa JPG, PNG, GIF ykn WEBP sirrii filadhu.',
        'invalid_document'=>'Galmee PDF, DOC ykn DOCX sirrii filadhu.',
        'saved'=>'Faayiliin olkaa\'ameera.',
        'no_file'=>'Faayiliin hin filatamne.'
    ],
    'am' => [
        'title'=>'የማስታወቂያ አስተዳደር',
        'subtitle'=>'የዩኒቨርሲቲ ማስታወቂያዎችን ይፍጠሩ እና ያስተዳድሩ።',
        'new'=>'አዲስ ማስታወቂያ',
        'edit'=>'ማስታወቂያ አስተካክል',
        'title_en'=>'ርዕስ (English)',
        'title_or'=>'ርዕስ (Afaan Oromoo)',
        'title_am'=>'ርዕስ (አማርኛ)',
        'title_ti'=>'ርዕስ (ትግርኛ)',
        'content_en'=>'መግለጫ (English)',
        'content_or'=>'መግለጫ (Afaan Oromoo)',
        'content_am'=>'መግለጫ (አማርኛ)',
        'content_ti'=>'መግለጫ (ትግርኛ)',
        'category'=>'ምድብ',
        'image'=>'የማስታወቂያ ምስል',
        'document'=>'ሰነድ ያያይዙ',
        'save'=>'አስቀምጥ',
        'update'=>'አዘምን',
        'cancel'=>'ተወው',
        'existing'=>'ያሉ ማስታወቂያዎች',
        'published'=>'ታትሟል',
        'draft'=>'ረቂቅ',
        'publish'=>'አትም',
        'unpublish'=>'ህትመት አቁም',
        'delete'=>'ሰርዝ',
        'edit_btn'=>'አስተካክል',
        'date'=>'ቀን',
        'actions'=>'ድርጊቶች',
        'no_data'=>'ማስታወቂያ የለም።',
        'success'=>'ማስታወቂያው ተቀምጧል።',
        'deleted'=>'ማስታወቂያው ተሰርዟል።',
        'status'=>'ሁኔታው ተቀይሯል።',
        'error'=>'ስህተት ተፈጥሯል።',
        'image_current'=>'አሁን ያለው ምስል',
        'document_current'=>'አሁን ያለው ሰነድ',
        'home'=>'ዋና ገጽ',
        'logout'=>'ውጣ',
        'choose'=>'ምድብ ይምረጡ',
        'confirm'=>'ይህን ማስታወቂያ መሰረዝ ይፈልጋሉ?',
        'required'=>'የEnglish ርዕስና መግለጫ ያስፈልጋሉ።',
        'upload_error'=>'ፋይሉን መጫን አልተሳካም።',
        'large_image'=>'ምስሉ ከ5 MB መብለጥ የለበትም።',
        'large_document'=>'ሰነዱ ከ10 MB መብለጥ የለበትም።',
        'invalid_image'=>'ትክክለኛ JPG, PNG, GIF ወይም WEBP ምስል ይምረጡ።',
        'invalid_document'=>'ትክክለኛ PDF, DOC ወይም DOCX ሰነድ ይምረጡ።',
        'saved'=>'ፋይሉ ተቀምጧል።',
        'no_file'=>'ፋይል አልተመረጠም።'
    ],
    'ti' => [
        'title'=>'ምሕደራ ምልክታታት',
        'subtitle'=>'ምልክታታት ዩኒቨርሲቲ ፍጠርን ኣመሓድርን።',
        'new'=>'ሓድሽ ምልክታ ፍጠር',
        'edit'=>'ምልክታ ኣመሓይሽ',
        'title_en'=>'ኣርእስቲ (English)',
        'title_or'=>'ኣርእስቲ (Afaan Oromoo)',
        'title_am'=>'ኣርእስቲ (ኣማርኛ)',
        'title_ti'=>'ኣርእስቲ (ትግርኛ)',
        'content_en'=>'መግለጺ (English)',
        'content_or'=>'መግለጺ (Afaan Oromoo)',
        'content_am'=>'መግለጺ (ኣማርኛ)',
        'content_ti'=>'መግለጺ (ትግርኛ)',
        'category'=>'ምድብ',
        'image'=>'ስእሊ ምልክታ',
        'document'=>'ሰነድ ኣተሓሕዝ',
        'save'=>'ምልክታ ዓቅብ',
        'update'=>'ኣመሓይሽ',
        'cancel'=>'ሰርዝ',
        'existing'=>'ዘለዉ ምልክታታት',
        'published'=>'ተሓቲሙ',
        'draft'=>'ረቂቕ',
        'publish'=>'ሕተም',
        'unpublish'=>'ሕትመት ኣቋርጽ',
        'delete'=>'ሰርዝ',
        'edit_btn'=>'ኣመሓይሽ',
        'date'=>'ዕለት',
        'actions'=>'ተግባራት',
        'no_data'=>'ምልክታ የለን።',
        'success'=>'ምልክታ ብዓወት ተዓቂቡ።',
        'deleted'=>'ምልክታ ተሰሪዙ።',
        'status'=>'ኩነታት ተቐይሩ።',
        'error'=>'ጌጋ ተፈጢሩ።',
        'image_current'=>'እዋናዊ ስእሊ',
        'document_current'=>'እዋናዊ ሰነድ',
        'home'=>'ቀንዲ ገጽ',
        'logout'=>'ውጻእ',
        'choose'=>'ምድብ ምረጽ',
        'confirm'=>'ነዚ ምልክታ ክትስርዞ ትደሊዶ?',
        'required'=>'English ኣርእስትን መግለጽን ክምላእ ኣለዎ።',
        'upload_error'=>'ፋይል ምጽዓን ኣይተሳእነን።',
        'large_image'=>'ስእሊ ካብ 5 MB ክበልጽ የብሉን።',
        'large_document'=>'ሰነድ ካብ 10 MB ክበልጽ የብሉን።',
        'invalid_image'=>'ትኽክለኛ JPG, PNG, GIF ወይ WEBP ስእሊ ምረጽ።',
        'invalid_document'=>'ትኽክለኛ PDF, DOC ወይ DOCX ሰነድ ምረጽ።',
        'saved'=>'ፋይል ተዓቂቡ።',
        'no_file'=>'ፋይል ኣይተመርጸን።'
    ]
];

$tr = $translations[$language] ?? $translations['en'];

$uploadDirectory = __DIR__ . '/../../../uploads/announcements/';
$uploadUrl = '/mattu-campus-hub/uploads/announcements/';

if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

/* Upload validation */
function announcement_upload($field, $type, $directory) {
    if (!isset($_FILES[$field]) ||
        $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('File upload failed.');
    }

    $allowed = ($type === 'image')
        ? [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp'
        ]
        : [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

    $maxSize = ($type === 'image')
        ? 5 * 1024 * 1024
        : 10 * 1024 * 1024;

    if ($file['size'] <= 0 || $file['size'] > $maxSize) {
        throw new RuntimeException('Invalid file size.');
    }

    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!isset($allowed[$extension])) {
        throw new RuntimeException('Unsupported file extension.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if ($mime !== $allowed[$extension]) {
        throw new RuntimeException('File MIME type does not match.');
    }

    if ($type === 'image' &&
        getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('Invalid image file.');
    }

    $newName = bin2hex(random_bytes(20)) . '.' . $extension;
    $destination = $directory . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Could not save uploaded file.');
    }

    return $newName;
}

/* Safely delete an uploaded file */
function delete_announcement_file($filename, $directory) {
    if (empty($filename)) {
        return;
    }

    $safeName = basename($filename);
    $path = $directory . $safeName;

    if (is_file($path)) {
        unlink($path);
    }
}

/* Form value helper */
function announcement_form_value($row, $field) {
    return e($row[$field] ?? '');
}

$message = '';
$error = '';
$editAnnouncement = null;

if (isset($_GET['success'])) {
    $message = $tr['success'];
} elseif (isset($_GET['deleted'])) {
    $message = $tr['deleted'];
} elseif (isset($_GET['status'])) {
    $message = $tr['status'];
}

/* Handle POST requests */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Refresh the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        try {
            if ($action === 'save') {
                $id = (int)($_POST['id'] ?? 0);

                $fields = [
                    'title_en', 'title_or', 'title_am', 'title_ti',
                    'content_en', 'content_or', 'content_am', 'content_ti'
                ];

                $data = [];

                foreach ($fields as $field) {
                    $data[$field] = trim($_POST[$field] ?? '');
                }

                if ($data['title_en'] === '' ||
                    $data['content_en'] === '') {
                    throw new RuntimeException(
                        $tr['required']
                    );
                }

                $category = trim($_POST['category'] ?? '');

                $old = null;

                if ($id > 0) {
                    $stmt = $pdo->prepare(
                        "SELECT * FROM announcements WHERE id = ?"
                    );
                    $stmt->execute([$id]);
                    $old = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$old) {
                        throw new RuntimeException('Announcement not found.');
                    }
                }

                /* Upload new files first */
                $newImage = announcement_upload(
                    'image',
                    'image',
                    $uploadDirectory
                );

                try {
                    $newDocument = announcement_upload(
                        'document',
                        'document',
                        $uploadDirectory
                    );
                } catch (Throwable $e) {
                    if ($newImage) {
                        delete_announcement_file(
                            $newImage,
                            $uploadDirectory
                        );
                    }
                    throw $e;
                }

                $imagePath = $newImage ?: ($old['image_path'] ?? null);
                $documentPath = $newDocument ?: ($old['document_path'] ?? null);

                $documentName = $newDocument
                    ? basename($_FILES['document']['name'])
                    : ($old['document_name'] ?? null);

                if ($id > 0) {
                    $sql = "
                        UPDATE announcements SET
                            title_en = :title_en,
                            title_or = :title_or,
                            title_am = :title_am,
                            title_ti = :title_ti,
                            content_en = :content_en,
                            content_or = :content_or,
                            content_am = :content_am,
                            content_ti = :content_ti,
                            category = :category,
                            image_path = :image_path,
                            document_path = :document_path,
                            document_name = :document_name,
                            updated_at = CURRENT_TIMESTAMP
                        WHERE id = :id
                    ";

                    $stmt = $pdo->prepare($sql);

                    $data['category'] = $category;
                    $data['image_path'] = $imagePath;
                    $data['document_path'] = $documentPath;
                    $data['document_name'] = $documentName;
                    $data['id'] = $id;

                    $stmt->execute($data);

                    if ($newImage && !empty($old['image_path'])) {
                        delete_announcement_file(
                            $old['image_path'],
                            $uploadDirectory
                        );
                    }

                    if ($newDocument && !empty($old['document_path'])) {
                        delete_announcement_file(
                            $old['document_path'],
                            $uploadDirectory
                        );
                    }
                } else {
                    $sql = "
                        INSERT INTO announcements (
                            title_en, title_or, title_am, title_ti,
                            content_en, content_or, content_am, content_ti,
                            category, image_path, document_path,
                            document_name, created_by
                        ) VALUES (
                            :title_en, :title_or, :title_am, :title_ti,
                            :content_en, :content_or, :content_am, :content_ti,
                            :category, :image_path, :document_path,
                            :document_name, :created_by
                        )
                    ";

                    $stmt = $pdo->prepare($sql);

                    $data['category'] = $category;
                    $data['image_path'] = $imagePath;
                    $data['document_path'] = $documentPath;
                    $data['document_name'] = $documentName;
                    $data['created_by'] = $_SESSION['user_id'];

                    $stmt->execute($data);
                }

                header('Location: index.php?success=1');
                exit;
            }

            if ($action === 'delete') {
                $id = (int)($_POST['id'] ?? 0);

                $stmt = $pdo->prepare(
                    "SELECT image_path, document_path
                     FROM announcements WHERE id = ?"
                );
                $stmt->execute([$id]);
                $old = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$old) {
                    throw new RuntimeException('Announcement not found.');
                }

                $stmt = $pdo->prepare(
                    "DELETE FROM announcements WHERE id = ?"
                );
                $stmt->execute([$id]);

                delete_announcement_file(
                    $old['image_path'],
                    $uploadDirectory
                );

                delete_announcement_file(
                    $old['document_path'],
                    $uploadDirectory
                );

                header('Location: index.php?deleted=1');
                exit;
            }

            if ($action === 'toggle') {
                $id = (int)($_POST['id'] ?? 0);

                $stmt = $pdo->prepare("
                    UPDATE announcements
                    SET
                        is_published = NOT is_published,
                        published_at = CASE
                            WHEN is_published = FALSE
                            THEN CURRENT_TIMESTAMP
                            ELSE published_at
                        END,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");

                $stmt->execute([$id]);

                if ($stmt->rowCount() === 0) {
                    throw new RuntimeException('Announcement not found.');
                }

                header('Location: index.php?status=1');
                exit;
            }

        } catch (Throwable $e) {
            error_log(
                'Announcement management error: ' . $e->getMessage()
            );

            $error = $e->getMessage();
        }
    }
}

/* Load announcement for editing */
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM announcements WHERE id = ?"
    );

    $stmt->execute([(int)$_GET['edit']]);
    $editAnnouncement = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$editAnnouncement) {
        $error = 'Announcement not found.';
    }
}

/* Load announcements */
$stmt = $pdo->query("
    SELECT
        id,
        title_en,
        category,
        image_path,
        document_path,
        document_name,
        is_published,
        published_at
    FROM announcements
    ORDER BY id DESC
");

$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = [
    'General',
    'Academic',
    'Examination',
    'Event',
    'Student Affairs',
    'Emergency'
];

$selectedCategory = $editAnnouncement['category'] ?? '';
?>

<!DOCTYPE html>
<html lang="<?= e($language) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= e($tr['title']) ?> | Mattu University</title>

<style>
:root {
    --green: #087f5b;
    --green-dark: #066347;
    --navy: #10243a;
    --bg: #f1f5f9;
    --card: #ffffff;
    --text: #172b3a;
    --muted: #64748b;
    --border: #dce5ed;
    --input-bg: #f8fafc;
    --shadow: 0 10px 35px rgba(15, 35, 55, .08);
}

body.dark {
    --bg: #0d1722;
    --card: #172635;
    --text: #edf4fa;
    --muted: #a9bac9;
    --border: #344657;
    --input-bg: #101e2b;
    --shadow: 0 10px 35px rgba(0, 0, 0, .22);
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height: 1.6;
    transition: background .25s ease, color .25s ease;
}

/* NAVIGATION */
.navbar {
    background: linear-gradient(115deg, #0a192f, #123b50);
    color: white;
    padding: 17px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    box-shadow: 0 4px 18px rgba(0, 0, 0, .18);
}

.brand {
    color: white;
    text-decoration: none;
    font-size: 21px;
    font-weight: 800;
    letter-spacing: .3px;
}

.brand small {
    display: block;
    color: #a9d9c8;
    font-size: 12px;
    font-weight: 500;
    margin-top: 3px;
}

.nav-actions {
    display: flex;
    gap: 11px;
    align-items: center;
}

.nav-actions a,
.theme-btn {
    color: white;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,.25);
    background: rgba(255,255,255,.07);
    border-radius: 9px;
    padding: 10px 16px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: .2s ease;
}

.nav-actions a:hover,
.theme-btn:hover {
    background: var(--green);
    border-color: var(--green);
    transform: translateY(-2px);
}

/* MAIN */
.container {
    width: min(1180px, 92%);
    margin: 42px auto;
}

.page-heading {
    margin-bottom: 28px;
}

.page-heading h1 {
    margin: 0 0 7px;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.page-heading p {
    color: var(--muted);
    margin: 0;
    font-size: 15px;
}

/* CARDS */
.card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 28px;
    box-shadow: var(--shadow);
    transition: background .25s ease, border .25s ease;
}

.card h2 {
    margin: 0 0 25px;
    font-size: 21px;
    font-weight: 750;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 0;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
}

input,
textarea,
select {
    width: 100%;
    min-width: 0;
    padding: 13px 15px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: var(--input-bg);
    color: var(--text);
    font: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

input:focus,
textarea:focus,
select:focus {
    border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(8, 127, 91, .13);
}

textarea {
    min-height: 125px;
    resize: vertical;
    line-height: 1.6;
}

input[type="file"] {
    padding: 11px;
    cursor: pointer;
}

input[type="file"]::file-selector-button {
    border: 0;
    background: var(--green);
    color: white;
    padding: 8px 13px;
    border-radius: 6px;
    margin-right: 12px;
    cursor: pointer;
    font-weight: 600;
}

.help {
    font-size: 12px;
    color: var(--muted);
}

/* IMAGE PREVIEW */
.current-image {
    width: 100%;
    max-width: 360px;
    max-height: 240px;
    height: auto;
    object-fit: contain;
    object-position: center;
    display: block;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 5px;
    background: var(--input-bg);
}

.thumb {
    width: 85px;
    height: 65px;
    object-fit: contain;
    object-position: center;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: var(--input-bg);
    display: block;
}

/* BUTTONS */
.btn {
    border: 0;
    border-radius: 9px;
    padding: 11px 17px;
    cursor: pointer;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    transition: .2s ease;
}

.btn:hover {
    transform: translateY(-2px);
    filter: brightness(1.08);
}

.btn-primary {
    background: var(--green);
    color: white;
}

.btn-primary:hover {
    background: var(--green-dark);
}

.btn-secondary {
    background: #64748b;
    color: white;
}

.btn-warning {
    background: #eab308;
    color: #202020;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

/* ALERTS */
.alert {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 22px;
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
    font-size: 14px;
    font-weight: 600;
}

.alert.error {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fecaca;
}

/* TABLE */
.table-wrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

th,
td {
    text-align: left;
    padding: 16px 13px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
    vertical-align: middle;
}

th {
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
    background: var(--input-bg);
}

tbody tr {
    transition: background .2s ease;
}

tbody tr:hover {
    background: rgba(8, 127, 91, .055);
}

td strong {
    font-size: 14px;
    font-weight: 700;
}

/* STATUS */
.status {
    display: inline-block;
    margin-top: 7px;
    padding: 5px 11px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
}

.status.published {
    background: #d1fae5;
    color: #065f46;
}

.status.draft {
    background: #e5e7eb;
    color: #374151;
}

/* ACTIONS */
.actions {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
    align-items: center;
}

.actions form {
    display: inline-flex;
    margin: 0;
}

.actions .btn {
    padding: 9px 12px;
    font-size: 12px;
}

.empty {
    text-align: center;
    color: var(--muted);
    padding: 35px 20px;
    font-size: 14px;
}

/* RESPONSIVE */
@media (max-width: 800px) {
    .container {
        width: 94%;
        margin: 28px auto;
    }

    .card {
        padding: 22px;
    }

    .page-heading h1 {
        font-size: 26px;
    }
}

@media (max-width: 600px) {
    .navbar {
        padding: 15px 5%;
        align-items: flex-start;
    }

    .nav-actions {
        width: 100%;
        flex-wrap: wrap;
    }

    .nav-actions a,
    .theme-btn {
        padding: 9px 12px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .field.full {
        grid-column: auto;
    }

    .container {
        width: 94%;
        margin: 22px auto;
    }

    .card {
        padding: 18px;
        border-radius: 12px;
    }

    .card h2 {
        font-size: 18px;
    }

    .page-heading h1 {
        font-size: 23px;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions .btn {
        width: 100%;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <a class="brand" href="../../index.php">
        Mattu University
        <small><?= e($tr['title']) ?></small>
    </a>

    <div class="nav-actions">
        <a href="../../index.php"><?= e($tr['home']) ?></a>

        <button class="theme-btn" type="button"
                onclick="toggleTheme()" aria-label="Toggle theme">
            ☼
        </button>

        <a href="../../../auth/logout.php">
            <?= e($tr['logout']) ?>
        </a>
    </div>
</nav>

<main class="container">

    <div class="page-heading">
        <h1><?= e($tr['title']) ?></h1>
        <p><?= e($tr['subtitle']) ?></p>
    </div>

    <?php if ($message): ?>
        <div class="alert"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- CREATE / EDIT FORM -->
    <section class="card">
        <h2>
            <?= $editAnnouncement
                ? e($tr['edit'])
                : e($tr['new']) ?>
        </h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                   value="<?= e(generate_csrf_token()) ?>">

            <input type="hidden" name="action" value="save">

            <input type="hidden" name="id"
                   value="<?= e($editAnnouncement['id'] ?? '') ?>">

            <div class="form-grid">

                <?php foreach (['en','or','am','ti'] as $code): ?>
                    <div class="field">
                        <label for="title_<?= e($code) ?>">
                            <?= e($tr['title_' . $code]) ?>
                            <?= $code === 'en' ? '*' : '' ?>
                        </label>

                        <input
                            id="title_<?= e($code) ?>"
                            type="text"
                            name="title_<?= e($code) ?>"
                            value="<?= announcement_form_value(
                                $editAnnouncement ?? [],
                                'title_' . $code
                            ) ?>"
                            <?= $code === 'en' ? 'required' : '' ?>>
                    </div>
                <?php endforeach; ?>

                <?php foreach (['en','or','am','ti'] as $code): ?>
                    <div class="field full">
                        <label for="content_<?= e($code) ?>">
                            <?= e($tr['content_' . $code]) ?>
                            <?= $code === 'en' ? '*' : '' ?>
                        </label>

                        <textarea
                            id="content_<?= e($code) ?>"
                            name="content_<?= e($code) ?>"
                            <?= $code === 'en' ? 'required' : '' ?>><?= announcement_form_value(
                                $editAnnouncement ?? [],
                                'content_' . $code
                            ) ?></textarea>
                    </div>
                <?php endforeach; ?>

                <div class="field">
                    <label for="category"><?= e($tr['category']) ?></label>

                    <select id="category" name="category">
                        <option value="">
                            -- <?= e($tr['choose']) ?> --
                        </option>

                        <?php foreach ($categories as $cat): ?>
                            <option
                                value="<?= e($cat) ?>"
                                <?= $selectedCategory === $cat
                                    ? 'selected'
                                    : '' ?>>
                                <?= e($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="image"><?= e($tr['image']) ?></label>

                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.gif,.webp">

                    <span class="help">
                        JPG, PNG, GIF or WEBP. Maximum 5 MB.
                    </span>

                    <?php if (!empty($editAnnouncement['image_path'])): ?>
                        <span class="help">
                            <?= e($tr['image_current']) ?>:
                        </span>

                        <img
                            class="current-image"
                            src="<?= e(
                                $uploadUrl .
                                rawurlencode(
                                    basename($editAnnouncement['image_path'])
                                )
                            ) ?>"
                            alt="Current announcement image">
                    <?php endif; ?>
                </div>

                <div class="field full">
                    <label for="document">
                        <?= e($tr['document']) ?>
                    </label>

                    <input
                        id="document"
                        type="file"
                        name="document"
                        accept=".pdf,.doc,.docx">

                    <span class="help">
                        PDF, DOC or DOCX. Maximum 10 MB.
                    </span>

                    <?php if (!empty($editAnnouncement['document_path'])): ?>
                        <span class="help">
                            <?= e($tr['document_current']) ?>:
                            <?= e(
                                $editAnnouncement['document_name']
                                ?? 'Document'
                            ) ?>
                        </span>
                    <?php endif; ?>
                </div>

            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">
                    <?= e(
                        $editAnnouncement
                            ? $tr['update']
                            : $tr['save']
                    ) ?>
                </button>

                <?php if ($editAnnouncement): ?>
                    <a class="btn btn-secondary" href="index.php">
                        <?= e($tr['cancel']) ?>
                    </a>
                <?php endif; ?>
            </div>

        </form>
    </section>

    <!-- EXISTING ANNOUNCEMENTS -->
    <section class="card">
        <h2><?= e($tr['existing']) ?></h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= e($tr['title_en']) ?></th>
                        <th><?= e($tr['category']) ?></th>
                        <th><?= e($tr['image']) ?></th>
                        <th><?= e($tr['date']) ?></th>
                        <th><?= e($tr['actions']) ?></th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!$announcements): ?>
                    <tr>
                        <td colspan="6" class="empty">
                            <?= e($tr['no_data']) ?>
                        </td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($announcements as $item): ?>
                        <tr>
                            <td><?= (int)$item['id'] ?></td>

                            <td>
                                <strong>
                                    <?= e($item['title_en']) ?>
                                </strong>
                                <br>

                                <?php if ($item['is_published']): ?>
                                    <span class="status published">
                                        <?= e($tr['published']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="status draft">
                                        <?= e($tr['draft']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= e($item['category'] ?? '-') ?>
                            </td>

                            <td>
                                <?php if (!empty($item['image_path'])): ?>
                                    <img
                                        class="thumb"
                                        src="<?= e(
                                            $uploadUrl .
                                            rawurlencode(
                                                basename($item['image_path'])
                                            )
                                        ) ?>"
                                        alt="Announcement image">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= e($item['published_at'] ?? '-') ?>
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        class="btn btn-secondary"
                                        href="index.php?edit=<?= (int)$item['id'] ?>">
                                        <?= e($tr['edit_btn']) ?>
                                    </a>

                                    <form method="POST">
                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= e(generate_csrf_token()) ?>">

                                        <input type="hidden"
                                               name="action"
                                               value="toggle">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$item['id'] ?>">

                                        <button class="btn btn-warning"
                                                type="submit">
                                            <?= e(
                                                $item['is_published']
                                                    ? $tr['unpublish']
                                                    : $tr['publish']
                                            ) ?>
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        onsubmit="return confirm(<?= htmlspecialchars(
                                            json_encode(
                                                $tr['confirm'],
                                                JSON_HEX_APOS |
                                                JSON_HEX_QUOT |
                                                JSON_HEX_TAG |
                                                JSON_HEX_AMP
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>)">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= e(generate_csrf_token()) ?>">

                                        <input type="hidden"
                                               name="action"
                                               value="delete">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$item['id'] ?>">

                                        <button class="btn btn-danger"
                                                type="submit">
                                            <?= e($tr['delete']) ?>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
function toggleTheme() {
    document.body.classList.toggle('dark');

    localStorage.setItem(
        'theme',
        document.body.classList.contains('dark') ? 'dark' : 'light'
    );
}

(function () {
    const savedTheme = localStorage.getItem('theme');

    if (savedTheme === 'dark') {
        document.body.classList.add('dark');
    }
})();
</script>

</body>
</html>

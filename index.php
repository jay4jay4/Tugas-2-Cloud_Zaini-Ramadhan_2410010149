<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'crud_user';
$password = getenv('DB_PASSWORD') ?: 'crud_pass';
$database = getenv('DB_NAME') ?: 'crud_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $conn->query("INSERT INTO items (title, description) VALUES ('$title', '$description')");
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $conn->query("UPDATE items SET title='$title', description='$description' WHERE id=$id");
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM items WHERE id=$id");
}

// Read
$result = $conn->query("SELECT * FROM items ORDER BY created_at DESC");
$items = $result->fetch_all(MYSQLI_ASSOC);

// Get single item for edit
$editItem = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editResult = $conn->query("SELECT * FROM items WHERE id=$id");
    $editItem = $editResult->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD App</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #7F5AF0, #2CB67D, #3DA9FC);
            background-size: 400% 400%;
            animation: bg 10s ease infinite;
            min-height: 100vh;
            padding: 40px;
        }

        @keyframes bg {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .container {
            max-width: 950px;
            margin: auto;
            background: rgba(255, 255, 255, .15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        }

        .header {
            padding: 35px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .header p {
            margin-top: 8px;
            opacity: .9;
        }

        .content {
            padding: 30px;
        }

        .form-section {
            background: rgba(255, 255, 255, .2);
            backdrop-filter: blur(15px);
            padding: 25px;
            border-radius: 25px;
            margin-bottom: 30px;
        }

        .form-section h2,
        .items-section h2 {
            color: white;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            color: white;
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
        }

        input,
        textarea {
            width: 100%;
            border: none;
            outline: none;
            border-radius: 15px;
            padding: 14px 18px;
            background: rgba(255, 255, 255, .85);
            font-size: 15px;
            transition: .3s;
        }

        input:focus,
        textarea:focus {
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(255, 255, 255, .4);
        }

        textarea {
            min-height: 120px;
            resize: none;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        button,
        .btn-secondary,
        .btn-edit,
        .btn-delete {
            border: none;
            padding: 12px 22px;
            border-radius: 15px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: .3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff4ecd, #7f5af0);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 0, 150, .4);
        }

        .btn-secondary {
            background: #6366f1;
        }

        .btn-secondary:hover {
            background: #4f46e5;
        }

        .items-section {
            margin-top: 20px;
        }

        .item-card {
            background: rgba(255, 255, 255, .18);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 22px;
            margin-bottom: 18px;
            transition: .3s;
            border: 1px solid rgba(255, 255, 255, .25);
        }

        .item-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, .25);
        }

        .item-title {
            color: white;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .item-description {
            color: #f5f5f5;
            margin-bottom: 10px;
        }

        .item-meta {
            color: #dcdcdc;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .item-actions {
            display: flex;
            gap: 12px;
        }

        .btn-edit {
            background: #22c55e;
        }

        .btn-edit:hover {
            background: #16a34a;
            transform: scale(1.05);
        }

        .btn-delete {
            background: #ef4444;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: scale(1.05);
        }

        .empty-state {
            background: rgba(255, 255, 255, .15);
            padding: 40px;
            border-radius: 25px;
            text-align: center;
            color: white;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: white;
            border-radius: 20px;
        }

        @media(max-width:768px) {
            body {
                padding: 15px;
            }

            .button-group,
            .item-actions {
                flex-direction: column;
            }

            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>📝 PHP CRUD App</h1>
            <p>Simple, elegant task management</p>
        </div>

        <div class="content">
            <!-- Form Section -->
            <div class="form-section">
                <h2><?php echo $editItem ? 'Edit Item' : 'Add New Item'; ?></h2>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $editItem ? 'update' : 'create'; ?>">
                    <?php if ($editItem): ?>
                        <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter title" required value="<?php echo $editItem['title'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Enter description"><?php echo $editItem['description'] ?? ''; ?></textarea>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-primary">
                            <?php echo $editItem ? 'Update Item' : 'Add Item'; ?>
                        </button>
                        <?php if ($editItem): ?>
                            <a href="index.php" class="btn-secondary" style="padding: 12px 24px; text-decoration: none; display: flex; align-items: center;">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Items Section -->
            <div class="items-section">
                <h2>Items (<?php echo count($items); ?>)</h2>
                <?php if (empty($items)): ?>
                    <div class="empty-state">
                        <p>No items yet. Create one to get started!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <div class="item-card">
                            <div class="item-title"><?php echo htmlspecialchars($item['title']); ?></div>
                            <div class="item-description"><?php echo htmlspecialchars($item['description']); ?></div>
                            <div class="item-meta">Created: <?php echo date('M d, Y H:i', strtotime($item['created_at'])); ?></div>
                            <div class="item-actions">
                                <a href="?edit=<?php echo $item['id']; ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?php echo $item['id']; ?>" class="btn-delete" onclick="return confirm('Delete this item?');">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>
<?php
require_once 'config.php';

$perPage = 10;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, $currentPage);

$orderBy = 'name';
$orderDir = 'ASC';

if (isset($_GET['sort'])) {
    $allowedColumns = ['name', 'neighbourhood_group_cleansed', 'price', 'host_name'];
    if (in_array($_GET['sort'], $allowedColumns)) {
        $orderBy = $_GET['sort'];
    }
}

if (isset($_GET['dir']) && strtoupper($_GET['dir']) === 'DESC') {
    $orderDir = 'DESC';
}

$offset = ($currentPage - 1) * $perPage;

$stmtCount = $dbh->query("SELECT COUNT(*) FROM listings");
$totalItems = $stmtCount->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

$stmt = $dbh->prepare("SELECT * FROM listings ORDER BY $orderBy $orderDir LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_logement'])) {
    $name = trim($_POST['name'] ?? '');
    $neighbourhood = trim($_POST['neighbourhood_group_cleansed'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $host_name = trim($_POST['host_name'] ?? '');
    $picture_url = trim($_POST['picture_url'] ?? '');
    $host_thumbnail_url = trim($_POST['host_thumbnail_url'] ?? '');
    $review_scores_value = trim($_POST['review_scores_value'] ?? '');
    
    if ($name && $neighbourhood && $price && $host_name && $picture_url) {
        $stmt = $dbh->prepare("INSERT INTO listings (name, neighbourhood_group_cleansed, price, host_name, picture_url, host_thumbnail_url, review_scores_value) VALUES (:name, :neighbourhood, :price, :host_name, :picture_url, :host_thumbnail_url, :review_scores_value)");
        $stmt->execute([
            'name' => $name,
            'neighbourhood' => $neighbourhood,
            'price' => $price,
            'host_name' => $host_name,
            'picture_url' => $picture_url,
            'host_thumbnail_url' => $host_thumbnail_url,
            'review_scores_value' => $review_scores_value ?: null
        ]);
        $success = 'Logement ajouté avec succès';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $error = 'Les champs nom, ville, prix, hôte et image sont obligatoires';
    }
}

function getSortUrl($column, $currentSort, $currentDir) {
    $newDir = 'ASC';
    if ($column === $currentSort && $currentDir === 'ASC') {
        $newDir = 'DESC';
    }
    return "?sort=$column&dir=$newDir";
}

$dbh = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airbnb - Locations de vacances</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Circular:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #FFFFFF;
            color: #222222;
            line-height: 1.5;
        }
        
        .header {
            background: #FFFFFF;
            border-bottom: 1px solid #EBEBEB;
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 2px rgba(0,0,0,0.08);
        }
        
        .header-content {
            max-width: 1760px;
            margin: 0 auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 28px;
            font-weight: 700;
            color: #FF385C;
            letter-spacing: -0.5px;
        }
        
        .container {
            max-width: 1760px;
            margin: 0 auto;
            padding: 40px 40px 80px;
        }
        
        h1 {
            font-size: 32px;
            font-weight: 600;
            color: #222222;
            margin-bottom: 24px;
        }
        
        .controls-section {
            background: #FFFFFF;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #DDDDDD;
            margin-bottom: 32px;
        }
        
        .controls-section h2 {
            font-size: 18px;
            font-weight: 600;
            color: #222222;
            margin-bottom: 16px;
        }
        
        .sort-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .sort-btn {
            background: #FFFFFF;
            color: #222222;
            padding: 10px 16px;
            border: 1px solid #DDDDDD;
            border-radius: 32px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .sort-btn:hover {
            border-color: #222222;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }
        
        .sort-btn.active {
            background: #222222;
            color: #FFFFFF;
            border-color: #222222;
        }
        
        .success {
            background: #00A699;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .error {
            background: #C13515;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .logements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }
        
        @media (max-width: 768px) {
            .logements-grid {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 24px 24px 60px;
            }
        }
        
        .logement-card {
            background: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .logement-card:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
        
        .logement-image-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 66%;
            overflow: hidden;
            border-radius: 12px;
        }
        
        .logement-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .logement-info {
            padding: 12px 0;
        }
        
        .logement-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 4px;
        }
        
        .logement-location {
            color: #222222;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.3;
        }
        
        .logement-rating {
            color: #222222;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 2px;
            white-space: nowrap;
        }
        
        .star {
            color: #222222;
            font-size: 12px;
        }
        
        .logement-name {
            color: #717171;
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 8px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 1.3;
        }
        
        .logement-price {
            color: #222222;
            font-size: 16px;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .logement-price span {
            font-weight: 400;
            font-size: 15px;
        }
        
        .logement-owner {
            color: #717171;
            font-size: 14px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .host-thumbnail {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin: 48px 0;
            flex-wrap: wrap;
        }
        
        .pagination a,
        .pagination span {
            background: #FFFFFF;
            border: 1px solid #DDDDDD;
            color: #222222;
            padding: 10px 16px;
            border-radius: 32px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            min-width: 40px;
            text-align: center;
        }
        
        .pagination a:hover {
            border-color: #ff0a0aff;
            box-shadow: 0 3px 12px rgba(254, 21, 21, 0.67);
        }
        
        .pagination .current {
            background: #ff0a0aff;
            color: #FFFFFF;
            border-color: #222222;
        }
        
        .add-form-section {
            background: #F7F7F7;
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 40px;
            border: 1px solid #EBEBEB;
        }
        
        .add-form-section h2 {
            font-size: 26px;
            font-weight: 600;
            color: #222222;
            margin-bottom: 24px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #222222;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 14px;
            background: #FFFFFF;
            border: 1px solid #DDDDDD;
            border-radius: 8px;
            font-size: 16px;
            color: #222222;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        
        input[type="text"]:hover,
        input[type="number"]:hover {
            border-color: #222222;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #222222;
            box-shadow: 0 0 0 2px rgba(34, 34, 34, 0.1);
        }
        
        input[type="text"]::placeholder,
        input[type="number"]::placeholder {
            color: #717171;
        }
        
        button[type="submit"] {
            background: linear-gradient(to right, #E61E4D 0%, #E31C5F 50%, #D70466 100%);
            color: white;
            padding: 14px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        
        button[type="submit"]:hover {
            background: linear-gradient(to right, #D90B63 0%, #BD1E59 100%);
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
        
        button[type="submit"]:active {
            transform: scale(0.98);
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">Alexandre G</div>
        </div>
    </div>
    
    <div class="container">
        <h1>Locations de vacances à Bordeaux</h1>
        
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="controls-section">
            <h2>Trier les résultats</h2>
            <div class="sort-buttons">
                <a href="<?= getSortUrl('name', $orderBy, $orderDir) ?>" class="sort-btn <?= $orderBy === 'name' ? 'active' : '' ?>">
                    Nom <?= $orderBy === 'name' ? ($orderDir === 'ASC' ? '↑' : '↓') : '' ?>
                </a>
                <a href="<?= getSortUrl('neighbourhood_group_cleansed', $orderBy, $orderDir) ?>" class="sort-btn <?= $orderBy === 'neighbourhood_group_cleansed' ? 'active' : '' ?>">
                    Ville <?= $orderBy === 'neighbourhood_group_cleansed' ? ($orderDir === 'ASC' ? '↑' : '↓') : '' ?>
                </a>
                <a href="<?= getSortUrl('price', $orderBy, $orderDir) ?>" class="sort-btn <?= $orderBy === 'price' ? 'active' : '' ?>">
                    Prix <?= $orderBy === 'price' ? ($orderDir === 'ASC' ? '↑' : '↓') : '' ?>
                </a>
                <a href="<?= getSortUrl('host_name', $orderBy, $orderDir) ?>" class="sort-btn <?= $orderBy === 'host_name' ? 'active' : '' ?>">
                    Hôte <?= $orderBy === 'host_name' ? ($orderDir === 'ASC' ? '↑' : '↓') : '' ?>
                </a>
            </div>
        </div>
        
        <div class="logements-grid">
            <?php foreach ($logements as $logement): ?>
                <div class="logement-card">
                    <div class="logement-image-wrapper">
                        <img src="<?= htmlspecialchars($logement['picture_url']) ?>" alt="<?= htmlspecialchars($logement['name']) ?>" class="logement-image">
                    </div>
                    <div class="logement-info">
                        <div class="logement-header">
                            <div class="logement-location"><?= htmlspecialchars($logement['neighbourhood_group_cleansed']) ?></div>
                            <?php if ($logement['review_scores_value']): ?>
                                <div class="logement-rating">
                                    <span class="star">★</span>
                                    <?= htmlspecialchars(number_format($logement['review_scores_value'], 2)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="logement-name"><?= htmlspecialchars($logement['name']) ?></div>
                        <div class="logement-price">
                            <?= htmlspecialchars($logement['price']) ?> € <span>/ nuit</span>
                        </div>
                        <div class="logement-owner">
                            <?php if ($logement['host_thumbnail_url']): ?>
                                <img src="<?= htmlspecialchars($logement['host_thumbnail_url']) ?>" alt="<?= htmlspecialchars($logement['host_name']) ?>" class="host-thumbnail">
                            <?php endif; ?>
                            <span><?= htmlspecialchars($logement['host_name']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>&sort=<?= $orderBy ?>&dir=<?= $orderDir ?>">Précédent</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $currentPage): ?>
                        <span class="current"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?>&sort=<?= $orderBy ?>&dir=<?= $orderDir ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>&sort=<?= $orderBy ?>&dir=<?= $orderDir ?>">Suivant</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="add-form-section">
            <h2>Ajouter un logement</h2>
            <form method="post" action="">
                <div class="form-grid">
                    <div class="full-width">
                        <label>Nom du logement</label>
                        <input type="text" name="name" required placeholder="Ex: Rental unit in Bordeaux">
                    </div>
                    
                    <div>
                        <label>Ville</label>
                        <input type="text" name="neighbourhood_group_cleansed" required placeholder="Ex: Bordeaux">
                    </div>
                    
                    <div>
                        <label>Prix par nuit (€)</label>
                        <input type="number" name="price" required placeholder="Ex: 95">
                    </div>
                    
                    <div>
                        <label>Hôte</label>
                        <input type="text" name="host_name" required placeholder="Ex: Marie">
                    </div>
                    
                    <div>
                        <label>Note (optionnel)</label>
                        <input type="number" step="0.01" name="review_scores_value" placeholder="Ex: 4.75">
                    </div>
                    
                    <div class="full-width">
                        <label>URL de l'image du logement</label>
                        <input type="text" name="picture_url" required placeholder="https://...">
                    </div>
                    
                    <div class="full-width">
                        <label>URL de la photo de l'hôte (optionnel)</label>
                        <input type="text" name="host_thumbnail_url" placeholder="https://...">
                    </div>
                </div>
                
                <button type="submit" name="add_logement">Ajouter le logement</button>
            </form>
        </div>
    </div>
</body>
</html>
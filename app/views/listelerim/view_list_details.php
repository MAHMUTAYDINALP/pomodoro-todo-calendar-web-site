<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Liste Detayları: <?php echo htmlspecialchars($list['Title'] ?? 'Liste'); ?></title>
    <link rel="stylesheet" href="/Proje/public/assets/liststyle.css">
    <style>
        /* Bu sayfaya özel stil ekleyebilirsiniz */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2b5876, #4e4376); /* Arka planı liststyle.css ile uyumlu hale getirin */
            color: white;
            font-family: 'Arial', sans-serif;
            overflow: hidden; /* Sağdaki menünün taşmasını engelle */
        }

        .list-detail-container {
            width: 600px;
            max-width: 90%;
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
            padding: 30px;
            color: white;
            text-align: center;
            overflow-y: auto;
            max-height: 90vh; /* Yüksekliği sınırlayarak scrollbar çıkar */
        }

        .list-detail-container h2 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 2.5em;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
        }

        .list-detail-container .description-title {
            font-size: 1.2em;
            margin-top: 20px;
            margin-bottom: 10px;
            color: rgba(255,255,255,0.9);
            text-align: left;
            padding-left: 15px;
        }

        /* Liste maddeleri için stil */
        .list-items-section h3 {
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.8em;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
            border-bottom: 1px solid rgba(255,255,255,0.3);
            padding-bottom: 10px;
        }

        .list-items {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .list-items li {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 8px;
            display: flex; /* Maddeyi ve diğer elementleri aynı satırda tutmak için */
            justify-content: space-between; /* Madde içeriği ve opsiyonel butonları ayırmak için */
            align-items: center;
            font-size: 1em;
            text-align: left;
        }
        
        .list-items li.completed {
            /* Text-based description'da Is_Completed bilgisi saklamadığımız için bu stil şimdilik uygulanmaz */
            text-decoration: line-through;
            color: rgba(255, 255, 255, 0.6);
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* Yeni madde ekleme formu */
        .add-item-form {
            display: flex;
            margin-top: 25px;
            gap: 10px;
        }

        .add-item-form input[type="text"] {
            flex-grow: 1;
            padding: 10px 15px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 8px;
            font-size: 1em;
        }

        .add-item-form input[type="text"]::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .add-item-form button {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .add-item-form button:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .back-button {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none; 
            display: inline-block; 
            margin-top: 30px;
        }

        .back-button:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: scale(1.02);
        }
        
        /* Mesaj stilleri */
        .message-container {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            width: 100%;
            text-align: center;
        }

        .success-message {
            background-color: #4CAF50;
            color: white;
        }

        .error-message {
            background-color: #f44336;
            color: white;
        }

    </style>
</head>
<body>
    <div class="list-detail-container">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="message-container success-message">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="message-container error-message">
                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <h2><?php echo htmlspecialchars($list['Title'] ?? 'Liste Başlığı Yok'); ?></h2>
        
        <div class="list-items-section">
            <h3>Maddeler</h3>
            <ul class="list-items">
                <?php if (!empty($listItems)): ?>
                    <?php foreach ($listItems as $item): ?>
                        <li class="<?php echo ($item['Is_Completed'] ?? false) ? 'completed' : ''; ?>">
                            <?php echo htmlspecialchars($item['Content']); ?>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Bu listede henüz hiç madde yok.</li>
                <?php endif; ?>
            </ul>

            <form action="/Proje/public/add-list-item" method="POST" class="add-item-form">
                <input type="hidden" name="list_id" value="<?php echo htmlspecialchars($list['Task_Id']); ?>">
                <input type="text" name="item_content" placeholder="Yeni madde ekle..." required>
                <button type="submit">Ekle</button>
            </form>
        </div>

        <a href="/Proje/public/list" class="back-button">← Tüm Listelere Geri Dön</a>
    </div>
</body>
</html>
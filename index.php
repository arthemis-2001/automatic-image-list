<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./styles/simple.css" />
    <title>Document</title>
</head>
<body>
    <header><h1>Automatic Image List</h1></header>
    <main>
        <?php
            function escape($html) {
                return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
            }

            $handle = opendir(__DIR__ . '/images');
        
            $images = [];
            while (($currentFile = readdir($handle)) !== false) {
                if ($currentFile == '.' || $currentFile == '..') {
                    continue;
                }
                $extension = pathinfo($currentFile, PATHINFO_EXTENSION);
                $filename = pathinfo($currentFile, PATHINFO_FILENAME);
            
                if (!in_array($extension, ['jpg', 'png', 'jpeg'])) {
                    continue;
                }

                $title = '';
                $content = [];

                $fileWithoutExt = pathinfo($currentFile, PATHINFO_FILENAME);
                $txtFile = __DIR__ . "/images/{$fileWithoutExt}.txt";
                if (file_exists($txtFile)) {
                    $text = file_get_contents($txtFile);
                    $info = explode("\n", $text);

                    $title = $info[0];
                    unset($info[0]);
                    $content = array_values($info);
                }
            
                $images[] = [
                    'image' => $currentFile,
                    'title' => $title,
                    'content' => $content
                ];
            }

            closedir($handle);
        ?>
        <?php foreach ($images as $image): ?>
            <figure>
                <h1><?= escape($image['title']) ?></h1>
                <img src="images/<?= rawurlencode($image['image']) ?>" alt="" />
                <figcaption>
                    <?php foreach ($image['content'] as $line): ?>
                        <p><?= escape($line) ?></p>
                    <?php endforeach; ?>
                </figcaption>
            </figure>
        <?php endforeach; ?>

    </main>
</body>
</html>
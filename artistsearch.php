
<?php
include("include/config.php");

$search = '';

if (isset($_GET['search']) && trim($_GET['search']) !== '') {

    $search = trim($_GET['search']);

    $safe_search = mysqli_real_escape_string($sql, $search);

    $query = mysqli_query(
        $sql,
        "SELECT * FROM artist
         WHERE name LIKE '%$safe_search%'
         ORDER BY
            CASE
                WHEN LOWER(name) = LOWER('$safe_search') THEN 1
                WHEN LOWER(name) LIKE LOWER('$safe_search%') THEN 2
                ELSE 3
            END,
            name ASC"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Artist Search</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
<body>

<h1>Artist Search</h1>

<form method="GET" action="artistsearch.php">
    <input
        type="text"
        name="search"
        value="<?php echo htmlspecialchars($search); ?>"
        placeholder="Search for an artist..."
        required
    >
    <button type="submit">Search</button>
</form>

<?php
if ($search !== '') {

    echo "<h2>Results for: " . htmlspecialchars($search) . "</h2>";

    if ($query && mysqli_num_rows($query) > 0) {

        echo '<ul class="artist-grid">';

        while ($artist = mysqli_fetch_assoc($query)) {

            echo '<li>';

            echo '<a href="byartist.php?id=' .
                urlencode($artist['id']) . '">';

            $image = !empty($artist['Image']) ? $artist['Image'] : 'admin/emojis/cross.png';

            echo '<img src="' .
                htmlspecialchars($image, ENT_QUOTES, 'UTF-8') .
                '" alt="' .
                htmlspecialchars($artist['name'], ENT_QUOTES, 'UTF-8') .
                
                '" style="width: 250px;">';

            echo '<br>' . htmlspecialchars($artist['name']);
            if ($artist['rating'] !== null and $artist['rating'] !== '0') {
                echo '<br>Rating: ' . htmlspecialchars($artist['rating']);
            } else {
               
            }
                    echo '</a>';

            echo '</li>';
        }

        echo '</ul>';

    } else {

        echo "<h2>No matching artists found.</h2>";

    }
}
?>

</body>
</html>

<?php
include("include/config.php");

// Handle search
if (isset($_GET['search']) && trim($_GET['search']) !== '') {

    $search = trim($_GET['search']);

    $search = mysqli_real_escape_string($sql, $search);

    $query = mysqli_query(
        $sql,
        "SELECT * FROM artist
        WHERE name LIKE '%$search%'
        ORDER BY
            CASE
                WHEN LOWER(name) = LOWER('$search') THEN 1
                WHEN LOWER(name) LIKE LOWER('$search%') THEN 2
                ELSE 3
            END
        LIMIT 1"
    );

    if ($query && mysqli_num_rows($query) > 0) {

        $artist = mysqli_fetch_assoc($query);

        header("Location: byartist.php?id=" . urlencode($artist['id']));
        exit;
    }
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
<br>
<h1>Search for an Artist</h1>
<form method="GET" action="">
    <input
        type="text"
        name="search"
        placeholder="Search for an artist..."
        required
    >
    <button type="submit">Search</button>
</form>

</body>
</html>
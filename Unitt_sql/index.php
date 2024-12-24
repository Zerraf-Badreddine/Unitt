<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload University Logo</title>
</head>
<body>
    <h1>Upload University Logo</h1>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <label for="univ_name">University Name:</label>
        <input type="text" id="univ_name" name="univ_name" required>
        <label for="univ_logo">Upload Logo:</label>
        <input type="file" id="univ_logo" name="univ_logo" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>

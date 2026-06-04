<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Explorer</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>File Explorer</h2>
    <div id="file-list"></div>
</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script>
    function loadFiles(path = '') {
        $.ajax({
            url: '{{ route('explore') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                path: path
            },
            success: function(response) {
                let fileList = $('#file-list');
                fileList.empty();

                if (path !== '') {
                    fileList.append('<button onclick="loadFiles()">Back</button>');
                }

                response.directories.forEach(function(directory) {
                    fileList.append('<div><strong>' + directory + '</strong> <button onclick="loadFiles(\'' + directory + '\')">Open</button></div>');
                });

                response.files.forEach(function(file) {
                    fileList.append('<div>' + file + '</div>');
                });
            }
        });
    }

    $(document).ready(function() {
        loadFiles();
    });
</script>
</body>
</html>

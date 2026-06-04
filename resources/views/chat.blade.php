<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChatGPT App</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        .chat-box {
            width: 100%;
            height: 400px;
            overflow-y: scroll;
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }
        .message {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>ChatGPT App</h2>
    <div class="chat-box" id="chat-box"></div>
    <form id="chat-form">
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="message" placeholder="Type a message">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Send</button>
            </div>
        </div>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script>
    $(document).ready(function() {
        $('#chat-form').on('submit', function(e) {
            e.preventDefault();
            let message = $('#message').val();
            if (message.trim() !== '') {
                $('#chat-box').append('<div class="message"><strong>You:</strong> ' + message + '</div>');
                $.ajax({
                    url: '{{ route('send-message') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        message: message
                    },
                    success: function(response) {
                        $('#chat-box').append('<div class="message"><strong>ChatGPT:</strong> ' + response.message + '</div>');
                        $('#message').val('');
                        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                    }
                });
            }
        });
    });
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Ajax Image Upload By  WebJourney.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-3">
        <div class="row">
            <div class="offset-md-3 col-md-6">
                <form id="image_upload_form" enctype="multipart/form-data">
                    <h4>Laravel Ajax Image Upload By  WebJourney</h4>

                    <div class="error_success_msg_container my-3"></div>

                    <img src="" width="200" height="100" class="image_preview">

                    <div class="form-group mt-3">
                        <input class="form-control" type="file" name="image" id="image">
                    </div>
                    <button class="btn btn-primary mt-2" type="submit">Submit</button>

                </form>
            </div>
        </div>
    </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script>

@include('image-upload-js')

</body>

</html>
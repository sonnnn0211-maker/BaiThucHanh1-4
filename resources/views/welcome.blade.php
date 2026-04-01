<!DOCTYPE html>
<html>
<head>
    <title>Trang chính</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <div class="card p-4 shadow">
        <h2>Xin chào 👋 {{ Auth::user()->name }}</h2>
        <p class="mt-3">Bạn đã đăng nhập thành công!</p>

        <a href="/logout" class="btn btn-danger mt-3">Đăng xuất</a>
    </div>
</div>

</body>
</html>
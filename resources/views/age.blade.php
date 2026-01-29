<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập tuổi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fce4ec, #f8bbd0);
        }
        .container {
            width: 360px;
            margin: 120px auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(233, 30, 99, 0.25);
        }
        h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #444;
            text-align: left;
        }
        input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #f8bbd0;
            font-size: 15px;
            text-align: center;
        }
        input:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 6px rgba(233, 30, 99, 0.35);
        }
        button {
            width: 100%;
            padding: 14px;
            background: #e91e63;
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #d81b60;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Nhập tuổi của bạn</h2>

    <form method="POST" action="/age">
        @csrf

        <div class="form-group">
            <label>Tuổi</label>
            <input type="number" name="age" required>
        </div>

        <button type="submit">Xác nhận</button>
    </form>
</div>

</body>
</html>
